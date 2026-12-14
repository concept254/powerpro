<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $categorySlug = (string) $request->query('category');
        $condition = (string) $request->query('condition');
        $sort = (string) $request->query('sort');

        $base = fn () => Product::active()
            ->when($q !== '', fn ($query) => $this->search($query, $q))
            ->when($condition !== '', fn ($query) => $query->where('condition', $condition));

        $query = $base()->with('category')
            ->when($categorySlug !== '', fn ($query) => $query->whereHas('category', fn ($c) => $c->where('slug', $categorySlug)));

        // Product counts per category, following the current search and condition filters.
        $counts = $base()->reorder()->whereNotNull('category_id')->selectRaw('category_id, count(*) as total')->groupBy('category_id')->pluck('total', 'category_id');
        $totalCount = $base()->reorder()->count();

        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            'name' => $query->orderBy('name'),
            default => $query->orderByDesc('is_featured')->orderBy('id'),
        };

        return view('shop.index', [
            'page' => $this->page('shop', 'Our machines'),
            'products' => $query->paginate(12)->withQueryString(),
            'categories' => Category::active()->get()->each(fn ($c) => $c->product_count = (int) ($counts[$c->id] ?? 0)),
            'totalCount' => $totalCount,
            'filters' => compact('q', 'categorySlug', 'condition', 'sort'),
        ]);
    }

    public function show(string $slug)
    {
        $product = Product::active()->with('category')->where('slug', $slug)->firstOrFail();

        return view('shop.show', [
            'product' => $product,
            'related' => Product::active()->where('category_id', $product->category_id)->where('id', '!=', $product->id)->take(8)->get(),
        ]);
    }

    public function suggest(Request $request)
    {
        $q = trim((string) $request->query('q'));
        if (mb_strlen($q) < 2) {
            return response()->json([]);
        }

        return response()->json($this->search(Product::active(), $q)->take(6)->get()->map(fn (Product $p) => [
            'name' => $p->name,
            'price' => $p->price_label,
            'image' => media($p->image),
            'url' => route('shop.show', $p->slug),
        ]));
    }

    private function search($query, string $q)
    {
        $like = '%'.mb_substr($q, 0, 80).'%';

        return $query->where(fn ($w) => $w->where('name', 'like', $like)->orWhere('brand', 'like', $like)
            ->orWhere('sku', 'like', $like)->orWhere('short_description', 'like', $like));
    }
}

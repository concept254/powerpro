<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StockController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        return view('admin.stock', [
            'products' => Product::orderBy('name')->when($q !== '', fn ($query) => $query->where('name', 'like', "%{$q}%"))->paginate(20)->withQueryString(),
            'movements' => StockMovement::with('product', 'user')->latest()->take(15)->get(),
            'q' => $q,
        ]);
    }

    public function adjust(Request $request, Product $product)
    {
        $data = $request->validate(['change' => ['required', 'integer', 'between:-10000,10000', 'not_in:0'], 'note' => ['nullable', 'string', 'max:200']]);

        $ok = DB::transaction(function () use ($request, $product, $data) {
            $locked = Product::lockForUpdate()->findOrFail($product->id);
            $balance = $locked->stock_qty + (int) $data['change'];
            if ($balance < 0) {
                return false;
            }
            $locked->stock_qty = $balance;
            $locked->stock_status = $balance > 0 ? 'in_stock' : 'out_of_stock';
            $locked->save();
            StockMovement::create(['product_id' => $locked->id, 'user_id' => $request->user()->id, 'change' => $data['change'], 'balance' => $balance, 'note' => $data['note'] ?? null]);

            return true;
        });

        return $ok ? back()->with('success', 'Stock updated.') : back()->with('error', 'Stock cannot go below zero.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ClientLogo;
use App\Models\Faq;
use App\Models\Page;
use App\Models\Post;
use App\Models\Product;
use App\Models\Slide;
use App\Models\TeamMember;

class SiteController extends Controller
{
    public function home()
    {
        return view('site.home', [
            'slides' => Slide::active()->get(),
            'categories' => Category::active()->get(),
            'featured' => Product::active()->where('is_featured', true)->latest()->take(10)->get(),
            'faqs' => Faq::active()->take(6)->get(),
            'clients' => ClientLogo::active()->get(),
            'posts' => Post::published()->take(3)->get(),
        ]);
    }

    public function about()
    {
        return view('site.about', [
            'page' => $this->page('about', 'About us'),
            'team' => TeamMember::active()->get(),
            'clients' => ClientLogo::active()->get(),
            'faqs' => Faq::active()->get(),
        ]);
    }

    public function faq()
    {
        return view('site.faq', ['page' => $this->page('faq', 'FAQs'), 'faqs' => Faq::active()->get()]);
    }

    public function financing()
    {
        return view('site.financing', ['page' => $this->page('financing', 'Heavy equipment financing'), 'faqs' => Faq::active()->where(fn ($q) => $q->where('question', 'like', '%financ%')->orWhere('question', 'like', '%balloon%')->orWhere('question', 'like', '%deposit%'))->get()]);
    }

    public function contact()
    {
        return view('site.contact', ['page' => $this->page('contact', 'Contact us')]);
    }

    public function news()
    {
        return view('site.news', ['page' => $this->page('news', 'News'), 'posts' => Post::published()->paginate(9)]);
    }

    public function post(string $slug)
    {
        $post = Post::published()->where('slug', $slug)->firstOrFail();

        return view('site.post', ['post' => $post, 'more' => Post::published()->where('id', '!=', $post->id)->take(3)->get()]);
    }

    public function show(string $slug)
    {
        $page = Page::where('slug', $slug)->where('is_published', true)->where('is_system', false)->firstOrFail();

        return view('site.page', ['page' => $page]);
    }
}

<?php
namespace App\Http\Controllers;
use App\Models\Article;
use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller {
    public function index() {
        $featuredProducts   = Product::active()->with('category')->latest()->take(8)->get();
        $latestArticles     = Article::published()->with(['user','category'])->latest('published_at')->take(3)->get();
        $productCategories  = Category::forProducts()->where('is_active',true)
            ->withCount(['products'=>fn($q)=>$q->where('is_active',true)])->get();
        return view('public.home', compact('featuredProducts','latestArticles','productCategories'));
    }
    public function products() {
        $q = Product::active()->with('category');
        if (request('category')) $q->whereHas('category',fn($c)=>$c->where('slug',request('category')));
        if (request('search'))   $q->where('name','like','%'.request('search').'%');
        if (request('min_price')) $q->where('price','>=',request('min_price'));
        if (request('max_price')) $q->where('price','<=',request('max_price'));
        $products   = $q->latest()->paginate(12)->withQueryString();
        $categories = Category::forProducts()->where('is_active',true)->get();
        return view('public.products.index', compact('products','categories'));
    }
    public function productDetail($slug) {
        $product = Product::active()->where('slug',$slug)->with('category')->firstOrFail();
        $related = Product::active()->where('category_id',$product->category_id)->where('id','!=',$product->id)->take(4)->get();
        return view('public.products.show', compact('product','related'));
    }
    public function articles() {
        $q = Article::published()->with(['user','category']);
        if (request('category')) $q->whereHas('category',fn($c)=>$c->where('slug',request('category')));
        if (request('search'))   $q->where('title','like','%'.request('search').'%');
        $articles   = $q->latest('published_at')->paginate(9)->withQueryString();
        $categories = Category::forArticles()->where('is_active',true)->get();
        return view('public.articles.index', compact('articles','categories'));
    }
    public function articleDetail($slug) {
        $article = Article::published()->where('slug',$slug)->with(['user','category'])->firstOrFail();
        $related = Article::published()->where('category_id',$article->category_id)->where('id','!=',$article->id)->latest('published_at')->take(3)->get();
        return view('public.articles.show', compact('article','related'));
    }
}

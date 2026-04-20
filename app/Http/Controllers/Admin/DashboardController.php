<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller {
    public function index() {
        $stats = [
            'total_products'     => Product::count(),
            'active_products'    => Product::active()->count(),
            'total_articles'     => Article::count(),
            'published_articles' => Article::published()->count(),
            'total_users'        => User::where('role','user')->count(),
        ];
        $latestProducts = Product::latest()->take(5)->get();
        $latestArticles = Article::with('user')->latest()->take(5)->get();
        return view('admin.dashboard', compact('stats','latestProducts','latestArticles'));
    }
}

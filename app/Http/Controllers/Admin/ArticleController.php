<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller {
    public function index() {
        $articles = Article::with(['user','category'])
            ->when(request('search'),fn($q)=>$q->where('title','like','%'.request('search').'%'))
            ->when(request('status'),fn($q)=>$q->where('status',request('status')))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.articles.index', compact('articles'));
    }
    public function create() {
        $categories = Category::forArticles()->where('is_active',true)->get();
        return view('admin.articles.create', compact('categories'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'category_id'=>['nullable','exists:categories,id'],
            'title'      =>['required','string','max:255'],
            'body'       =>['required','string'],
            'excerpt'    =>['nullable','string','max:300'],
            'thumbnail'  =>['nullable','image','max:2048'],
            'status'     =>['required','in:draft,published'],
        ]);
        $data['slug']    = Str::slug($data['title']);
        $data['user_id'] = auth()->id();
        if ($data['status']==='published') $data['published_at'] = now();
        if ($request->hasFile('thumbnail')) $data['thumbnail'] = $request->file('thumbnail')->store('articles','public');
        Article::create($data);
        return redirect()->route('admin.articles.index')->with('success','Artikel berhasil disimpan.');
    }
    public function edit(Article $article) {
        $categories = Category::forArticles()->where('is_active',true)->get();
        return view('admin.articles.edit', compact('article','categories'));
    }
    public function update(Request $request, Article $article) {
        $data = $request->validate([
            'category_id'=>['nullable','exists:categories,id'],
            'title'      =>['required','string','max:255'],
            'body'       =>['required','string'],
            'excerpt'    =>['nullable','string','max:300'],
            'thumbnail'  =>['nullable','image','max:2048'],
            'status'     =>['required','in:draft,published'],
        ]);
        $data['slug'] = Str::slug($data['title']);
        if ($data['status']==='published' && !$article->published_at) $data['published_at'] = now();
        if ($request->hasFile('thumbnail')) {
            if ($article->thumbnail) Storage::disk('public')->delete($article->thumbnail);
            $data['thumbnail'] = $request->file('thumbnail')->store('articles','public');
        }
        $article->update($data);
        return redirect()->route('admin.articles.index')->with('success','Artikel berhasil diperbarui.');
    }
    public function destroy(Article $article) {
        if ($article->thumbnail) Storage::disk('public')->delete($article->thumbnail);
        $article->delete();
        return redirect()->route('admin.articles.index')->with('success','Artikel berhasil dihapus.');
    }
}

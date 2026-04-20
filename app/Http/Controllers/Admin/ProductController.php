<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller {
    public function index() {
        $products = Product::with('category')
            ->when(request('search'),fn($q)=>$q->where('name','like','%'.request('search').'%'))
            ->when(request('category'),fn($q)=>$q->where('category_id',request('category')))
            ->latest()->paginate(15)->withQueryString();
        $categories = Category::forProducts()->get();
        return view('admin.products.index', compact('products','categories'));
    }
    public function create() {
        $categories = Category::forProducts()->where('is_active',true)->get();
        return view('admin.products.create', compact('categories'));
    }
    public function store(Request $request) {
        $data = $request->validate([
            'category_id'=>['nullable','exists:categories,id'],
            'name'       =>['required','string','max:200'],
            'description'=>['nullable','string'],
            'price'      =>['required','numeric','min:0'],
            'price_reseller'=>['nullable','numeric','min:0'],
            'stock'      =>['required','integer','min:0'],
            'unit'       =>['required','string','max:20'],
            'sku'        =>['nullable','string','unique:products,sku'],
            'image'      =>['nullable','image','max:2048'],
            'is_active'  =>['boolean'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        if ($request->hasFile('image')) $data['image'] = $request->file('image')->store('products','public');
        $data['is_active'] = $request->boolean('is_active');
        Product::create($data);
        return redirect()->route('admin.products.index')->with('success','Produk berhasil ditambahkan.');
    }
    public function edit(Product $product) {
        $categories = Category::forProducts()->where('is_active',true)->get();
        return view('admin.products.edit', compact('product','categories'));
    }
    public function update(Request $request, Product $product) {
        $data = $request->validate([
            'category_id'=>['nullable','exists:categories,id'],
            'name'       =>['required','string','max:200'],
            'description'=>['nullable','string'],
            'price'      =>['required','numeric','min:0'],
            'price_reseller'=>['nullable','numeric','min:0'],
            'stock'      =>['required','integer','min:0'],
            'unit'       =>['required','string','max:20'],
            'sku'        =>['nullable','string','unique:products,sku,'.$product->id],
            'image'      =>['nullable','image','max:2048'],
        ]);
        $data['slug'] = Str::slug($data['name']);
        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $data['image'] = $request->file('image')->store('products','public');
        }
        $data['is_active'] = $request->boolean('is_active');
        $product->update($data);
        return redirect()->route('admin.products.index')->with('success','Produk berhasil diperbarui.');
    }
    public function destroy(Product $product) {
        if ($product->image) Storage::disk('public')->delete($product->image);
        $product->delete();
        return redirect()->route('admin.products.index')->with('success','Produk berhasil dihapus.');
    }
}

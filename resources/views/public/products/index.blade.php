@extends('layouts.app')
@section('title','Katalog Produk — DQMART OMI')
@section('content')
<div class="bg-white border-b border-gray-100 py-6">
  <div class="max-w-7xl mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800">Katalog Produk</h1>
    <p class="text-sm text-gray-500 mt-1">Semua produk DQMART OMI dengan harga terkini</p>
  </div>
</div>
<div class="max-w-7xl mx-auto px-4 py-8">
  <div class="flex flex-col md:flex-row gap-6">
    <aside class="w-full md:w-56 flex-shrink-0">
      <form method="GET" action="{{ route('products.index') }}">
        <div class="bg-white rounded-xl border border-gray-100 p-4 space-y-4 sticky top-20">
          <h3 class="font-semibold text-gray-700 text-sm">Filter</h3>
          <div>
            <label class="text-xs text-gray-500 font-medium">Cari Produk</label>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama produk..."
              class="mt-1 w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
          </div>
          <div>
            <label class="text-xs text-gray-500 font-medium">Kategori</label>
            <select name="category" class="mt-1 w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
              <option value="">Semua</option>
              @foreach($categories as $cat)
                <option value="{{ $cat->slug }}" {{ request('category')==$cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="text-xs text-gray-500 font-medium">Harga Min (Rp)</label>
            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="0"
              class="mt-1 w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
          </div>
          <div>
            <label class="text-xs text-gray-500 font-medium">Harga Max (Rp)</label>
            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="9999999"
              class="mt-1 w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
          </div>
          <button type="submit" class="w-full py-2 rounded-lg text-sm font-semibold text-white" style="background:#1A3A8F">Terapkan</button>
          <a href="{{ route('products.index') }}" class="block text-center text-xs text-gray-400 hover:text-gray-600">Reset filter</a>
        </div>
      </form>
    </aside>
    <div class="flex-1">
      <p class="text-sm text-gray-500 mb-4">Menampilkan <span class="font-semibold text-gray-700">{{ $products->total() }}</span> produk</p>
      @if($products->count())
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        @foreach($products as $product)
        <a href="{{ route('products.show',$product->slug) }}" class="product-card bg-white rounded-xl border border-gray-100 overflow-hidden group">
          <div class="aspect-square bg-gray-50 flex items-center justify-center overflow-hidden">
            @if($product->image)
              <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            @else
              <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
            @endif
          </div>
          <div class="p-3">
            @if($product->category)<span class="text-xs text-blue-600">{{ $product->category->name }}</span>@endif
            <p class="text-sm font-semibold text-gray-800 leading-tight line-clamp-2 mt-0.5">{{ $product->name }}</p>
            <p class="text-base font-bold mt-1" style="color:#1A3A8F">{{ $product->formatted_price }}</p>
            <p class="text-xs text-gray-400">per {{ $product->unit }}</p>
            <span class="mt-1 inline-block text-xs rounded-full px-2 py-0.5 {{ $product->stock>0 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600' }}">
              {{ $product->stock>0 ? 'Stok: '.$product->stock : 'Habis' }}
            </span>
          </div>
        </a>
        @endforeach
      </div>
      <div class="mt-6">{{ $products->links() }}</div>
      @else
      <div class="text-center py-20 text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
        <p class="text-sm">Produk tidak ditemukan.</p>
        <a href="{{ route('products.index') }}" class="text-sm mt-2 inline-block" style="color:#1A3A8F">Reset pencarian</a>
      </div>
      @endif
    </div>
  </div>
</div>
@endsection

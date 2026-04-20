@extends('layouts.app')
@section('title','Beranda — DQMART OMI')
@section('content')
<section style="background:linear-gradient(135deg,#1A3A8F 0%,#0f2260 100%)" class="relative overflow-hidden">
  <div class="max-w-7xl mx-auto px-4 py-16 relative z-10">
    <div class="flex flex-col md:flex-row items-center gap-10">
      <div class="flex-1 text-white">
        <div class="inline-flex items-center gap-2 bg-white/10 rounded-full px-4 py-1.5 text-sm mb-4">
          <span class="w-2 h-2 rounded-full" style="background:#F5C400"></span>
          Mitra Resmi Indogrosir
        </div>
        <h1 class="text-3xl md:text-4xl font-bold leading-tight mb-4">
          Katalog Produk<br>
          <span style="color:#F5C400">DQMART OMI</span><br>
          Selalu Terkini
        </h1>
        <p class="text-blue-200 text-base mb-8 max-w-md">Temukan ribuan produk sembako dan kebutuhan rumah tangga dengan harga terbaik. Harga diperbarui setiap hari.</p>
        <div class="flex flex-wrap gap-3">
          <a href="{{ route('products.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold text-gray-900" style="background:#F5C400">
            Lihat Katalog <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
          </a>
          <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold text-white border border-white/30 hover:bg-white/10">Baca Artikel</a>
        </div>
      </div>
      <div class="flex-shrink-0">
        <div class="bg-white rounded-2xl p-4 shadow-2xl">
          <img src="{{ asset('images/logo.jpeg') }}" alt="DQMART OMI" class="h-36 w-auto object-contain">
        </div>
      </div>
    </div>
  </div>
  <div class="h-1.5" style="background:linear-gradient(90deg,#CC0000 33%,#F5C400 33% 66%,#006B3F 66%)"></div>
</section>

<section class="bg-white border-b border-gray-100">
  <div class="max-w-7xl mx-auto px-4 py-5 grid grid-cols-3 gap-4 text-center">
    <div><p class="text-2xl font-bold" style="color:#1A3A8F">{{ $productCategories->count() }}+</p><p class="text-xs text-gray-500">Kategori</p></div>
    <div class="border-x border-gray-100"><p class="text-xl font-bold" style="color:#CC0000">Harga Terbaik</p><p class="text-xs text-gray-500">Update Harian</p></div>
    <div><p class="text-xl font-bold" style="color:#006B3F">Mitra Resmi</p><p class="text-xs text-gray-500">Indogrosir</p></div>
  </div>
</section>

@if($productCategories->count())
<section class="max-w-7xl mx-auto px-4 py-12">
  <div class="flex items-center justify-between mb-6">
    <div><h2 class="text-xl font-bold text-gray-800">Kategori Produk</h2><p class="text-sm text-gray-500">Temukan produk sesuai kebutuhan</p></div>
    <a href="{{ route('products.index') }}" class="text-sm font-medium" style="color:#1A3A8F">Lihat semua →</a>
  </div>
  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-6 gap-3">
    @foreach($productCategories as $cat)
    <a href="{{ route('products.index',['category'=>$cat->slug]) }}" class="group flex flex-col items-center gap-2 p-4 bg-white rounded-xl border border-gray-100 hover:border-blue-200 hover:shadow-md transition text-center">
      <div class="w-10 h-10 rounded-full flex items-center justify-center" style="background:#EEF2FF">
        <svg class="w-5 h-5" style="color:#1A3A8F" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
      </div>
      <p class="text-xs font-medium text-gray-700 leading-tight">{{ $cat->name }}</p>
      <span class="text-xs text-gray-400">{{ $cat->products_count }} produk</span>
    </a>
    @endforeach
  </div>
</section>
@endif

@if($featuredProducts->count())
<section class="bg-gray-50 py-12">
  <div class="max-w-7xl mx-auto px-4">
    <div class="flex items-center justify-between mb-6">
      <div><h2 class="text-xl font-bold text-gray-800">Produk Terbaru</h2><p class="text-sm text-gray-500">Katalog lengkap tersedia untuk Anda</p></div>
      <a href="{{ route('products.index') }}" class="text-sm font-medium" style="color:#1A3A8F">Semua produk →</a>
    </div>
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
      @foreach($featuredProducts as $product)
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
          <p class="text-sm font-semibold text-gray-800 mt-0.5 leading-tight line-clamp-2">{{ $product->name }}</p>
          <p class="text-base font-bold mt-1" style="color:#1A3A8F">{{ $product->formatted_price }}</p>
          <div class="flex items-center justify-between mt-1">
            <span class="text-xs text-gray-400">per {{ $product->unit }}</span>
            <span class="text-xs {{ $product->stock>0 ? 'text-green-600' : 'text-red-500' }}">{{ $product->stock>0 ? 'Tersedia' : 'Habis' }}</span>
          </div>
        </div>
      </a>
      @endforeach
    </div>
  </div>
</section>
@endif

@if($latestArticles->count())
<section class="max-w-7xl mx-auto px-4 py-12">
  <div class="flex items-center justify-between mb-6">
    <div><h2 class="text-xl font-bold text-gray-800">Artikel Terbaru</h2><p class="text-sm text-gray-500">Informasi & promo dari DQMART</p></div>
    <a href="{{ route('articles.index') }}" class="text-sm font-medium" style="color:#1A3A8F">Semua artikel →</a>
  </div>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    @foreach($latestArticles as $article)
    <a href="{{ route('articles.show',$article->slug) }}" class="group bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-md transition">
      <div class="aspect-video bg-blue-50 flex items-center justify-center overflow-hidden">
        @if($article->thumbnail)
          <img src="{{ asset('storage/'.$article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
          <img src="{{ asset('images/logo.jpeg') }}" alt="DQMART" class="h-12 w-auto object-contain opacity-30">
        @endif
      </div>
      <div class="p-4">
        @if($article->category)<span class="text-xs font-medium" style="color:#1A3A8F">{{ $article->category->name }}</span>@endif
        <h3 class="text-sm font-semibold text-gray-800 mt-1 leading-snug line-clamp-2">{{ $article->title }}</h3>
        <p class="text-xs text-gray-500 mt-2 line-clamp-2">{{ $article->excerpt }}</p>
        <div class="flex items-center gap-2 mt-3">
          <div class="w-5 h-5 rounded-full flex items-center justify-center text-xs font-bold text-white" style="background:#1A3A8F">{{ strtoupper(substr($article->user->name,0,1)) }}</div>
          <span class="text-xs text-gray-400">{{ $article->user->name }} · {{ $article->published_at?->diffForHumans() }}</span>
        </div>
      </div>
    </a>
    @endforeach
  </div>
</section>
@endif
@endsection

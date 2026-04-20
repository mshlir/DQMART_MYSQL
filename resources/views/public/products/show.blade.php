@extends('layouts.app')
@section('title',$product->name.' — DQMART OMI')
@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
  <nav class="flex items-center gap-2 text-xs text-gray-400 mb-6">
    <a href="{{ route('home') }}" class="hover:text-gray-600">Beranda</a><span>/</span>
    <a href="{{ route('products.index') }}" class="hover:text-gray-600">Produk</a><span>/</span>
    <span class="text-gray-700">{{ $product->name }}</span>
  </nav>
  <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <div class="grid grid-cols-1 md:grid-cols-2">
      <div class="aspect-square bg-gray-50 flex items-center justify-center">
        @if($product->image)
          <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        @else
          <div class="text-gray-200 flex flex-col items-center gap-2">
            <svg class="w-20 h-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
            <span class="text-sm">Foto belum tersedia</span>
          </div>
        @endif
      </div>
      <div class="p-8 flex flex-col justify-between">
        <div>
          @if($product->category)
            <a href="{{ route('products.index',['category'=>$product->category->slug]) }}" class="inline-flex text-xs font-medium rounded-full px-3 py-1 mb-3" style="background:#EEF2FF;color:#1A3A8F">{{ $product->category->name }}</a>
          @endif
          <h1 class="text-2xl font-bold text-gray-800 mb-2">{{ $product->name }}</h1>
          @if($product->sku)<p class="text-xs text-gray-400 mb-4">SKU: {{ $product->sku }}</p>@endif
          <div class="rounded-xl p-4 mb-4" style="background:#EEF2FF">
            <p class="text-3xl font-bold" style="color:#1A3A8F">{{ $product->formatted_price }}</p>
            <p class="text-sm text-gray-500 mt-1">per {{ $product->unit }}</p>
            @if($product->price_reseller)
            <div class="mt-2 pt-2 border-t border-blue-100">
              <p class="text-xs text-gray-500">Harga Reseller</p>
              <p class="text-lg font-bold text-green-700">Rp {{ number_format($product->price_reseller,0,',','.') }}</p>
            </div>
            @endif
          </div>
          <div class="flex items-center gap-3 mb-4">
            <span class="inline-flex items-center gap-1.5 text-sm font-medium rounded-full px-3 py-1 {{ $product->stock>0 ? 'text-green-700 bg-green-50' : 'text-red-600 bg-red-50' }}">
              <span class="w-1.5 h-1.5 rounded-full {{ $product->stock>0 ? 'bg-green-500' : 'bg-red-500' }}"></span>
              {{ $product->stock>0 ? 'Stok: '.$product->stock.' '.$product->unit : 'Stok Habis' }}
            </span>
          </div>
          @if($product->description)
          <div>
            <h3 class="text-sm font-semibold text-gray-700 mb-2">Deskripsi</h3>
            <p class="text-sm text-gray-600 leading-relaxed">{{ $product->description }}</p>
          </div>
          @endif
        </div>
        <div class="mt-6 pt-6 border-t border-gray-100">
          <p class="text-xs text-gray-400">Untuk pemesanan, hubungi tim DQMART OMI secara langsung.</p>
          <a href="{{ route('products.index') }}" class="mt-3 inline-flex items-center gap-2 text-sm font-medium" style="color:#1A3A8F">← Kembali ke katalog</a>
        </div>
      </div>
    </div>
  </div>
  @if($related->count())
  <div class="mt-10">
    <h2 class="text-lg font-bold text-gray-800 mb-4">Produk Serupa</h2>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
      @foreach($related as $item)
      <a href="{{ route('products.show',$item->slug) }}" class="product-card bg-white rounded-xl border border-gray-100 overflow-hidden group">
        <div class="aspect-square bg-gray-50 flex items-center justify-center overflow-hidden">
          @if($item->image)
            <img src="{{ asset('storage/'.$item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
          @else
            <svg class="w-10 h-10 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
          @endif
        </div>
        <div class="p-3">
          <p class="text-sm font-semibold text-gray-800 line-clamp-2">{{ $item->name }}</p>
          <p class="text-sm font-bold mt-1" style="color:#1A3A8F">{{ $item->formatted_price }}</p>
        </div>
      </a>
      @endforeach
    </div>
  </div>
  @endif
</div>
@endsection

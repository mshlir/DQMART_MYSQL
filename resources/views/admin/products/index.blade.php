@extends('layouts.admin')
@section('title','Kelola Produk')
@section('page-title','Kelola Produk')
@section('page-subtitle','Tambah, edit, dan hapus produk katalog')
@section('header-actions')
  <a href="{{ route('admin.products.create') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-white px-4 py-2 rounded-lg" style="background:#1A3A8F">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Tambah Produk
  </a>
@endsection
@section('content')
<div class="bg-white rounded-xl border border-gray-100 p-4 mb-5">
  <form method="GET" class="flex flex-wrap gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..."
      class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 flex-1 min-w-40">
    <select name="category" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
      <option value="">Semua Kategori</option>
      @foreach($categories as $cat)
        <option value="{{ $cat->id }}" {{ request('category')==$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
      @endforeach
    </select>
    <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white" style="background:#1A3A8F">Filter</button>
    @if(request()->hasAny(['search','category']))
      <a href="{{ route('admin.products.index') }}" class="px-4 py-2 rounded-lg text-sm text-gray-500 border border-gray-200 hover:bg-gray-50">Reset</a>
    @endif
  </form>
</div>
<div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full">
      <thead class="bg-gray-50 border-b border-gray-100">
        <tr>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">Produk</th>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 py-3 hidden md:table-cell">Kategori</th>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 py-3">Harga</th>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 py-3 hidden sm:table-cell">Stok</th>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 py-3 hidden sm:table-cell">Status</th>
          <th class="text-right text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-50">
        @forelse($products as $product)
        <tr class="hover:bg-gray-50 transition">
          <td class="px-5 py-3">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden">
                @if($product->image)
                  <img src="{{ asset('storage/'.$product->image) }}" class="w-full h-full object-cover">
                @else
                  <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
                  </div>
                @endif
              </div>
              <div>
                <p class="text-sm font-medium text-gray-800">{{ $product->name }}</p>
                @if($product->sku)<p class="text-xs text-gray-400">{{ $product->sku }}</p>@endif
              </div>
            </div>
          </td>
          <td class="px-4 py-3 hidden md:table-cell"><span class="text-xs text-gray-600">{{ $product->category?->name ?? '—' }}</span></td>
          <td class="px-4 py-3">
            <p class="text-sm font-semibold" style="color:#1A3A8F">{{ $product->formatted_price }}</p>
            <p class="text-xs text-gray-400">/ {{ $product->unit }}</p>
          </td>
          <td class="px-4 py-3 hidden sm:table-cell">
            <span class="text-sm {{ $product->stock>0 ? 'text-gray-700' : 'text-red-500 font-medium' }}">{{ $product->stock }}</span>
          </td>
          <td class="px-4 py-3 hidden sm:table-cell">
            <span class="text-xs rounded-full px-2.5 py-1 font-medium {{ $product->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
              {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
          </td>
          <td class="px-5 py-3 text-right">
            <div class="flex items-center justify-end gap-2">
              <a href="{{ route('admin.products.edit',$product) }}" class="text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg">Edit</a>
              <form method="POST" action="{{ route('admin.products.destroy',$product) }}" onsubmit="return confirm('Hapus produk ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-sm text-gray-400 py-12">
          Belum ada produk. <a href="{{ route('admin.products.create') }}" style="color:#1A3A8F" class="font-medium">Tambah sekarang</a>
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($products->hasPages())
  <div class="px-5 py-4 border-t border-gray-100">{{ $products->links() }}</div>
  @endif
</div>
@endsection

@extends('layouts.admin')
@section('title','Edit Produk')
@section('page-title','Edit Produk')
@section('page-subtitle',$product->name)
@section('header-actions')
  <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali</a>
@endsection
@section('content')
<div class="max-w-3xl">
  <form method="POST" action="{{ route('admin.products.update',$product) }}" enctype="multipart/form-data" class="space-y-5">
    @csrf @method('PUT')
    <div class="bg-white rounded-xl border border-gray-100 p-6 space-y-4">
      <h3 class="font-semibold text-gray-700 text-sm border-b border-gray-100 pb-3">Informasi Produk</h3>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="md:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk <span class="text-red-500">*</span></label>
          <input type="text" name="name" value="{{ old('name',$product->name) }}" required
            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
          <select name="category_id" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ old('category_id',$product->category_id)==$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">SKU</label>
          <input type="text" name="sku" value="{{ old('sku',$product->sku) }}"
            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Harga Jual (Rp) <span class="text-red-500">*</span></label>
          <input type="number" name="price" value="{{ old('price',$product->price) }}" min="0" required
            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Harga Reseller (Rp)</label>
          <input type="number" name="price_reseller" value="{{ old('price_reseller',$product->price_reseller) }}" min="0"
            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Stok <span class="text-red-500">*</span></label>
          <input type="number" name="stock" value="{{ old('stock',$product->stock) }}" min="0" required
            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Satuan <span class="text-red-500">*</span></label>
          <input type="text" name="unit" value="{{ old('unit',$product->unit) }}" required
            class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        </div>
        <div class="md:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
          <textarea name="description" rows="3" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none">{{ old('description',$product->description) }}</textarea>
        </div>
      </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-6 space-y-4">
      <h3 class="font-semibold text-gray-700 text-sm border-b border-gray-100 pb-3">Foto & Status</h3>
      @if($product->image)
      <div class="flex items-center gap-4">
        <img src="{{ asset('storage/'.$product->image) }}" class="w-16 h-16 rounded-lg object-cover border border-gray-200">
        <p class="text-xs text-gray-500">Foto saat ini. Upload baru untuk mengganti.</p>
      </div>
      @endif
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Foto</label>
        <input type="file" name="image" accept="image/*"
          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700">
      </div>
      <div class="flex items-center gap-3">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active',$product->is_active) ? 'checked' : '' }} class="w-4 h-4 rounded border-gray-300">
        <label for="is_active" class="text-sm text-gray-700">Produk aktif</label>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <button type="submit" class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white" style="background:#1A3A8F">Simpan Perubahan</button>
      <a href="{{ route('admin.products.index') }}" class="px-6 py-2.5 rounded-lg text-sm font-medium text-gray-600 border border-gray-200 hover:bg-gray-50">Batal</a>
    </div>
  </form>
</div>
@endsection

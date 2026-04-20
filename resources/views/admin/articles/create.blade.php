@extends('layouts.admin')
@section('title','Tulis Artikel')
@section('page-title','Tulis Artikel Baru')
@section('header-actions')
  <a href="{{ route('admin.articles.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali</a>
@endsection
@section('content')
<div class="max-w-3xl">
  <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data" class="space-y-5">
    @csrf
    <div class="bg-white rounded-xl border border-gray-100 p-6 space-y-4">
      <h3 class="font-semibold text-gray-700 text-sm border-b border-gray-100 pb-3">Informasi Artikel</h3>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Judul <span class="text-red-500">*</span></label>
        <input type="text" name="title" value="{{ old('title') }}" required placeholder="Tulis judul artikel..."
          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
          <select name="category_id" class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" {{ old('category_id')==$cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
          <select name="status" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
            <option value="draft" {{ old('status')=='draft' ? 'selected' : '' }}>Draft</option>
            <option value="published" {{ old('status')=='published' ? 'selected' : '' }}>Publikasikan Sekarang</option>
          </select>
        </div>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Ringkasan</label>
        <textarea name="excerpt" rows="2" maxlength="300" placeholder="Ringkasan singkat (maks 300 karakter)..."
          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none">{{ old('excerpt') }}</textarea>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Isi Artikel <span class="text-red-500">*</span></label>
        <textarea name="body" rows="12" required placeholder="Tulis isi artikel..."
          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 resize-none font-mono">{{ old('body') }}</textarea>
        <p class="text-xs text-gray-400 mt-1">Mendukung tag HTML: &lt;p&gt; &lt;b&gt; &lt;i&gt; &lt;ul&gt; &lt;ol&gt; &lt;li&gt; &lt;h2&gt; &lt;h3&gt; &lt;a&gt;</p>
      </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 p-6 space-y-4">
      <h3 class="font-semibold text-gray-700 text-sm border-b border-gray-100 pb-3">Thumbnail</h3>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Upload Gambar</label>
        <input type="file" name="thumbnail" accept="image/*"
          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-blue-50 file:text-blue-700">
        <p class="text-xs text-gray-400 mt-1">Opsional. Max 2MB. Rasio 16:9 direkomendasikan.</p>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <button type="submit" class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white" style="background:#1A3A8F">Simpan Artikel</button>
      <a href="{{ route('admin.articles.index') }}" class="px-6 py-2.5 rounded-lg text-sm font-medium text-gray-600 border border-gray-200 hover:bg-gray-50">Batal</a>
    </div>
  </form>
</div>
@endsection

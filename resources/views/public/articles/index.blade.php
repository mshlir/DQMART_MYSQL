@extends('layouts.app')
@section('title','Artikel — DQMART OMI')
@section('content')
<div class="bg-white border-b border-gray-100 py-6">
  <div class="max-w-7xl mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800">Artikel & Informasi</h1>
    <p class="text-sm text-gray-500 mt-1">Promo, tips belanja, dan berita terkini</p>
  </div>
</div>
<div class="max-w-7xl mx-auto px-4 py-8">
  <form method="GET" class="flex flex-wrap gap-3 mb-8">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari artikel..."
      class="border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 w-48">
    <select name="category" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
      <option value="">Semua Kategori</option>
      @foreach($categories as $cat)
        <option value="{{ $cat->slug }}" {{ request('category')==$cat->slug ? 'selected' : '' }}>{{ $cat->name }}</option>
      @endforeach
    </select>
    <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white" style="background:#1A3A8F">Cari</button>
    @if(request()->hasAny(['search','category']))
      <a href="{{ route('articles.index') }}" class="text-sm text-gray-400 hover:text-gray-600 py-2">Reset</a>
    @endif
  </form>
  @if($articles->count())
  <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    @foreach($articles as $article)
    <a href="{{ route('articles.show',$article->slug) }}" class="group bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-md transition">
      <div class="aspect-video bg-blue-50 flex items-center justify-center overflow-hidden">
        @if($article->thumbnail)
          <img src="{{ asset('storage/'.$article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
          <img src="{{ asset('images/logo.jpeg') }}" alt="DQMART" class="h-10 w-auto object-contain opacity-30">
        @endif
      </div>
      <div class="p-5">
        @if($article->category)
          <span class="inline-block text-xs font-medium rounded-full px-2.5 py-0.5 mb-2" style="background:#EEF2FF;color:#1A3A8F">{{ $article->category->name }}</span>
        @endif
        <h2 class="text-base font-bold text-gray-800 leading-snug line-clamp-2 mb-2">{{ $article->title }}</h2>
        <p class="text-sm text-gray-500 line-clamp-2 mb-3">{{ $article->excerpt }}</p>
        <div class="flex items-center gap-2">
          <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white" style="background:#1A3A8F">{{ strtoupper(substr($article->user->name,0,1)) }}</div>
          <span class="text-xs text-gray-400">{{ $article->user->name }} · {{ $article->published_at?->format('d M Y') }}</span>
        </div>
      </div>
    </a>
    @endforeach
  </div>
  <div class="mt-6">{{ $articles->links() }}</div>
  @else
  <div class="text-center py-20 text-gray-400">
    <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    <p class="text-sm">Belum ada artikel.</p>
  </div>
  @endif
</div>
@endsection

@extends('layouts.app')
@section('title',$article->title.' — DQMART OMI')
@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
  <nav class="flex items-center gap-2 text-xs text-gray-400 mb-6">
    <a href="{{ route('home') }}" class="hover:text-gray-600">Beranda</a><span>/</span>
    <a href="{{ route('articles.index') }}" class="hover:text-gray-600">Artikel</a><span>/</span>
    <span class="text-gray-700 truncate max-w-48">{{ $article->title }}</span>
  </nav>
  <article class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    @if($article->thumbnail)
    <div class="aspect-video overflow-hidden">
      <img src="{{ asset('storage/'.$article->thumbnail) }}" alt="{{ $article->title }}" class="w-full h-full object-cover">
    </div>
    @endif
    <div class="p-8">
      @if($article->category)
        <span class="inline-block text-xs font-semibold rounded-full px-3 py-1 mb-3" style="background:#EEF2FF;color:#1A3A8F">{{ $article->category->name }}</span>
      @endif
      <h1 class="text-2xl md:text-3xl font-bold text-gray-800 leading-tight mb-4">{{ $article->title }}</h1>
      <div class="flex items-center gap-3 pb-6 border-b border-gray-100 mb-6">
        <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-white" style="background:#1A3A8F">{{ strtoupper(substr($article->user->name,0,1)) }}</div>
        <div>
          <p class="text-sm font-medium text-gray-700">{{ $article->user->name }}</p>
          <p class="text-xs text-gray-400">{{ $article->published_at?->format('d F Y') }}</p>
        </div>
      </div>
      <div class="prose prose-sm max-w-none text-gray-700 leading-relaxed">{!! $article->body !!}</div>
    </div>
  </article>
  <div class="mt-6">
    <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 text-sm font-medium" style="color:#1A3A8F">← Kembali ke semua artikel</a>
  </div>
  @if($related->count())
  <div class="mt-10">
    <h2 class="text-lg font-bold text-gray-800 mb-4">Artikel Terkait</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
      @foreach($related as $item)
      <a href="{{ route('articles.show',$item->slug) }}" class="group bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-md transition">
        <div class="aspect-video bg-blue-50 flex items-center justify-center overflow-hidden">
          @if($item->thumbnail)
            <img src="{{ asset('storage/'.$item->thumbnail) }}" alt="{{ $item->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
          @else
            <img src="{{ asset('images/logo.jpeg') }}" alt="DQMART" class="h-8 w-auto opacity-20">
          @endif
        </div>
        <div class="p-4">
          <h3 class="text-sm font-semibold text-gray-800 line-clamp-2">{{ $item->title }}</h3>
          <p class="text-xs text-gray-400 mt-1">{{ $item->published_at?->format('d M Y') }}</p>
        </div>
      </a>
      @endforeach
    </div>
  </div>
  @endif
</div>
@endsection

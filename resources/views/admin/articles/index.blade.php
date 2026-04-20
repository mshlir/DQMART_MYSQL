@extends('layouts.admin')
@section('title','Kelola Artikel')
@section('page-title','Kelola Artikel')
@section('header-actions')
  <a href="{{ route('admin.articles.create') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-white px-4 py-2 rounded-lg" style="background:#1A3A8F">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Tulis Artikel
  </a>
@endsection
@section('content')
<div class="bg-white rounded-xl border border-gray-100 p-4 mb-5">
  <form method="GET" class="flex flex-wrap gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul..."
      class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 flex-1 min-w-40">
    <select name="status" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
      <option value="">Semua Status</option>
      <option value="published" {{ request('status')=='published' ? 'selected' : '' }}>Dipublikasi</option>
      <option value="draft" {{ request('status')=='draft' ? 'selected' : '' }}>Draft</option>
    </select>
    <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white" style="background:#1A3A8F">Filter</button>
    @if(request()->hasAny(['search','status']))
      <a href="{{ route('admin.articles.index') }}" class="px-4 py-2 rounded-lg text-sm text-gray-500 border border-gray-200 hover:bg-gray-50">Reset</a>
    @endif
  </form>
</div>
<div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full">
      <thead class="bg-gray-50 border-b border-gray-100">
        <tr>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">Judul</th>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 py-3 hidden md:table-cell">Penulis</th>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 py-3 hidden sm:table-cell">Status</th>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 py-3 hidden lg:table-cell">Tanggal</th>
          <th class="text-right text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-50">
        @forelse($articles as $article)
        <tr class="hover:bg-gray-50 transition">
          <td class="px-5 py-3">
            <div class="flex items-center gap-3">
              <div class="w-10 h-10 rounded-lg bg-blue-50 flex-shrink-0 overflow-hidden">
                @if($article->thumbnail)
                  <img src="{{ asset('storage/'.$article->thumbnail) }}" class="w-full h-full object-cover">
                @else
                  <div class="w-full h-full flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                  </div>
                @endif
              </div>
              <div>
                <p class="text-sm font-medium text-gray-800 line-clamp-1">{{ $article->title }}</p>
                <p class="text-xs text-gray-400">{{ $article->category?->name ?? 'Tanpa kategori' }}</p>
              </div>
            </div>
          </td>
          <td class="px-4 py-3 hidden md:table-cell"><span class="text-xs text-gray-600">{{ $article->user->name }}</span></td>
          <td class="px-4 py-3 hidden sm:table-cell">
            <span class="text-xs rounded-full px-2.5 py-1 font-medium {{ $article->status==='published' ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700' }}">
              {{ $article->status==='published' ? 'Dipublikasi' : 'Draft' }}
            </span>
          </td>
          <td class="px-4 py-3 hidden lg:table-cell"><span class="text-xs text-gray-400">{{ $article->created_at->format('d M Y') }}</span></td>
          <td class="px-5 py-3 text-right">
            <div class="flex items-center justify-end gap-2">
              <a href="{{ route('articles.show',$article->slug) }}" target="_blank" class="text-xs font-medium text-gray-600 bg-gray-100 hover:bg-gray-200 px-3 py-1.5 rounded-lg">Lihat</a>
              <a href="{{ route('admin.articles.edit',$article) }}" class="text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg">Edit</a>
              <form method="POST" action="{{ route('admin.articles.destroy',$article) }}" onsubmit="return confirm('Hapus artikel ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg">Hapus</button>
              </form>
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="5" class="text-center text-sm text-gray-400 py-12">
          Belum ada artikel. <a href="{{ route('admin.articles.create') }}" style="color:#1A3A8F" class="font-medium">Tulis sekarang</a>
        </td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($articles->hasPages())
  <div class="px-5 py-4 border-t border-gray-100">{{ $articles->links() }}</div>
  @endif
</div>
@endsection

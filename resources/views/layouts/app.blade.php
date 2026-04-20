<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title','DQMART OMI')</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
.stripe{background:linear-gradient(180deg,#CC0000 33%,#F5C400 33% 66%,#006B3F 66%)}
.product-card{transition:all .25s ease}
.product-card:hover{transform:translateY(-4px);box-shadow:0 10px 30px rgba(26,58,143,.15)}
</style>
</head>
<body class="bg-gray-50 antialiased">
<nav class="bg-white shadow-md sticky top-0 z-50">
  <div class="h-1 stripe"></div>
  <div class="max-w-7xl mx-auto px-4 flex items-center justify-between h-16">
    <a href="{{ route('home') }}" class="flex items-center gap-3">
      <img src="{{ asset('images/logo.jpeg') }}" alt="DQMART OMI" class="h-10 w-auto object-contain">
      <div class="hidden sm:block">
        <p class="text-xs text-gray-500 leading-tight">Website Katalog</p>
        <p class="text-sm font-bold leading-tight" style="color:#1A3A8F">DQMART OMI</p>
      </div>
    </a>
    <div class="hidden md:flex items-center gap-6">
      <a href="{{ route('home') }}" class="text-sm font-medium {{ request()->routeIs('home') ? 'border-b-2 pb-0.5' : 'text-gray-600 hover:text-blue-800' }}" style="{{ request()->routeIs('home') ? 'color:#1A3A8F;border-color:#1A3A8F' : '' }}">Beranda</a>
      <a href="{{ route('products.index') }}" class="text-sm font-medium {{ request()->routeIs('products.*') ? 'border-b-2 pb-0.5' : 'text-gray-600 hover:text-blue-800' }}" style="{{ request()->routeIs('products.*') ? 'color:#1A3A8F;border-color:#1A3A8F' : '' }}">Produk</a>
      <a href="{{ route('articles.index') }}" class="text-sm font-medium {{ request()->routeIs('articles.*') ? 'border-b-2 pb-0.5' : 'text-gray-600 hover:text-blue-800' }}" style="{{ request()->routeIs('articles.*') ? 'color:#1A3A8F;border-color:#1A3A8F' : '' }}">Artikel</a>
    </div>
    <div class="flex items-center gap-3">
      @auth
        @if(auth()->user()->isAdmin())
          <a href="{{ route('admin.dashboard') }}" class="hidden sm:inline-flex items-center gap-1 text-xs font-semibold px-3 py-1.5 rounded-full text-gray-900" style="background:#F5C400">Dashboard</a>
        @endif
        <div class="relative group">
          <button class="flex items-center gap-2 text-sm text-gray-700">
            <div class="w-8 h-8 rounded-full text-white flex items-center justify-center font-bold text-xs" style="background:#1A3A8F">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</div>
            <span class="hidden sm:inline max-w-24 truncate">{{ auth()->user()->name }}</span>
          </button>
          <div class="absolute right-0 mt-1 w-44 bg-white border border-gray-100 rounded-xl shadow-lg py-1 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
            <div class="px-3 py-2 border-b border-gray-100">
              <p class="text-xs text-gray-500">Login sebagai</p>
              <p class="text-xs font-semibold capitalize" style="color:#1A3A8F">{{ auth()->user()->role }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">@csrf
              <button type="submit" class="w-full text-left px-3 py-2 text-sm text-red-600 hover:bg-red-50">Keluar</button>
            </form>
          </div>
        </div>
      @else
        <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-blue-800 font-medium">Masuk</a>
        <a href="{{ route('register') }}" class="text-sm font-medium px-4 py-2 rounded-lg text-white" style="background:#1A3A8F">Daftar</a>
      @endauth
      <button onclick="document.getElementById('mmenu').classList.toggle('hidden')" class="md:hidden p-2 text-gray-600">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
      </button>
    </div>
  </div>
  <div id="mmenu" class="hidden md:hidden border-t border-gray-100 px-4 py-3 space-y-2 bg-white">
    <a href="{{ route('home') }}" class="block py-2 text-sm text-gray-700">Beranda</a>
    <a href="{{ route('products.index') }}" class="block py-2 text-sm text-gray-700">Produk</a>
    <a href="{{ route('articles.index') }}" class="block py-2 text-sm text-gray-700">Artikel</a>
  </div>
</nav>
@if(session('success'))<div class="max-w-7xl mx-auto px-4 pt-4"><div class="bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm">{{ session('success') }}</div></div>@endif
@if(session('error'))<div class="max-w-7xl mx-auto px-4 pt-4"><div class="bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm">{{ session('error') }}</div></div>@endif
<main>@yield('content')</main>
<footer style="background:#1A3A8F" class="text-white mt-16">
  <div class="h-1.5" style="background:linear-gradient(90deg,#CC0000 33%,#F5C400 33% 66%,#006B3F 66%)"></div>
  <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-3 gap-8">
    <div>
      <img src="{{ asset('images/logo.jpeg') }}" alt="DQMART OMI" class="h-12 w-auto bg-white rounded-lg p-1 object-contain mb-3">
      <p class="text-sm text-blue-200">Katalog produk resmi DQMART OMI — Mitra Indogrosir.</p>
    </div>
    <div>
      <h4 class="font-semibold text-sm text-blue-200 uppercase tracking-wider mb-3">Navigasi</h4>
      <ul class="space-y-2 text-sm text-blue-100">
        <li><a href="{{ route('home') }}" class="hover:text-white">Beranda</a></li>
        <li><a href="{{ route('products.index') }}" class="hover:text-white">Katalog Produk</a></li>
        <li><a href="{{ route('articles.index') }}" class="hover:text-white">Artikel</a></li>
      </ul>
    </div>
    <div>
      <h4 class="font-semibold text-sm text-blue-200 uppercase tracking-wider mb-3">Akun</h4>
      <ul class="space-y-2 text-sm text-blue-100">
        @guest
          <li><a href="{{ route('login') }}" class="hover:text-white">Masuk</a></li>
          <li><a href="{{ route('register') }}" class="hover:text-white">Daftar Pelanggan</a></li>
        @else
          <li class="text-white">{{ auth()->user()->name }}</li>
          <li><form method="POST" action="{{ route('logout') }}">@csrf<button class="hover:text-white">Keluar</button></form></li>
        @endguest
      </ul>
    </div>
  </div>
  <div class="border-t border-blue-700 py-4 text-center text-xs text-blue-300">&copy; {{ date('Y') }} DQMART OMI — Mitra Indogrosir.</div>
</footer>
@stack('scripts')
</body>
</html>

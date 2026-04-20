<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo $__env->yieldContent('title','Dashboard'); ?> — Admin DQMART</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
.sl{display:flex;align-items:center;gap:10px;padding:10px 14px;border-radius:10px;font-size:14px;font-weight:500;color:#cbd5e1;transition:all .2s}
.sl:hover,.sl.active{background:#1e3a6e;color:#fff}
.sl svg{width:18px;height:18px;flex-shrink:0}
</style>
<?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-slate-100 antialiased">
<div class="flex h-screen overflow-hidden">
  <aside class="w-60 flex-shrink-0 flex flex-col" style="background:#1A3A8F">
    <div class="p-5 border-b border-blue-700">
      <a href="<?php echo e(route('home')); ?>" target="_blank">
        <img src="<?php echo e(asset('images/logo.jpeg')); ?>" alt="DQMART" class="h-10 w-auto bg-white rounded-lg p-1 object-contain">
      </a>
      <p class="text-blue-200 text-xs mt-2">Panel Admin</p>
    </div>
    <nav class="flex-1 overflow-y-auto p-3 space-y-1">
      <a href="<?php echo e(route('admin.dashboard')); ?>" class="sl <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7a2 2 0 012-2h4a2 2 0 012 2v3a2 2 0 01-2 2H5a2 2 0 01-2-2V7zm0 9a2 2 0 012-2h4a2 2 0 012 2v1a2 2 0 01-2 2H5a2 2 0 01-2-2v-1zm10-9a2 2 0 012-2h4a2 2 0 012 2v9a2 2 0 01-2 2h-4a2 2 0 01-2-2V7z"/></svg>
        Dashboard
      </a>
      <p class="text-blue-400 text-xs uppercase tracking-wider px-3 pt-4 pb-1">Konten</p>
      <a href="<?php echo e(route('admin.products.index')); ?>" class="sl <?php echo e(request()->routeIs('admin.products.*') ? 'active' : ''); ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
        Produk
      </a>
      <a href="<?php echo e(route('admin.articles.index')); ?>" class="sl <?php echo e(request()->routeIs('admin.articles.*') ? 'active' : ''); ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
        Artikel
      </a>
      <p class="text-blue-400 text-xs uppercase tracking-wider px-3 pt-4 pb-1">Pengaturan</p>
      <a href="<?php echo e(route('admin.users.index')); ?>" class="sl <?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        Pengguna
      </a>
      <a href="<?php echo e(route('home')); ?>" target="_blank" class="sl">
        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
        Lihat Website
      </a>
    </nav>
    <div class="p-4 border-t border-blue-700">
      <div class="flex items-center gap-3 mb-3">
        <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm text-gray-900 flex-shrink-0" style="background:#F5C400">
          <?php echo e(strtoupper(substr(auth()->user()->name,0,1))); ?>

        </div>
        <div class="min-w-0">
          <p class="text-white text-sm font-medium truncate"><?php echo e(auth()->user()->name); ?></p>
          <p class="text-blue-300 text-xs">Admin</p>
        </div>
      </div>
      <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
        <button type="submit" class="text-xs text-blue-300 hover:text-white flex items-center gap-2">
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
          Keluar
        </button>
      </form>
    </div>
  </aside>
  <div class="flex-1 flex flex-col overflow-hidden">
    <header class="bg-white border-b border-gray-200 px-6 py-4 flex items-center justify-between flex-shrink-0">
      <div>
        <h1 class="text-lg font-semibold text-gray-800"><?php echo $__env->yieldContent('page-title','Dashboard'); ?></h1>
        <p class="text-xs text-gray-500"><?php echo $__env->yieldContent('page-subtitle',''); ?></p>
      </div>
      <div class="flex items-center gap-3"><?php echo $__env->yieldContent('header-actions'); ?></div>
    </header>
    <?php if(session('success')): ?><div class="mx-6 mt-4 bg-green-50 border border-green-200 text-green-800 rounded-lg px-4 py-3 text-sm"><?php echo e(session('success')); ?></div><?php endif; ?>
    <?php if(session('error')): ?><div class="mx-6 mt-4 bg-red-50 border border-red-200 text-red-800 rounded-lg px-4 py-3 text-sm"><?php echo e(session('error')); ?></div><?php endif; ?>
    <main class="flex-1 overflow-y-auto p-6"><?php echo $__env->yieldContent('content'); ?></main>
  </div>
</div>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\laragon\www\dqmartmysql\resources\views/layouts/admin.blade.php ENDPATH**/ ?>
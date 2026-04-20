<?php $__env->startSection('title','Dashboard'); ?>
<?php $__env->startSection('page-title','Dashboard'); ?>
<?php $__env->startSection('page-subtitle','Selamat datang, '.auth()->user()->name); ?>
<?php $__env->startSection('content'); ?>
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
  <div class="bg-white rounded-2xl border border-gray-100 p-5">
    <div class="flex items-center justify-between mb-3">
      <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Produk</p>
      <div class="w-8 h-8 rounded-lg flex items-center justify-center" style="background:#EEF2FF">
        <svg class="w-4 h-4" style="color:#1A3A8F" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
      </div>
    </div>
    <p class="text-3xl font-bold text-gray-800"><?php echo e($stats['total_products']); ?></p>
    <p class="text-xs text-green-600 mt-1"><?php echo e($stats['active_products']); ?> aktif</p>
  </div>
  <div class="bg-white rounded-2xl border border-gray-100 p-5">
    <div class="flex items-center justify-between mb-3">
      <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Artikel</p>
      <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-amber-50">
        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
      </div>
    </div>
    <p class="text-3xl font-bold text-gray-800"><?php echo e($stats['total_articles']); ?></p>
    <p class="text-xs text-green-600 mt-1"><?php echo e($stats['published_articles']); ?> dipublikasi</p>
  </div>
  <div class="bg-white rounded-2xl border border-gray-100 p-5">
    <div class="flex items-center justify-between mb-3">
      <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Pelanggan</p>
      <div class="w-8 h-8 rounded-lg flex items-center justify-center bg-green-50">
        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
      </div>
    </div>
    <p class="text-3xl font-bold text-gray-800"><?php echo e($stats['total_users']); ?></p>
    <p class="text-xs text-gray-400 mt-1">terdaftar</p>
  </div>
  <div class="rounded-2xl p-5 text-white" style="background:linear-gradient(135deg,#1A3A8F,#0f2260)">
    <p class="text-xs font-medium text-blue-200 uppercase tracking-wider mb-3">Website</p>
    <p class="text-sm font-bold text-white mb-1">DQMART OMI</p>
    <p class="text-xs text-blue-300 mb-4">Mitra Indogrosir</p>
    <a href="<?php echo e(route('home')); ?>" target="_blank" class="inline-flex items-center gap-1 text-xs font-semibold text-gray-900 px-3 py-1.5 rounded-lg" style="background:#F5C400">
      Lihat Website
      <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
    </a>
  </div>
</div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
  <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
      <h2 class="font-semibold text-gray-700 text-sm">Produk Terbaru</h2>
      <a href="<?php echo e(route('admin.products.index')); ?>" class="text-xs font-medium" style="color:#1A3A8F">Lihat semua</a>
    </div>
    <div class="divide-y divide-gray-50">
      <?php $__empty_1 = true; $__currentLoopData = $latestProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="flex items-center gap-3 px-5 py-3">
        <div class="w-10 h-10 rounded-lg bg-gray-100 flex-shrink-0 overflow-hidden">
          <?php if($product->image): ?>
            <img src="<?php echo e(asset('storage/'.$product->image)); ?>" class="w-full h-full object-cover">
          <?php else: ?>
            <div class="w-full h-full flex items-center justify-center">
              <svg class="w-5 h-5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
            </div>
          <?php endif; ?>
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-gray-800 truncate"><?php echo e($product->name); ?></p>
          <p class="text-xs text-gray-400"><?php echo e($product->formatted_price); ?> / <?php echo e($product->unit); ?></p>
        </div>
        <span class="text-xs rounded-full px-2 py-0.5 font-medium <?php echo e($product->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500'); ?>">
          <?php echo e($product->is_active ? 'Aktif' : 'Nonaktif'); ?>

        </span>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p class="text-sm text-gray-400 px-5 py-6 text-center">Belum ada produk.</p>
      <?php endif; ?>
    </div>
    <div class="px-5 py-3 border-t border-gray-100">
      <a href="<?php echo e(route('admin.products.create')); ?>" class="inline-flex items-center gap-1.5 text-xs font-semibold text-white px-3 py-1.5 rounded-lg" style="background:#1A3A8F">+ Tambah Produk</a>
    </div>
  </div>
  <div class="bg-white rounded-2xl border border-gray-100 overflow-hidden">
    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-100">
      <h2 class="font-semibold text-gray-700 text-sm">Artikel Terbaru</h2>
      <a href="<?php echo e(route('admin.articles.index')); ?>" class="text-xs font-medium" style="color:#1A3A8F">Lihat semua</a>
    </div>
    <div class="divide-y divide-gray-50">
      <?php $__empty_1 = true; $__currentLoopData = $latestArticles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
      <div class="flex items-start gap-3 px-5 py-3">
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-gray-800 line-clamp-1"><?php echo e($article->title); ?></p>
          <p class="text-xs text-gray-400"><?php echo e($article->user->name); ?> · <?php echo e($article->created_at->diffForHumans()); ?></p>
        </div>
        <span class="text-xs flex-shrink-0 rounded-full px-2 py-0.5 <?php echo e($article->status==='published' ? 'bg-green-50 text-green-700' : 'bg-yellow-50 text-yellow-700'); ?>">
          <?php echo e($article->status==='published' ? 'Publik' : 'Draft'); ?>

        </span>
      </div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
      <p class="text-sm text-gray-400 px-5 py-6 text-center">Belum ada artikel.</p>
      <?php endif; ?>
    </div>
    <div class="px-5 py-3 border-t border-gray-100">
      <a href="<?php echo e(route('admin.articles.create')); ?>" class="inline-flex items-center gap-1.5 text-xs font-semibold text-white px-3 py-1.5 rounded-lg" style="background:#1A3A8F">+ Tulis Artikel</a>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\dqmartmysql\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>
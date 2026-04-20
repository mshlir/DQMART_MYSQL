<?php $__env->startSection('title','Artikel — DQMART OMI'); ?>
<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-gray-100 py-6">
  <div class="max-w-7xl mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800">Artikel & Informasi</h1>
    <p class="text-sm text-gray-500 mt-1">Promo, tips belanja, dan berita terkini</p>
  </div>
</div>
<div class="max-w-7xl mx-auto px-4 py-8">
  <form method="GET" class="flex flex-wrap gap-3 mb-8">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari artikel..."
      class="border border-gray-200 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 w-48">
    <select name="category" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
      <option value="">Semua Kategori</option>
      <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <option value="<?php echo e($cat->slug); ?>" <?php echo e(request('category')==$cat->slug ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white" style="background:#1A3A8F">Cari</button>
    <?php if(request()->hasAny(['search','category'])): ?>
      <a href="<?php echo e(route('articles.index')); ?>" class="text-sm text-gray-400 hover:text-gray-600 py-2">Reset</a>
    <?php endif; ?>
  </form>
  <?php if($articles->count()): ?>
  <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    <?php $__currentLoopData = $articles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $article): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route('articles.show',$article->slug)); ?>" class="group bg-white rounded-xl border border-gray-100 overflow-hidden hover:shadow-md transition">
      <div class="aspect-video bg-blue-50 flex items-center justify-center overflow-hidden">
        <?php if($article->thumbnail): ?>
          <img src="<?php echo e(asset('storage/'.$article->thumbnail)); ?>" alt="<?php echo e($article->title); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        <?php else: ?>
          <img src="<?php echo e(asset('images/logo.jpeg')); ?>" alt="DQMART" class="h-10 w-auto object-contain opacity-30">
        <?php endif; ?>
      </div>
      <div class="p-5">
        <?php if($article->category): ?>
          <span class="inline-block text-xs font-medium rounded-full px-2.5 py-0.5 mb-2" style="background:#EEF2FF;color:#1A3A8F"><?php echo e($article->category->name); ?></span>
        <?php endif; ?>
        <h2 class="text-base font-bold text-gray-800 leading-snug line-clamp-2 mb-2"><?php echo e($article->title); ?></h2>
        <p class="text-sm text-gray-500 line-clamp-2 mb-3"><?php echo e($article->excerpt); ?></p>
        <div class="flex items-center gap-2">
          <div class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold text-white" style="background:#1A3A8F"><?php echo e(strtoupper(substr($article->user->name,0,1))); ?></div>
          <span class="text-xs text-gray-400"><?php echo e($article->user->name); ?> · <?php echo e($article->published_at?->format('d M Y')); ?></span>
        </div>
      </div>
    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
  <div class="mt-6"><?php echo e($articles->links()); ?></div>
  <?php else: ?>
  <div class="text-center py-20 text-gray-400">
    <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
    <p class="text-sm">Belum ada artikel.</p>
  </div>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\dqmartmysql\resources\views/public/articles/index.blade.php ENDPATH**/ ?>
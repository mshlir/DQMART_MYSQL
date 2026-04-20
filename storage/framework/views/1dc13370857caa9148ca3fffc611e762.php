<?php $__env->startSection('title','Katalog Produk — DQMART OMI'); ?>
<?php $__env->startSection('content'); ?>
<div class="bg-white border-b border-gray-100 py-6">
  <div class="max-w-7xl mx-auto px-4">
    <h1 class="text-2xl font-bold text-gray-800">Katalog Produk</h1>
    <p class="text-sm text-gray-500 mt-1">Semua produk DQMART OMI dengan harga terkini</p>
  </div>
</div>
<div class="max-w-7xl mx-auto px-4 py-8">
  <div class="flex flex-col md:flex-row gap-6">
    <aside class="w-full md:w-56 flex-shrink-0">
      <form method="GET" action="<?php echo e(route('products.index')); ?>">
        <div class="bg-white rounded-xl border border-gray-100 p-4 space-y-4 sticky top-20">
          <h3 class="font-semibold text-gray-700 text-sm">Filter</h3>
          <div>
            <label class="text-xs text-gray-500 font-medium">Cari Produk</label>
            <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Nama produk..."
              class="mt-1 w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
          </div>
          <div>
            <label class="text-xs text-gray-500 font-medium">Kategori</label>
            <select name="category" class="mt-1 w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
              <option value="">Semua</option>
              <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($cat->slug); ?>" <?php echo e(request('category')==$cat->slug ? 'selected' : ''); ?>><?php echo e($cat->name); ?></option>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
          </div>
          <div>
            <label class="text-xs text-gray-500 font-medium">Harga Min (Rp)</label>
            <input type="number" name="min_price" value="<?php echo e(request('min_price')); ?>" placeholder="0"
              class="mt-1 w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
          </div>
          <div>
            <label class="text-xs text-gray-500 font-medium">Harga Max (Rp)</label>
            <input type="number" name="max_price" value="<?php echo e(request('max_price')); ?>" placeholder="9999999"
              class="mt-1 w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
          </div>
          <button type="submit" class="w-full py-2 rounded-lg text-sm font-semibold text-white" style="background:#1A3A8F">Terapkan</button>
          <a href="<?php echo e(route('products.index')); ?>" class="block text-center text-xs text-gray-400 hover:text-gray-600">Reset filter</a>
        </div>
      </form>
    </aside>
    <div class="flex-1">
      <p class="text-sm text-gray-500 mb-4">Menampilkan <span class="font-semibold text-gray-700"><?php echo e($products->total()); ?></span> produk</p>
      <?php if($products->count()): ?>
      <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('products.show',$product->slug)); ?>" class="product-card bg-white rounded-xl border border-gray-100 overflow-hidden group">
          <div class="aspect-square bg-gray-50 flex items-center justify-center overflow-hidden">
            <?php if($product->image): ?>
              <img src="<?php echo e(asset('storage/'.$product->image)); ?>" alt="<?php echo e($product->name); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
            <?php else: ?>
              <svg class="w-12 h-12 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
            <?php endif; ?>
          </div>
          <div class="p-3">
            <?php if($product->category): ?><span class="text-xs text-blue-600"><?php echo e($product->category->name); ?></span><?php endif; ?>
            <p class="text-sm font-semibold text-gray-800 leading-tight line-clamp-2 mt-0.5"><?php echo e($product->name); ?></p>
            <p class="text-base font-bold mt-1" style="color:#1A3A8F"><?php echo e($product->formatted_price); ?></p>
            <p class="text-xs text-gray-400">per <?php echo e($product->unit); ?></p>
            <span class="mt-1 inline-block text-xs rounded-full px-2 py-0.5 <?php echo e($product->stock>0 ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600'); ?>">
              <?php echo e($product->stock>0 ? 'Stok: '.$product->stock : 'Habis'); ?>

            </span>
          </div>
        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
      <div class="mt-6"><?php echo e($products->links()); ?></div>
      <?php else: ?>
      <div class="text-center py-20 text-gray-400">
        <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10"/></svg>
        <p class="text-sm">Produk tidak ditemukan.</p>
        <a href="<?php echo e(route('products.index')); ?>" class="text-sm mt-2 inline-block" style="color:#1A3A8F">Reset pencarian</a>
      </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\dqmartmysql\resources\views/public/products/index.blade.php ENDPATH**/ ?>
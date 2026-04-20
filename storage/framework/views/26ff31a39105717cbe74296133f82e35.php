<?php $__env->startSection('title','Kelola Pengguna'); ?>
<?php $__env->startSection('page-title','Kelola Pengguna'); ?>
<?php $__env->startSection('header-actions'); ?>
  <a href="<?php echo e(route('admin.users.create')); ?>" class="inline-flex items-center gap-2 text-sm font-semibold text-white px-4 py-2 rounded-lg" style="background:#1A3A8F">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Tambah Pengguna
  </a>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="bg-white rounded-xl border border-gray-100 p-4 mb-5">
  <form method="GET" class="flex flex-wrap gap-3">
    <input type="text" name="search" value="<?php echo e(request('search')); ?>" placeholder="Cari nama atau email..."
      class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 flex-1 min-w-40">
    <select name="role" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
      <option value="">Semua Role</option>
      <option value="admin" <?php echo e(request('role')=='admin' ? 'selected' : ''); ?>>Admin</option>
      <option value="user" <?php echo e(request('role')=='user' ? 'selected' : ''); ?>>Pelanggan</option>
    </select>
    <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white" style="background:#1A3A8F">Filter</button>
    <?php if(request()->hasAny(['search','role'])): ?>
      <a href="<?php echo e(route('admin.users.index')); ?>" class="px-4 py-2 rounded-lg text-sm text-gray-500 border border-gray-200 hover:bg-gray-50">Reset</a>
    <?php endif; ?>
  </form>
</div>
<div class="bg-white rounded-xl border border-gray-100 overflow-hidden">
  <div class="overflow-x-auto">
    <table class="w-full">
      <thead class="bg-gray-50 border-b border-gray-100">
        <tr>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">Pengguna</th>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 py-3 hidden md:table-cell">Email</th>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 py-3">Role</th>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 py-3 hidden sm:table-cell">Status</th>
          <th class="text-left text-xs font-semibold text-gray-500 uppercase tracking-wider px-4 py-3 hidden lg:table-cell">Bergabung</th>
          <th class="text-right text-xs font-semibold text-gray-500 uppercase tracking-wider px-5 py-3">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-50">
        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr class="hover:bg-gray-50 transition">
          <td class="px-5 py-3">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm text-white flex-shrink-0"
                style="background:<?php echo e($user->isAdmin() ? '#1A3A8F' : '#006B3F'); ?>">
                <?php echo e(strtoupper(substr($user->name,0,1))); ?>

              </div>
              <p class="text-sm font-medium text-gray-800"><?php echo e($user->name); ?></p>
            </div>
          </td>
          <td class="px-4 py-3 hidden md:table-cell"><span class="text-sm text-gray-500"><?php echo e($user->email); ?></span></td>
          <td class="px-4 py-3">
            <span class="text-xs rounded-full px-2.5 py-1 font-semibold <?php echo e($user->isAdmin() ? 'bg-blue-50 text-blue-800' : 'bg-green-50 text-green-800'); ?>">
              <?php echo e($user->isAdmin() ? 'Admin' : 'Pelanggan'); ?>

            </span>
          </td>
          <td class="px-4 py-3 hidden sm:table-cell">
            <span class="text-xs rounded-full px-2.5 py-1 <?php echo e($user->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600'); ?>">
              <?php echo e($user->is_active ? 'Aktif' : 'Nonaktif'); ?>

            </span>
          </td>
          <td class="px-4 py-3 hidden lg:table-cell"><span class="text-xs text-gray-400"><?php echo e($user->created_at->format('d M Y')); ?></span></td>
          <td class="px-5 py-3 text-right">
            <div class="flex items-center justify-end gap-2">
              <a href="<?php echo e(route('admin.users.edit',$user)); ?>" class="text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg">Edit</a>
              <?php if($user->id!==auth()->id()): ?>
              <form method="POST" action="<?php echo e(route('admin.users.destroy',$user)); ?>" onsubmit="return confirm('Hapus pengguna ini?')">
                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                <button type="submit" class="text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg">Hapus</button>
              </form>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="6" class="text-center text-sm text-gray-400 py-12">Belum ada pengguna.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php if($users->hasPages()): ?>
  <div class="px-5 py-4 border-t border-gray-100"><?php echo e($users->links()); ?></div>
  <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\dqmartmysql\resources\views/admin/users/index.blade.php ENDPATH**/ ?>
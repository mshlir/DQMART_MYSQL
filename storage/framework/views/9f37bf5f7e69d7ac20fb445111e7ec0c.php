<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title>Masuk — DQMART OMI</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center p-4" style="background:linear-gradient(135deg,#1A3A8F,#0f2260)">
<div class="w-full max-w-md">
  <div class="h-1.5 rounded-t-2xl" style="background:linear-gradient(90deg,#CC0000 33%,#F5C400 33% 66%,#006B3F 66%)"></div>
  <div class="bg-white rounded-b-2xl shadow-2xl p-8">
    <div class="flex justify-center mb-6">
      <img src="<?php echo e(asset('images/logo.jpeg')); ?>" alt="DQMART OMI" class="h-20 w-auto object-contain">
    </div>
    <h2 class="text-center text-xl font-bold text-gray-800 mb-1">Masuk ke Akun Anda</h2>
    <p class="text-center text-sm text-gray-500 mb-6">Website Katalog DQMART OMI</p>
    <?php if($errors->any()): ?>
    <div class="bg-red-50 border border-red-200 rounded-lg p-3 mb-4 text-sm text-red-700"><?php echo e($errors->first()); ?></div>
    <?php endif; ?>
    <form method="POST" action="<?php echo e(route('login')); ?>" class="space-y-4">
      <?php echo csrf_field(); ?>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
        <input type="email" name="email" value="<?php echo e(old('email')); ?>" required autofocus placeholder="contoh@email.com"
          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
        <input type="password" name="password" required placeholder="••••••••"
          class="w-full border border-gray-300 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      <label class="flex items-center gap-2 text-sm text-gray-600 cursor-pointer">
        <input type="checkbox" name="remember" class="rounded border-gray-300">
        Ingat saya
      </label>
      <button type="submit" class="w-full py-3 rounded-lg text-sm font-semibold text-white" style="background:#1A3A8F">Masuk</button>
    </form>
    <p class="text-center text-sm text-gray-600 mt-6">Belum punya akun? <a href="<?php echo e(route('register')); ?>" class="font-semibold" style="color:#1A3A8F">Daftar</a></p>
    <div class="text-center mt-4"><a href="<?php echo e(route('home')); ?>" class="text-xs text-gray-400 hover:text-gray-600">← Kembali ke Beranda</a></div>
  </div>
</div>
</body>
</html>
<?php /**PATH C:\laragon\www\dqmartmysql\resources\views/auth/login.blade.php ENDPATH**/ ?>
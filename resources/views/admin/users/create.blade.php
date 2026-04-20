@extends('layouts.admin')
@section('title','Tambah Pengguna')
@section('page-title','Tambah Pengguna')
@section('header-actions')
  <a href="{{ route('admin.users.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Kembali</a>
@endsection
@section('content')
<div class="max-w-lg">
  <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-5">
    @csrf
    <div class="bg-white rounded-xl border border-gray-100 p-6 space-y-4">
      <h3 class="font-semibold text-gray-700 text-sm border-b border-gray-100 pb-3">Data Pengguna</h3>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Nama <span class="text-red-500">*</span></label>
        <input type="text" name="name" value="{{ old('name') }}" required autofocus
          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
        <input type="email" name="email" value="{{ old('email') }}" required
          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
        @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
        <input type="password" name="password" required placeholder="Minimal 8 karakter"
          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
        <input type="password" name="password_confirmation" required
          class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Role <span class="text-red-500">*</span></label>
        <select name="role" required class="w-full border border-gray-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
          <option value="user" {{ old('role')=='user' ? 'selected' : '' }}>Pelanggan</option>
          <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
        </select>
      </div>
    </div>
    <div class="flex items-center gap-3">
      <button type="submit" class="px-6 py-2.5 rounded-lg text-sm font-semibold text-white" style="background:#1A3A8F">Buat Pengguna</button>
      <a href="{{ route('admin.users.index') }}" class="px-6 py-2.5 rounded-lg text-sm font-medium text-gray-600 border border-gray-200 hover:bg-gray-50">Batal</a>
    </div>
  </form>
</div>
@endsection

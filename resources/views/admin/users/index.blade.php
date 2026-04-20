@extends('layouts.admin')
@section('title','Kelola Pengguna')
@section('page-title','Kelola Pengguna')
@section('header-actions')
  <a href="{{ route('admin.users.create') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-white px-4 py-2 rounded-lg" style="background:#1A3A8F">
    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
    Tambah Pengguna
  </a>
@endsection
@section('content')
<div class="bg-white rounded-xl border border-gray-100 p-4 mb-5">
  <form method="GET" class="flex flex-wrap gap-3">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email..."
      class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 flex-1 min-w-40">
    <select name="role" class="border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
      <option value="">Semua Role</option>
      <option value="admin" {{ request('role')=='admin' ? 'selected' : '' }}>Admin</option>
      <option value="user" {{ request('role')=='user' ? 'selected' : '' }}>Pelanggan</option>
    </select>
    <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-white" style="background:#1A3A8F">Filter</button>
    @if(request()->hasAny(['search','role']))
      <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-lg text-sm text-gray-500 border border-gray-200 hover:bg-gray-50">Reset</a>
    @endif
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
        @forelse($users as $user)
        <tr class="hover:bg-gray-50 transition">
          <td class="px-5 py-3">
            <div class="flex items-center gap-3">
              <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-sm text-white flex-shrink-0"
                style="background:{{ $user->isAdmin() ? '#1A3A8F' : '#006B3F' }}">
                {{ strtoupper(substr($user->name,0,1)) }}
              </div>
              <p class="text-sm font-medium text-gray-800">{{ $user->name }}</p>
            </div>
          </td>
          <td class="px-4 py-3 hidden md:table-cell"><span class="text-sm text-gray-500">{{ $user->email }}</span></td>
          <td class="px-4 py-3">
            <span class="text-xs rounded-full px-2.5 py-1 font-semibold {{ $user->isAdmin() ? 'bg-blue-50 text-blue-800' : 'bg-green-50 text-green-800' }}">
              {{ $user->isAdmin() ? 'Admin' : 'Pelanggan' }}
            </span>
          </td>
          <td class="px-4 py-3 hidden sm:table-cell">
            <span class="text-xs rounded-full px-2.5 py-1 {{ $user->is_active ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-600' }}">
              {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
          </td>
          <td class="px-4 py-3 hidden lg:table-cell"><span class="text-xs text-gray-400">{{ $user->created_at->format('d M Y') }}</span></td>
          <td class="px-5 py-3 text-right">
            <div class="flex items-center justify-end gap-2">
              <a href="{{ route('admin.users.edit',$user) }}" class="text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg">Edit</a>
              @if($user->id!==auth()->id())
              <form method="POST" action="{{ route('admin.users.destroy',$user) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                @csrf @method('DELETE')
                <button type="submit" class="text-xs font-medium text-red-600 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg">Hapus</button>
              </form>
              @endif
            </div>
          </td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center text-sm text-gray-400 py-12">Belum ada pengguna.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($users->hasPages())
  <div class="px-5 py-4 border-t border-gray-100">{{ $users->links() }}</div>
  @endif
</div>
@endsection

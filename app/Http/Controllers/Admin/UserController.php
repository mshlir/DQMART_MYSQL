<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller {
    public function index() {
        $users = User::when(request('search'),fn($q)=>$q->where('name','like','%'.request('search').'%')->orWhere('email','like','%'.request('search').'%'))
            ->when(request('role'),fn($q)=>$q->where('role',request('role')))
            ->latest()->paginate(15)->withQueryString();
        return view('admin.users.index', compact('users'));
    }
    public function create() { return view('admin.users.create'); }
    public function store(Request $request) {
        $request->validate([
            'name'    =>['required','string','max:100'],
            'email'   =>['required','email','unique:users,email'],
            'password'=>['required','confirmed',Password::min(8)],
            'role'    =>['required','in:admin,user'],
        ]);
        User::create(['name'=>$request->name,'email'=>$request->email,'password'=>$request->password,'role'=>$request->role,'is_active'=>true]);
        return redirect()->route('admin.users.index')->with('success','Pengguna berhasil ditambahkan.');
    }
    public function edit(User $user) { return view('admin.users.edit', compact('user')); }
    public function update(Request $request, User $user) {
        $request->validate([
            'name'     =>['required','string','max:100'],
            'email'    =>['required','email','unique:users,email,'.$user->id],
            'role'     =>['required','in:admin,user'],
            'is_active'=>['boolean'],
        ]);
        $user->update(['name'=>$request->name,'email'=>$request->email,'role'=>$request->role,'is_active'=>$request->boolean('is_active')]);
        if ($request->filled('password')) {
            $request->validate(['password'=>['confirmed',Password::min(8)]]);
            $user->update(['password'=>$request->password]);
        }
        return redirect()->route('admin.users.index')->with('success','Pengguna berhasil diperbarui.');
    }
    public function destroy(User $user) {
        if ($user->id===auth()->id()) return back()->with('error','Tidak dapat menghapus akun sendiri.');
        $user->delete();
        return redirect()->route('admin.users.index')->with('success','Pengguna berhasil dihapus.');
    }
}

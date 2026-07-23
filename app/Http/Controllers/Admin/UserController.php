<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('role')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.users.index', compact('users'));
    }
    
    public function create()
    {
        $roles = Role::all();
        return view('admin.users.create', compact('roles'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'username' => 'required|string|min:3|max:255|unique:users',
            'nickname' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'is_active' => 'boolean',
            'role_id' => 'required|exists:roles,id',
        ]);
        
        $user = User::create([
            'username' => $validated['username'],
            'nickname' => $validated['nickname'] ?? $validated['username'],
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password']),
            'is_active' => $validated['is_active'] ?? true,
            'role_id' => $validated['role_id'],
            'is_admin' => false,
        ]);
        
        return redirect()->route('admin.users.index')
            ->with('success', "کاربر {$user->username} با موفقیت ایجاد شد.");
    }
    
    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }
    
    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'username' => 'required|string|min:3|max:255|unique:users,username,' . $user->id,
            'nickname' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'is_active' => 'boolean',
            'role_id' => 'required|exists:roles,id',
        ]);
        
        $user->username = $validated['username'];
        $user->nickname = $validated['nickname'] ?? $validated['username'];
        $user->email = $validated['email'] ?? null;
        $user->is_active = $validated['is_active'] ?? true;
        $user->role_id = $validated['role_id'];
        
        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }
        
        $user->save();
        
        return redirect()->route('admin.users.index')
            ->with('success', "کاربر {$user->username} با موفقیت بروزرسانی شد.");
    }
    
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'نمی‌توانید خودتان را حذف کنید.');
        }
        
        $user->delete();
        return redirect()->route('admin.users.index')
            ->with('success', "کاربر با موفقیت حذف شد.");
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller  {
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));
    }

    public function create(){
        $title = '';
        return view('user.create', compact('title'));
    }
    public function store(Request $request) {
        $request->validate([
            'username' => 'required|max:255',
            'name' => 'required|max:255',
            'nis' => 'nullable|max:5',
            'kelas' => 'nullable|max:10',
            'password' => 'required|min:4|confirmed',
        ]);

         User::create([
            'username' => $request->username,
            'name' => $request->name,
            'nis' => $request->nis,
            'kelas' => $request->kelas,
            'password' => bcrypt($request->password),
        ]);

        return redirect()->route('index')->with('success', 'Akun berhasil dibuat!.');
    }

    public function indexUser(){
        $title = 'Management User';
        $users = User::all();
        return view('user.index', compact('title', 'users'));
    }

    public function editUser(User $user){
        $title = 'Edit Akun';
        return view('user.edit', compact('title', 'user'));
    }

    public function update(Request $request, $id) {
        $request->validate([
            'username' => 'required|max:255',
            'name' => 'required|max:255',
            'nis' => 'nullable|max:5',
            'kelas' => 'nullable|max:10',
            'password' => 'nullable|min:4|confirmed'
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->username = $request->username;
        $user->nis = $request->nis;
        $user->kelas = $request->kelas;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }
        $user->save();

        return redirect()->route('index')->with('success', 'Akun user berhasil di perbarui!.');
    }

    public function destroy(User $users){
        $users->delete();
        return redirect()->route('index')->with('success', 'Menghapus Akun User');
    }
}

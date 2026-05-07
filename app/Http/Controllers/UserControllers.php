<?php

namespace App\Http\Controllers;

use App\Models\NamePT;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserControllers extends Controller
{
     /**
     * Menampilkan semua role
     */
    public function index()
    {
        $users = User::all();

        return view('User.index', compact('users'));
    }


    /**
     * Form tambah role
     */
   public function create()
{
    $roles = Role::all();
    $pts = NamePT::all();

    return view('user.create', compact('roles', 'pts'));
}


    /**
     * Simpan role baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'role_id' => ['required','exists:roles,id'],
            'pt_id' => ['required','exists:name_p_t_s,id']
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
            'pt_id' => $request->pt_id
        ]);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil ditambahkan');
    }


    /**
     * Form edit role
     */

public function edit($id)
{
    $user = User::findOrFail($id);
    $roles = Role::all();

    return view('user.edit', compact('user','roles'));
}


    /**
     * Update role
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Password::defaults()],
            'role_id' => ['required','exists:roles,id']
        ]);

        $role = User::findOrFail($id);

        $role->update([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id

        ]);

        return redirect()->route('user.index')
            ->with('success', 'User berhasil diupdate');
    }


    /**
     * Hapus role
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return redirect()->route('user.index')
            ->with('success', 'User berhasil dihapus');
    }
}

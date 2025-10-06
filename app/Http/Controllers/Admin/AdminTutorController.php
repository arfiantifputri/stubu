<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminTutorController extends Controller
{
    public function index()
    {
        $tutors = User::where('role', 'tutor')->get();
        return view('admin.tutors.index', compact('tutors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'tutor',
        ]);

        return back()->with('success', 'Tutor baru berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        User::where('user_id', $id)->where('role', 'tutor')->delete();
        return back()->with('success', 'Tutor berhasil dihapus!');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::whereIn('role_id', [2, 3])->get();
        return view('users.index', compact("users"));
    }


    /**
     * Show the form for creating a new user.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'nomor_telepon' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'role_id' => 'required|in:2,3',
            'file_ktp' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048', // Max 2MB
        ]);

        // Handle file upload
        $filePath = null;
        if ($request->hasFile('file_ktp')) {
            $file = $request->file('file_ktp');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs('ktp_files', $fileName, 'public');
        }

        // Create user
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'nomor_telepon' => $validated['nomor_telepon'] ?? null,
            'password' => Hash::make($validated['password']),
            'role_id' => $validated['role_id'],
            'file_ktp' => $filePath,
        ]);

        return redirect()
            ->route('dashboard.manajemen.user')
            ->with('success', 'User berhasil ditambahkan.');
    }



    public function update(Request $request, User $user)
    {
        // dd($user);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'nomor_telepon' => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        return redirect()
            ->route('dashboard.manajemen.user')
            ->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();

        return redirect()
            ->route('dashboard.manajemen.user')
            ->with('success', 'User berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'guru');

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $guru = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('panel.guru.index', compact('guru'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:30', 'unique:users,username'],
            'email' => ['nullable', 'email', 'max:100', 'unique:users,email'],
            'password' => ['nullable', 'string', 'min:4'],
        ]);

        User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?: $validated['username'] . '@guru.mi.sch.id',
            'password' => Hash::make($validated['password'] ?: '123456'),
            'role' => 'guru',
            'kelas_id' => null,
        ]);

        return back()->with('success', 'Akun guru berhasil ditambahkan.');
    }

    public function update(Request $request, User $guru)
    {
        abort_if($guru->role !== 'guru', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:30', 'unique:users,username,' . $guru->id],
            'email' => ['nullable', 'email', 'max:100', 'unique:users,email,' . $guru->id],
            'password' => ['nullable', 'string', 'min:4'],
        ]);

        $data = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'] ?: $validated['username'] . '@guru.mi.sch.id',
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $guru->update($data);

        return back()->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy(User $guru)
    {
        abort_if($guru->role !== 'guru', 404);
        $guru->delete();

        return back()->with('success', 'Data guru berhasil dihapus.');
    }
}
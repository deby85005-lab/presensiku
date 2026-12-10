<?php

namespace App\Http\Controllers;

use App\Models\Person;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PersonController extends Controller
{
    // Menampilkan seluruh data
    public function index()
    {
        $people = Person::latest()->get();

        return view('people.index', compact('people'));
    }

    // Halaman tambah data
    public function create()
    {
        return view('people.create');
    }

    // Menyimpan data dan membuat akun belum aktif
    public function store(Request $request)
    {
        $validated = $request->validate([
            'identity_number' => 'required|string|unique:people,identity_number',
            'name' => 'required|string|max:255',
            'category' => 'required|in:Mahasiswa,Pegawai',
            'department' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
        ]);

        DB::transaction(function () use ($validated) {

            $person = Person::create([
                'identity_number' => $validated['identity_number'],
                'name' => $validated['name'],
                'category' => $validated['category'],
                'department' => $validated['department'],
                'email' => $validated['email'],
            ]);

            // Membuat token aktivasi
            $activationToken = Str::random(64);

            // Membuat akun yang belum aktif
            User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Str::random(40),
                'role' => $validated['category'],
                'person_id' => $person->id,
                'is_active' => false,
                'activation_token' => Hash::make($activationToken),
            ]);
        });

        return redirect()->route('people.index')
            ->with('success', 'Data berhasil ditambahkan. Akun menunggu aktivasi email.');
    }

    // Detail data
    public function show(string $id)
    {
        $person = Person::findOrFail($id);

        return view('people.show', compact('person'));
    }

    // Halaman edit
    public function edit(string $id)
    {
        $person = Person::findOrFail($id);

        return view('people.edit', compact('person'));
    }

    // Memperbarui data
    public function update(Request $request, string $id)
    {
        $person = Person::findOrFail($id);

        $validated = $request->validate([
            'identity_number' => 'required|string|unique:people,identity_number,' . $person->id,
            'name' => 'required|string|max:255',
            'category' => 'required|in:Mahasiswa,Pegawai',
            'department' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
        ]);

        $person->update($validated);

        return redirect()->route('people.index')
            ->with('success', 'Data berhasil diperbarui.');
    }

    // Menghapus data
    public function destroy(string $id)
    {
        Person::findOrFail($id)->delete();

        return redirect()->route('people.index')
            ->with('success', 'Data berhasil dihapus.');
    }
}
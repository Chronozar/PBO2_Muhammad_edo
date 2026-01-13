<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\Owner;
use App\Models\Doctor;
use Illuminate\Http\Request;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::with(['owner', 'doctor'])->get();
        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        $owners = Owner::all();
        $doctors = Doctor::all();
        return view('pets.create', compact('owners', 'doctors'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'owner_id' => 'required',
            'doctor_id' => 'nullable',
            'name' => 'required',
            'type' => 'nullable',
            'breed' => 'nullable',
            'photo' => 'nullable|image'
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('pets', 'public');
        }

        Pet::create($data);

        return redirect()->route('pets.index')->with('success', 'Pet berhasil ditambahkan');
    }

    public function edit(Pet $pet)
    {
        $owners = Owner::all();
        $doctors = Doctor::all();
        return view('pets.edit', compact('pet', 'owners', 'doctors'));
    }

    public function update(Request $request, Pet $pet)
    {
        $data = $request->validate([
            'owner_id' => 'required',
            'doctor_id' => 'nullable',
            'name' => 'required',
            'type' => 'nullable',
            'breed' => 'nullable',
            'photo' => 'nullable|image'
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('pets', 'public');
        }

        $pet->update($data);

        return redirect()->route('pets.index')->with('success', 'Pet berhasil diupdate');
    }

    public function destroy(Pet $pet)
    {
        $pet->delete();
        return redirect()->route('pets.index')->with('success', 'Pet berhasil dihapus');
    }
}

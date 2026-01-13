<?php

namespace App\Http\Controllers;

use App\Models\Owner;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function index() {
        $owners = Owner::all();
        return view('owners.index', compact('owners'));
    }

    public function create() {
        return view('owners.create');
    }

    public function store(Request $r) {
        $data = $r->validate([
            'name' => 'required',
            'phone' => 'nullable',
            'address' => 'nullable',
        ]);

        Owner::create($data);
        return redirect()->route('owners.index');
    }

    public function edit(Owner $owner) {
        return view('owners.edit', compact('owner'));
    }

    public function update(Request $r, Owner $owner) {
        $data = $r->validate([
            'name' => 'required',
            'phone' => 'nullable',
            'address' => 'nullable',
        ]);

        $owner->update($data);
        return redirect()->route('owners.index');
    }

    public function destroy(Owner $owner) {
        $owner->delete();
        return redirect()->route('owners.index');
    }
}

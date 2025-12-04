<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tribe;

class TribeController extends Controller
{
     // Display all tribes
    public function index()
    {
        $tribes = Tribe::all(); // fetch all records
        return view('admin.tribe.table', compact('tribes'));
    }

    // Store tribe
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'language' => 'required|string|max:255',
        ]);

        Tribe::create([
            'name' => $request->name,
            'language' => $request->language,
        ]);

        return redirect()->back()->with('success', 'Tribe added successfully!');
    }

    //update
    public function update(Request $request, Tribe $tribe)
        {
            $tribe->update($request->only(['name', 'language', 'status']));
            return redirect()->back()->with('success', 'Tribe updated successfully!');
        }


}

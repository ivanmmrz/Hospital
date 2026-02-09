<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class AdminDoctorController extends Controller
{
    public function index()
    {
        return view('admin.doctors.index', [
            'doctors' => Doctor::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'      => 'required|string|min:3|max:100',
            'specialty' => 'required|string|min:3|max:100',
        ]);

        Doctor::create([
            'name'      => $validated['name'],
            'specialty' => $validated['specialty'],
            'is_active' => true,
        ]);

        return redirect()
            ->back()
            ->with('success', 'Doctor creado correctamente.');
    }
}
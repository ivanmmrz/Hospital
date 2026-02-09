<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MedicalRecord;
use App\Models\Appointment;
use App\Services\TriageService;
use Illuminate\Support\Facades\Auth;

class MedicalRecordController extends Controller
{
    public function create()
    {
        return view('health.form');
    }

    public function store(Request $request)
    {
        $request->validate([
            'symptoms' => 'required|array|min:1',
            'appointment_id' => 'required|exists:appointments,id',
        ]);

        $appointment = Appointment::where('id', $request->appointment_id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($appointment->medicalRecord) {
            return back()->withErrors([
                'appointment_id' => 'Esta cita ya tiene una ficha médica asociada.',
            ]);
        }

        $result = TriageService::evaluate($request->symptoms);

        MedicalRecord::create([
            'user_id' => Auth::id(),
            'appointment_id' => $appointment->id,
            'symptoms' => $request->symptoms,
            'diagnosis' => $result['diagnosis'],
            'medications' => $result['medications'],
            'triage_level' => $result['triage_level'],
        ]);

        $appointment->update([
            'status' => 'receta_lista',
        ]);

        return redirect()
            ->route('health.history')
            ->with('success', 'Ficha médica creada correctamente.');
    }

    public function history()
    {
        $records = Auth::user()
            ->medicalRecords()
            ->with('appointment')
            ->latest()
            ->get();

        return view('health.history', compact('records'));
    }
}
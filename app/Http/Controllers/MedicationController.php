<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Medication;
use App\Models\MedicalRecord;

class MedicationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $catalogMedications = Medication::query()
            ->orderBy('category')
            ->orderBy('name')
            ->get()
            ->groupBy('category');

        $latestRecord = MedicalRecord::where('user_id', $user->id)
            ->latest()
            ->first();

        $recommended = [];

        if ($latestRecord && is_array($latestRecord->medications)) {
            if (!array_is_list($latestRecord->medications)) {
                $recommended = collect($latestRecord->medications)
                    ->flatten()
                    ->map(fn($m) => strtolower($m))
                    ->toArray();
            } else {
                $recommended = array_map(
                    fn($m) => strtolower($m),
                    $latestRecord->medications
                );
            }
        }

        return view('medications.index', [
            'catalogMedications' => $catalogMedications,
            'recommended' => $recommended,
            'latestRecord' => $latestRecord,
        ]);
    }
}
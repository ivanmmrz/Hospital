<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Barryvdh\DomPDF\Facade\Pdf;

class PdfController extends Controller
{
    public function medicalSummary(Appointment $appointment)
    {
        if ($appointment->user_id !== auth()->id()) {
            abort(403);
        }

        $record = $appointment->medicalRecord;

        if (!$record) {
            abort(404, 'La cita no tiene ficha médica registrada.');
        }

        if ($appointment->payment) {
            $appointment->payment->update([
                'status' => 'pagado',
            ]);
        }

        $appointment->update([
            'status' => 'registrado',
        ]);

        if ($appointment->status !== 'agendada') {
            return back()->withErrors(
                'Esta cita ya no puede cancelarse.'
            );
        }

        $pdf = Pdf::loadView(
            'pdf.medical_summary',
            compact('appointment', 'record')
        )->setPaper('a4', 'portrait');

        return $pdf->download(
            'ficha_medica_' . $appointment->id . '.pdf'
        );
    }
}
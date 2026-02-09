<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Room;
use App\Models\Payment;
use App\Notifications\AppointmentConfirmed;

class AppointmentController extends Controller
{
    public function create()
    {
        $specialties = Doctor::where('is_active', true)
            ->distinct()
            ->pluck('specialty');

        return view('appointments.create', compact('specialties'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'specialty' => ['required'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'hour' => ['required', 'date_format:H:i'],
        ]);

        if (!Appointment::isValidHour($request->hour)) {
            return back()->withErrors([
                'hour' => 'El horario permitido es de 06:00 a 16:00',
            ]);
        }

        DB::beginTransaction();

        try {
            $doctor = Doctor::where('is_active', true)
                ->where('specialty', $request->specialty)
                ->whereDoesntHave('appointments', function ($q) use ($request) {
                    $q->where('date', $request->date)
                        ->where('hour', $request->hour);
                })
                ->inRandomOrder()
                ->lockForUpdate()
                ->first();

            $room = Room::where('is_active', true)
                ->whereDoesntHave('appointments', function ($q) use ($request) {
                    $q->where('date', $request->date)
                        ->where('hour', $request->hour);
                })
                ->inRandomOrder()
                ->lockForUpdate()
                ->first();

            if (!$doctor || !$room) {
                DB::rollBack();
                return back()->withErrors(
                    'No hay disponibilidad para ese horario.'
                );
            }

            $appointment = Appointment::create([
                'user_id' => auth()->id(),
                'doctor_id' => $doctor->id,
                'room_id' => $room->id,
                'date' => $request->date,
                'hour' => $request->hour,
                'triage_level' => null,
                'cost' => 25.00,
                'status' => 'agendada',
            ]);

            Payment::create([
                'appointment_id' => $appointment->id,
                'amount' => $appointment->cost,
                'status' => 'pendiente',
            ]);

            auth()->user()->notify(
                new AppointmentConfirmed($appointment)
            );

            DB::commit();

            return redirect()
                ->route('dashboard')
                ->with('success', 'Cita agendada correctamente.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors(
                'Ocurrió un error al agendar la cita.'
            );
        }
    }

    public function index()
    {
        $appointments = auth()->user()
            ->appointments()
            ->with(['doctor', 'room'])
            ->orderBy('date', 'desc')
            ->orderBy('hour', 'desc')
            ->get();

        return view('appointments.index', compact('appointments'));
    }

    public function cancel(Appointment $appointment)
    {
        if ($appointment->user_id !== auth()->id()) {
            abort(403);
        }

        if ($appointment->status !== 'agendada') {
            return back()->withErrors(
                'Esta cita ya no puede cancelarse.'
            );
        }

        $appointment->update([
            'status' => 'cancelada',
        ]);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Cita cancelada correctamente.');
    }

    public function json()
    {
        return Appointment::with(['doctor', 'room'])
            ->where('user_id', auth()->id())
            ->get()
            ->map(function (Appointment $a) {
                return [
                    'id' => $a->id,
                    'title' => 'Cita Médica (' . ucfirst($a->status) . ')',
                    'start' => "{$a->date}T{$a->hour}",
                    'end' => date(
                        'Y-m-d\TH:i',
                        strtotime("{$a->date} {$a->hour} +1 hour")
                    ),
                    'extendedProps' => [
                        'doctor' => $a->doctor->name . ' ' . $a->doctor->apellido,
                        'room' => $a->room->room_number,
                        'status' => $a->status,
                    ],
                ];
            });
    }
}
<!DOCTYPE html>

<link rel="stylesheet" href="{{ asset('css/hospital.css') }}">

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl tracking-widest">
            PANEL DEL PACIENTE
        </h2>
    </x-slot>

    <div class="py-12 space-y-6">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="card">
                <h3>Datos Personales</h3>

                <p><strong>Nombre:</strong> {{ auth()->user()->name }} {{ auth()->user()->apellido }}</p>
                <p><strong>Cédula:</strong> {{ auth()->user()->cedula ?? 'No registrada' }}</p>
                <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
            </div>
        </div>

        @php
            $now = \Carbon\Carbon::now();

            $appointment = auth()->user()
                ->appointments()
                ->with(['doctor', 'room', 'medicalRecord'])
                ->whereNotIn('status', ['cancelada'])
                ->where(function ($q) use ($now) {
                    $q->whereDate('date', '>', $now->toDateString())
                      ->orWhere(function ($q) use ($now) {
                          $q->whereDate('date', $now->toDateString())
                            ->where('hour', '>', $now->format('H:i'));
                      });
                })
                ->orderBy('date')
                ->orderBy('hour')
                ->first();

            $pdfAppointment = auth()->user()
                ->appointments()
                ->with('medicalRecord')
                ->where('status', 'receta_lista')
                ->whereHas('medicalRecord')
                ->where(function ($q) use ($now) {
                    $q->whereDate('date', '>', $now->toDateString())
                      ->orWhere(function ($q) use ($now) {
                          $q->whereDate('date', $now->toDateString())
                            ->where('hour', '>', $now->format('H:i'));
                      });
                })
                ->orderBy('date')
                ->orderBy('hour')
                ->first();
        @endphp

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="card">
                <h3>Estado de la Cita</h3>

                @if($appointment)
                    <p>
                        <strong>Fecha:</strong>
                        {{ $appointment->date->format('d/m/Y') }}
                        —
                        {{ \Carbon\Carbon::parse($appointment->hour)->format('H:i') }}
                    </p>

                    <p>
                        <strong>Doctor:</strong>
                        {{ $appointment->doctor->name }}
                        {{ $appointment->doctor->apellido }}
                        ({{ $appointment->doctor->specialty }})
                    </p>

                    <p>
                        <strong>Sala:</strong>
                        {{ $appointment->room->room_number }}
                        — {{ $appointment->room->type }}
                    </p>

                    <p>
                        <strong>Estado:</strong>
                        @switch($appointment->status)
                            @case('registrado')
                                Registrado
                                @break
                            @case('triaje')
                                En triaje
                                @break
                            @case('agendada')
                                Cita agendada
                                @break
                            @case('receta_lista')
                                Pendiente de pago
                                @break
                            @default
                                {{ ucfirst($appointment->status) }}
                        @endswitch
                    </p>

                    <p><strong>Costo:</strong> ${{ number_format($appointment->cost, 2) }}</p>

                    @if($appointment->status === 'agendada')
                        <form method="POST" action="{{ route('appointments.cancel', $appointment) }}" class="mt-4"
                              onsubmit="return confirm('¿Seguro que deseas cancelar esta cita?')">
                            @csrf
                            @method('PATCH')
                            <button class="px-4 py-2 bg-red-600">
                                Cancelar Cita
                            </button>
                        </form>
                    @endif
                @else
                    <p class="empty-state">No tienes citas agendadas.</p>
                @endif
            </div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="card">
                <h3>Progreso del Paciente</h3>

                @php
                    $steps = ['registrado', 'triaje', 'agendada', 'receta_lista', 'finalizada'];
                    $currentIndex = $appointment
                        ? array_search($appointment->status, $steps)
                        : 0;
                @endphp

                <div class="progress-container">
                    <div class="progress-bar" style="width: {{ (($currentIndex + 1) / count($steps)) * 100 }}%"></div>
                </div>

                <div class="flex justify-between text-sm mt-2 text-muted tracking-widest">
                    <span>REGISTRO</span>
                    <span>TRIAJE</span>
                    <span>CITA</span>
                    <span>RECETA</span>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="card flex flex-wrap justify-center gap-6 text-center">

                <a href="{{ route('health.create') }}" class="px-4 py-2 bg-blue-600 inline-block">
                    Registrar Síntomas
                </a>

                <a href="{{ route('health.history') }}" class="px-4 py-2 bg-gray-600 inline-block">
                    Historial Médico
                </a>

                <a href="{{ route('appointments.calendar') }}" class="px-4 py-2 bg-blue-600 inline-block">
                    Agendar Cita
                </a>

                <a href="{{ route('appointments.index') }}" class="px-4 py-2 bg-gray-600 inline-block">
    Todas Mis Citas
</a>

                @if($pdfAppointment)
                    <a href="{{ route('appointments.pdf', $pdfAppointment) }}"
                       class="px-4 py-2 bg-blue-600 text-white inline-block">
                        Pagar Cita
                    </a>
                @endif

            </div>
        </div>

    </div>
</x-app-layout>
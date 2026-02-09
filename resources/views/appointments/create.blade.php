<!DOCTYPE html>

<link rel="stylesheet" href="{{ asset('css/create.css') }}">

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl tracking-widest">
            AGENDAR CITA MÉDICA
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="card">

            <p class="text-muted text-center mb-8">
                Selecciona la especialidad, la fecha y un horario disponible para tu cita médica.
            </p>

            @if ($errors->any())
                <div class="mb-6">
                    <ul class="text-sm text-red-700 list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('appointments.store') }}">
                @csrf

                <div class="space-y-6">

                    <div>
                        <h3>Especialidad médica</h3>
                        <select name="specialty" required class="w-full">
                            <option value="">Selecciona una especialidad</option>
                            @foreach($specialties as $specialty)
                                <option value="{{ $specialty }}" {{ old('specialty') === $specialty ? 'selected' : '' }}>
                                    {{ $specialty }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <h3>Fecha de la cita</h3>
                        <input type="date" name="date" value="{{ old('date') }}" min="{{ now()->toDateString() }}"
                            required class="w-full">
                    </div>

                    <div>
                        <h3>Hora de la cita</h3>
                        <select name="hour" required class="w-full">
                            <option value="">Selecciona un horario</option>

                            @php
                                $hours = [
                                    '06:00',
                                    '06:30',
                                    '07:00',
                                    '07:30',
                                    '08:00',
                                    '08:30',
                                    '09:00',
                                    '09:30',
                                    '10:00',
                                    '10:30',
                                    '11:00',
                                    '11:30',
                                    '12:00',
                                    '12:30',
                                    '13:00',
                                    '13:30',
                                    '14:00',
                                    '14:30',
                                    '15:00',
                                    '15:30',
                                    '16:00'
                                ];
                            @endphp

                            @foreach($hours as $hour)
                                <option value="{{ $hour }}" {{ old('hour') === $hour ? 'selected' : '' }}>
                                    {{ $hour }}
                                </option>
                            @endforeach
                        </select>

                        <p class="text-xs text-muted mt-2">
                            Horarios disponibles cada 30 minutos (06:00 – 16:00)
                        </p>
                    </div>

                </div>

                <div class="mt-10 flex gap-4 justify-center">

                    <button type="submit" class="calendar-action">
                        Confirmar cita
                    </button>

                    <a href="{{ route('appointments.calendar') }}" class="calendar-action"
                        style="background-color:#e5e7eb;color:#1f1f1f;box-shadow:0 3px 0 rgba(0,0,0,0.15);">
                        Cancelar
                    </a>

                </div>
            </form>

        </div>
    </div>
</x-app-layout>
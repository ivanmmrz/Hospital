<!DOCTYPE html>

<link rel="stylesheet" href="{{ asset('css/every.css') }}">

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl tracking-widest">
            MIS CITAS MÉDICAS
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="card">

                @if($appointments->isEmpty())
                    <p class="text-center text-muted tracking-widest">
                        No tienes citas registradas.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm border-collapse">
                            <thead>
                                <tr class="text-left border-b">
                                    <th class="py-2">Fecha</th>
                                    <th class="py-2">Hora</th>
                                    <th class="py-2">Doctor</th>
                                    <th class="py-2">Especialidad</th>
                                    <th class="py-2">Estado</th>
                                    <th class="py-2 text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($appointments as $appointment)
                                    <tr class="border-b">
                                        <td class="py-2">
                                            {{ $appointment->date->format('d/m/Y') }}
                                        </td>
                                        <td class="py-2">
                                            {{ \Carbon\Carbon::parse($appointment->hour)->format('H:i') }}
                                        </td>
                                        <td class="py-2">
                                            {{ $appointment->doctor->name }}
                                            {{ $appointment->doctor->apellido }}
                                        </td>
                                        <td class="py-2">
                                            {{ $appointment->doctor->specialty }}
                                        </td>
                                        <td class="py-2">
                                            @switch($appointment->status)
                                                @case('registrado')
                                                    Registrado
                                                    @break
                                                @case('triaje')
                                                    En triaje
                                                    @break
                                                @case('agendada')
                                                    Agendada
                                                    @break
                                                @case('receta_lista')
                                                    Pendiente de pago
                                                    @break
                                                @case('finalizada')
                                                    Finalizada
                                                    @break
                                                @case('cancelada')
                                                    Cancelada
                                                    @break
                                                @default
                                                    {{ ucfirst($appointment->status) }}
                                            @endswitch
                                        </td>
                                        <td class="py-2 text-center space-x-2">

                                            @if($appointment->status === 'agendada')
                                                <form method="POST"
                                                      action="{{ route('appointments.cancel', $appointment) }}"
                                                      class="inline"
                                                      onsubmit="return confirm('¿Cancelar esta cita?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="px-3 py-1 bg-red-600 text-white text-xs">
                                                        Cancelar
                                                    </button>
                                                </form>
                                            @endif

                                            @if($appointment->status === 'receta_lista' && $appointment->medicalRecord)
                                                <a href="{{ route('appointments.pdf', $appointment) }}"
                                                   class="px-3 py-1 bg-green-600 text-white text-xs inline-block">
                                                    Pagar
                                                </a>
                                            @endif

                                            @if($appointment->status === 'finalizada' && $appointment->medicalRecord)
                                                <a href="{{ route('appointments.pdf', $appointment) }}"
                                                   class="px-3 py-1 bg-gray-600 text-white text-xs inline-block">
                                                    Ver PDF
                                                </a>
                                            @endif

                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

            </div>
        </div>

    </div>
</x-app-layout>
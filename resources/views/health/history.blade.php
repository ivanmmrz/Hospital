<!DOCTYPE html>

<link rel="stylesheet" href="{{ asset('css/history.css') }}">

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl tracking-widest">
            HISTORIAL MÉDICO
        </h2>
    </x-slot>

    <div class="py-12 space-y-6">

        @forelse($records as $record)
                <div class="card">

                    <p class="text-muted text-sm mb-4">
                        {{ $record->created_at->format('d/m/Y H:i') }}
                    </p>

                    <p class="mb-4">
                        <strong>Nivel de atención:</strong>
                        <span class="font-semibold">
                            {{ $record->triage_label ?? (
                $record->triage_level == 1 ? 'Urgente' :
                ($record->triage_level == 2 ? 'Prioritaria' :
                    ($record->triage_level == 3 ? 'Normal' : 'Indefinido'))
            ) }}
                        </span>
                    </p>

                    <h3>Posibles enfermedades</h3>
                    <ul class="list-disc list-inside mb-6">
                        @foreach($record->diagnosis ?? [] as $diagnosis)
                            <li>{{ $diagnosis }}</li>
                        @endforeach
                    </ul>

                    <h3>Medicamentos sugeridos</h3>
                    <ul class="list-disc list-inside">
                        @foreach($record->recommendedMedicationNames() as $medication)
                            <li>{{ ucfirst($medication) }}</li>
                        @endforeach
                    </ul>

                    <p class="mt-6 text-xs text-muted">
                        Este resultado es solo orientativo y no reemplaza una evaluación médica profesional.
                    </p>

                </div>
        @empty
            <div class="card text-center">
                <p class="text-muted">
                    No tienes registros médicos aún.
                </p>
            </div>
        @endforelse

    </div>
</x-app-layout>
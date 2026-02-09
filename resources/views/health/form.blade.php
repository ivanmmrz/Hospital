<!DOCTYPE html>

<link rel="stylesheet" href="{{ asset('css/form.css') }}">

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl tracking-widest">
            REGISTRO DE SÍNTOMAS · TRIAJE
        </h2>
    </x-slot>

    @php
        $now = \Carbon\Carbon::now();

        $appointment = auth()->user()
            ->appointments()
            ->where('status', 'agendada')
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

    <div class="py-12">
        <div class="card">

            @if(!$appointment)
                <p class="text-center text-muted tracking-widest">
                    No tienes una cita activa disponible para registrar síntomas.
                </p>
            @else
                <form method="POST" action="{{ route('health.store') }}">
                    @csrf

                    <input type="hidden" name="appointment_id" value="{{ $appointment->id }}">

                    <p class="text-muted text-center">
                        Selecciona todos los síntomas que presentas actualmente.
                    </p>

                    @php
                        $groups = [
                            'Generales' => [
                                'fiebre' => 'Fiebre',
                                'fatiga' => 'Fatiga',
                                'dolor_muscular' => 'Dolor muscular',
                                'dolor_oido' => 'Dolor de oído',
                                'dolor_cabeza' => 'Dolor de cabeza',
                                'escalofrios' => 'Escalofríos',
                                'sudoracion' => 'Sudoración excesiva',
                                'perdida_apetito' => 'Pérdida de apetito',
                            ],
                            'Respiratorios' => [
                                'tos' => 'Tos',
                                'tos_con_flema' => 'Tos con flema',
                                'dificultad_respirar' => 'Dificultad para respirar',
                                'dolor_pecho' => 'Dolor en el pecho',
                                'congestion_nasal' => 'Congestión nasal',
                                'dolor_garganta' => 'Dolor de garganta',
                                'perdida_olfato' => 'Pérdida del olfato',
                            ],
                            'Digestivos' => [
                                'dolor_abdominal' => 'Dolor abdominal',
                                'nauseas' => 'Náuseas',
                                'vomitos' => 'Vómitos',
                                'diarrea' => 'Diarrea',
                                'ardor_estomacal' => 'Ardor estomacal',
                                'estreñimiento' => 'Estreñimiento',
                            ],
                            'Neurológicos' => [
                                'mareos' => 'Mareos',
                                'vision_borrosa' => 'Visión borrosa',
                                'confusion' => 'Confusión',
                                'desmayo' => 'Desmayo',
                                'convulsiones' => 'Convulsiones',
                            ],
                            'Cardiovasculares / Otros' => [
                                'palpitaciones' => 'Palpitaciones',
                                'ansiedad' => 'Ansiedad',
                                'dolor_articular' => 'Dolor articular',
                                'hinchazon' => 'Hinchazón',
                                'erupcion_piel' => 'Erupción en la piel',
                                'rigidez' => 'Rigidez',
                                'sed_excesiva' => 'Sed excesiva',
                                'ardor_orinar' => 'Ardor al orinar',
                                'dolor_espalda' => 'Dolor de espalda',
                            ],
                        ];
                    @endphp

                    <div class="space-y-6">
                        @foreach($groups as $group => $symptoms)
                            <div>
                                <h3>{{ $group }}</h3>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                                    @foreach($symptoms as $value => $label)
                                        <label>
                                            <input type="checkbox" name="symptoms[]" value="{{ $value }}">
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-10 flex justify-center">
                        <button type="submit"
                            class="px-8 py-3 bg-red-600 text-white font-semibold uppercase tracking-widest">
                            Evaluar Síntomas
                        </button>
                    </div>
                </form>
            @endif

        </div>
    </div>
</x-app-layout>
@php
  $steps = [
    'registrado' => 20,
    'triaje' => 40,
    'agendada' => 60,
    'en_curso' => 80,
    'finalizada' => 90,
    'receta_lista' => 100,
  ];

  $status = $appointment->status ?? 'registrado';
  $progress = $steps[$status] ?? 20;
@endphp

<div class="w-full bg-gray-200 rounded-full h-4 mb-2">
  <div class="bg-blue-600 h-4 rounded-full transition-all duration-500" style="width: {{ $progress }}%">
  </div>
</div>

<div class="flex justify-between text-xs text-gray-600">
  <span>Registrado</span>
  <span>Triaje</span>
  <span>Agendada</span>
  <span>En curso</span>
  <span>Finalizada</span>
  <span>Receta</span>
</div>

<div class="mt-2 text-sm font-semibold text-gray-700">
  Estado actual: {{ ucfirst(str_replace('_', ' ', $status)) }}
</div>
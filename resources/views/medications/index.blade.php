<link rel="stylesheet" href="{{ asset('css/medications.css') }}">

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl tracking-widest">
            FARMACIA
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="card">

            <div class="flex justify-end mb-10">
                <a href="{{ route('cart.index') }}" class="calendar-action relative">
                    Ver carrito

                    @if(session('cart'))
                        <span
                            class="absolute -top-2 -right-2 bg-white text-red-700 text-xs font-bold px-2 py-1 rounded-full border border-red-600">
                            {{ count(session('cart')) }}
                        </span>
                    @endif
                </a>
            </div>

            @if(session('success'))
                <p class="text-muted text-center mb-8">
                    {{ session('success') }}
                </p>
            @endif

            @if(session('error'))
                <p class="text-muted text-center mb-8">
                    {{ session('error') }}
                </p>
            @endif

            @if($catalogMedications->isEmpty())
                <p class="text-muted text-center">
                    No hay medicamentos disponibles en este momento.
                </p>
            @else

                <div class="space-y-12">
                    @foreach($catalogMedications as $category => $medications)

                        <div>
                            <h3>
                                {{ is_array($category) ? implode(', ', $category) : $category }}
                            </h3>

                            <ul class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mt-6">

                                @foreach($medications as $medication)

                                    @php
                                        $recommendedList = is_array($recommended) ? $recommended : [];
                                        $isRecommended = in_array(strtolower($medication->name), $recommendedList);
                                    @endphp

                                    <li class="border border-gray-200 p-5 flex flex-col justify-between">

                                        <div class="space-y-2">
                                            <p class="font-semibold">
                                                {{ $medication->name }}
                                            </p>

                                            @if($medication->dosage)
                                                <p class="text-muted text-sm">
                                                    Dosis: {{ $medication->dosage }}
                                                </p>
                                            @endif

                                            @if($medication->description)
                                                <p class="text-sm">
                                                    {{ $medication->description }}
                                                </p>
                                            @endif
                                        </div>

                                        <div class="mt-6 space-y-3">

                                            <div class="flex justify-between items-center">
                                                <span class="text-sm font-semibold">
                                                    ${{ number_format($medication->price, 2) }}
                                                </span>

                                                @if($isRecommended)
                                                    <span class="text-xs text-red-700 font-semibold">
                                                        Recomendado
                                                    </span>
                                                @endif
                                            </div>

                                            <p class="text-xs text-muted">
                                                Stock disponible: {{ $medication->stock }}
                                            </p>

                                            <form action="{{ route('cart.add', $medication->id) }}" method="POST"
                                                class="flex gap-2">
                                                @csrf

                                                <input type="number" name="quantity" min="0" max="{{ $medication->stock }}"
                                                    value="0" oninput="this.nextElementSibling.disabled = (this.value <= 0)">

                                                <button type="submit" disabled>
                                                    Agregar
                                                </button>
                                            </form>

                                        </div>

                                    </li>

                                @endforeach
                            </ul>
                        </div>

                    @endforeach
                </div>

                <div class="mt-12 flex justify-end">
                    <a href="{{ route('cart.index') }}" class="calendar-action">
                        Ver carrito
                    </a>
                </div>

            @endif

        </div>
    </div>
</x-app-layout>
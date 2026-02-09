<!DOCTYPE html>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Gestión de Doctores
        </h2>
    </x-slot>

    <div class="py-12 max-w-5xl mx-auto space-y-6">

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-3 rounded">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="font-semibold mb-4">Agregar nuevo doctor</h3>

            <form method="POST" action="{{ route('admin.doctors.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Nombre
                    </label>
                    <input name="name" value="{{ old('name') }}" class="mt-1 w-full border rounded p-2"
                        placeholder="Nombre del doctor" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">
                        Especialidad
                    </label>
                    <input name="specialty" value="{{ old('specialty') }}" class="mt-1 w-full border rounded p-2"
                        placeholder="Especialidad médica" required>
                </div>

                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Guardar
                </button>
            </form>
        </div>

        <div class="bg-white shadow rounded-lg p-6">
            <h3 class="font-semibold mb-4">Listado de doctores</h3>

            @forelse($doctors as $doctor)
                <div class="border-b py-2 flex justify-between">
                    <span>
                        {{ $doctor->name }} — {{ $doctor->specialty }}
                    </span>

                    <span class="text-sm text-gray-500">
                        {{ $doctor->is_active ? 'Activo' : 'Inactivo' }}
                    </span>
                </div>
            @empty
                <p class="text-gray-500">No hay doctores registrados.</p>
            @endforelse
        </div>

    </div>
</x-app-layout>
<!DOCTYPE html>

<link rel="stylesheet" href="{{ asset('css/calendar.css') }}">

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl tracking-widest">
            CALENDARIO DE CITAS MÉDICAS
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="card">

            <p class="text-muted mb-6 text-center">
                Aquí puedes visualizar tus citas médicas programadas.
            </p>

            <div class="flex justify-center mb-6">
                <a href="{{ route('appointments.create') }}" class="calendar-action">
                    Agendar nueva cita
                </a>
            </div>

            <div id="calendar"></div>
        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.11/index.global.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const calendarEl = document.getElementById('calendar');

            const calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridDay',
                timeZone: 'America/Lima',
                slotMinTime: '06:00:00',
                slotMaxTime: '17:00:00',
                allDaySlot: false,
                height: 'auto',
                events: '{{ url('/appointments/json') }}',
                eventClick: function (info) {
                    alert(
                        'CITA MÉDICA\n\n' +
                        'Inicio: ' + info.event.start.toLocaleString()
                    );
                }
            });

            calendar.render();
        });
    </script>
</x-app-layout>
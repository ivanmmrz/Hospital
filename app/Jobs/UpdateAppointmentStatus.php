<?php

namespace App\Jobs;

use App\Models\Appointment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class UpdateAppointmentStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $now = Carbon::now('America/Lima');

        Appointment::where('status', 'agendada')
            ->whereDate('date', $now->toDateString())
            ->whereTime('hour', '<=', $now->format('H:i'))
            ->update(['status' => 'en_curso']);

        Appointment::where('status', 'en_curso')
            ->whereRaw(
                "ADDTIME(CONCAT(date, ' ', hour), '01:00:00') <= ?",
                [$now->toDateTimeString()]
            )
            ->update(['status' => 'finalizada']);
    }
}
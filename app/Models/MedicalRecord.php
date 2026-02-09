<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;
use App\Models\User;
use App\Models\Appointment;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'appointment_id',
        'symptoms',
        'diagnosis',
        'medications',
        'triage_level',
    ];

    protected $casts = [
        'symptoms' => 'array',
        'diagnosis' => 'array',
        'medications' => 'array',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function getTriageLabelAttribute(): string
    {
        return match ($this->triage_level) {
            1 => 'Nivel 1 – Urgencia Vital',
            2 => 'Nivel 2 – Atención Prioritaria',
            3 => 'Nivel 3 – Paciente Estable',
            default => 'No especificado',
        };
    }

    public function recommendedMedicationNames(): array
    {
        if (!is_array($this->medications)) {
            return [];
        }

        $items = Arr::isList($this->medications)
            ? $this->medications
            : collect($this->medications)->flatten()->toArray();

        return collect($items)
            ->filter()
            ->map(fn($m) => trim(mb_strtolower($m)))
            ->values()
            ->toArray();
    }
}
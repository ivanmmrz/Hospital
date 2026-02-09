<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Room;
use App\Models\Payment;
use App\Models\MedicalRecord;

class Appointment extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'doctor_id',
        'room_id',
        'date',
        'hour',
        'triage_level',
        'cost',
        'status',
    ];

    protected $casts = [
        'date' => 'date',
        'cost' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class);
    }

    public static function isValidHour(string $hour): bool
    {
        return $hour >= '06:00' && $hour <= '17:00';
    }

    public static function allowedStatuses(): array
    {
        return [
            'registrado',
            'triaje',
            'agendada',
            'en_curso',
            'receta_lista',
            'finalizada',
        ];
    }
}
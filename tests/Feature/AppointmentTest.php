<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

use App\Models\User;
use App\Models\Doctor;
use App\Models\Room;
use App\Models\Appointment;
use App\Models\Payment;
use App\Notifications\AppointmentConfirmed;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_create_appointment()
    {
        Notification::fake();

        $user = User::factory()->paciente()->create();
        $this->actingAs($user);

        $doctor = Doctor::factory()->create([
            'is_active' => true,
        ]);

        $room = Room::factory()->create([
            'is_active' => true,
        ]);

        $response = $this->post('/appointments', [
            'date' => now()->addDay()->toDateString(),
            'hour' => '08:00',
            'triage_level' => 3,
        ]);

        $response->assertRedirect('/dashboard');

        $this->assertDatabaseHas('appointments', [
            'user_id' => $user->id,
            'doctor_id' => $doctor->id,
            'room_id' => $room->id,
            'status' => 'agendada',
        ]);

        $this->assertDatabaseHas('payments', [
            'status' => 'pendiente',
        ]);

        Notification::assertSentTo(
            $user,
            AppointmentConfirmed::class
        );
    }
}
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('doctor_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('room_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->date('date');
            $table->time('hour');

            $table->integer('triage_level')->nullable();
            $table->decimal('cost', 8, 2);

            $table->string('status')->default('registrado');

            $table->timestamps();

            $table->unique(['doctor_id', 'date', 'hour'], 'doctor_schedule_unique');

            $table->unique(['room_id', 'date', 'hour'], 'room_schedule_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
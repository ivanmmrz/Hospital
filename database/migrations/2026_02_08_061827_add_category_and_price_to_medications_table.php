<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::table('medications', function (Blueprint $table) {

            $table->text('description')->nullable();
            $table->string('category');
            $table->string('presentation')->nullable();
            $table->string('dosage')->nullable();

            $table->decimal('price', 8, 2)->default(0);

        });
    }

    public function down(): void
    {
        Schema::table('medications', function (Blueprint $table) {
            $table->dropColumn([
                'description',
                'category',
                'presentation',
                'dosage',
                'price',
            ]);
        });
    }
};
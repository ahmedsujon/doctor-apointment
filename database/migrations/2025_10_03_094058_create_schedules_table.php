<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('duration')->nullable();
            $table->string('gap')->nullable();
            $table->string('year')->nullable();
            $table->string('weekdays')->nullable();
            $table->tinyInteger('in_person')->default(0);
            $table->double('in_person_charge', 20.2)->default(0);
            $table->text('in_person_address')->nullable();
            $table->tinyInteger('virtual')->default(0);
            $table->double('virtual_charge', 20.2)->default(0);
            $table->text('virtual_address')->nullable();
            $table->tinyInteger('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};

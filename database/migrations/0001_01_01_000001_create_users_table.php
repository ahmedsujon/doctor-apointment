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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('clinic_id')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('designation_id')->nullable();

            // general info
            $table->string('full_name')->nullable();
            $table->string('email')->nullable();
            $table->string('avatar', 2048)->nullable();
            $table->string('cover', 2048)->nullable();
            $table->enum('role', ['patient', 'doctor'])->default('patient');
            $table->string('specialization')->nullable();
            $table->string('password');

            // general info
            $table->string('blood_group')->nullable();
            $table->string('date_of_birth')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('gender')->nullable();

            // medical records for patient
            $table->string('blood_pressure')->nullable();
            $table->string('height')->nullable();
            $table->string('weight')->nullable();
            $table->string('spo2')->nullable();
            $table->string('heart_rate')->nullable();
            $table->string('blood_glucose')->nullable();
            $table->string('bmi')->nullable();
            $table->string('bmp')->nullable();
            $table->string('temperature')->nullable();

            $table->text('bio')->nullable();
            $table->text('year_of_experience')->nullable();
            $table->text('services_offered')->nullable();
            $table->text('expertise')->nullable();
            $table->text('education')->nullable();
            $table->text('insurance_accepted')->nullable();

            $table->tinyInteger('status')->default(1);
            $table->tinyInteger('availability')->default(1);
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken();

            // profile steps
            $table->tinyInteger('step_general_info')->default(0);
            $table->tinyInteger('step_personal_info')->default(0);
            $table->tinyInteger('step_professional_info')->default(0);
            $table->tinyInteger('step_medical_records')->default(0);
            $table->tinyInteger('step_appointment_details')->default(0);

            $table->unsignedBigInteger('doctor_id')->nullable();

            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};

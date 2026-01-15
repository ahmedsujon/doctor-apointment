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
        Schema::create('system_configurations', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('user_id')->unsigned()->nullable();
            $table->string('logo')->nullable();
            $table->string('clinic_name')->nullable();
            $table->longText('bio')->nullable();
            $table->text('address')->nullable();
            $table->string('time_zone')->nullable();
            // notifications
            $table->string('new_appointment_email')->nullable();
            $table->string('new_appointment_app')->nullable();
            $table->string('new_appointment_sms')->nullable();

            $table->string('appointment_reminder_email')->nullable();
            $table->string('appointment_reminder_app')->nullable();
            $table->string('appointment_reminder_sms')->nullable();

            $table->string('reschedule_email')->nullable();
            $table->string('reschedule_app')->nullable();
            $table->string('reschedule_sms')->nullable();

            $table->string('new_patient_reg_email')->nullable();
            $table->string('new_patient_reg_app')->nullable();
            $table->string('new_patient_reg_sms')->nullable();

            $table->string('payments_email')->nullable();
            $table->string('payments_app')->nullable();
            $table->string('payments_sms')->nullable();

            $table->string('doctor_availability_email')->nullable();
            $table->string('doctor_availability_app')->nullable();
            $table->string('doctor_availability_sms')->nullable();

            $table->string('role_permission_update_email')->nullable();
            $table->string('role_permission_update_app')->nullable();
            $table->string('role_permission_update_sms')->nullable();

            $table->string('system_error_email')->nullable();
            $table->string('system_error_app')->nullable();
            $table->string('system_error_sms')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_configarations');
    }
};

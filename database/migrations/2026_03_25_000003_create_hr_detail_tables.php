<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applicant_training_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->foreignId('requirement_id')->constrained('requirements')->cascadeOnDelete();
            $table->boolean('is_submitted')->default(false);
            $table->date('date_submitted')->nullable();
            $table->string('verified_by')->nullable();
            $table->text('remarks')->nullable();
            $table->string('attachment_file_name')->nullable();
            $table->string('attachment_file_path')->nullable();
            $table->timestamps();
        });

        Schema::create('training_informations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->foreignId('training_status_id')->nullable()->constrained('statuses')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->text('evaluation_remarks')->nullable();
            $table->timestamps();
        });

        Schema::create('applicant_onboarding_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();
            $table->date('start_date')->nullable();
            $table->foreignId('onboarding_task_id')->nullable()->constrained('onboarding_tasks')->nullOnDelete();
            $table->string('assigned_to')->nullable();
            $table->boolean('is_completed')->default(false);
            $table->date('completion_date')->nullable();
            $table->foreignId('onboarding_status_id')->nullable()->constrained('onboarding_statuses')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->string('attachment_file_name')->nullable();
            $table->string('attachment_file_path')->nullable();
            $table->timestamps();
        });

        Schema::create('probationary_informations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->unique()->constrained('employees')->cascadeOnDelete();
            $table->date('hired_date')->nullable();
            $table->string('immediate_supervisor')->nullable();
            $table->string('payroll_bank_no')->nullable();
            $table->string('sss_no')->nullable();
            $table->string('philhealth_no')->nullable();
            $table->string('pagibig_no')->nullable();
            $table->string('tin')->nullable();
            $table->string('third_month_evaluation')->nullable();
            $table->string('fifth_month_evaluation')->nullable();
            $table->date('regularization_date')->nullable();
            $table->string('evaluation_result')->nullable();
            $table->string('current_status')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('probationary_informations');
        Schema::dropIfExists('applicant_onboarding_requirements');
        Schema::dropIfExists('training_informations');
        Schema::dropIfExists('applicant_training_requirements');
    }
};

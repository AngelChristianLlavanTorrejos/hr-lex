<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_id')->unique()->nullable();
            $table->date('application_date');
            $table->foreignId('position_id')->nullable()->constrained('positions')->nullOnDelete();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->string('source')->nullable();
            $table->string('contact_no')->nullable();
            $table->string('email')->nullable();
            $table->foreignId('initial_screening_status_id')->nullable()->constrained('statuses')->nullOnDelete();
            $table->foreignId('initial_exam_status_id')->nullable()->constrained('statuses')->nullOnDelete();
            $table->decimal('initial_exam_score', 5, 2)->nullable();
            $table->foreignId('technical_assessment_status_id')->nullable()->constrained('statuses')->nullOnDelete();
            $table->foreignId('final_interview_status_id')->nullable()->constrained('statuses')->nullOnDelete();
            $table->foreignId('application_status_id')->nullable()->constrained('application_statuses')->nullOnDelete();
            $table->string('viber_account')->nullable();
            $table->string('ms_teams_account')->nullable();
            $table->foreignId('employment_status_id')->nullable()->constrained('employment_statuses')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->string('resume_file_name')->nullable();
            $table->string('resume_file_path')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};

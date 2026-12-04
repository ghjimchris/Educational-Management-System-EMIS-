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
        Schema::create('students', function (Blueprint $table) {
            $table->id('student_id');
            $table->string('index_number')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('other_names')->nullable();
            $table->enum('sex', ['Male', 'Female']);
            $table->date('date_of_birth');
            $table->foreignId('programme_id')->constrained('programmes', 'programme_id');
            $table->foreignId('class_id')->constrained('classes', 'class_id');
            $table->string('house')->nullable();
            $table->string('residential_status')->default('Day');
            $table->string('guardian_name');
            $table->string('guardian_phone');
            $table->string('guardian_relation');
            $table->date('enrolment_date');
            $table->enum('status', ['Active', 'Inactive', 'Graduated', 'Withdrawn', 'Suspended'])->default('Active');
            $table->enum('admission_status', ['Pending', 'Approved', 'Rejected'])->default('Approved');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->string('photo')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};

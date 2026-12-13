<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('education_groups', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('level_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('group_instructors', function (Blueprint $table): void {
            $table->foreignUuid('group_id')->constrained('education_groups')->cascadeOnDelete();
            $table->foreignUuid('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->primary(['group_id', 'instructor_id']);
        });

        Schema::create('group_memberships', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('student_profile_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('group_id')->constrained('education_groups')->cascadeOnDelete();
            $table->string('status', 20)->default('active');
            $table->timestamp('joined_at')->useCurrent();
            $table->timestamps();
            $table->unique(['student_profile_id', 'group_id']);
        });

        Schema::create('class_sessions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('group_id')->constrained('education_groups')->cascadeOnDelete();
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->text('join_url')->nullable();
            $table->string('status', 20)->default('scheduled');
            $table->timestamps();
            $table->index(['group_id', 'starts_at']);
        });

        Schema::create('session_attendance', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('class_session_id')->constrained('class_sessions')->cascadeOnDelete();
            $table->foreignUuid('student_profile_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20);
            $table->foreignUuid('marked_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('recorded_at')->useCurrent();
            $table->timestamps();
            $table->unique(['class_session_id', 'student_profile_id']);
        });

        Schema::create('session_joins', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('class_session_id')->constrained('class_sessions')->cascadeOnDelete();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('student_profile_id')->constrained()->cascadeOnDelete();
            $table->string('device_fingerprint_hash', 64)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('joined_at')->useCurrent();
            $table->index(['class_session_id', 'joined_at']);
        });

        Schema::create('assignments', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('group_id')->constrained('education_groups')->cascadeOnDelete();
            $table->string('title');
            $table->text('instructions');
            $table->timestamp('due_at')->nullable();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('assignment_submissions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('assignment_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('student_profile_id')->constrained()->cascadeOnDelete();
            $table->text('submission_text')->nullable();
            $table->string('file_path')->nullable();
            $table->decimal('grade', 6, 2)->nullable();
            $table->text('feedback')->nullable();
            $table->timestamp('submitted_at')->nullable();
            $table->foreignUuid('graded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('graded_at')->nullable();
            $table->timestamps();
            $table->unique(['assignment_id', 'student_profile_id']);
        });

        Schema::create('quizzes', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('group_id')->constrained('education_groups')->cascadeOnDelete();
            $table->string('title');
            $table->timestamp('available_from')->nullable();
            $table->timestamp('available_until')->nullable();
            $table->foreignUuid('created_by')->constrained('users')->restrictOnDelete();
            $table->timestamps();
        });

        Schema::create('quiz_attempts', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('quiz_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('student_profile_id')->constrained()->cascadeOnDelete();
            $table->json('answers');
            $table->decimal('score', 6, 2)->nullable();
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
            $table->index(['quiz_id', 'student_profile_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quiz_attempts');
        Schema::dropIfExists('quizzes');
        Schema::dropIfExists('assignment_submissions');
        Schema::dropIfExists('assignments');
        Schema::dropIfExists('session_joins');
        Schema::dropIfExists('session_attendance');
        Schema::dropIfExists('class_sessions');
        Schema::dropIfExists('group_memberships');
        Schema::dropIfExists('group_instructors');
        Schema::dropIfExists('education_groups');
    }
};

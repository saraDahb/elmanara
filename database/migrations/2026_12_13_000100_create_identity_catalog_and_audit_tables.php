<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('name')->unique();
            $table->string('display_name');
            $table->timestamps();
        });

        Schema::create('user_roles', function (Blueprint $table): void {
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('role_id')->constrained()->cascadeOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->primary(['user_id', 'role_id']);
        });

        Schema::create('user_permission_grants', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('permission', 80);
            $table->foreignUuid('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['user_id', 'permission']);
        });

        Schema::create('student_profiles', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('owner_user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignUuid('guardian_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('first_name', 100);
            $table->string('alias', 100)->nullable();
            $table->unsignedSmallInteger('birth_year')->nullable();
            $table->timestamp('guardian_consent_at')->nullable();
            $table->timestamps();
        });

        Schema::create('registration_requests', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('flow', 20);
            $table->string('status', 20)->default('pending');
            $table->text('submission_data');
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('decision_reason')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'status']);
        });

        Schema::create('student_codes', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->char('code_hmac', 64)->unique();
            $table->string('pin_hash');
            $table->char('last_three', 3);
            $table->foreignUuid('issued_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'revoked_at']);
        });

        Schema::create('temporary_codes', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->char('code_hmac', 64)->unique();
            $table->string('status_scope', 40)->default('registration_payment');
            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['user_id', 'expires_at']);
        });

        Schema::create('programs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('availability', 20)->default('active');
            $table->string('feature_flag')->nullable();
            $table->unsignedTinyInteger('age_min')->nullable();
            $table->unsignedTinyInteger('age_max')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('tracks', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('program_id')->constrained()->cascadeOnDelete();
            $table->string('slug');
            $table->string('name');
            $table->string('availability', 20)->default('active');
            $table->unsignedTinyInteger('age_min')->nullable();
            $table->unsignedTinyInteger('age_max')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['program_id', 'slug']);
        });

        Schema::create('levels', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('track_id')->constrained()->cascadeOnDelete();
            $table->string('slug');
            $table->string('name');
            $table->string('availability', 20)->default('active');
            $table->unsignedTinyInteger('age_min')->nullable();
            $table->unsignedTinyInteger('age_max')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->unique(['track_id', 'slug']);
        });

        Schema::create('curriculum_items', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('level_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('term')->nullable();
            $table->string('subject', 100);
            $table->text('content');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['level_id', 'term']);
        });

        Schema::create('plans', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('program_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('billing_period', 30)->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->unsignedTinyInteger('renewal_day')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        Schema::create('feature_flags', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->string('key')->unique();
            $table->boolean('enabled')->default(false);
            $table->timestamps();
        });

        Schema::create('audit_events', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('actor_type', 30);
            $table->string('action', 120);
            $table->string('subject_type', 80)->nullable();
            $table->string('subject_id', 80)->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('occurred_at')->useCurrent();
            $table->index(['subject_type', 'subject_id']);
            $table->index(['actor_id', 'occurred_at']);
        });

        if (DB::getDriverName() === 'sqlite') {
            DB::unprepared("CREATE TRIGGER audit_events_block_update BEFORE UPDATE ON audit_events BEGIN SELECT RAISE(ABORT, 'audit_events is append-only'); END");
            DB::unprepared("CREATE TRIGGER audit_events_block_delete BEFORE DELETE ON audit_events BEGIN SELECT RAISE(ABORT, 'audit_events is append-only'); END");
        } elseif (DB::getDriverName() === 'mysql') {
            DB::unprepared("CREATE TRIGGER audit_events_block_update BEFORE UPDATE ON audit_events FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'audit_events is append-only'");
            DB::unprepared("CREATE TRIGGER audit_events_block_delete BEFORE DELETE ON audit_events FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'audit_events is append-only'");
        } else {
            throw new RuntimeException('Append-only audit triggers are implemented for SQLite and MySQL only.');
        }

    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['sqlite', 'mysql'], true)) {
            DB::unprepared('DROP TRIGGER IF EXISTS audit_events_block_update');
            DB::unprepared('DROP TRIGGER IF EXISTS audit_events_block_delete');
        }

        Schema::dropIfExists('audit_events');
        Schema::dropIfExists('feature_flags');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('curriculum_items');
        Schema::dropIfExists('levels');
        Schema::dropIfExists('tracks');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('temporary_codes');
        Schema::dropIfExists('student_codes');
        Schema::dropIfExists('registration_requests');
        Schema::dropIfExists('student_profiles');
        Schema::dropIfExists('user_permission_grants');
        Schema::dropIfExists('user_roles');
        Schema::dropIfExists('roles');
    }
};

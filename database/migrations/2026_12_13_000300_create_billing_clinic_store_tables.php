<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_submissions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('plan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('purpose', 20);
            $table->uuid('payable_id')->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('sender_name', 150);
            $table->string('sender_phone', 40);
            $table->string('transaction_reference', 120)->unique();
            $table->date('transaction_date');
            $table->string('status', 30)->default('pending_review');
            $table->foreignUuid('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('review_reason')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('submitted_at')->useCurrent();
            $table->timestamps();
            $table->index(['user_id', 'status']);
        });

        Schema::create('payment_proof_files', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('payment_submission_id')->constrained()->cascadeOnDelete();
            $table->string('private_path');
            $table->string('mime_type', 100);
            $table->unsignedInteger('size_bytes');
            $table->char('sha256', 64)->index();
            $table->string('perceptual_hash', 128)->nullable()->index();
            $table->timestamp('retained_until')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('subscriptions', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('plan_id')->constrained()->restrictOnDelete();
            $table->foreignUuid('payment_submission_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->default('active');
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->text('override_reason')->nullable();
            $table->foreignUuid('overridden_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['user_id', 'status', 'ends_at']);
        });

        Schema::create('consultation_requests', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('student_profile_id')->nullable()->constrained()->nullOnDelete();
            $table->string('service', 100);
            $table->text('sensitive_payload');
            $table->string('status', 20)->default('pending');
            $table->timestamp('requested_at')->useCurrent();
            $table->timestamps();
        });

        Schema::create('consultation_access_logs', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('consultation_request_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('staff_user_id')->constrained('users')->restrictOnDelete();
            $table->string('action', 30)->default('read');
            $table->string('ip_address', 45)->nullable();
            $table->timestamp('accessed_at')->useCurrent();
        });

        Schema::create('products', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2)->nullable();
            $table->unsignedInteger('stock')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
        });

        Schema::create('orders', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->char('public_id', 26)->unique();
            $table->foreignUuid('user_id')->constrained()->cascadeOnDelete();
            $table->string('status', 20)->default('pending_payment');
            $table->decimal('total_amount', 10, 2);
            $table->timestamps();
        });

        Schema::create('order_items', function (Blueprint $table): void {
            $table->uuid('id')->primary();
            $table->foreignUuid('order_id')->constrained()->cascadeOnDelete();
            $table->foreignUuid('product_id')->constrained()->restrictOnDelete();
            $table->string('product_name');
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 10, 2);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'sqlite') {
            DB::unprepared("CREATE TRIGGER consultation_access_logs_block_update BEFORE UPDATE ON consultation_access_logs BEGIN SELECT RAISE(ABORT, 'consultation_access_logs is append-only'); END");
            DB::unprepared("CREATE TRIGGER consultation_access_logs_block_delete BEFORE DELETE ON consultation_access_logs BEGIN SELECT RAISE(ABORT, 'consultation_access_logs is append-only'); END");
        } elseif (DB::getDriverName() === 'mysql') {
            DB::unprepared("CREATE TRIGGER consultation_access_logs_block_update BEFORE UPDATE ON consultation_access_logs FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'consultation_access_logs is append-only'");
            DB::unprepared("CREATE TRIGGER consultation_access_logs_block_delete BEFORE DELETE ON consultation_access_logs FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'consultation_access_logs is append-only'");
        } else {
            throw new RuntimeException('Consultation access-log triggers are implemented for SQLite and MySQL only.');
        }

    }

    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['sqlite', 'mysql'], true)) {
            DB::unprepared('DROP TRIGGER IF EXISTS consultation_access_logs_block_update');
            DB::unprepared('DROP TRIGGER IF EXISTS consultation_access_logs_block_delete');
        }

        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('products');
        Schema::dropIfExists('consultation_access_logs');
        Schema::dropIfExists('consultation_requests');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('payment_proof_files');
        Schema::dropIfExists('payment_submissions');
    }
};

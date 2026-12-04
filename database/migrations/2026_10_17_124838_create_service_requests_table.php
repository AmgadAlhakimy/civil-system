<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_requests', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('user_id');
            $table->uuid('citizen_id')->nullable();
            $table->uuid('branch_id')->nullable();
            $table->uuid('reviewed_by')->nullable();

            $table->string('request_number', 50)->unique();
            $table->string('service_key', 100);
            $table->string('service_name', 255);
            $table->string('category', 50);
            $table->string('title', 255);

            $table->decimal('amount', 10, 2)->default(0);
            $table->string('currency', 3)->default('YER');
            $table->string('payment_method', 50)->nullable();
            $table->string('payment_status', 20)->default('pending');

            $table->string('status', 30)->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->timestamp('reviewed_at')->nullable();

            $table->json('data')->nullable();
            $table->json('documents')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->foreign('citizen_id')
                ->references('id')
                ->on('citizens')
                ->nullOnDelete();

            $table->foreign('branch_id')
                ->references('id')
                ->on('branches')
                ->nullOnDelete();

            $table->foreign('reviewed_by')
                ->references('id')
                ->on('users')
                ->nullOnDelete();

            $table->index('user_id');
            $table->index('service_key');
            $table->index('category');
            $table->index('status');
            $table->index('payment_status');
            $table->index(['user_id', 'status']);
            $table->index(['service_key', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_requests');
    }
};

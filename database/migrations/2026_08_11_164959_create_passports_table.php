<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passports', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->uuid('citizen_id');
            $table->uuid('previous_passport_id')->nullable();

            $table->string('witness_1_front')->nullable();
            $table->string('witness_1_back')->nullable();
            $table->string('witness_2_front')->nullable();
            $table->string('witness_2_back')->nullable();

            $table->string('passport_number', 8)->unique();
            $table->uuid('governorate_id');

            $table->enum('type', [
                'ordinary',
                'diplomatic',
                'official',
            ]);

            $table->enum('status', [
                'pending',
                'rejected',
                'active',
                'expired',
                'cancelled',
                'lost',
                'damaged',
            ])->default('pending');

            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();

            $table->text('notes')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->integer('print_count')->default(0);

            $table->uuid('issued_by');
            $table->uuid('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->foreign('citizen_id')
                ->references('id')
                ->on('citizens')
                ->onDelete('cascade');

            $table->foreign('previous_passport_id')
                ->references('id')
                ->on('passports')
                ->nullOnDelete();

            $table->foreign('issued_by')
                ->references('id')
                ->on('users')
                ->onDelete('restrict');

            $table->foreign('approved_by')
                ->references('id')
                ->on('users')
                ->onDelete('set null');

            $table->foreign('governorate_id')
                ->references('id')
                ->on('governorates')
                ->onDelete('restrict');

            $table->index('status');
            $table->index('issue_date');
            $table->index('expiry_date');
            $table->index('citizen_id');
            $table->index('previous_passport_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passports');
    }
};

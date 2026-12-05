<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('passports', function (Blueprint $table) {
            $table->uuid('previous_passport_id')
                ->nullable()
                ->after('citizen_id');

            $table->foreign('previous_passport_id')
                ->references('id')
                ->on('passports')
                ->nullOnDelete();

            $table->index('previous_passport_id');
        });
    }

    public function down(): void
    {
        Schema::table('passports', function (Blueprint $table) {
            $table->dropForeign(['previous_passport_id']);
            $table->dropIndex(['previous_passport_id']);
            $table->dropColumn('previous_passport_id');
        });
    }
};
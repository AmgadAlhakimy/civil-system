
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('death_certificates', 'certificate_number')) {
            Schema::table('death_certificates', function (Blueprint $table) {
                $table->string('certificate_number', 30)
                    ->nullable()
                    ->unique();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('death_certificates', 'certificate_number')) {
            Schema::table('death_certificates', function (Blueprint $table) {
                $table->dropUnique(['certificate_number']);
                $table->dropColumn('certificate_number');
            });
        }
    }
};

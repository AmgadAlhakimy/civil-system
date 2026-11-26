
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('birth_certificates', function (Blueprint $table) {
            $table->string('father_full_name', 150)->nullable();
            $table->string('mother_full_name', 150)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('birth_certificates', function (Blueprint $table) {
            $table->dropColumn([
                'father_full_name',
                'mother_full_name',
            ]);
        });
    }
};

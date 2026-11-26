
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('birth_certificates', function (Blueprint $table) {
            $table->dropForeign(['father_id']);
            $table->dropForeign(['mother_id']);

            $table->uuid('father_id')->nullable()->change();
            $table->uuid('mother_id')->nullable()->change();

            $table->foreign('father_id')
                ->references('id')->on('citizens')
                ->restrictOnDelete();

            $table->foreign('mother_id')
                ->references('id')->on('citizens')
                ->restrictOnDelete();

            // الموديل والمعالج يستخدمان هذا الحقل،
            // لكنه غير موجود في Migration السابقة.
            if (!Schema::hasColumn('birth_certificates', 'certificate_number')) {
                $table->string('certificate_number')->nullable()->unique();
            }
        });
    }

    public function down(): void
    {
        Schema::table('birth_certificates', function (Blueprint $table) {
            $table->dropForeign(['father_id']);
            $table->dropForeign(['mother_id']);

            $table->uuid('father_id')->nullable(false)->change();
            $table->uuid('mother_id')->nullable(false)->change();

            $table->foreign('father_id')
                ->references('id')->on('citizens')
                ->restrictOnDelete();

            $table->foreign('mother_id')
                ->references('id')->on('citizens')
                ->restrictOnDelete();

            if (Schema::hasColumn('birth_certificates', 'certificate_number')) {
                $table->dropUnique(['certificate_number']);
                $table->dropColumn('certificate_number');
            }
        });
    }
};

<?php

declare(strict_types=1);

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
        Schema::table('users', function (Blueprint $table): void {
            $table->string('nisn', 20)->nullable()->unique()->after('email');
            $table->string('nip', 30)->nullable()->unique()->after('nisn');
            $table->string('student_status', 30)->nullable()->index()->after('nip');
            $table->string('employment_status', 30)->nullable()->index()->after('student_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique('users_nisn_unique');
            $table->dropUnique('users_nip_unique');
            $table->dropIndex('users_student_status_index');
            $table->dropIndex('users_employment_status_index');

            $table->dropColumn([
                'nisn',
                'nip',
                'student_status',
                'employment_status',
            ]);
        });
    }
};

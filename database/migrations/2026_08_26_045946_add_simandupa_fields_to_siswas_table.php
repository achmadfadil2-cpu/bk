<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            // Tambahkan kolom baru setelah 'jurusan'
            $table->string('student_id')->nullable()->after('nis');
            $table->string('nisn')->nullable()->after('nis');
            $table->enum('gender', ['L', 'P'])->nullable()->after('jurusan');
            $table->string('birth_place')->nullable()->after('gender');
            $table->date('birth_date')->nullable()->after('birth_place');
            $table->string('religion')->nullable()->after('birth_date');
            $table->year('entry_year')->nullable()->after('religion');
            $table->string('parent_name')->nullable()->after('no_hp_ortu');
            $table->string('parent_email')->nullable()->after('parent_name');
            $table->enum('parent_relation', ['ayah', 'ibu', 'wali'])->nullable()->after('parent_email');
            $table->string('class_id_simandupa')->nullable()->after('kelas');
        });
    }

    public function down(): void
    {
        Schema::table('siswas', function (Blueprint $table) {
            $table->dropColumn([
                'student_id', 'nisn', 'gender', 'birth_place', 
                'birth_date', 'religion', 'entry_year', 
                'parent_name', 'parent_email', 'parent_relation',
                'class_id_simandupa'
            ]);
        });
    }
};
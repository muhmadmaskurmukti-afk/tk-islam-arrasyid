<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profils', function (Blueprint $table) {

            $table->string('nama_kepsek')->nullable()->after('logo');

            $table->string('foto_kepsek')->nullable()->after('nama_kepsek');

            $table->longText('sambutan')->nullable()->after('foto_kepsek');

        });
    }

    public function down(): void
    {
        Schema::table('profils', function (Blueprint $table) {

            $table->dropColumn([
                'nama_kepsek',
                'foto_kepsek',
                'sambutan'
            ]);

        });
    }
};
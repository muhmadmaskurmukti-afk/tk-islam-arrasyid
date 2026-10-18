<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('profils', function (Blueprint $table) {
            $table->string('foto_sekolah')->nullable()->after('logo');
        });
    }

    public function down()
    {
        Schema::table('profils', function (Blueprint $table) {
            $table->dropColumn('foto_sekolah');
        });
    }
};
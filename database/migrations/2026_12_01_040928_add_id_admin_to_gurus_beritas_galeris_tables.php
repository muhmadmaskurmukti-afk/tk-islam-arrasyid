
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->foreignId('id_admin')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
        });

        Schema::table('beritas', function (Blueprint $table) {
            $table->foreignId('id_admin')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
        });

        Schema::table('galeris', function (Blueprint $table) {
            $table->foreignId('id_admin')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('gurus', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_admin');
        });

        Schema::table('beritas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_admin');
        });

        Schema::table('galeris', function (Blueprint $table) {
            $table->dropConstrainedForeignId('id_admin');
        });
    }
};

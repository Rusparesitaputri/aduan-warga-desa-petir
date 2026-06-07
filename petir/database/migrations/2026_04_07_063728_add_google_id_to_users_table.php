<?php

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
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan ID unik dari Google
            $table->string('google_id')->nullable()->after('id');
            
            // // Menambahkan kolom avatar untuk menyimpan URL foto profil Google
            // $table->string('avatar')->nullable()->after('email');
            
            // Opsional: Menambahkan kolom role jika kamu ingin membedakan Admin & Masyarakat
            // $table->string('role')->default('user')->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Schema::table('users', function (Blueprint $table) {
        //     // Menghapus kolom saat rollback
        //     $table->dropColumn(['google_id', 'avatar']);
        // });
    }
};
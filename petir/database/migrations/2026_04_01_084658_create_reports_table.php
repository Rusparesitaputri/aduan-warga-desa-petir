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
    Schema::create('reports', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('category_id')->constrained()->onDelete('cascade'); 
        $table->string('title');
        $table->text('description');
        
        // Cukup SATU baris ini untuk kolom image di file ini
        $table->string('image')->nullable(); 
        
        $table->string('address')->nullable(); 
        $table->decimal('latitude', 10, 8)->nullable();
        $table->decimal('longitude', 11, 8)->nullable();
        $table->string('status')->default('pending');
        $table->timestamps();
    });
} // <-- WAJIB ADA kurung kurawal penutup fungsi up()

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
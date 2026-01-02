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
        Schema::create('pendaftar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_lowongan')->constrained('lowongan')->onDelete('cascade');
            $table->string('name');
            $table->enum('gender', ['L', 'P']);
            $table->date('dob'); 
            $table->text('address');
            $table->string('no_telp');
            $table->string('university');
            $table->string('major');
            $table->float('ipk');
            $table->enum('status', ['P', 'A', 'R'])->default('P'); 
            $table->string('path_cv')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftars');
    }
};


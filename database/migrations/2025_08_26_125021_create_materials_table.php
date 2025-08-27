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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('material_code')->unique();
            $table->text('description');
            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar')->nullable();
            $table->integer('qty_fisik');
            $table->integer('qty_sap')->nullable();
            $table->string('uom'); // Unit of Measure
            $table->date('expired');
            $table->string('storage_bin');
            $table->string('user_name'); // Original field (string, not foreign key)
            $table->string('dept');
            
            // Additional fields for Laravel system
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->enum('created_by_role', ['admin', 'user']);
            $table->string('qr_code_path')->nullable();
            $table->timestamp('last_modified')->useCurrent();
            $table->timestamps();

            // Indexes for better performance
            $table->index(['expired']);
            $table->index(['dept']);
            $table->index(['created_by']);
            $table->index(['last_modified']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};

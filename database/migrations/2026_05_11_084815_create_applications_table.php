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
    Schema::create('applications', function (Blueprint $table) {
        $table->id();
        // The Job Seeker applying
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        // The Job they are applying to (notice we point it to our specific table)
        $table->foreignId('job_listing_id')->constrained('job_listings')->onDelete('cascade'); 
        // Track where they are in the hiring process
        $table->string('status')->default('Pending Review'); 
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};

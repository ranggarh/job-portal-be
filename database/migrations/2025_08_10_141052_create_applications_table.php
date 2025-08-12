<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('job_listing_id');
            $table->uuid('user_id');
            $table->text('cover_letter')->nullable();
            $table->string('cv_path')->nullable(); // file PDF
            $table->string('status', 50)->default('pending'); // pending, reviewed, accepted, rejected
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('job_listing_id')->references('id')->on('job_listings');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};

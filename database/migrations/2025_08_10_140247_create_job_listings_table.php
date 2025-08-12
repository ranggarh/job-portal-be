<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('job_listings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('title', 150);
            $table->string('company_name', 255);
            $table->text('description');
            $table->json('requirements');
            $table->string('salary_range', 50)->nullable();
            $table->string('location', 150);
            $table->boolean('is_active')->default(true);
            $table->string('image_path')->nullable(); // simpan nama file
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('job_listings');
    }
};

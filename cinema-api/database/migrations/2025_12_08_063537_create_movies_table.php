<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id(); // id (primary key)
            $table->string('title'); // Movie title
            $table->string('genre'); // Genre
            $table->text('description')->nullable(); // Brief synopsis
            $table->string('director'); // Director's name
            $table->date('release_date'); // Release date
            $table->integer('duration_minutes'); // Duration in minutes
            $table->decimal('rating', 2, 1)->default(0); // e.g. 4.5
            $table->string('showtimes')->nullable(); // "14:00, 17:00, 20:00"
            $table->softDeletes();
            $table->boolean('is_active')->default(true); // currently showing?
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};

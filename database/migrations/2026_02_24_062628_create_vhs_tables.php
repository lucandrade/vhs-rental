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
        Schema::table('users', fn (Blueprint $table) => $table->enum('role', ['staff', 'manager'])->default('staff'));
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('tmdb_id')->nullable()->unique();
            $table->string('title');
            $table->string('poster_url');
            $table->text('overview');
            $table->integer('year')->nullable();
            $table->decimal('daily_rate', 8, 2);
            $table->integer('stock');
            $table->timestamps();
        });
        Schema::create('genres', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->timestamps();
        });
        Schema::create('movie_genres', function (Blueprint $table) {
            $table->foreignId('movie_id')->constrained();
            $table->foreignId('genre_id')->constrained();
            $table->timestamps();
        });
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('phone');
            $table->timestamps();
        });
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained();
            $table->date('rented_at');
            $table->date('due_date');
            $table->date('returned_at')->nullable();
            $table->decimal('total_price', 10, 2);
            $table->timestamps();
        });
        Schema::create('rental_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->onDelete('cascade');
            $table->foreignId('movie_id')->constrained()->onDelete('cascade');
            $table->integer('quantity');
            $table->decimal('daily_rate', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('role'));
        Schema::dropIfExists('movie_genres');
        Schema::dropIfExists('genres');
        Schema::dropIfExists('rental_items');
        Schema::dropIfExists('rentals');
        Schema::dropIfExists('customers');
        Schema::dropIfExists('movies');
    }
};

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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->unsignedBigInteger('event_type_id'); // e.g. "Sports", "Cultural", "Academic"
            $table->date('event_date');
            $table->string('time_range')->nullable(); // "9:00 AM – 4:00 PM"
            $table->string('venue');
            $table->string('icon')->nullable();
            $table->text('short_description');
            $table->longText('details')->nullable();
            $table->boolean('is_featured')->default(false); // show on homepage
            $table->timestamps();
            $table->softDeletes(); // Allow soft deletion of events
            $table->index(['event_date', 'event_type_id']); // For filtering events by date and type
            $table->foreign('event_type_id')->references('id')->on('event_types')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};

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
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('photo')->nullable();
            $table->enum('type', ['academic', 'non_academic', 'committee']);
            $table->string('role');                 // Designation / Position
            $table->string('department')->nullable();    // Academic: Mathematics, Science...
            $table->string('qualification')->nullable();  // Academic: M.Ed., M.Sc. ...
            $table->string('organization')->nullable();   // Committee: "Guardian Representative"
            $table->text('bio')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes(); // Allow soft deletion of team members
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('team_members');
    }
};

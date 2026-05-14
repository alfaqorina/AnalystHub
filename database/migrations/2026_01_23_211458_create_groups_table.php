<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('group_members', function (Blueprint $table) {
        $table->id();
        // Foreign Key ke project_groups
        $table->foreignId('group_id')->constrained('project_groups')->onDelete('cascade');
        // Foreign Key ke users
        $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
        $table->string('role'); // pm, analyst, designer, dll
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('groups');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('new_habits', function (Blueprint $table) {
            $table->id();
            $table->string('habit');
            $table->string('cue');
            $table->string('tiny_action');
            $table->string('reward');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('new_habits');
    }
};

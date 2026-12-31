<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('title')->unique();
            $table->string('type');                           // anime, manga, drama, light_novel
            $table->string('genre');
            $table->unsignedInteger('total_parts')->nullable(); // jumlah episode / chapter
            $table->string('status')->default('ongoing');     // ongoing, completed, upcoming
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};

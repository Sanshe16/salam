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
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->string('_id')->nullable()->unique();
            $table->string('name')->unique();
            $table->string('friendly_name')->nullable();
            $table->text('display_picture')->nullable();
            $table->tinyInteger('type')->default(0); // 0 = individual, 1 = group
            $table->bigInteger('created_by');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};

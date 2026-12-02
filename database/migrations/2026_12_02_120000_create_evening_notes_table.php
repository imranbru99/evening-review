<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evening_notes', function (Blueprint $table) {
            $table->id();
            $table->date('for_date')->nullable();
            $table->text('finished')->nullable();
            $table->text('slipped')->nullable();
            $table->string('tomorrow');
            $table->boolean('closed')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evening_notes');
    }
};

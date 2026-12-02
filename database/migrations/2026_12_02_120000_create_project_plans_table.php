<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_plans', function (Blueprint $table) {
            $table->id();
            $table->string('project');
            $table->string('outcome');
            $table->text('first_week')->nullable();
            $table->string('risk');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_plans');
    }
};

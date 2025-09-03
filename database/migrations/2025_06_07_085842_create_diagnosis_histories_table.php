<?php
// database/migrations/xxxx_create_diagnosis_histories_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('diagnosis_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->json('selected_symptoms');
            $table->json('diagnosis_results');
            $table->text('ai_result');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('diagnosis_histories');
    }
};
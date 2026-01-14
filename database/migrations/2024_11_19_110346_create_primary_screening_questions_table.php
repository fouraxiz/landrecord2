<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('primary_screening_questions', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->enum('type', ['boolean', 'text', 'multi-select', 'conditional']);
            $table->json('options')->nullable();
            $table->json('conditional_options')->nullable();
            $table->boolean('status')->default(1);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('primary_screening_questions');
    }
};

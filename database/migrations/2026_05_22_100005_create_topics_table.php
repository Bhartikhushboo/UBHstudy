<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('topics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chapter_id')->constrained('chapters')->onDelete('cascade');
            $table->string('name', 200);
            $table->string('slug', 200);
            $table->integer('order_index');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->unique(['chapter_id', 'slug']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('topics');
    }
};

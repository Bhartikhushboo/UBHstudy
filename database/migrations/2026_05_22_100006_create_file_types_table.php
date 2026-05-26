<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('file_types', function (Blueprint $table) {
            $table->id();
            $table->string('name', 50);
            $table->string('slug', 50)->unique();
            $table->string('label', 50);
            $table->string('description', 200)->nullable();
            $table->integer('order_index');
        });
    }

    public function down()
    {
        Schema::dropIfExists('file_types');
    }
};

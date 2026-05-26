<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('study_materials', function (Blueprint $table) {
            $table->id();
            
            // Relations
            $table->foreignId('topic_id')->constrained('topics')->onDelete('cascade');
            $table->foreignId('file_type_id')->constrained('file_types')->onDelete('cascade');
            
            // URL slug (full path)
            $table->string('slug', 500)->unique();
            
            // Content
            $table->string('title', 300);
            $table->longText('content');
            
            // Metadata
            $table->integer('total_questions')->nullable();
            $table->integer('total_marks')->nullable();
            $table->integer('time_allowed')->nullable();
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('medium');
            
            // SEO
            $table->string('meta_title', 300)->nullable();
            $table->string('meta_description', 500)->nullable();
            
            // Status
            $table->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $table->timestamp('published_at')->nullable();
            
            // Stats
            $table->integer('view_count')->default(0);
            $table->integer('download_count')->default(0);
            
            // Admin
            $table->foreignId('created_by')->nullable()->constrained('admins')->onDelete('set null');
            
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['topic_id', 'file_type_id']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('study_materials');
    }
};

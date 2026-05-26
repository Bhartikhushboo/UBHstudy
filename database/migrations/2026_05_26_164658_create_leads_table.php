<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name', 115);
            $table->string('email', 225)->nullable();
            $table->string('contact', 20);
            $table->string('grade', 50);
            $table->string('subject', 115);
            $table->string('inquiryType', 114);
            $table->string('ins_name', 225);
            $table->mediumText('message');
            $table->string('formname', 20);
            $table->string('ip_address', 225);
            $table->string('form_type', 100);
            $table->string('referrer_url', 500)->nullable()->comment('URL where user came from before submitting form');
            $table->string('email_status', 20)->nullable()->default('pending');
            $table->string('email_delivery_status', 20)->nullable()->default('pending');
            $table->text('failure_reason')->nullable();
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
        Schema::dropIfExists('leads');
    }
}

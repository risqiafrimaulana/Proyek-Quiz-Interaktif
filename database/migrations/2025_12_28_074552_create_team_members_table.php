<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('team_members', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('role');
            $table->string('nim');
            $table->text('bio')->nullable();
            $table->json('skills')->nullable();
            $table->string('github')->nullable();
            $table->string('instagram')->nullable();
            $table->string('email')->nullable();
            $table->longText('photo')->nullable(); // Base64 encoded
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('team_members');
    }
};
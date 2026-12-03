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
        Schema::create('fields', function (Blueprint $table) {
            $table->id();
            $table->biginteger('user_id');
            $table->string('title');
            $table->string('description')->nullable();
            $table->float('width')->nullable();
            $table->float('length')->nullable();
            $table->float('value')->nullable();
            $table->integer('type');
            $table->string('struct')->nullable();
            $table->date('date_started');
            $table->float('air_capacity')->nullable();
            $table->float('density')->nullable();
            $table->float('water_yield')->nullable();
            $table->float('heat_capacity')->nullable();
            $table->integer('cation_exchange_capacity')->nullable();
            $table->float('osmolality')->nullable();
            $table->float('ph_buffering_capacity')->nullable();
            $table->float('respiration')->nullable();
            $table->string('carbon_to_nitrogen_ratio')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fields');
    }
};

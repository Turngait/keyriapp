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
        Schema::create('plants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('field_id')->constrained('fields')->onDelete('cascade');
            $table->biginteger('user_id');
            $table->string('title');
            $table->string('description')->nullable();
            $table->string('species')->nullable();
            $table->string('genus')->nullable();  
            $table->string('family')->nullable();  
            $table->string('order')->nullable();  
            $table->string('class')->nullable();  
            $table->string('division')->nullable();  
            $table->string('kingdom')->nullable();  
            $table->string('state');  
            $table->date('gone_date')->nullable();
            $table->date('start_date')->nullable();
            $table->string('watering_info')->nullable();
            $table->string('soil_info')->nullable();
            $table->string('other_info')->nullable();
            $table->string('fertilize_info')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};

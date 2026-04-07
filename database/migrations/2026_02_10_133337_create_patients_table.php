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
    Schema::create('patients', function (Blueprint $table) {
        $table->string('patient_id', 20)->primary(); 
        $table->string('first_name');
        $table->string('middle_name')->nullable();
        $table->string('last_name');
        $table->date('birthday');
        $table->integer('age')->nullable(); // Carbon age goes here
        $table->string('gender');
        $table->string('service');
        $table->text('address');
        $table->timestamps();
    });
}
};

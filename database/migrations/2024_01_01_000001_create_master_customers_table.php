<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('master_customers', function (Blueprint $table) {
            $table->id('cust_id');
            $table->string('cust_name', 100);
            $table->string('cust_address', 255);
            $table->string('cust_city', 100);
            $table->string('cust_npwp', 30)->nullable();
            $table->string('cust_phone', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('master_customers');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_order_headers', function (Blueprint $table) {
            $table->unsignedBigInteger('doc_id')->primary();
            $table->integer('doc_type')->default(10);
            $table->string('doc_no', 50);
            $table->date('doc_date');
            $table->decimal('doc_total', 15, 2)->default(0);
            $table->unsignedBigInteger('cust_id');
            $table->timestamps();

            $table->foreign('cust_id')->references('cust_id')->on('master_customers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_order_headers');
    }
};

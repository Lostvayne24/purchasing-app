<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_order_details', function (Blueprint $table) {
            $table->id('trans_id');
            $table->unsignedBigInteger('doc_id');
            $table->integer('trans_idx')->default(0);
            $table->decimal('trans_price', 15, 2)->default(0);
            $table->integer('trans_qty')->default(1);
            $table->string('trans_remark', 255)->nullable();
            $table->decimal('trans_total', 15, 2)->default(0);
            $table->timestamps();

            $table->foreign('doc_id')->references('doc_id')->on('purchase_order_headers')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_order_details');
    }
};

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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\User::class, 'user_id');
            $table->float('sub_total');
            $table->float('grand_total');
            $table->enum('type',['Acquire','Pickup','Delivery'])->default('Acquire');
            $table->enum('status',['PENDING','TO SHIP','FOR DELIVERY','DELIVERED','CANCELLED','ACCEPTED','APPROVED'])->default('PENDING');
            $table->string('receiver_name');
            $table->string('phone_number');
            $table->text('address');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

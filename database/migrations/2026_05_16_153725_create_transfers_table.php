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
        Schema::create('transfers', function (Blueprint $table) {

            $table->id();

            // Sender & Receiver
            $table->string('sender_name');

            $table->string('receiver_name');

            // Money Info
            $table->decimal('amount', 15, 2);

            $table->string('send_currency');

            $table->string('receive_currency');

            $table->decimal('exchange_rate', 15, 2);

            $table->decimal('receive_amount', 15, 2);
            // Secret Code
            $table->string('secret_code')
                ->unique();

            // Transfer Status
            $table->enum('status', ['pending', 'paid'])
                ->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
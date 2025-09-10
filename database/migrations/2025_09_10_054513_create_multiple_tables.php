<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{


    public function up(): void
    {
        Schema::create('Customers', function (Blueprint $table) {

            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('username')->unique();
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('Accounts', function (Blueprint $table) {
            $table->id();
            $table->string('account_number')->unique();
            $table->foreignId('customer_id')->constrained('Customers')->onDelete('cascade');
            $table->decimal('balance', 15, 2)->default(0);
            $table->string('account_type');
            $table->timestamps();
        });


        Schema::create('Transactionss', function (Blueprint $table) {
            $table->id();
            $table->foreignId('account_id')->constrained('Accounts')->onDelete('cascade');
            $table->decimal('amount', 15, 2);
            $table->string('transaction_type');
            $table->string('status');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('Customers');
        Schema::dropIfExists('Accounts');
        Schema::dropIfExists('Transactionss');
    }
};

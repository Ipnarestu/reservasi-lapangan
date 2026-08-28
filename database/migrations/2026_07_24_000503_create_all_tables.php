<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAllTables extends Migration
{
    public function up()
    {
        // ========================================
        // 1. TABEL USERS
        // ========================================
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->enum('role', ['customer', 'resepsionis', 'admin'])->default('customer');
            $table->string('phone');
            $table->string('password');
            $table->timestamps();
        });

        // ========================================
        // 2. TABEL FIELD TYPES (Tipe Lapangan)
        // ========================================
        Schema::create('field_types', function (Blueprint $table) {
            $table->id();
            $table->string('field_type_name');
            $table->string('foto');
            $table->decimal('price', 10, 2); // harga per jam
            $table->string('facilities');
            $table->longText('information');
            $table->string('field_size')->nullable();
            $table->string('sport_type')->nullable();
            $table->timestamps();
        });

        // ========================================
        // 3. TABEL FIELDS (Lapangan)
        // ========================================
        Schema::create('fields', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('field_type_id');
            $table->string('field_name');
            $table->enum('status', ['a', 'b', 'm'])->default('a'); // a=available, b=booked, m=maintenance
            $table->timestamps();
            
            $table->foreign('field_type_id')
                  ->references('id')
                  ->on('field_types')
                  ->onDelete('cascade');
        });

        // ========================================
        // 4. TABEL FIELD FACILITIES (Fasilitas Lapangan)
        // ========================================
        Schema::create('field_facilities', function (Blueprint $table) {
            $table->id();
            $table->string('facility_name');
            $table->string('icon')->nullable();
            $table->timestamps();
        });

        // ========================================
        // 5. TABEL VENUE FACILITIES (Fasilitas Venue)
        // ========================================
        Schema::create('venue_facilities', function (Blueprint $table) {
            $table->id();
            $table->string('facility_name');
            $table->longText('detail');
            $table->string('icon')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
        });

        // ========================================
        // 6. TABEL PLAYERS (Pemain)
        // ========================================
        Schema::create('players', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('address')->nullable();
            $table->enum('gender', ['male', 'female'])->nullable();
            $table->string('job')->nullable();
            $table->date('birthdate')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->unsignedBigInteger('transaction_id')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
            
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });

        // ========================================
        // 7. TABEL TRANSACTIONS (Transaksi Booking)
        // ========================================
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('field_id');
            $table->date('booking_date');
            $table->time('start_time');
            $table->integer('duration_hours');
            $table->time('end_time');
            $table->enum('status', ['pending', 'verified', 'process', 'done', 'failed', 'rejected'])
                  ->default('pending');
            $table->decimal('total_price', 10, 2);
            $table->timestamps();
            
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
                  
            $table->foreign('field_id')
                  ->references('id')
                  ->on('fields')
                  ->onDelete('cascade');
        });

        // ========================================
        // 8. TABEL PAYMENTS (Pembayaran)
        // ========================================
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('transaction_id');
            $table->decimal('price', 10, 2);
            $table->string('bukti')->nullable();
            $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
            $table->timestamps();
            
            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
                  
            $table->foreign('transaction_id')
                  ->references('id')
                  ->on('transactions')
                  ->onDelete('cascade');
        });

        // ========================================
        // 9. TABEL LOGS (Log Aktivitas)
        // ========================================
        Schema::create('logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('transaction_id');
            $table->text('log');
            $table->unsignedBigInteger('executor_id');
            $table->timestamps();
            
            $table->foreign('executor_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('logs');
        Schema::dropIfExists('payments');
        Schema::dropIfExists('transactions');
        Schema::dropIfExists('players');
        Schema::dropIfExists('venue_facilities');
        Schema::dropIfExists('field_facilities');
        Schema::dropIfExists('fields');
        Schema::dropIfExists('field_types');
        Schema::dropIfExists('users');
    }
}
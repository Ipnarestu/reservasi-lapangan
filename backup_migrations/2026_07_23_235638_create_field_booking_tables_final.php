<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFieldBookingTablesFinal extends Migration
{
    public function up()
    {
        // Tabel field_types (ganti type_rooms)
        if (!Schema::hasTable('field_types')) {
            Schema::create('field_types', function (Blueprint $table) {
                $table->id();
                $table->string('field_type_name');
                $table->string('foto');
                $table->string('price');
                $table->string('facilities');
                $table->longText('information');
                $table->string('field_size')->nullable();
                $table->string('sport_type')->nullable();
                $table->timestamps();
            });
        }

        // Tabel fields (ganti rooms)
        if (!Schema::hasTable('fields')) {
            Schema::create('fields', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('field_type_id');
                $table->string('field_name');
                $table->string('status')->default('a');
                $table->timestamps();
                $table->foreign('field_type_id')->references('id')->on('field_types')->onDelete('cascade');
            });
        }

        // Tabel field_facilities (ganti facility_rooms)
        if (!Schema::hasTable('field_facilities')) {
            Schema::create('field_facilities', function (Blueprint $table) {
                $table->id();
                $table->string('facility_name');
                $table->string('icon')->nullable();
                $table->timestamps();
            });
        }

        // Tabel venue_facilities (ganti facilities)
        if (!Schema::hasTable('venue_facilities')) {
            Schema::create('venue_facilities', function (Blueprint $table) {
                $table->id();
                $table->string('facility_name');
                $table->longText('detail');
                $table->string('icon')->nullable();
                $table->boolean('is_available')->default(true);
                $table->timestamps();
            });
        }

        // Tabel players (ganti customers)
        if (!Schema::hasTable('players')) {
            Schema::create('players', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('address')->nullable();
                $table->enum('gender', ['male', 'female'])->nullable();
                $table->string('job')->nullable();
                $table->date('birthdate')->nullable();
                $table->unsignedBigInteger('transaction_id')->nullable();
                $table->unsignedBigInteger('user_id');
                $table->timestamps();
            });
        }

        // Update transactions table jika perlu
        Schema::table('transactions', function (Blueprint $table) {
            // Cek apakah kolom field_id sudah ada
            if (!Schema::hasColumn('transactions', 'field_id')) {
                $table->unsignedBigInteger('field_id')->nullable()->after('id');
            }
            
            // Cek apakah kolom start_time sudah ada
            if (!Schema::hasColumn('transactions', 'start_time')) {
                $table->string('start_time')->nullable()->after('check_in');
            }
            
            // Cek apakah kolom total_price sudah ada
            if (!Schema::hasColumn('transactions', 'total_price')) {
                $table->string('total_price')->nullable()->after('status');
            }
            
            // Cek apakah kolom duration_hours sudah ada
            if (!Schema::hasColumn('transactions', 'duration_hours')) {
                $table->string('duration_hours')->nullable()->after('many_room');
            }
        });

        // Rename columns di transactions
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'check_in') && !Schema::hasColumn('transactions', 'booking_date')) {
                $table->renameColumn('check_in', 'booking_date');
            }
            
            if (Schema::hasColumn('transactions', 'check_out') && !Schema::hasColumn('transactions', 'end_time')) {
                $table->renameColumn('check_out', 'end_time');
            }
        });
    }

    public function down()
    {
        // Rollback dengan aman
        Schema::table('transactions', function (Blueprint $table) {
            if (Schema::hasColumn('transactions', 'booking_date') && !Schema::hasColumn('transactions', 'check_in')) {
                $table->renameColumn('booking_date', 'check_in');
            }
            
            if (Schema::hasColumn('transactions', 'end_time') && !Schema::hasColumn('transactions', 'check_out')) {
                $table->renameColumn('end_time', 'check_out');
            }
            
            $table->dropColumn(['field_id', 'start_time', 'total_price', 'duration_hours']);
        });

        Schema::dropIfExists('players');
        Schema::dropIfExists('venue_facilities');
        Schema::dropIfExists('field_facilities');
        Schema::dropIfExists('fields');
        Schema::dropIfExists('field_types');
    }
}
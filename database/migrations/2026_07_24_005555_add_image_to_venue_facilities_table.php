<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddImageToVenueFacilitiesTable extends Migration
{
    public function up()
    {
        Schema::table('venue_facilities', function (Blueprint $table) {
            if (!Schema::hasColumn('venue_facilities', 'image')) {
                $table->string('image')->nullable()->after('icon');
            }
        });
    }

    public function down()
    {
        Schema::table('venue_facilities', function (Blueprint $table) {
            if (Schema::hasColumn('venue_facilities', 'image')) {
                $table->dropColumn('image');
            }
        });
    }
}
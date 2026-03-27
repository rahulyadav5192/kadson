<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('contact_details', function (Blueprint $table) {
            if (!Schema::hasColumn('contact_details', 'mobile_2')) {
                $table->string('mobile_2')->nullable()->after('mobile');
            }
        });
    }

    public function down()
    {
        Schema::table('contact_details', function (Blueprint $table) {
            if (Schema::hasColumn('contact_details', 'mobile_2')) {
                $table->dropColumn('mobile_2');
            }
        });
    }
};

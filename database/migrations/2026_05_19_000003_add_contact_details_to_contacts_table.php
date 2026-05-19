<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('contacts', function (Blueprint $table) {
            if (!Schema::hasColumn('contacts', 'company')) {
                $table->string('company')->nullable()->after('phone');
            }
            if (!Schema::hasColumn('contacts', 'country')) {
                $table->string('country')->nullable()->after('company');
            }
            if (!Schema::hasColumn('contacts', 'service_interest')) {
                $table->string('service_interest')->nullable()->after('country');
            }
        });
    }

    public function down()
    {
        Schema::table('contacts', function (Blueprint $table) {
            if (Schema::hasColumn('contacts', 'service_interest')) {
                $table->dropColumn('service_interest');
            }
            if (Schema::hasColumn('contacts', 'country')) {
                $table->dropColumn('country');
            }
            if (Schema::hasColumn('contacts', 'company')) {
                $table->dropColumn('company');
            }
        });
    }
};

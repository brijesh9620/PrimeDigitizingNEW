<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddVIpAddressLocationToCustomerLoginLogsTable extends Migration {

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::table('customer_login_logs', function (Blueprint $table) {
            $table->string('v_ip_address_location',255)->after('v_ip_address')->nullable($value = true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::table('customer_login_logs', function (Blueprint $table) {
            $table->dropColumn('v_ip_address_location');
        });
    }

}

<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddAddressToSavedCardsTable extends Migration {

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::table('saved_cards', function (Blueprint $table) {
            $table->string('address_line', 255)->nullable($value = true);
            $table->string('city', 50)->nullable($value = true);
            $table->string('state', 50)->nullable($value = true);
            $table->string('zipcode', 10)->nullable($value = true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::table('saved_cards', function (Blueprint $table) {
            $table->dropColumn('address_line');
            $table->dropColumn('city');
            $table->dropColumn('state');
            $table->dropColumn('zipcode');
        });
    }

}

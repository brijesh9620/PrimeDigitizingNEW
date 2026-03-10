<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAllowedIpsTable extends Migration {

    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up() {
        Schema::create('allowed_ips', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('ip');
            $table->string('country')->nullable($value = true);
            $table->text('remark')->nullable($value = true);
            $table->tinyInteger('is_allowed')->default(0);
            $table->dateTime('created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down() {
        Schema::dropIfExists('allowed_ips');
    }

}

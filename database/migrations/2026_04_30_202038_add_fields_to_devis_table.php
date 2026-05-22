<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
  
    public function up()
    {
        Schema::table('devis', function (Blueprint $table) {
            $table->string('type_peinture')->nullable();
            $table->string('couleur')->nullable();
            $table->integer('surface')->nullable();
            $table->string('image')->nullable();
        });
    }

    public function down()
    {
        Schema::table('devis', function (Blueprint $table) {
            $table->dropColumn(['type_peinture','couleur','surface','image']);
        });
    }
};

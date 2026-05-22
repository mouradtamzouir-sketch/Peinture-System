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
        // ✅ غير إذا ما كانش column
        if (!Schema::hasColumn('devis', 'client_id')) {

            Schema::table('devis', function (Blueprint $table) {
                $table->unsignedBigInteger('client_id');
            });

        }

        // ✅ غير إذا ما كانش foreign key
        Schema::table('devis', function (Blueprint $table) {
            try {
                $table->foreign('client_id')
                      ->references('id')
                      ->on('users')
                      ->onDelete('cascade');
            } catch (\Exception $e) {
                // تجاهل إذا كان foreign key موجود
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('devis', function (Blueprint $table) {

            try {
                $table->dropForeign(['client_id']);
            } catch (\Exception $e) {}

            if (Schema::hasColumn('devis', 'client_id')) {
                $table->dropColumn('client_id');
            }

        });
    }
};
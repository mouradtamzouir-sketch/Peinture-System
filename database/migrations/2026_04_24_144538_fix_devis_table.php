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


            

            // 🧹 حذف القديم (بأمان)
            if (Schema::hasColumn('devis', 'client_name')) {
                $table->dropColumn('client_name');
            }

            if (Schema::hasColumn('devis', 'amount')) {
                $table->dropColumn('amount');
            }

            // 🔗 العلاقات الجديدة
            if (!Schema::hasColumn('devis', 'client_id')) {
                $table->foreignId('client_id')
                      ->constrained('users')
                      ->onDelete('cascade');
            }

            if (!Schema::hasColumn('devis', 'titre')) {
                $table->string('titre');
            }

            if (!Schema::hasColumn('devis', 'prix')) {
                $table->decimal('prix', 8, 2)->default(0);
            }

            if (!Schema::hasColumn('devis', 'description')) {
                $table->text('description')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('devis', function (Blueprint $table) {

            if (Schema::hasColumn('devis', 'client_id')) {
                $table->dropForeign(['client_id']);
                $table->dropColumn('client_id');
            }

            if (Schema::hasColumn('devis', 'titre')) {
                $table->dropColumn('titre');
            }

            if (Schema::hasColumn('devis', 'prix')) {
                $table->dropColumn('prix');
            }

            if (Schema::hasColumn('devis', 'description')) {
                $table->dropColumn('description');
            }
        });
    }
};
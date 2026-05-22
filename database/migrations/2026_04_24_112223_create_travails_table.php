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
        Schema::create('travaux', function (Blueprint $table) {
            $table->id();

            // relations
            $table->foreignId('devis_id')->constrained('devis')->cascadeOnDelete();

            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('ouvrier_id')->nullable()->constrained('users')->nullOnDelete();

            // data
            $table->string('title');
            $table->text('description')->nullable();

            $table->enum('status', ['pending', 'assigned', 'done'])->default('pending');

            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('travaux');
    }
};

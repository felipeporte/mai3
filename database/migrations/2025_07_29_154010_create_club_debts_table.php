<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('club_debts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tutor_id');
            $table->date('period');   // Primer día del mes
            $table->integer('amount')->default(3000);
            $table->enum('status', ['unpaid', 'paid'])->default('unpaid');
            $table->timestamps();

            $table->foreign('tutor_id')
                  ->references('id')->on('tutor')
                  ->onDelete('cascade');

            $table->unique(['tutor_id', 'period']);
        });
    }
    

    /**
     * Reverse the migrations.
     */
    public function down(): void
   {
        Schema::dropIfExists('club_debts');
    }
};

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
        Schema::create('debts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');           // кто ведёт учёт долга
            $table->enum('type', ['owed_to_me', 'i_owe']);  // должны мне / я должен
            $table->string('person_name');                   // ФИО должника/кредитора
            $table->decimal('amount', 12, 2);
            $table->date('due_date')->nullable();            // срок возврата (опционально)
            $table->boolean('is_repaid')->default(false);    // погашен/закрыт
            $table->text('description')->nullable();         // комментарий
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debts');
    }
};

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
        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            //два поля, но только одно из них должно быть заполнено (не null).
            $table->unsignedBigInteger('user_id')->nullable(); //Если лимит личный – user_id указывает на пользователя, group_id = null.
            $table->unsignedBigInteger('group_id')->nullable(); //Если лимит групповой (семейный) – group_id указывает на группу, user_id = null.
            $table->unsignedBigInteger('category_id');//на какую категорию расходов установлен лимит
            $table->decimal('amount_limit', 12, 2); //сумма ограничения (лимит)
            $table->enum('period', ['weekly', 'monthly', 'yearly'])->default('monthly');//период действия лимита: Это нужно, чтобы система понимала, как рассчитывать накопленные траты при контроле.
            $table->date('start_date');// дата начала действия лимита
            $table->date('end_date')->nullable(); //дата окончания (может быть null, тогда лимит действует бессрочно или до смены периода).
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('restrict');

            // один из двух внешних ключей должен быть не null
            $table->index(['user_id', 'group_id', 'category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budgets');
    }
};

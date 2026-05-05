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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); //кто совершил операцию
            $table->unsignedBigInteger('category_id'); //Категория определяет, является ли операция доходом или расходом.
            $table->decimal('amount', 12, 2); //сумма операции
            $table->enum('type', ['income', 'expense']); //доход или расход
            $table->text('description')->nullable(); //комментарий
            $table->date('date'); //Пользователь может указать любую дату - надр для планирования и аналитики за конкретный месяц
            $table->boolean('is_planned')->default(false); //true — запланированная операция (ещё не произошла, но занесена в план), false — фактическая (уже совершённая) Используется для планирования бюджета: вы можете добавить будущие расходы и позже отмечать их как выполненные или сравнивать план/факт.
            $table->unsignedBigInteger('group_id')->nullable(); //Если NULL — операция личная (не относится к общему семейному бюджету). Если указан group_id — операция групповая, и её видят все участники группы (семьи). Таким образом, пользователи внутри группы могут вести как личные траты (не видны другим), так и общие (видны всем, обычно это расходы на коммуналку, продукты и т.п.).
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('restrict');
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

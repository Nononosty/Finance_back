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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('type', ['income', 'expense'])->default('expense');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->unsignedBigInteger('group_id')->nullable();   // null = системная категория (базовая, не кастомная)
/*Если group_id не NULL → категория принадлежит конкретной группе (семье).
Её видят и могут использовать только участники этой группы.
Например, группа «Семья Ивановых» создаёт категорию «Дача».
Если group_id NULL → категория не привязана к группе.
Это может быть либо системная категория (общая для всех пользователей
и всех групп), либо личная категория пользователя*/
            $table->unsignedBigInteger('user_id')->nullable();    // null = общая для группы или системная
            $table->timestamps();

            $table->foreign('parent_id')->references('id')->on('categories')->onDelete('cascade');
            $table->foreign('group_id')->references('id')->on('groups')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('meals', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->enum('category', ['brokastis', 'pusdienas', 'uzkodas', 'vakariņas']);
        $table->integer('water_ml')->default(0);
        $table->integer('protein')->default(0);
        $table->integer('fat')->default(0);
        $table->integer('carbs')->default(0);
        $table->integer('calories')->default(0);
        $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('meals');
    }
};

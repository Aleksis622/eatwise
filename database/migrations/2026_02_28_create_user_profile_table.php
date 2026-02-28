<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_profiles', function (Blueprint $table) {
        $table->id();
        $table->integer('weight');
        $table->enum('gender', ['vīrietis', 'sieviete']);
        $table->integer('age');
        $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('stats');
    }
};
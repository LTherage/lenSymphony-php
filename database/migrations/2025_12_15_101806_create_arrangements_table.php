<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('arrangements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partition_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained('utilisateurs')->onDelete('cascade');
            $table->string('titre');
            $table->text('description')->nullable();
            $table->json('pistes')->nullable(); // [{"instrument": "Piano", "nom": "Main"}]
            $table->string('wav_path')->nullable(); // fichier généré
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('arrangements');
    }
};


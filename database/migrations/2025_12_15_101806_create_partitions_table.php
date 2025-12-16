<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partitions', function (Blueprint $table) {
            $table->id();
            $table->string('titre', 50);
            $table->string('compositeur', 50);
            $table->string('genre', 20);
            $table->text('description')->nullable();

            // 👇 fichier XML
            $table->string('xml_path')->nullable();

            $table->dateTime('dateAjout');
            $table->foreignId('user_id')->constrained('utilisateurs')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partitions');
    }
};

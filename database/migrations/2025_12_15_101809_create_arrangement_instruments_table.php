<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('arrangement_instruments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arrangement_id')->constrained()->onDelete('cascade');
            $table->foreignId('instrument_id')->constrained()->onDelete('cascade');
            $table->unsignedInteger('track_index');
            $table->string('track')->nullable(false);
            $table->timestamps();
        });


    }

    public function down(): void
    {
        Schema::dropIfExists('arrangement_instruments');
    }
};

<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('commentaires', function (Blueprint $table) {
            if (!Schema::hasColumn('commentaires', 'note')) {
                $table->tinyInteger('note')->nullable()->after('titre'); // valeurs 1..5
            }
            if (!Schema::hasColumn('commentaires', 'titre')) {
                $table->string('titre', 100)->nullable()->after('id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('commentaires', function (Blueprint $table) {
            if (Schema::hasColumn('commentaires', 'note')) {
                $table->dropColumn('note');
            }
            if (Schema::hasColumn('commentaires', 'titre')) {
                $table->dropColumn('titre');
            }
        });
    }
};

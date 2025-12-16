<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('partitions', function (Blueprint $table) {
            if (!Schema::hasColumn('partitions', 'xml_path')) {
                $table->string('xml_path')->nullable()->after('description');
            }
            if (!Schema::hasColumn('partitions', 'pdf_path')) {
                $table->string('pdf_path')->nullable()->after('xml_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('partitions', function (Blueprint $table) {
            if (Schema::hasColumn('partitions', 'xml_path')) {
                $table->dropColumn('xml_path');
            }
            if (Schema::hasColumn('partitions', 'pdf_path')) {
                $table->dropColumn('pdf_path');
            }
        });
    }
};

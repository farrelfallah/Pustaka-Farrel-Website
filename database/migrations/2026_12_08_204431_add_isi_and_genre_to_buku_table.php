
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            if (!Schema::hasColumn('buku', 'isi')) {
                $table->longText('isi')->nullable();
            }

            if (!Schema::hasColumn('buku', 'genre')) {
                $table->string('genre')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            if (Schema::hasColumn('buku', 'isi')) {
                $table->dropColumn('isi');
            }

            if (Schema::hasColumn('buku', 'genre')) {
                $table->dropColumn('genre');
            }
        });
    }
};

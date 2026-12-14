<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Ubah kolom image menjadi TEXT (tidak terbatas) di PostgreSQL
        DB::statement('ALTER TABLE menus ALTER COLUMN image TYPE TEXT');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE menus ALTER COLUMN image TYPE VARCHAR(255)');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE payments ALTER COLUMN proof_image TYPE TEXT');
        DB::statement('ALTER TABLE deliveries ALTER COLUMN delivery_proof TYPE TEXT');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE payments ALTER COLUMN proof_image TYPE VARCHAR(255)');
        DB::statement('ALTER TABLE deliveries ALTER COLUMN delivery_proof TYPE VARCHAR(255)');
    }
};

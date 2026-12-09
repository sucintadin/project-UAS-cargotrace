<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('email', 'admin@cargotrace.io')
            ->update(['email' => 'admin@cintrace.io']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('email', 'admin@cintrace.io')
            ->update(['email' => 'admin@cargotrace.io']);
    }
};

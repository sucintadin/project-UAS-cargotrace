<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->where('email', 'admin@cintrace.io')
            ->update(['avatar_initials' => 'SA']);
    }

    public function down(): void
    {
        DB::table('users')
            ->where('email', 'admin@cintrace.io')
            ->update(['avatar_initials' => 'SJ']);
    }
};

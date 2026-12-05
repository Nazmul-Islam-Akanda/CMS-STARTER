<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();
        $moduleId = DB::table('modules')->where('name', 'System')->value('id');

        if (! $moduleId) {
            $moduleId = DB::table('modules')->insertGetId([
                'name' => 'System',
                'status' => 'active',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        DB::table('permissions')->updateOrInsert(
            ['slug' => 'error-logs.index'],
            [
                'name' => 'View Error Logs',
                'status' => 'active',
                'module_id' => $moduleId,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );
    }

    public function down(): void
    {
        DB::table('permissions')->where('slug', 'error-logs.index')->delete();
    }
};

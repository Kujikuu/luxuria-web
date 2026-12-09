<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Moves the founder card that was hard-coded on the About page into the team list.
     */
    public function up(): void
    {
        if (DB::table('team_members')->exists()) {
            return;
        }

        DB::table('team_members')->insert([
            'name' => 'Yousef Alharbi',
            'name_ar' => 'يوسف الحربي',
            'role' => 'Founder & CEO',
            'role_ar' => 'المؤسس والرئيس التنفيذي',
            'image' => 'https://framerusercontent.com/images/nV5khFPcsJzJ1tk6zisRyfQ0NYQ.jpg?width=800&height=1000',
            'sort_order' => 0,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('team_members')->where('name', 'Yousef Alharbi')->delete();
    }
};

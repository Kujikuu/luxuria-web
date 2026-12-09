<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The same team as the Sniper website, in the same order.
     *
     * @var list<array{name: string, name_ar: string, role: string, role_ar: string, image: string}>
     */
    private array $members = [
        ['name' => 'Yousif Al-Harbi', 'name_ar' => 'يوسف الحربي', 'role' => 'CEO & Founder', 'role_ar' => 'الرئيس التنفيذي والمؤسس', 'image' => '/assets/images/team/yousif.webp'],
        ['name' => 'Badryah Hanbashi', 'name_ar' => 'بدرية حنبشي', 'role' => 'Investment Manager', 'role_ar' => 'مديرة الاستثمار', 'image' => '/assets/images/team/badrya.webp'],
        ['name' => 'Ahad Alnemri', 'name_ar' => 'عهد النمري', 'role' => 'Investors Relation Manager', 'role_ar' => 'مدير علاقات المستثمرين', 'image' => '/assets/images/team/ahad.webp'],
        ['name' => 'Fahad Al-Harbi', 'name_ar' => 'فهد الحربي', 'role' => 'Operation Manager', 'role_ar' => 'مدير العمليات', 'image' => '/assets/images/team/fahd.webp'],
        ['name' => 'Dalal Al-Nasser', 'name_ar' => 'دلال الناصر', 'role' => 'Marketing Manager', 'role_ar' => 'مديرة التسويق', 'image' => '/assets/images/team/dalal.webp'],
        ['name' => 'Ahmed Afifi', 'name_ar' => 'أحمد عفيفي', 'role' => 'Chief Technology Officer', 'role_ar' => 'المدير التقني', 'image' => '/assets/images/team/ahmed-afifi.webp'],
    ];

    public function up(): void
    {
        DB::table('team_members')->where('name', 'Yousef Alharbi')->where('image', 'like', 'https://framerusercontent.com/%')->delete();

        foreach ($this->members as $order => $member) {
            DB::table('team_members')->updateOrInsert(
                ['name' => $member['name']],
                [...$member, 'sort_order' => $order, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            );
        }
    }

    public function down(): void
    {
        DB::table('team_members')->whereIn('name', array_column($this->members, 'name'))->delete();
    }
};

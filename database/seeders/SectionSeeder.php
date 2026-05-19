<?php

namespace Database\Seeders;

use App\Models\Section;
use Illuminate\Database\Seeder;

class SectionSeeder extends Seeder
{
    /**
     * Run the migrations.
     */
    public function run(): void
    {
        $sections = [
            [
                'Section_Title' => 'اللغة العربية',
                'Section_Description' => 'تعلم حروف الهجاء، القراءة، الكتابة، والنحو المبسط للأطفال',
            ],
            [
                'Section_Title' => 'الرياضيات',
                'Section_Description' => 'تعلم الأعداد، العمليات الحسابية، الأشكال الهندسية، والقياس',
            ],
            [
                'Section_Title' => 'العلوم',
                'Section_Description' => 'استكشاف جسم الإنسان، الحيوانات، النباتات، والظواهر الطبيعية',
            ],
            [
                'Section_Title' => 'اللغة الإنجليزية',
                'Section_Description' => 'Learning English letters, words, and basic conversations for kids',
            ],
            [
                'Section_Title' => 'اللغة الفرنسية',
                'Section_Description' => 'Apprendre les lettres françaises, les mots et les conversations de base',
            ],
            [
                'Section_Title' => 'التربية الإسلامية',
                'Section_Description' => 'تعلم السور القصيرة، الأدعية، والآداب الإسلامية للأطفال',
            ],
            [
                'Section_Title' => 'الفنون والإبداع',
                'Section_Description' => 'تعلم الرسم، التلوين، الأشغال اليدوية، وتنمية المهارات الإبداعية',
            ],
        ];

        foreach ($sections as $section) {
            Section::create($section);
        }
    }
}
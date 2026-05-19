<?php

namespace Database\Seeders;

use App\Models\Section;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the migrations.
     */
    public function run(): void
    {
        $sections = Section::all();

        // وحدات اللغة العربية
        $arabicSection = $sections->where('Section_Title', 'اللغة العربية')->first();
        if ($arabicSection) {
            $units = [
                ['section_id' => $arabicSection->id, 'Unit_Title' => 'الحروف الهجائية (أ - ب - ت)', 'Unit_Description' => 'تعلم نطق وكتابة الحروف من الألف إلى الثاء'],
                ['section_id' => $arabicSection->id, 'Unit_Title' => 'الحروف الهجائية (ج - ح - خ)', 'Unit_Description' => 'تعلم نطق وكتابة الحروف من الجيم إلى الخاء'],
                ['section_id' => $arabicSection->id, 'Unit_Title' => 'كلمات بسيطة من ثلاثة حروف', 'Unit_Description' => 'قراءة وكتابة كلمات مثل: أسد، قمر، شمس'],
                ['section_id' => $arabicSection->id, 'Unit_Title' => 'الجملة الاسمية والفعلية', 'Unit_Description' => 'تكوين جمل بسيطة والتعرف على الفاعل والفعل'],
            ];
            foreach ($units as $unit) {
                Unit::create($unit);
            }
        }

        // وحدات الرياضيات
        $mathSection = $sections->where('Section_Title', 'الرياضيات')->first();
        if ($mathSection) {
            $units = [
                ['section_id' => $mathSection->id, 'Unit_Title' => 'الأعداد من 1 إلى 10', 'Unit_Description' => 'التعرف على الأعداد وعد الأشياء من حولنا'],
                ['section_id' => $mathSection->id, 'Unit_Title' => 'الجمع البسيط (1-10)', 'Unit_Description' => 'تعلم جمع الأعداد الصغيرة باستخدام الأصابع والأشكال'],
                ['section_id' => $mathSection->id, 'Unit_Title' => 'الطرح البسيط (1-10)', 'Unit_Description' => 'تعلم طرح الأعداد الصغيرة مع أمثلة حياتية'],
                ['section_id' => $mathSection->id, 'Unit_Title' => 'الأشكال الهندسية', 'Unit_Description' => 'التعرف على المربع، الدائرة، المثلث، المستطيل'],
            ];
            foreach ($units as $unit) {
                Unit::create($unit);
            }
        }

        // وحدات العلوم
        $scienceSection = $sections->where('Section_Title', 'العلوم')->first();
        if ($scienceSection) {
            $units = [
                ['section_id' => $scienceSection->id, 'Unit_Title' => 'أعضاء جسم الإنسان', 'Unit_Description' => 'التعرف على اليدين، الرجلين، العينين، الأذنين والفم'],
                ['section_id' => $scienceSection->id, 'Unit_Title' => 'حيوانات المزرعة', 'Unit_Description' => 'التعرف على البقرة، الخروف، الدجاج، الحصان وأصواتها'],
                ['section_id' => $scienceSection->id, 'Unit_Title' => 'الحيوانات البرية', 'Unit_Description' => 'التعرف على الأسد، الفيل، الزرافة، النمر'],
                ['section_id' => $scienceSection->id, 'Unit_Title' => 'الفصول الأربعة', 'Unit_Description' => 'تعلم خصائص الصيف، الشتاء، الربيع والخريف'],
            ];
            foreach ($units as $unit) {
                Unit::create($unit);
            }
        }

        // وحدات اللغة الإنجليزية (تبقى بالإنجليزية)
        $englishSection = $sections->where('Section_Title', 'اللغة الإنجليزية')->first();
        if ($englishSection) {
            $units = [
                ['section_id' => $englishSection->id, 'Unit_Title' => 'English Alphabet A-F', 'Unit_Description' => 'Learn letters A, B, C, D, E, F with words and sounds'],
                ['section_id' => $englishSection->id, 'Unit_Title' => 'Numbers 1-10 in English', 'Unit_Description' => 'Learn counting from one to ten'],
                ['section_id' => $englishSection->id, 'Unit_Title' => 'Colors in English', 'Unit_Description' => 'Learn red, blue, yellow, green, and more colors'],
                ['section_id' => $englishSection->id, 'Unit_Title' => 'Family Members', 'Unit_Description' => 'Learn mother, father, brother, sister, baby'],
            ];
            foreach ($units as $unit) {
                Unit::create($unit);
            }
        }

        // وحدات اللغة الفرنسية (تبقى بالفرنسية)
        $frenchSection = $sections->where('Section_Title', 'اللغة الفرنسية')->first();
        if ($frenchSection) {
            $units = [
                ['section_id' => $frenchSection->id, 'Unit_Title' => 'Alphabet français A-F', 'Unit_Description' => 'Apprendre les lettres A, B, C, D, E, F'],
                ['section_id' => $frenchSection->id, 'Unit_Title' => 'Les nombres 1-10', 'Unit_Description' => 'Apprendre à compter de un à dix'],
                ['section_id' => $frenchSection->id, 'Unit_Title' => 'Les couleurs', 'Unit_Description' => 'Apprendre rouge, bleu, jaune, vert'],
            ];
            foreach ($units as $unit) {
                Unit::create($unit);
            }
        }

        // وحدات التربية الإسلامية
        $islamicSection = $sections->where('Section_Title', 'التربية الإسلامية')->first();
        if ($islamicSection) {
            $units = [
                ['section_id' => $islamicSection->id, 'Unit_Title' => 'سورة الفاتحة', 'Unit_Description' => 'حفظ وتفسير سورة الفاتحة للأطفال'],
                ['section_id' => $islamicSection->id, 'Unit_Title' => 'سورة الإخلاص والفلق والناس', 'Unit_Description' => 'حفظ سورة الإخلاص، الفلق، والناس'],
                ['section_id' => $islamicSection->id, 'Unit_Title' => 'أدعية اليوم والليلة', 'Unit_Description' => 'دعاء الاستيقاظ، دعاء النوم، دعاء الطعام'],
            ];
            foreach ($units as $unit) {
                Unit::create($unit);
            }
        }
    }
}
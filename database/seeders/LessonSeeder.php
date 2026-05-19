<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\Lesson;
use Illuminate\Database\Seeder;

class LessonSeeder extends Seeder
{
    /**
     * Run the migrations.
     */
    public function run(): void
    {
        $units = Unit::all();

        foreach ($units as $unit) {
            $lessonsData = [];

            // تحديد الدروس بناءً على عنوان الوحدة
            if (str_contains($unit->Unit_Title, 'الحروف الهجائية')) {
                $lessonsData = [
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'حرف الألف'],
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'حرف الباء'],
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'حرف التاء'],
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'مراجعة وتمارين'],
                ];
            } elseif (str_contains($unit->Unit_Title, 'الجمع البسيط')) {
                $lessonsData = [
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'الجمع باستخدام الأصابع'],
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'الجمع باستخدام التفاح'],
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'مسائل جمع بسيطة'],
                ];
            } elseif (str_contains($unit->Unit_Title, 'English')) {
                $lessonsData = [
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'Letter A and B'],
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'Letter C and D'],
                ];
            } elseif (str_contains($unit->Unit_Title, 'Alphabet français')) {
                $lessonsData = [
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'Lettre A et B'],
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'Lettre C et D'],
                ];
            } elseif (str_contains($unit->Unit_Title, 'سورة')) {
                $lessonsData = [
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'تلاوة السورة'],
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'معاني الكلمات'],
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'فوائد وعبر'],
                ];
            } else {
                // بيانات افتراضية لأي وحدة أخرى
                $lessonsData = [
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'الدرس الأول: مقدمة'],
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'الدرس الثاني: شرح مفصل'],
                    ['unit_id' => $unit->id, 'Lesson_Title' => 'الدرس الثالث: تمارين'],
                ];
            }

            foreach ($lessonsData as $lesson) {
                Lesson::create($lesson);
            }
        }
    }
}
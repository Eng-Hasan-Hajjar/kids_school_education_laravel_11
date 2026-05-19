<?php

namespace Database\Seeders;

use App\Models\Lesson;
use App\Models\Content;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    /**
     * Run the migrations.
     */
    public function run(): void
    {
        $lessons = Lesson::all();

        foreach ($lessons as $lesson) {
            $contentsData = [];

            // محتوى عربي
            if (str_contains($lesson->Lesson_Title, 'حرف')) {
                $contentsData = [
                    ['lesson_id' => $lesson->id, 'Text' => 'هذا هو حرف ' . str_replace('حرف ', '', $lesson->Lesson_Title) . '، انظر إلى شكله واستمع إلى نطقه.', 'sound' => null, 'image' => null],
                    ['lesson_id' => $lesson->id, 'Text' => 'كلمات تبدأ بهذا الحرف: ' . 'مثال ١، مثال ٢، مثال ٣', 'sound' => null, 'image' => null],
                    ['lesson_id' => $lesson->id, 'Text' => 'تمرين: ابحث عن صور تبدأ بهذا الحرف في المنزل.', 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($lesson->Lesson_Title, 'الجمع')) {
                $contentsData = [
                    ['lesson_id' => $lesson->id, 'Text' => 'لدينا تفاحة واحدة ثم أحضرنا تفاحة أخرى. كم تفاحة لدينا الآن؟ 1 + 1 = 2', 'sound' => null, 'image' => null],
                    ['lesson_id' => $lesson->id, 'Text' => 'انظر إلى الصورة: 2 قطط + 1 قط = 3 قطط جميلة!', 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($lesson->Lesson_Title, 'حيوانات')) {
                $contentsData = [
                    ['lesson_id' => $lesson->id, 'Text' => 'الأسد هو ملك الغابة. له صوت عالٍ يسمى الزئير.', 'sound' => null, 'image' => null],
                    ['lesson_id' => $lesson->id, 'Text' => 'الفيل له خرطوم طويل يستخدمه للشرب والأكل.', 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($lesson->Lesson_Title, 'Letter')) {
                $contentsData = [
                    ['lesson_id' => $lesson->id, 'Text' => 'This is the letter. Look at its shape and listen to its sound.', 'sound' => null, 'image' => null],
                    ['lesson_id' => $lesson->id, 'Text' => 'Words that start with this letter: example 1, example 2, example 3', 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($lesson->Lesson_Title, 'Lettre')) {
                $contentsData = [
                    ['lesson_id' => $lesson->id, 'Text' => 'Voici la lettre. Regardez sa forme et écoutez son son.', 'sound' => null, 'image' => null],
                    ['lesson_id' => $lesson->id, 'Text' => 'Mots commençant par cette lettre: exemple 1, exemple 2', 'sound' => null, 'image' => null],
                ];
            } else {
                $contentsData = [
                    ['lesson_id' => $lesson->id, 'Text' => 'مرحباً بك في هذا الدرس. سوف نتعلم أشياء جديدة وممتعة.', 'sound' => null, 'image' => null],
                    ['lesson_id' => $lesson->id, 'Text' => 'هذا محتوى تعليمي ممتع للأطفال مع رسومات وأنشطة تفاعلية.', 'sound' => null, 'image' => null],
                ];
            }

            foreach ($contentsData as $content) {
                Content::create($content);
            }
        }
    }
}
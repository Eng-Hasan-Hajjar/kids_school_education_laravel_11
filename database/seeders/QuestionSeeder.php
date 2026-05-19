<?php

namespace Database\Seeders;

use App\Models\Quiz;
use App\Models\Question;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    /**
     * Run the migrations.
     */
    public function run(): void
    {
        $quizzes = Quiz::all();

        foreach ($quizzes as $quiz) {
            $questionsData = [];

            if (str_contains($quiz->Quiz_Title, 'الحروف الهجائية')) {
                $questionsData = [
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'ما هو أول حرف في اللغة العربية؟', 'sound' => null, 'image' => null],
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'ما الحرف الذي يلي حرف "أ"؟', 'sound' => null, 'image' => null],
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'كلمة "أسد" تبدأ بحرف؟', 'sound' => null, 'image' => null],
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'ما الحرف الذي في كلمة "باب"؟', 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($quiz->Quiz_Title, 'الجمع')) {
                $questionsData = [
                    ['quiz_id' => $quiz->id, 'Question_Text' => '2 + 3 = ؟', 'sound' => null, 'image' => null],
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'لديك 4 تفاحات وأعطيت صديقك تفاحة واحدة. كم تفاحة بقيت معك؟', 'sound' => null, 'image' => null],
                    ['quiz_id' => $quiz->id, 'Question_Text' => '1 + 1 = ؟', 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($quiz->Quiz_Title, 'English')) {
                $questionsData = [
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'What is the first letter of the English alphabet?', 'sound' => null, 'image' => null],
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'Which letter comes after B?', 'sound' => null, 'image' => null],
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'The word "cat" starts with the letter?', 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($quiz->Quiz_Title, 'français')) {
                $questionsData = [
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'Quelle est la première lettre de l\'alphabet français?', 'sound' => null, 'image' => null],
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'Quelle lettre vient après B?', 'sound' => null, 'image' => null],
                ];
            } else {
                $questionsData = [
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'ما هو الشيء الذي تعلمته في هذه الوحدة؟', 'sound' => null, 'image' => null],
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'اختر الإجابة الصحيحة من بين الخيارات التالية', 'sound' => null, 'image' => null],
                    ['quiz_id' => $quiz->id, 'Question_Text' => 'أي من التالي هو الأصح؟', 'sound' => null, 'image' => null],
                ];
            }

            // أخذ 3-5 أسئلة فقط لكل اختبار
            $selectedQuestions = array_slice($questionsData, 0, rand(3, 5));

            foreach ($selectedQuestions as $question) {
                Question::create($question);
            }
        }
    }
}
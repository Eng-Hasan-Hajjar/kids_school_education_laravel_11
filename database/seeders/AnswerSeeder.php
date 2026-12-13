<?php

namespace Database\Seeders;

use App\Models\Question;
use App\Models\Answer;
use Illuminate\Database\Seeder;

class AnswerSeeder extends Seeder
{
    /**
     * Run the migrations.
     */
    public function run(): void
    {

    
        $questions = Question::all();

        foreach ($questions as $question) {
            $answersData = [];

            // إجابات لأسئلة الحروف العربية
            if (str_contains($question->Question_Text, 'أول حرف')) {
                $answersData = [
                    ['question_id' => $question->id, 'Answer_Text' => 'أ', 'Iscorrect' => true, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'ب', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'ت', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'ث', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($question->Question_Text, 'حرف "أ"')) {
                $answersData = [
                    ['question_id' => $question->id, 'Answer_Text' => 'ب', 'Iscorrect' => true, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'أ', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'ج', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'د', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($question->Question_Text, 'أسد')) {
                $answersData = [
                    ['question_id' => $question->id, 'Answer_Text' => 'أ', 'Iscorrect' => true, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'س', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'د', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'ل', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($question->Question_Text, '2 + 3')) {
                $answersData = [
                    ['question_id' => $question->id, 'Answer_Text' => '5', 'Iscorrect' => true, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => '4', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => '6', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => '7', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($question->Question_Text, 'أربع تفاحات')) {
                $answersData = [
                    ['question_id' => $question->id, 'Answer_Text' => '3', 'Iscorrect' => true, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => '4', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => '5', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => '2', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($question->Question_Text, 'first letter of the English alphabet')) {
                $answersData = [
                    ['question_id' => $question->id, 'Answer_Text' => 'A', 'Iscorrect' => true, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'B', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'C', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'Z', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                ];
            } elseif (str_contains($question->Question_Text, 'première lettre')) {
                $answersData = [
                    ['question_id' => $question->id, 'Answer_Text' => 'A', 'Iscorrect' => true, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'B', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'C', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'Z', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                ];
            } else {
                // إجابات افتراضية
                $answersData = [
                    ['question_id' => $question->id, 'Answer_Text' => 'الإجابة الصحيحة', 'Iscorrect' => true, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'إجابة خاطئة ١', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'إجابة خاطئة ٢', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                    ['question_id' => $question->id, 'Answer_Text' => 'إجابة خاطئة ٣', 'Iscorrect' => false, 'sound' => null, 'image' => null],
                ];
            }

            foreach ($answersData as $answer) {
                Answer::create($answer);
            }
        }
    }
}
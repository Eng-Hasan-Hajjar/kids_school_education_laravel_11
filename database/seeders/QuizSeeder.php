<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\Quiz;
use Illuminate\Database\Seeder;

class QuizSeeder extends Seeder
{
    /**
     * Run the migrations.
     */
    public function run(): void
    {
        $units = Unit::all();

        foreach ($units as $unit) {
            $quizzesData = [];

            if (str_contains($unit->Unit_Title, 'الحروف')) {
                $quizzesData = [
                    ['unit_id' => $unit->id, 'Quiz_Title' => 'اختبار الحروف الهجائية'],
                    ['unit_id' => $unit->id, 'Quiz_Title' => 'اختبار سريع: الحروف'],
                ];
            } elseif (str_contains($unit->Unit_Title, 'الجمع')) {
                $quizzesData = [
                    ['unit_id' => $unit->id, 'Quiz_Title' => 'اختبار الجمع البسيط'],
                ];
            } elseif (str_contains($unit->Unit_Title, 'English')) {
                $quizzesData = [
                    ['unit_id' => $unit->id, 'Quiz_Title' => 'English Letters Quiz'],
                    ['unit_id' => $unit->id, 'Quiz_Title' => 'Quick Review Quiz'],
                ];
            } elseif (str_contains($unit->Unit_Title, 'Alphabet français')) {
                $quizzesData = [
                    ['unit_id' => $unit->id, 'Quiz_Title' => 'Quiz des lettres françaises'],
                ];
            } else {
                $quizzesData = [
                    ['unit_id' => $unit->id, 'Quiz_Title' => 'اختبار الوحدة'],
                ];
            }

            foreach ($quizzesData as $quiz) {
                Quiz::create($quiz);
            }
        }
    }
}
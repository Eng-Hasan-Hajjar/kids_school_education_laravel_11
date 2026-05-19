@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">{{ $unit->Unit_Title }}</h1>

    <div class="card">

        <div class="card-body text-right">

            <!-- Section -->
            <p>
                <strong>القسم:</strong>
                {{ $unit->section->Section_Title ?? 'غير متوفر' }}
            </p>

            <!-- Created At -->
            <p>
                <strong>تاريخ الإنشاء:</strong>
                {{ $unit->created_at->format('d/m/Y H:i') }}
            </p>

            <!-- Updated At -->
            <p>
                <strong>آخر تحديث:</strong>
                {{ $unit->updated_at->format('d/m/Y H:i') }}
            </p>

            <!-- Lessons -->
            @if($unit->lessons->count() > 0)
                <h3 class="mt-3 text-right">الدروس</h3>

                <ul class="text-right pr-3">
                    @foreach($unit->lessons as $lesson)
                        <li>{{ $lesson->Lesson_Title }}</li>
                    @endforeach
                </ul>
            @endif

            <!-- Quizzes -->
            @if($unit->quizzes->count() > 0)
                <h3 class="mt-3 text-right">الاختبارات</h3>

                <ul class="text-right pr-3">
                    @foreach($unit->quizzes as $quiz)
                        <li>{{ $quiz->Quiz_Title ?? $quiz->title }}</li>
                    @endforeach
                </ul>
            @endif

        </div>

    </div>

    <!-- Buttons -->
    <div class="mt-3 text-right">

        <a href="{{ route('units.edit', $unit->id) }}" class="btn btn-warning ml-1">
            تعديل
        </a>

        <a href="{{ route('units.index') }}" class="btn btn-secondary">
            العودة إلى الوحدات
        </a>

    </div>

</div>
@endsection
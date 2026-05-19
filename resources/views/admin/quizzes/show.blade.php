@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">{{ $quiz->Quiz_Title }}</h1>

    <div class="card">

        <div class="card-body text-right">

            <!-- Unit -->
            <p>
                <strong>الوحدة:</strong>
                {{ $quiz->unit->Unit_Title ?? 'غير متوفر' }}
            </p>

            <!-- Created At -->
            <p>
                <strong>تاريخ الإنشاء:</strong>
                {{ $quiz->created_at->format('d/m/Y H:i') }}
            </p>

            <!-- Updated At -->
            <p>
                <strong>آخر تحديث:</strong>
                {{ $quiz->updated_at->format('d/m/Y H:i') }}
            </p>

            <!-- Questions -->
            @if($quiz->questions->count() > 0)

                <h3 class="mt-3 text-right">الأسئلة</h3>

                <ul class="text-right pr-3">
                    @foreach($quiz->questions as $question)
                        <li>
                            {{ $question->Question_Text }}
                        </li>
                    @endforeach
                </ul>

            @else
                <p class="text-muted">لا توجد أسئلة مرتبطة بهذا الاختبار.</p>
            @endif

        </div>

    </div>

    <!-- Buttons -->
    <div class="mt-3 text-right">

        <a href="{{ route('quizzes.edit', $quiz->id) }}" class="btn btn-warning ml-1">
            تعديل
        </a>

        <a href="{{ route('quizzes.index') }}" class="btn btn-secondary">
            العودة إلى الاختبارات
        </a>

    </div>

</div>
@endsection
@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">{{ $question->Question_Text }}</h1>

    <div class="card">

        <div class="card-body text-right">

            <!-- Quiz -->
            <p>
                <strong>الاختبار:</strong>
                {{ $question->quiz->Quiz_Title ?? 'غير متوفر' }}
            </p>

            <!-- Question Text -->
            <p>
                <strong>نص السؤال:</strong>
                {{ $question->Question_Text }}
            </p>

            <!-- Sound -->
            <p>
                <strong>الصوت:</strong>

                @if($question->sound)
                    <div class="mt-2">
                        <audio controls style="width: 100%;">
                            <source src="{{ asset($question->sound) }}" type="audio/mpeg">
                            متصفحك لا يدعم تشغيل الصوت
                        </audio>
                    </div>
                @else
                    <span class="text-muted">غير متوفر</span>
                @endif
            </p>

            <!-- Image -->
            <p>
                <strong>الصورة:</strong>

                @if($question->image)
                    <div class="mt-2">
                        <img src="{{ asset($question->image) }}"
                             width="300"
                             class="img-thumbnail"
                             alt="صورة السؤال">
                    </div>
                @else
                    <span class="text-muted">غير متوفر</span>
                @endif
            </p>

            <!-- Dates -->
            <p>
                <strong>تاريخ الإنشاء:</strong>
                {{ $question->created_at->format('d/m/Y H:i') }}
            </p>

            <p>
                <strong>آخر تحديث:</strong>
                {{ $question->updated_at->format('d/m/Y H:i') }}
            </p>

        </div>

    </div>

    <!-- Buttons -->
    <div class="mt-3 text-right">

        <a href="{{ route('questions.edit', $question->id) }}" class="btn btn-warning ml-1">
            تعديل
        </a>

        <a href="{{ route('questions.index') }}" class="btn btn-secondary">
            العودة إلى الأسئلة
        </a>

    </div>

</div>
@endsection
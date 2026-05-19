@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">{{ $answer->Answer_Text }}</h1>

    <div class="card">

        <div class="card-body text-right">

            <!-- Question -->
            <p>
                <strong>السؤال:</strong>
                {{ $answer->question->Question_Text ?? 'غير متوفر' }}
            </p>

            <!-- Answer Text -->
            <p>
                <strong>نص الإجابة:</strong>
                {{ $answer->Answer_Text }}
            </p>

            <!-- Correct -->
            <p>
                <strong>إجابة صحيحة:</strong>
                {{ $answer->Iscorrect ? 'نعم' : 'لا' }}
            </p>

            <!-- Sound -->
            <p>
                <strong>الصوت:</strong>

                @if($answer->sound)
                    <div class="mt-2">
                        <audio controls style="width: 100%;">
                            <source src="{{ asset($answer->sound) }}" type="audio/mpeg">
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

                @if($answer->image)
                    <div class="mt-2">
                        <img src="{{ asset($answer->image) }}"
                             width="300"
                             class="img-thumbnail"
                             alt="صورة الإجابة">
                    </div>
                @else
                    <span class="text-muted">غير متوفر</span>
                @endif
            </p>

            <!-- Dates -->
            <p>
                <strong>تاريخ الإنشاء:</strong>
                {{ $answer->created_at->format('d/m/Y H:i') }}
            </p>

            <p>
                <strong>آخر تحديث:</strong>
                {{ $answer->updated_at->format('d/m/Y H:i') }}
            </p>

        </div>

    </div>

    <!-- Buttons -->
    <div class="mt-3 text-right">

        <a href="{{ route('answers.edit', $answer->id) }}" class="btn btn-warning ml-1">
            تعديل
        </a>

        <a href="{{ route('answers.index') }}" class="btn btn-secondary">
            العودة إلى الإجابات
        </a>

    </div>

</div>
@endsection
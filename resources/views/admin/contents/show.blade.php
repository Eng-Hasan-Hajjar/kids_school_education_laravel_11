@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">{{ $content->Text }}</h1>

    <div class="card">

        <div class="card-body text-right">

            <!-- Lesson -->
            <p>
                <strong>الدرس:</strong>
                {{ $content->lesson->Lesson_Title ?? 'غير متوفر' }}
            </p>

            <!-- Sound -->
            <p>
                <strong>الصوت:</strong>

                @if($content->sound)
                    <div class="mt-2">
                        <audio controls style="width: 100%;">
                            <source src="{{ asset($content->sound) }}" type="audio/mpeg">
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

                @if($content->image)
                    <div class="mt-2">
                        <img src="{{ asset($content->image) }}"
                             width="300"
                             class="img-thumbnail"
                             alt="صورة المحتوى">
                    </div>
                @else
                    <span class="text-muted">غير متوفر</span>
                @endif
            </p>

            <!-- Text -->
            <p>
                <strong>النص:</strong>
                {{ $content->Text }}
            </p>

            <!-- Dates -->
            <p>
                <strong>تاريخ الإنشاء:</strong>
                {{ $content->created_at->format('d/m/Y H:i') }}
            </p>

            <p>
                <strong>آخر تحديث:</strong>
                {{ $content->updated_at->format('d/m/Y H:i') }}
            </p>

        </div>

    </div>

    <!-- Buttons -->
    <div class="mt-3 text-right">

        <a href="{{ route('contents.edit', $content->id) }}" class="btn btn-warning ml-1">
            تعديل
        </a>

        <a href="{{ route('contents.index') }}" class="btn btn-secondary">
            العودة إلى المحتويات
        </a>

    </div>

</div>
@endsection
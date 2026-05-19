@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">{{ $lesson->Lesson_Title }}</h1>

    <div class="card">

        <div class="card-body text-right">

            <!-- Unit -->
            <p>
                <strong>الوحدة:</strong>
                {{ $lesson->unit->Unit_Title ?? 'غير متوفر' }}
            </p>

            <!-- Created At -->
            <p>
                <strong>تاريخ الإنشاء:</strong>
                {{ $lesson->created_at->format('d/m/Y H:i') }}
            </p>

            <!-- Updated At -->
            <p>
                <strong>آخر تحديث:</strong>
                {{ $lesson->updated_at->format('d/m/Y H:i') }}
            </p>

            <!-- Contents -->
            @if($lesson->contents->count() > 0)
                <h3 class="mt-3 text-right">المحتويات</h3>

                <ul class="text-right pr-3">
                    @foreach($lesson->contents as $content)
                        <li>
                            {{ $content->Text ?? $content->title ?? 'غير متوفر' }}
                        </li>
                    @endforeach
                </ul>
            @endif

        </div>

    </div>

    <!-- Buttons -->
    <div class="mt-3 text-right">

        <a href="{{ route('lessons.edit', $lesson->id) }}" class="btn btn-warning ml-1">
            تعديل
        </a>

        <a href="{{ route('lessons.index') }}" class="btn btn-secondary">
            العودة إلى الدروس
        </a>

    </div>

</div>
@endsection
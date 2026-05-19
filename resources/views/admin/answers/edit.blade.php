@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">تعديل الإجابة</h1>

    @if (session('error'))
        <div class="alert alert-danger text-right">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('answers.update', $answer->id) }}" method="POST" enctype="multipart/form-data" class="text-right">
        @csrf
        @method('PUT')

        <!-- Question -->
        <div class="form-group mb-3">
            <label for="question_id">السؤال</label>

            <select name="question_id"
                    id="question_id"
                    class="form-control text-right @error('question_id') is-invalid @enderror">

                <option value="">اختر السؤال</option>

                @foreach($questions as $question)
                    <option value="{{ $question->id }}"
                        {{ old('question_id', $answer->question_id) == $question->id ? 'selected' : '' }}>
                        {{ $question->Question_Text }}
                    </option>
                @endforeach

            </select>

            @error('question_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Answer Text -->
        <div class="form-group mb-3">
            <label for="Answer_Text">نص الإجابة</label>

            <textarea name="Answer_Text"
                      id="Answer_Text"
                      class="form-control text-right @error('Answer_Text') is-invalid @enderror">{{ old('Answer_Text', $answer->Answer_Text) }}</textarea>

            @error('Answer_Text')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Is Correct -->
        <div class="form-group mb-3">
            <label for="Iscorrect">إجابة صحيحة؟</label>

            <select name="Iscorrect"
                    id="Iscorrect"
                    class="form-control text-right @error('Iscorrect') is-invalid @enderror">

                <option value="1" {{ old('Iscorrect', $answer->Iscorrect) == 1 ? 'selected' : '' }}>نعم</option>
                <option value="0" {{ old('Iscorrect', $answer->Iscorrect) == 0 ? 'selected' : '' }}>لا</option>

            </select>

            @error('Iscorrect')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Sound -->
        <div class="form-group mb-3">
            <label for="sound">الصوت</label>

            @if($answer->sound)
                <div class="mb-2">
                    <audio controls style="width: 100%;">
                        <source src="{{ asset($answer->sound) }}" type="audio/mpeg">
                        متصفحك لا يدعم تشغيل الصوت
                    </audio>

                    <div class="text-muted mt-1">
                        الملف الحالي: {{ basename($answer->sound) }}
                    </div>
                </div>
            @endif

            <input type="file"
                   name="sound"
                   id="sound"
                   class="form-control @error('sound') is-invalid @enderror"
                   accept="audio/*">

            @error('sound')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Image -->
        <div class="form-group mb-3">
            <label for="image">الصورة</label>

            @if($answer->image)
                <div class="mb-2">
                    <img src="{{ asset($answer->image) }}"
                         width="150"
                         class="img-thumbnail"
                         alt="الصورة الحالية">

                    <div class="text-muted mt-1">
                        الصورة الحالية: {{ basename($answer->image) }}
                    </div>
                </div>
            @endif

            <input type="file"
                   name="image"
                   id="image"
                   class="form-control @error('image') is-invalid @enderror"
                   accept="image/*">

            @error('image')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-primary">
            تحديث الإجابة
        </button>

        <a href="{{ route('answers.index') }}" class="btn btn-secondary">
            إلغاء
        </a>

    </form>

</div>
@endsection
@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">إنشاء سؤال جديد</h1>

    @if (session('error'))
        <div class="alert alert-danger text-right">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('questions.store') }}" method="POST" enctype="multipart/form-data" class="text-right">
        @csrf

        <!-- Quiz -->
        <div class="form-group mb-3">
            <label for="quiz_id">الاختبار</label>

            <select name="quiz_id"
                    id="quiz_id"
                    class="form-control text-right @error('quiz_id') is-invalid @enderror">

                <option value="">اختر الاختبار</option>

                @foreach($quizzes as $quiz)
                    <option value="{{ $quiz->id }}"
                        {{ old('quiz_id') == $quiz->id ? 'selected' : '' }}>
                        {{ $quiz->Quiz_Title }}
                    </option>
                @endforeach

            </select>

            @error('quiz_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Question Text -->
        <div class="form-group mb-3">
            <label for="Question_Text">نص السؤال</label>

            <textarea name="Question_Text"
                      id="Question_Text"
                      class="form-control text-right @error('Question_Text') is-invalid @enderror">{{ old('Question_Text') }}</textarea>

            @error('Question_Text')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Sound -->
        <div class="form-group mb-3">
            <label for="sound">الصوت</label>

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
            إنشاء السؤال
        </button>

        <a href="{{ route('questions.index') }}" class="btn btn-secondary">
            إلغاء
        </a>

    </form>

</div>
@endsection
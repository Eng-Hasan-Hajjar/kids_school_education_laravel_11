@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">إنشاء محتوى جديد</h1>

    @if (session('error'))
        <div class="alert alert-danger text-right">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('contents.store') }}" method="POST" enctype="multipart/form-data" class="text-right">
        @csrf

        <!-- Lesson -->
        <div class="form-group mb-3">
            <label for="lesson_id">الدرس</label>

            <select name="lesson_id"
                    id="lesson_id"
                    class="form-control text-right @error('lesson_id') is-invalid @enderror">

                <option value="">اختر الدرس</option>

                @foreach($lessons as $lesson)
                    <option value="{{ $lesson->id }}"
                        {{ old('lesson_id') == $lesson->id ? 'selected' : '' }}>
                        {{ $lesson->Lesson_Title }}
                    </option>
                @endforeach

            </select>

            @error('lesson_id')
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

        <!-- Text -->
        <div class="form-group mb-3">
            <label for="Text">النص</label>

            <textarea name="Text"
                      id="Text"
                      class="form-control text-right @error('Text') is-invalid @enderror">{{ old('Text') }}</textarea>

            @error('Text')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-primary">
            إنشاء المحتوى
        </button>

        <a href="{{ route('contents.index') }}" class="btn btn-secondary">
            إلغاء
        </a>

    </form>

</div>
@endsection
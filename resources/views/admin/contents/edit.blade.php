@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">تعديل المحتوى</h1>

    @if (session('error'))
        <div class="alert alert-danger text-right">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('contents.update', $content->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="text-right">

        @csrf
        @method('PUT')

        <!-- Lesson -->
        <div class="form-group mb-3">
            <label for="lesson_id">الدرس</label>

            <select name="lesson_id"
                    id="lesson_id"
                    class="form-control text-right @error('lesson_id') is-invalid @enderror">

                <option value="">اختر الدرس</option>

                @foreach($lessons as $lesson)
                    <option value="{{ $lesson->id }}"
                        {{ old('lesson_id', $content->lesson_id) == $lesson->id ? 'selected' : '' }}>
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

            @if($content->sound)
                <div class="mb-2">
                    <audio controls style="width: 100%;">
                        <source src="{{ asset($content->sound) }}" type="audio/mpeg">
                        متصفحك لا يدعم تشغيل الصوت
                    </audio>

                    <div class="text-muted mt-1">
                        الملف الحالي: {{ basename($content->sound) }}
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

            @if($content->image)
                <div class="mb-2">
                    <img src="{{ asset($content->image) }}"
                         width="150"
                         class="img-thumbnail"
                         alt="الصورة الحالية">

                    <div class="text-muted mt-1">
                        الصورة الحالية: {{ basename($content->image) }}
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

        <!-- Text -->
        <div class="form-group mb-3">
            <label for="Text">النص</label>

            <textarea name="Text"
                      id="Text"
                      class="form-control text-right @error('Text') is-invalid @enderror">{{ old('Text', $content->Text) }}</textarea>

            @error('Text')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-primary">
            تحديث المحتوى
        </button>

        <a href="{{ route('contents.index') }}" class="btn btn-secondary">
            إلغاء
        </a>

    </form>

</div>
@endsection
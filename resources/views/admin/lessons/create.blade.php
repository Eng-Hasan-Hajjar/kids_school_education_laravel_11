@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">إنشاء درس جديد</h1>

    <form action="{{ route('lessons.store') }}" method="POST" class="text-right">
        @csrf

        <!-- Lesson Title -->
        <div class="form-group mb-3">
            <label for="Lesson_Title">عنوان الدرس</label>

            <input type="text"
                   name="Lesson_Title"
                   class="form-control text-right @error('Lesson_Title') is-invalid @enderror"
                   value="{{ old('Lesson_Title') }}">

            @error('Lesson_Title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Unit -->
        <div class="form-group mb-3">
            <label for="unit_id">الوحدة</label>

            <select name="unit_id"
                    class="form-control text-right @error('unit_id') is-invalid @enderror">

                <option value="">اختر الوحدة</option>

                @foreach($units as $unit)
                    <option value="{{ $unit->id }}"
                        {{ old('unit_id') == $unit->id ? 'selected' : '' }}>
                        {{ $unit->Unit_Title }}
                    </option>
                @endforeach

            </select>

            @error('unit_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-primary">
            إنشاء الدرس
        </button>

    </form>

</div>
@endsection
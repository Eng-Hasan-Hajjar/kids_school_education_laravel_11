@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">تعديل القسم</h1>

    @if (session('error'))
        <div class="alert alert-danger text-right">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('sections.update', $section->id) }}"
          method="POST"
          class="text-right">

        @csrf
        @method('PUT')

        <!-- Section Title -->
        <div class="form-group mb-3">
            <label for="Section_Title">عنوان القسم</label>

            <input type="text"
                   name="Section_Title"
                   id="Section_Title"
                   class="form-control text-right @error('Section_Title') is-invalid @enderror"
                   value="{{ old('Section_Title', $section->Section_Title) }}">

            @error('Section_Title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Section Description -->
        <div class="form-group mb-3">
            <label for="Section_Description">وصف القسم</label>

            <textarea name="Section_Description"
                      id="Section_Description"
                      class="form-control text-right @error('Section_Description') is-invalid @enderror">{{ old('Section_Description', $section->Section_Description) }}</textarea>

            @error('Section_Description')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-primary">
            تحديث القسم
        </button>

        <a href="{{ route('sections.index') }}" class="btn btn-secondary">
            إلغاء
        </a>

    </form>

</div>
@endsection
@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">إنشاء وحدة جديدة</h1>

    <form action="{{ route('units.store') }}" method="POST" class="text-right">
        @csrf

        <!-- Unit Title -->
        <div class="form-group mb-3">
            <label for="Unit_Title">عنوان الوحدة</label>

            <input type="text"
                   name="Unit_Title"
                   class="form-control text-right @error('Unit_Title') is-invalid @enderror"
                   value="{{ old('Unit_Title') }}">

            @error('Unit_Title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Section -->
        <div class="form-group mb-3">
            <label for="section_id">القسم</label>

            <select name="section_id"
                    class="form-control text-right @error('section_id') is-invalid @enderror">

                <option value="">اختر القسم</option>

                @foreach($sections as $section)
                    <option value="{{ $section->id }}"
                        {{ old('section_id') == $section->id ? 'selected' : '' }}>
                        {{ $section->Section_Title }}
                    </option>
                @endforeach

            </select>

            @error('section_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-primary">
            إنشاء الوحدة
        </button>

    </form>

</div>
@endsection
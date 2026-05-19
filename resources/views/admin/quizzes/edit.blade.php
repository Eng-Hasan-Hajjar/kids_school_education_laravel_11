@extends('admin.layouts.app')

@section('content')
    <div class="container">
        <h1>Edit Quiz</h1>
        
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('quizzes.update', $quiz->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="form-group mb-3">
                <label for="unit_id">Unit</label>
                <select name="unit_id" id="unit_id" class="form-control @error('unit_id') is-invalid @enderror">
                    <option value="">Select Unit</option>
                    @foreach($units as $unit)
                        <option value="{{ $unit->id }}" {{ old('unit_id', $quiz->unit_id) == $unit->id ? 'selected' : '' }}>{{ $unit->Unit_Title }}</option>
                    @endforeach
                </select>
                @error('unit_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-group mb-3">
                <label for="Quiz_Title">Quiz Title</label>
                <input type="text" name="Quiz_Title" id="Quiz_Title" class="form-control @error('Quiz_Title') is-invalid @enderror" value="{{ old('Quiz_Title', $quiz->Quiz_Title) }}">
                @error('Quiz_Title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update Quiz</button>
            <a href="{{ route('quizzes.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
@endsection@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">تعديل الاختبار</h1>

    @if (session('error'))
        <div class="alert alert-danger text-right">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('quizzes.update', $quiz->id) }}"
          method="POST"
          class="text-right">

        @csrf
        @method('PUT')

        <!-- Unit -->
        <div class="form-group mb-3">
            <label for="unit_id">الوحدة</label>

            <select name="unit_id"
                    id="unit_id"
                    class="form-control text-right @error('unit_id') is-invalid @enderror">

                <option value="">اختر الوحدة</option>

                @foreach($units as $unit)
                    <option value="{{ $unit->id }}"
                        {{ old('unit_id', $quiz->unit_id) == $unit->id ? 'selected' : '' }}>
                        {{ $unit->Unit_Title }}
                    </option>
                @endforeach

            </select>

            @error('unit_id')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Quiz Title -->
        <div class="form-group mb-3">
            <label for="Quiz_Title">عنوان الاختبار</label>

            <input type="text"
                   name="Quiz_Title"
                   id="Quiz_Title"
                   class="form-control text-right @error('Quiz_Title') is-invalid @enderror"
                   value="{{ old('Quiz_Title', $quiz->Quiz_Title) }}">

            @error('Quiz_Title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>

        <!-- Buttons -->
        <button type="submit" class="btn btn-primary">
            تحديث الاختبار
        </button>

        <a href="{{ route('quizzes.index') }}" class="btn btn-secondary">
            إلغاء
        </a>

    </form>

</div>
@endsection
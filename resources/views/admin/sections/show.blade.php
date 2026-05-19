@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">{{ $section->Section_Title }}</h1>

    <div class="card">

        <div class="card-body text-right">

            <!-- Description -->
            <p>
                <strong>الوصف:</strong>
                {{ $section->Section_Description }}
            </p>

            <!-- Created At -->
            <p>
                <strong>تاريخ الإنشاء:</strong>
                {{ $section->created_at->format('d/m/Y H:i') }}
            </p>

            <!-- Updated At -->
            <p>
                <strong>آخر تحديث:</strong>
                {{ $section->updated_at->format('d/m/Y H:i') }}
            </p>

            <!-- Units -->
            @if($section->units->count() > 0)
                <h3 class="mt-3 text-right">الوحدات</h3>

                <ul class="text-right pr-3">
                    @foreach($section->units as $unit)
                        <li>{{ $unit->Unit_Title }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">لا توجد وحدات مرتبطة بهذا القسم.</p>
            @endif

            <!-- Users -->
            @if($section->users->count() > 0)
                <h3 class="mt-3 text-right">المستخدمون المرتبطون</h3>

                <ul class="text-right pr-3">
                    @foreach($section->users as $user)
                        <li>{{ $user->name ?? 'غير متوفر' }}</li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">لا يوجد مستخدمون مرتبطون بهذا القسم.</p>
            @endif

        </div>

    </div>

    <!-- Buttons -->
    <div class="mt-3 text-right">

        <a href="{{ route('sections.edit', $section->id) }}" class="btn btn-warning ml-1">
            تعديل
        </a>

        <a href="{{ route('sections.index') }}" class="btn btn-secondary">
            العودة إلى الأقسام
        </a>

    </div>

</div>
@endsection
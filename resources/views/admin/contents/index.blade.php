@extends('admin.layouts.app')

@section('content')

<div class="container" dir="rtl" style="text-align: right;">

    <h1 class="mb-3">إدارة المحتوى</h1>

    <a href="{{ route('contents.create') }}" class="btn btn-primary mb-3">
        <i class="fas fa-plus-circle ml-1"></i> إنشاء محتوى جديد
    </a>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show text-right">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show text-right">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            {{ session('error') }}
        </div>
    @endif

    <table class="table table-bordered table-hover text-right">

        <thead class="thead-dark">
            <tr>
                <th>النص</th>
                <th>الدرس</th>
                <th>الصورة</th>
                <th>الصوت</th>
                <th>الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @forelse($contents as $content)
                <tr>
                    <td class="align-middle">{{ $content->Text }}</td>

                    <td class="align-middle">
                        {{ $content->lesson->Lesson_Title ?? 'غير متوفر' }}
                    </td>

                    <td class="align-middle text-center">
                        @if($content->image)
                            <img src="{{ asset($content->image) }}" class="rounded-circle" width="40" height="40" alt="صورة">
                        @else
                            <span class="text-muted">غير متوفر</span>
                        @endif
                    </td>

                    <td class="align-middle">
                        @if($content->sound)
                            <audio controls style="width: 150px;">
                                <source src="{{ asset($content->sound) }}" type="audio/mpeg">
                                المتصفح لا يدعم تشغيل الصوت
                            </audio>
                        @else
                            <span class="text-muted">غير متوفر</span>
                        @endif
                    </td>

                    <td class="align-middle">

                        <a href="{{ route('contents.show', $content->id) }}"
                           class="btn btn-info btn-sm ml-1">
                            <i class="fas fa-eye"></i> عرض
                        </a>

                        <a href="{{ route('contents.edit', $content->id) }}"
                           class="btn btn-warning btn-sm ml-1">
                            <i class="fas fa-edit"></i> تعديل
                        </a>

                        <form action="{{ route('contents.destroy', $content->id) }}"
                              method="POST"
                              style="display:inline-block;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                    class="btn btn-danger btn-sm"
                                    onclick="return confirm('هل أنت متأكد من الحذف؟')">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </form>

                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        لا يوجد محتوى حالياً
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

    <div class="d-flex justify-content-center">
        {{ $contents->links() }}
    </div>

</div>

@endsection
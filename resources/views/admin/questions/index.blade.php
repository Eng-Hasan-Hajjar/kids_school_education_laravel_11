@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">إدارة الأسئلة</h1>

    <a href="{{ route('questions.create') }}" class="btn btn-primary mb-3 float-right">
        <i class="fas fa-plus-circle ml-1"></i> إنشاء سؤال جديد
    </a>

    <div class="clearfix"></div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible text-right">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible text-right">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            {{ session('error') }}
        </div>
    @endif

    <table class="table table-bordered table-hover text-right">

        <thead class="thead-dark">
            <tr>
                <th class="text-right">نص السؤال</th>
                <th class="text-right">الاختبار</th>
                <th class="text-right">الصورة</th>
                <th class="text-right">الصوت</th>
                <th class="text-right">الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @forelse($questions as $question)
                <tr>

                    <td class="align-middle text-right">
                        {{ $question->Question_Text }}
                    </td>

                    <td class="align-middle text-right">
                        {{ $question->quiz->Quiz_Title ?? 'غير متوفر' }}
                    </td>

                    <td class="align-middle text-center">
                        @if($question->image)
                            <img src="{{ asset($question->image) }}" class="img-circle" width="40" height="40" alt="صورة السؤال">
                        @else
                            <span class="text-muted">غير متوفر</span>
                        @endif
                    </td>

                    <td class="align-middle text-center">
                        @if($question->sound)
                            <audio controls style="width: 150px;">
                                <source src="{{ asset($question->sound) }}" type="audio/mpeg">
                                متصفحك لا يدعم تشغيل الصوت
                            </audio>
                        @else
                            <span class="text-muted">غير متوفر</span>
                        @endif
                    </td>

                    <td class="align-middle text-right">

                        <a href="{{ route('questions.show', $question->id) }}" class="btn btn-info btn-sm ml-1" title="عرض">
                            <i class="fas fa-eye ml-1"></i> عرض
                        </a>

                        <a href="{{ route('questions.edit', $question->id) }}" class="btn btn-warning btn-sm ml-1" title="تعديل">
                            <i class="fas fa-edit ml-1"></i> تعديل
                        </a>

                        <form action="{{ route('questions.destroy', $question->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('هل أنت متأكد من حذف هذا السؤال؟')"
                                title="حذف">
                                <i class="fas fa-trash ml-1"></i> حذف
                            </button>
                        </form>

                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        لا توجد أسئلة متاحة حالياً
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

    <div class="text-right">
        {{ $questions->links() }}
    </div>

</div>
@endsection
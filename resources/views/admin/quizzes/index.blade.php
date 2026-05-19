@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">إدارة الاختبارات</h1>

    <a href="{{ route('quizzes.create') }}" class="btn btn-primary mb-3 float-right">
        <i class="fas fa-plus-circle ml-1"></i> إنشاء اختبار جديد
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
                <th class="text-right">العنوان</th>
                <th class="text-right">الوحدة</th>
                <th class="text-right">الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @forelse($quizzes as $quiz)
                <tr>
                    <td class="align-middle text-right">
                        {{ $quiz->Quiz_Title }}
                    </td>

                    <td class="align-middle text-right">
                        {{ $quiz->unit->Unit_Title ?? 'غير متوفر' }}
                    </td>

                    <td class="align-middle text-right">
                        <a href="{{ route('quizzes.show', $quiz->id) }}" class="btn btn-info btn-sm ml-1" title="عرض">
                            <i class="fas fa-eye ml-1"></i> عرض
                        </a>

                        <a href="{{ route('quizzes.edit', $quiz->id) }}" class="btn btn-warning btn-sm ml-1" title="تعديل">
                            <i class="fas fa-edit ml-1"></i> تعديل
                        </a>

                        <form action="{{ route('quizzes.destroy', $quiz->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('هل أنت متأكد من حذف هذا الاختبار؟')"
                                title="حذف">
                                <i class="fas fa-trash ml-1"></i> حذف
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center text-muted">
                        لا توجد اختبارات متاحة حالياً
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="text-right">
        {{ $quizzes->links() }}
    </div>

</div>
@endsection
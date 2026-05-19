@extends('admin.layouts.app')

@section('content')

<div class="container" dir="rtl" style="text-align: right;">

    <!-- عنوان الصفحة -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="mb-0">
            <i class="fas fa-book-reader ml-1 text-primary"></i>
            إدارة الدروس
        </h1>

        <a href="{{ route('lessons.create') }}" class="btn btn-primary">

            <i class="fas fa-plus-circle ml-1"></i>
            إضافة درس جديد

        </a>

    </div>

    <!-- رسائل النجاح -->
    @if (session('success'))

        <div class="alert alert-success alert-dismissible fade show" role="alert">

            <i class="fas fa-check-circle ml-1"></i>

            {{ session('success') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert"
                    aria-label="Close">

                <span aria-hidden="true">&times;</span>

            </button>

        </div>

    @endif

    <!-- رسائل الخطأ -->
    @if (session('error'))

        <div class="alert alert-danger alert-dismissible fade show" role="alert">

            <i class="fas fa-exclamation-triangle ml-1"></i>

            {{ session('error') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert"
                    aria-label="Close">

                <span aria-hidden="true">&times;</span>

            </button>

        </div>

    @endif

    <!-- فلترة الدروس -->
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-secondary text-white">

            <h5 class="mb-0">
                <i class="fas fa-filter ml-1"></i>
                فلترة الدروس حسب الوحدة
            </h5>

        </div>

        <div class="card-body">

            <form method="GET" action="{{ route('lessons.index') }}">

                <div class="row align-items-end">

                    <!-- اختيار الوحدة -->
                    <div class="col-md-6">

                        <label for="unit_id">
                            اختر الوحدة
                        </label>

                        <select name="unit_id"
                                id="unit_id"
                                class="form-control">

                            <option value="">
                                جميع الوحدات
                            </option>

                            @foreach($units as $unit)

                                <option value="{{ $unit->id }}"
                                    {{ request('unit_id') == $unit->id ? 'selected' : '' }}>

                                    {{ $unit->Unit_Title }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- زر الفلترة -->
                    <div class="col-md-3 mt-3 mt-md-0">

                        <button type="submit"
                                class="btn btn-secondary btn-block">

                            <i class="fas fa-search ml-1"></i>
                            تطبيق الفلتر

                        </button>

                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- جدول الدروس -->
    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">

            <h5 class="mb-0">
                <i class="fas fa-list-ul ml-1"></i>
                قائمة الدروس
            </h5>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0 text-center">

                    <thead class="thead-dark">

                        <tr>
                            <th width="35%">عنوان الدرس</th>
                            <th width="35%">الوحدة التابعة</th>
                            <th width="30%">الإجراءات</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($lessons as $lesson)

                            <tr>

                                <!-- عنوان الدرس -->
                                <td class="align-middle font-weight-bold">

                                    {{ $lesson->Lesson_Title }}

                                </td>

                                <!-- الوحدة -->
                                <td class="align-middle text-muted">

                                    {{ $lesson->unit->Unit_Title ?? 'غير محدد' }}

                                </td>

                                <!-- الإجراءات -->
                                <td class="align-middle">

                                    <!-- عرض -->
                                    <a href="{{ route('lessons.show', $lesson->id) }}"
                                       class="btn btn-info btn-sm ml-1"
                                       title="عرض">

                                        <i class="fas fa-eye"></i>
                                        عرض

                                    </a>

                                    <!-- تعديل -->
                                    <a href="{{ route('lessons.edit', $lesson->id) }}"
                                       class="btn btn-warning btn-sm ml-1"
                                       title="تعديل">

                                        <i class="fas fa-edit"></i>
                                        تعديل

                                    </a>

                                    <!-- حذف -->
                                    <form action="{{ route('lessons.destroy', $lesson->id) }}"
                                          method="POST"
                                          style="display:inline;">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('هل أنت متأكد من حذف هذا الدرس؟')"
                                                title="حذف">

                                            <i class="fas fa-trash"></i>
                                            حذف

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3"
                                    class="text-center text-muted py-4">

                                    <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>

                                    لا توجد دروس متاحة حالياً.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>
    </div>

    <!-- روابط الصفحات -->
    <div class="mt-4 d-flex justify-content-center">

        {{ $lessons->links() }}

    </div>

</div>

@endsection
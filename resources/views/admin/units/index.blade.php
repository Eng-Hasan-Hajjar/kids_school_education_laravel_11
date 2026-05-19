@extends('admin.layouts.app')

@section('content')

<div class="container" dir="rtl" style="text-align: right;">

    <!-- عنوان الصفحة -->
    <div class="d-flex justify-content-between align-items-center mb-4">

        <h1 class="mb-0">
            <i class="fas fa-book-open ml-1 text-primary"></i>
            إدارة الوحدات
        </h1>

        <a href="{{ route('units.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle ml-1"></i>
            إضافة وحدة جديدة
        </a>

    </div>

    <!-- فلترة الوحدات -->
    <div class="card shadow-sm mb-4">

        <div class="card-header bg-secondary text-white">
            <h5 class="mb-0">
                <i class="fas fa-filter ml-1"></i>
                فلترة الوحدات حسب القسم
            </h5>
        </div>

        <div class="card-body">

            <form method="GET" action="{{ route('units.index') }}">

                <div class="row align-items-end">

                    <!-- اختيار القسم -->
                    <div class="col-md-6">

                        <label for="section_id">
                            اختر القسم
                        </label>

                        <select name="section_id"
                                id="section_id"
                                class="form-control">

                            <option value="">
                                جميع الأقسام
                            </option>

                            @foreach($sections as $section)

                                <option value="{{ $section->id }}"
                                    {{ request('section_id') == $section->id ? 'selected' : '' }}>

                                    {{ $section->Section_Title }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- زر الفلترة -->
                    <div class="col-md-3 mt-3 mt-md-0">

                        <button type="submit" class="btn btn-secondary btn-block">

                            <i class="fas fa-search ml-1"></i>
                            تطبيق الفلتر

                        </button>

                    </div>

                </div>

            </form>

        </div>
    </div>

    <!-- جدول الوحدات -->
    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                <i class="fas fa-list-ul ml-1"></i>
                قائمة الوحدات
            </h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0 text-center">

                    <thead class="thead-dark">

                        <tr>
                            <th width="35%">عنوان الوحدة</th>
                            <th width="35%">القسم التابع</th>
                            <th width="30%">الإجراءات</th>
                        </tr>

                    </thead>

                    <tbody>

                        @forelse($units as $unit)

                            <tr>

                                <!-- عنوان الوحدة -->
                                <td class="align-middle font-weight-bold">
                                    {{ $unit->Unit_Title }}
                                </td>

                                <!-- القسم -->
                                <td class="align-middle text-muted">

                                    {{ $unit->section->Section_Title ?? 'غير محدد' }}

                                </td>

                                <!-- الإجراءات -->
                                <td class="align-middle">

                                    <!-- عرض -->
                                    <a href="{{ route('units.show', $unit->id) }}"
                                       class="btn btn-info btn-sm ml-1">

                                        <i class="fas fa-eye"></i>
                                        عرض

                                    </a>

                                    <!-- تعديل -->
                                    <a href="{{ route('units.edit', $unit->id) }}"
                                       class="btn btn-warning btn-sm ml-1">

                                        <i class="fas fa-edit"></i>
                                        تعديل

                                    </a>

                                    <!-- حذف -->
                                    <form action="{{ route('units.destroy', $unit->id) }}"
                                          method="POST"
                                          style="display:inline;">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('هل أنت متأكد من حذف هذه الوحدة؟')">

                                            <i class="fas fa-trash"></i>
                                            حذف

                                        </button>

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center text-muted py-4">

                                    <i class="fas fa-folder-open fa-2x mb-2 d-block"></i>

                                    لا توجد وحدات متاحة حالياً.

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

        {{ $units->links() }}

    </div>

</div>

@endsection
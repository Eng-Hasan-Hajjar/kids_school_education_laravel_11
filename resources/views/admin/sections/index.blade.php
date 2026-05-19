@extends('admin.layouts.app')

@section('content')

<div class="container" dir="rtl" style="text-align: right;">

    <!-- عنوان الصفحة -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">
            <i class="fas fa-layer-group ml-1 text-primary"></i>
            إدارة الأقسام
        </h1>

        <a href="{{ route('sections.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle ml-1"></i>
            إضافة قسم جديد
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

    <!-- جدول الأقسام -->
    <div class="card shadow-sm">

        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">
                <i class="fas fa-list ml-1"></i>
                قائمة الأقسام
            </h5>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-hover mb-0 text-center">

                    <thead class="thead-dark">
                        <tr>
                            <th width="25%">عنوان القسم</th>
                            <th width="45%">الوصف</th>
                            <th width="30%">الإجراءات</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($sections as $section)

                            <tr>

                                <!-- عنوان القسم -->
                                <td class="align-middle font-weight-bold">
                                    {{ $section->Section_Title }}
                                </td>

                                <!-- الوصف -->
                                <td class="align-middle text-muted">
                                    {{ $section->Section_Description }}
                                </td>

                                <!-- الأزرار -->
                                <td class="align-middle">

                                    <!-- عرض -->
                                    <a href="{{ route('sections.show', $section->id) }}"
                                       class="btn btn-info btn-sm ml-1"
                                       title="عرض">

                                        <i class="fas fa-eye"></i>
                                        عرض
                                    </a>

                                    <!-- تعديل -->
                                    <a href="{{ route('sections.edit', $section->id) }}"
                                       class="btn btn-warning btn-sm ml-1"
                                       title="تعديل">

                                        <i class="fas fa-edit"></i>
                                        تعديل
                                    </a>

                                    <!-- حذف -->
                                    <form action="{{ route('sections.destroy', $section->id) }}"
                                          method="POST"
                                          style="display:inline;">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-danger btn-sm"
                                                onclick="return confirm('هل أنت متأكد من حذف هذا القسم؟')"
                                                title="حذف">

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

                                    لا توجد أقسام مضافة حالياً.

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
        {{ $sections->links() }}
    </div>

</div>

@endsection
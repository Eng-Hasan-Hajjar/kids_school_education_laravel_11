@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <h1 class="text-right">إدارة المستخدمين</h1>

    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3 float-right">
        <i class="fas fa-plus-circle ml-1"></i> إضافة مستخدم جديد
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
                <th class="text-right">الصورة الشخصية</th>
                <th class="text-right">الاسم</th>
                <th class="text-right">البريد الإلكتروني</th>
                <th class="text-right">الدور</th>
                <th class="text-right">الإجراءات</th>
            </tr>
        </thead>

        <tbody>
            @forelse($users as $user)
                <tr>

                    <td class="align-middle text-center">
                        @if($user->profile_image)
                            <img src="{{ asset($user->profile_image) }}" class="img-circle" width="40" height="40" alt="صورة المستخدم">
                        @else
                            <span class="text-muted">غير متوفر</span>
                        @endif
                    </td>

                    <td class="align-middle text-right">
                        {{ $user->name }}
                    </td>

                    <td class="align-middle text-right">
                        {{ $user->email }}
                    </td>

                    <td class="align-middle text-right">
                        {{ $user->roles->pluck('name')->implode(', ') }}
                    </td>

                    <td class="align-middle text-right">

                        <a href="{{ route('users.show', $user->id) }}" class="btn btn-info btn-sm ml-1" title="عرض">
                            <i class="fas fa-eye ml-1"></i> عرض
                        </a>

                        <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning btn-sm ml-1" title="تعديل">
                            <i class="fas fa-edit ml-1"></i> تعديل
                        </a>

                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')

                            <button type="submit"
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')"
                                title="حذف">
                                <i class="fas fa-trash ml-1"></i> حذف
                            </button>
                        </form>

                    </td>

                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        لا يوجد مستخدمون حالياً
                    </td>
                </tr>
            @endforelse
        </tbody>

    </table>

</div>
@endsection
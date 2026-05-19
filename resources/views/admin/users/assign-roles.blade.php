@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <div class="card shadow">

        <div class="card-header bg-primary text-white text-right">
            <h4 class="mb-0">
                <i class="fas fa-user-tag"></i>
                إدارة الأدوار للمستخدمين
            </h4>
        </div>

        <div class="card-body">

            {{-- رسائل النظام --}}
            @if(session('success'))
                <div class="alert alert-success text-right">
                    {{ session('success') }}
                </div>
            @elseif(session('error'))
                <div class="alert alert-danger text-right">
                    {{ session('error') }}
                </div>
            @endif

            <table class="table table-bordered text-right align-middle">

                <thead class="thead-dark">
                    <tr>
                        <th>المستخدم</th>
                        <th>الأدوار الحالية</th>
                        <th>إسناد دور جديد</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($users as $user)
                        <tr>

                            {{-- المستخدم --}}
                            <td class="align-middle">
                                {{ $user->name }}
                            </td>

                            {{-- الأدوار الحالية --}}
                            <td class="align-middle">
                                @forelse($user->roles as $role)
                                    <span class="badge bg-primary ml-1">
                                        {{ $role->name }}

                                        <form action="{{ route('user.remove.role', ['user' => $user->id, 'role' => $role->id]) }}"
                                              method="POST"
                                              style="display:inline-block;">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-danger btn-sm">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    </span>
                                @empty
                                    <span class="text-muted">لا يوجد أدوار</span>
                                @endforelse
                            </td>

                            {{-- إسناد دور --}}
                            <td class="align-middle">
                                <form action="{{ route('user.assign.role', $user->id) }}" method="POST">
                                    @csrf

                                    <div class="input-group">

                                        <select name="role_id" class="form-control">
                                            <option value="" disabled selected>اختر دورًا</option>
                                            @foreach($roles as $role)
                                                <option value="{{ $role->id }}">
                                                    {{ $role->name }}
                                                </option>
                                            @endforeach
                                        </select>

                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-check"></i>
                                            إسناد
                                        </button>

                                    </div>
                                </form>
                            </td>

                            {{-- إجراءات --}}
                            <td class="align-middle text-center text-muted">
                                —
                            </td>

                        </tr>
                    @endforeach
                </tbody>

            </table>

        </div>

    </div>

</div>
@endsection
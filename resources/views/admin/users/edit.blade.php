@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card">

                <div class="card-header text-right">
                    تعديل المستخدم
                </div>

                <div class="card-body text-right">

                    @if ($errors->any())
                        <div class="alert alert-danger text-right">
                            <strong>حدثت بعض المشاكل في البيانات المدخلة:</strong>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="form-group mb-3">
                            <label for="name">الاسم</label>
                            <input type="text"
                                   name="name"
                                   class="form-control text-right @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}"
                                   required>

                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="form-group mb-3">
                            <label for="email">البريد الإلكتروني</label>
                            <input type="email"
                                   name="email"
                                   class="form-control text-right @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}"
                                   required>

                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Password -->
                        <div class="form-group mb-3">
                            <label for="password">كلمة المرور (اتركه فارغاً إذا لم ترغب بالتغيير)</label>
                            <input type="password"
                                   name="password"
                                   class="form-control text-right @error('password') is-invalid @enderror">

                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div class="form-group mb-3">
                            <label for="password_confirmation">تأكيد كلمة المرور</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control text-right @error('password_confirmation') is-invalid @enderror">

                            @error('password_confirmation')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Role -->
                        <div class="form-group mb-3">
                            <label for="role">الدور</label>
                            <select name="role"
                                    class="form-control text-right @error('role') is-invalid @enderror"
                                    required>

                                @foreach($roles as $role)
                                    <option value="{{ $role->name }}"
                                        {{ old('role', $user->roles->pluck('name')->first()) == $role->name ? 'selected' : '' }}>
                                        {{ ucfirst($role->name) }}
                                    </option>
                                @endforeach

                            </select>

                            @error('role')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Profile Image -->
                        <div class="form-group mb-3">
                            <label for="profile_image">الصورة الشخصية</label>

                            @if($user->profile_image)
                                <div class="mb-2">
                                    <img src="{{ asset($user->profile_image) }}"
                                         width="120"
                                         class="img-thumbnail"
                                         alt="الصورة الحالية">
                                    <div class="text-muted mt-1">
                                        الصورة الحالية: {{ basename($user->profile_image) }}
                                    </div>
                                </div>
                            @endif

                            <input type="file"
                                   name="profile_image"
                                   id="profile_image"
                                   class="form-control @error('profile_image') is-invalid @enderror"
                                   accept="image/*">

                            @error('profile_image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Buttons -->
                        <button type="submit" class="btn btn-success">
                            تحديث المستخدم
                        </button>

                        <a href="{{ route('users.index') }}" class="btn btn-secondary">
                            إلغاء
                        </a>

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>
@endsection
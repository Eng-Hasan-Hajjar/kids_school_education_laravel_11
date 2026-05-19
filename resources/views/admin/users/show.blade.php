@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl">

    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card">

                <div class="card-header text-right">
                    تفاصيل المستخدم
                </div>

                <div class="card-body text-right">

                    <!-- Profile Image -->
                    <p>
                        <strong>الصورة الشخصية:</strong>
                        <br>

                        @if($user->profile_image)
                            <img src="{{ asset($user->profile_image) }}"
                                 width="200"
                                 class="img-thumbnail mt-2"
                                 alt="صورة المستخدم">
                        @else
                            <span class="text-muted">غير متوفر</span>
                        @endif
                    </p>

                    <!-- Name -->
                    <p>
                        <strong>الاسم:</strong>
                        {{ $user->name }}
                    </p>

                    <!-- Email -->
                    <p>
                        <strong>البريد الإلكتروني:</strong>
                        {{ $user->email }}
                    </p>

                    <!-- Role -->
                    <p>
                        <strong>الدور:</strong>
                        {{ $user->roles->pluck('name')->first() ?? 'غير متوفر' }}
                    </p>

                    <!-- Back Button -->
                    <a href="{{ route('users.index') }}" class="btn btn-primary">
                        العودة إلى المستخدمين
                    </a>

                </div>

            </div>

        </div>
    </div>

</div>
@endsection
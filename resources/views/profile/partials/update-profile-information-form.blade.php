@extends('admin.layouts.app')

@section('content')
<div class="container" dir="rtl" style="text-align: right;">

    <!-- معلومات الحساب -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-8">
            <div class="card shadow-sm">
                
                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user-circle ml-1"></i>
                        معلومات الحساب الشخصي
                    </h3>
                </div>

                <div class="card-body">

                    <p class="text-muted mb-4">
                        قم بتحديث معلومات حسابك والبريد الإلكتروني والصورة الشخصية وإيصال الدفع.
                    </p>

                    <!-- معاينة الصورة الشخصية -->
                    <div class="text-center mb-4">
                        @if(auth()->user()->profile_image)
                            <img 
                                src="{{ asset(auth()->user()->profile_image) }}" 
                                class="img-circle elevation-2 border"
                                width="90"
                                height="90"
                                alt="الصورة الشخصية"
                            >
                        @else
                            <span class="text-muted">
                                لا توجد صورة شخصية مرفوعة.
                            </span>
                        @endif
                    </div>

                    <!-- نموذج إرسال رابط التحقق -->
                    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                        @csrf
                    </form>

                    <!-- نموذج تحديث البيانات -->
                    <form method="post"
                          action="{{ route('profile.update') }}"
                          enctype="multipart/form-data">

                        @csrf
                        @method('patch')

                        <!-- الاسم -->
                        <div class="form-group">
                            <label for="name">الاسم الكامل</label>

                            <input
                                id="name"
                                name="name"
                                type="text"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name', $user->name) }}"
                                required
                                autofocus
                                autocomplete="name"
                            >

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- البريد الإلكتروني -->
                        <div class="form-group">
                            <label for="email">البريد الإلكتروني</label>

                            <input
                                id="email"
                                name="email"
                                type="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $user->email) }}"
                                required
                                autocomplete="username"
                            >

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())

                                <div class="mt-3">
                                    <p class="text-sm text-muted">

                                        البريد الإلكتروني غير موثّق.

                                        <button form="send-verification"
                                                class="btn btn-link p-0 text-primary">

                                            اضغط هنا لإعادة إرسال رابط التحقق

                                        </button>
                                    </p>

                                    @if (session('status') === 'verification-link-sent')
                                        <p class="text-success mt-2">
                                            تم إرسال رابط تحقق جديد إلى بريدك الإلكتروني.
                                        </p>
                                    @endif
                                </div>

                            @endif
                        </div>

                        <!-- الصورة الشخصية -->
                        <div class="form-group">
                            <label for="profile_image">
                                الصورة الشخصية
                            </label>

                            <input
                                type="file"
                                name="profile_image"
                                id="profile_image"
                                class="form-control @error('profile_image') is-invalid @enderror"
                                accept="image/*"
                            >

                            @error('profile_image')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            @if(auth()->user()->profile_image)
                                <img
                                    src="{{ asset(auth()->user()->profile_image) }}"
                                    class="mt-2 img-circle elevation-1 border"
                                    width="70"
                                    alt="الصورة الحالية"
                                >
                            @endif
                        </div>

                        <!-- إيصال الدفع -->
                        <div class="form-group">
                            <label for="payment_receipt">
                                إيصال الدفع
                            </label>

                            <input
                                type="file"
                                name="payment_receipt"
                                id="payment_receipt"
                                class="form-control @error('payment_receipt') is-invalid @enderror"
                                accept="image/*"
                            >

                            @error('payment_receipt')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                            @if(auth()->user()->payment_receipt)
                                <img
                                    src="{{ asset(auth()->user()->payment_receipt) }}"
                                    class="mt-2 img-circle elevation-1 border"
                                    width="70"
                                    alt="إيصال الدفع"
                                >
                            @endif
                        </div>

                        <!-- زر الحفظ -->
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save ml-1"></i>
                                حفظ التعديلات
                            </button>

                            @if (session('status') === 'profile-updated')
                                <span class="text-success mr-2">
                                    تم حفظ التعديلات بنجاح.
                                </span>
                            @endif
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- تغيير كلمة المرور -->
    <div class="row justify-content-center mb-4">
        <div class="col-md-8">

            <div class="card shadow-sm">

                <div class="card-header bg-primary text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-lock ml-1"></i>
                        تحديث كلمة المرور
                    </h3>
                </div>

                <div class="card-body">

                    <p class="text-muted mb-4">
                        تأكد من استخدام كلمة مرور قوية وطويلة لحماية حسابك.
                    </p>

                    <form method="post" action="{{ route('password.update') }}">

                        @csrf
                        @method('put')

                        <!-- كلمة المرور الحالية -->
                        <div class="form-group">
                            <label for="update_password_current_password">
                                كلمة المرور الحالية
                            </label>

                            <input
                                id="update_password_current_password"
                                name="current_password"
                                type="password"
                                class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                            >

                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- كلمة المرور الجديدة -->
                        <div class="form-group">
                            <label for="update_password_password">
                                كلمة المرور الجديدة
                            </label>

                            <input
                                id="update_password_password"
                                name="password"
                                type="password"
                                class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                            >

                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- تأكيد كلمة المرور -->
                        <div class="form-group">
                            <label for="update_password_password_confirmation">
                                تأكيد كلمة المرور
                            </label>

                            <input
                                id="update_password_password_confirmation"
                                name="password_confirmation"
                                type="password"
                                class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror"
                            >

                            @error('password_confirmation', 'updatePassword')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- زر الحفظ -->
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save ml-1"></i>
                                حفظ كلمة المرور
                            </button>

                            @if (session('status') === 'password-updated')
                                <span class="text-success mr-2">
                                    تم تحديث كلمة المرور بنجاح.
                                </span>
                            @endif
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- حذف الحساب -->
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-sm border-danger">

                <div class="card-header bg-danger text-white">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-trash ml-1"></i>
                        حذف الحساب
                    </h3>
                </div>

                <div class="card-body">

                    <p class="text-muted mb-4">
                        عند حذف الحساب سيتم حذف جميع البيانات والملفات المرتبطة به بشكل نهائي.
                        يرجى التأكد من تحميل أي بيانات مهمة قبل المتابعة.
                    </p>

                    <button type="button"
                            class="btn btn-danger"
                            data-toggle="modal"
                            data-target="#confirm-user-deletion">

                        <i class="fas fa-trash ml-1"></i>
                        حذف الحساب
                    </button>

                    <!-- نافذة التأكيد -->
                    <div class="modal fade"
                         id="confirm-user-deletion"
                         tabindex="-1"
                         role="dialog"
                         aria-hidden="true">

                        <div class="modal-dialog" role="document">
                            <div class="modal-content" dir="rtl">

                                <div class="modal-header bg-danger text-white">
                                    <h5 class="modal-title">
                                        تأكيد حذف الحساب
                                    </h5>

                                    <button type="button"
                                            class="close text-white ml-0 mr-auto"
                                            data-dismiss="modal">

                                        <span>&times;</span>
                                    </button>
                                </div>

                                <form method="post"
                                      action="{{ route('profile.destroy') }}"
                                      class="p-4">

                                    @csrf
                                    @method('delete')

                                    <div class="form-group">

                                        <p class="text-muted">
                                            يرجى إدخال كلمة المرور لتأكيد حذف الحساب بشكل نهائي.
                                        </p>

                                        <input
                                            id="password"
                                            name="password"
                                            type="password"
                                            class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                                            placeholder="كلمة المرور"
                                        >

                                        @error('password', 'userDeletion')
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="form-group text-left">

                                        <button type="button"
                                                class="btn btn-secondary"
                                                data-dismiss="modal">

                                            إلغاء
                                        </button>

                                        <button type="submit"
                                                class="btn btn-danger">

                                            <i class="fas fa-trash ml-1"></i>
                                            حذف الحساب
                                        </button>

                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

</div>
@endsection
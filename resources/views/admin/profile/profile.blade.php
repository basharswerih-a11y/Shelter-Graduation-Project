@extends('layouts.layout')

@section('title', 'الملف الشخصي')
@section('header', 'الملف الشخصي')

@section('content')

@if (session('status'))
    <div class="alert alert-success">{{ session('status') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="page-heading">
    <h4>الملف الشخصي</h4>
    <p>بيانات حسابك وإدارة كلمة المرور</p>
</div>

<div class="panel">
    <div class="d-flex align-items-center gap-3 mb-4">
        <div class="avatar" style="width:64px;height:64px;font-size:30px;">
            <i class="bi bi-person"></i>
        </div>
        <div>
            <h5 class="mb-1">{{ $user->name }}</h5>
            <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : 'bg-primary' }}">{{ $roleLabel }}</span>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label">الاسم</label>
        <input type="text" class="form-control" value="{{ $user->name }}" disabled>
    </div>

    <div class="mb-4">
        <label class="form-label">البريد الإلكتروني</label>
        <input type="email" class="form-control" value="{{ $user->email }}" disabled>
    </div>

    <hr>
    <h5 class="mb-3">تغيير كلمة المرور</h5>
    <form method="POST" action="{{ url('/profile/password') }}">
        @csrf
        <div class="mb-3">
            <label for="current_password" class="form-label">كلمة المرور الحالية</label>
            <div class="input-group">
                <input type="password" id="current_password" name="current_password" class="form-control" autocomplete="current-password" required>
                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="current_password" aria-label="إظهار كلمة المرور"><i class="bi bi-eye"></i></button>
            </div>
        </div>

        <div class="mb-3">
            <label for="new_password" class="form-label">كلمة المرور الجديدة</label>
            <div class="input-group">
                <input type="password" id="new_password" name="password" class="form-control" minlength="8" autocomplete="new-password" required>
                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password" aria-label="إظهار كلمة المرور"><i class="bi bi-eye"></i></button>
            </div>
            <small class="text-muted">يجب ألا تقل كلمة المرور عن 8 أحرف.</small>
        </div>

        <div class="mb-3">
            <label for="new_password_confirmation" class="form-label">تأكيد كلمة المرور الجديدة</label>
            <div class="input-group">
                <input type="password" id="new_password_confirmation" name="password_confirmation" class="form-control" minlength="8" autocomplete="new-password" required>
                <button class="btn btn-outline-secondary toggle-password" type="button" data-target="new_password_confirmation" aria-label="إظهار كلمة المرور"><i class="bi bi-eye"></i></button>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">حفظ كلمة المرور الجديدة</button>
    </form>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('click', function (event) {
    const button = event.target.closest('.toggle-password');
    if (!button) return;
    const input = document.getElementById(button.dataset.target);
    if (!input) return;
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    button.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    button.setAttribute('aria-label', show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
});
</script>
@endpush

@extends('layouts.layout')

@section('title', 'المستخدمون والصلاحيات')
@section('header', 'المستخدمون والصلاحيات')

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

<div class="page-heading d-flex justify-content-between align-items-start flex-wrap gap-2">
    <div>
        <h4>المستخدمون والصلاحيات</h4>
        <p>إدارة حسابات موظفي المركز وتحديد صلاحياتهم</p>
    </div>

    <button type="button" class="add-btn" data-bs-toggle="modal" data-bs-target="#addUserModal">
        <i class="bi bi-plus-lg"></i>
        إضافة مستخدم
    </button>
</div>

<div class="panel">
    <h5>قائمة المستخدمين</h5>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>الاسم</th>
                    <th>الصلاحية</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td style="font-weight:bold">{{ $user['name'] }}<div class="small text-muted">{{ $user['email'] }}</div></td>
                        <td><span class="badge {{ $user['badge'] }}">{{ $user['role'] }}</span> <span class="badge {{ $user['is_active'] ? 'bg-success' : 'bg-secondary' }}">{{ $user['is_active'] ? 'نشط' : 'معطّل' }}</span></td>
                        <td class="d-flex flex-wrap gap-1">
                            @if ($user['can_toggle'])
                                <form method="POST" action="{{ url('/permissions/'.$user['id'].'/toggle') }}" style="display:inline" onsubmit="return confirm('{{ $user['is_active'] ? 'هل أنت متأكد من تعطيل هذا الحساب؟' : 'هل تريد إعادة تفعيل هذا الحساب؟' }}')">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $user['is_active'] ? 'btn-outline-danger' : 'btn-outline-success' }}">
                                        <i class="bi {{ $user['is_active'] ? 'bi-lock' : 'bi-unlock' }}"></i>
                                        {{ $user['is_active'] ? 'تعطيل الحساب' : 'تفعيل الحساب' }}
                                    </button>
                                </form>
                                <button type="button" class="btn btn-sm btn-outline-primary reset-password-button"
                                    data-user-id="{{ $user['id'] }}" data-user-name="{{ $user['name'] }}"
                                    data-bs-toggle="modal" data-bs-target="#resetPasswordModal">
                                    <i class="bi bi-key"></i> إعادة تعيين كلمة المرور
                                </button>
                                <form method="POST" action="{{ url('/permissions/'.$user['id']) }}" style="display:inline"
                                    onsubmit="return confirm('تحذير: سيتم حذف حساب هذا الموظف نهائيًا مع جميع الأسر ({{ $user['families_count'] }}) والأفراد ({{ $user['individuals_count'] }}) وسجلات الوصول والمغادرة ({{ $user['arrivals_count'] }}) التابعة له أو التي سجّلها. لا يمكن التراجع عن هذه العملية. هل أنت متأكد؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> حذف الحساب وبياناته
                                    </button>
                                </form>
                            @else
                                <span class="badge bg-success">حساب مدير</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="{{ url('/permissions') }}">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">إضافة مستخدم جديد</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">الاسم</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">البريد الإلكتروني</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">الصلاحية</label>
                    <select name="role" class="form-select" required>
                        @foreach ($roles as $roleValue => $roleLabel)
                            <option value="{{ $roleValue }}" {{ old('role') === $roleValue ? 'selected' : '' }}>{{ $roleLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">كلمة المرور</label>
                    <div class="input-group">
                        <input type="password" id="create_password" name="password" class="form-control" minlength="8" autocomplete="new-password" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="create_password" aria-label="إظهار كلمة المرور"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">تأكيد كلمة المرور</label>
                    <div class="input-group">
                        <input type="password" id="create_password_confirmation" name="password_confirmation" class="form-control" minlength="8" autocomplete="new-password" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="create_password_confirmation" aria-label="إظهار كلمة المرور"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="resetPasswordModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="resetPasswordForm" method="POST" action="">
            @csrf
            @method('PATCH')
            <div class="modal-header">
                <h5 class="modal-title">إعادة تعيين كلمة المرور</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="إغلاق"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">تعيين كلمة مرور جديدة للموظف: <strong id="resetPasswordUserName"></strong></p>
                <div class="mb-3">
                    <label class="form-label">كلمة المرور الجديدة</label>
                    <div class="input-group">
                        <input type="password" id="reset_password" name="password" class="form-control" minlength="8" autocomplete="new-password" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="reset_password" aria-label="إظهار كلمة المرور"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">تأكيد كلمة المرور الجديدة</label>
                    <div class="input-group">
                        <input type="password" id="reset_password_confirmation" name="password_confirmation" class="form-control" minlength="8" autocomplete="new-password" required>
                        <button class="btn btn-outline-secondary toggle-password" type="button" data-target="reset_password_confirmation" aria-label="إظهار كلمة المرور"><i class="bi bi-eye"></i></button>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <button type="submit" class="btn btn-primary">حفظ كلمة المرور</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('styles')
<style>
    .add-btn {
        background-color: #159a91;
        color: white;
        border: none;
        padding: 8px 14px;
        border-radius: 8px;
        font-size: 14px;
        cursor: pointer;
        transition: 0.3s;
    }
    .add-btn:hover { background-color: #117c75; }
    .add-btn i { margin-left: 5px; }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('click', function (event) {
    const toggle = event.target.closest('.toggle-password');
    if (toggle) {
        const input = document.getElementById(toggle.dataset.target);
        if (input) {
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            toggle.innerHTML = show ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
            toggle.setAttribute('aria-label', show ? 'إخفاء كلمة المرور' : 'إظهار كلمة المرور');
        }
    }

    const resetButton = event.target.closest('.reset-password-button');
    if (resetButton) {
        document.getElementById('resetPasswordUserName').textContent = resetButton.dataset.userName;
        document.getElementById('resetPasswordForm').action = '/permissions/' + resetButton.dataset.userId + '/password';
        document.getElementById('reset_password').value = '';
        document.getElementById('reset_password_confirmation').value = '';
        document.getElementById('reset_password').type = 'password';
        document.getElementById('reset_password_confirmation').type = 'password';
    }
});

</script>
@endpush

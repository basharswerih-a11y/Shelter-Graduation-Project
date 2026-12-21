<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Family;
use App\Models\Individual;
use App\Models\Arrival;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PermissionController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get()->map(function ($user) {
            $roles = [
                'admin' => ['label' => 'مدير النظام', 'badge' => 'bg-danger'],
                'reception' => ['label' => 'مسؤول المخيم', 'badge' => 'bg-primary'],
            ];

            $role = $roles[$user->role] ?? ['label' => 'موظف', 'badge' => 'bg-secondary'];

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $role['label'],
                'badge' => $role['badge'],
                'is_active' => (bool) $user->is_active,
                'can_toggle' => $user->role !== 'admin' && $user->id !== auth()->id(),
                'families_count' => Family::where('user_id', $user->id)->count(),
                'individuals_count' => Individual::whereHas('family', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })->count(),
                'arrivals_count' => Arrival::where('user_id', $user->id)->orWhereHas('family', function ($query) use ($user) {
                    $query->where('user_id', $user->id);
                })->count(),
            ];
        });

        // لا يمكن إنشاء مدير جديد من هذه الشاشة؛ حساب المدير يُدار بشكل منفصل.
        $roles = [
            'reception' => 'مسؤول المخيم',
        ];

        return view('admin.permissions.permissions', compact('users', 'roles'));
    }

    public function toggle($id)
    {
        $user = User::findOrFail($id);
        if ($user->role === 'admin' || $user->id === auth()->id()) {
            return redirect('/permissions')->withErrors(['account' => 'لا يمكن تعطيل حساب المدير أو الحساب المستخدم حاليًا.']);
        }
        $user->is_active = !$user->is_active;
        $user->save();
        \App\Support\ActivityLogger::log($user->is_active ? 'تفعيل حساب موظف' : 'تعطيل حساب موظف', 'تم ' . ($user->is_active ? 'تفعيل' : 'تعطيل') . ' حساب الموظف «' . $user->name . '».', $user, auth()->user());
        return redirect('/permissions')->with('status', $user->is_active ? 'تم تفعيل الحساب بنجاح.' : 'تم تعطيل الحساب بنجاح.');
    }


    /**
     * حذف حساب الموظف وكل البيانات التي يملكها أو سجّلها.
     * يتم الحذف داخل معاملة واحدة لمنع بقاء بيانات جزئية عند حدوث خطأ.
     */
    public function destroy($id)
    {
        $counts = DB::transaction(function () use ($id) {
            $user = User::whereKey($id)->lockForUpdate()->firstOrFail();

            if ($user->role === 'admin' || $user->id === auth()->id()) {
                abort(403, 'لا يمكن حذف حساب المدير أو الحساب المستخدم حاليًا.');
            }

            $employeeName = $user->name;
            \App\Support\ActivityLogger::log('حذف حساب موظف', 'قام المدير بحذف حساب الموظف «' . $employeeName . '» والبيانات التابعة له.', $user, auth()->user());
            $familyIds = Family::where('user_id', $user->id)->pluck('id');

            $familiesCount = $familyIds->count();
            $individualsCount = Individual::whereIn('family_id', $familyIds)->count();
            $arrivalsQuery = Arrival::where('user_id', $user->id);
            if ($familyIds->isNotEmpty()) {
                $arrivalsQuery->orWhereIn('family_id', $familyIds);
            }
            $arrivalsCount = $arrivalsQuery->count();

            // حذف الحركات التي سجّلها الموظف أو تخص الأسر التابعة له.
            $arrivalsDelete = Arrival::where('user_id', $user->id);
            if ($familyIds->isNotEmpty()) {
                $arrivalsDelete->orWhereIn('family_id', $familyIds);
            }
            $arrivalsDelete->delete();

            // حذف الأسر يؤدي أيضًا إلى حذف أفرادها وفق قيد ON DELETE CASCADE.
            Family::where('user_id', $user->id)->delete();

            // تنظيف رموز الدخول وطلبات استعادة كلمة المرور الخاصة بالحساب.
            if (Schema::hasTable('personal_access_tokens')) {
                DB::table('personal_access_tokens')
                    ->where('tokenable_type', User::class)
                    ->where('tokenable_id', $user->id)
                    ->delete();
            }

            if (Schema::hasTable('password_resets')) {
                DB::table('password_resets')->where('email', $user->email)->delete();
            }

            $user->delete();

            return [
                'families' => $familiesCount,
                'individuals' => $individualsCount,
                'arrivals' => $arrivalsCount,
            ];
        });

        return redirect('/permissions')->with(
            'status',
            'تم حذف حساب الموظف وبياناته بنجاح: ' . $counts['families'] . ' أسرة، ' .
            $counts['individuals'] . ' فرد، و' . $counts['arrivals'] . ' سجل وصول ومغادرة.'
        );
    }

    public function resetPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);

        if ($user->role === 'admin' || $user->id === auth()->id()) {
            return redirect('/permissions')->withErrors(['password' => 'يمكن إعادة تعيين كلمات مرور حسابات الموظفين فقط.']);
        }

        $validated = $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'password.required' => 'يرجى إدخال كلمة المرور الجديدة.',
            'password.min' => 'يجب ألا تقل كلمة المرور عن 8 أحرف.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
        ]);

        $user->password = Hash::make($validated['password']);
        $user->save();
        \App\Support\ActivityLogger::log('إعادة تعيين كلمة مرور', 'أعاد المدير تعيين كلمة مرور الموظف «' . $user->name . '».', $user, $request->user());

        return redirect('/permissions')->with('status', 'تمت إعادة تعيين كلمة مرور الموظف بنجاح.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'in:reception'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'يرجى إدخال اسم الموظف.',
            'email.required' => 'يرجى إدخال البريد الإلكتروني.',
            'email.email' => 'يرجى إدخال بريد إلكتروني صحيح.',
            'email.unique' => 'هذا البريد الإلكتروني مسجل بالفعل.',
            'role.in' => 'الصلاحية المحددة غير صحيحة.',
            'password.required' => 'يرجى إدخال كلمة المرور.',
            'password.min' => 'يجب ألا تقل كلمة المرور عن 8 أحرف.',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق.',
        ]);

        $employee = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'is_active' => true,
        ]);
        \App\Support\ActivityLogger::log('إنشاء حساب موظف', 'تم إنشاء حساب مسؤول المخيم «' . $employee->name . '».', $employee, $request->user());

        return redirect('/permissions')->with('status', 'تم إنشاء حساب الموظف بنجاح.');
    }
}

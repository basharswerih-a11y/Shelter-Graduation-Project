<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $roleLabels = [
            'admin' => 'مدير النظام',
            'reception' => 'مسؤول المخيم',
        ];
        $roleLabel = $roleLabels[$user->role] ?? 'موظف';

        return view('admin.profile.profile', compact('user', 'roleLabel'));
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'يرجى إدخال كلمة المرور الحالية.',
            'password.required' => 'يرجى إدخال كلمة المرور الجديدة.',
            'password.min' => 'يجب ألا تقل كلمة المرور الجديدة عن 8 أحرف.',
            'password.confirmed' => 'تأكيد كلمة المرور الجديدة غير متطابق.',
        ]);

        if (!Hash::check($request->current_password, $request->user()->password)) {
            return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة.']);
        }

        $request->user()->password = Hash::make($request->password);
        $request->user()->save();
        \App\Support\ActivityLogger::log('تغيير كلمة المرور', 'قام المستخدم بتغيير كلمة مرور حسابه.', $request->user(), $request->user());

        return redirect('/profile')->with('status', 'تم تغيير كلمة المرور بنجاح.');
    }
}

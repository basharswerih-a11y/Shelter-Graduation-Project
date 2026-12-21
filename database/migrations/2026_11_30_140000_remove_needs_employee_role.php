<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // تحويل الحسابات القديمة من دور مسؤول الاحتياجات إلى الدور المعتمد حاليًا.
        DB::table('users')->where('role', 'needs')->update(['role' => 'reception']);
    }

    public function down(): void
    {
        // لا يمكن استعادة الدور السابق بدقة بعد دمج الحسابات في دور واحد.
    }
};

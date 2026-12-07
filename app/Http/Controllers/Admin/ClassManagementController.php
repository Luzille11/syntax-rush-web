<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ClassManagementController extends Controller
{
    public function index(Request $request)
    {
        $teacher = Auth::user();
        $search = trim($request->input('search', ''));

        $classesQuery = DB::table('classrooms')->orderByDesc('id');

        if ($teacher && strtolower((string) ($teacher->role ?? '')) === 'guru' && Schema::hasColumn('classrooms', 'teacher_id')) {
            $classesQuery->where('teacher_id', $teacher->id);
        }

        if ($search !== '') {
            $classesQuery->where(function ($q) use ($search) {
                $q->where('class_name', 'like', "%{$search}%")
                  ->orWhere('class_code', 'like', "%{$search}%");
            });
        }

        $classes = $classesQuery->paginate(10)->withQueryString();

        $allStudents = DB::table('users')
            ->whereIn('role', ['Siswa', 'siswa', 'player'])
            ->orderByDesc('xp_point')
            ->get();

        $pivotByClassId = [];
        if (Schema::hasTable('class_students')) {
            foreach (DB::table('class_students')->get() as $pv) {
                $pivotByClassId[(int) $pv->class_id][] = (int) $pv->user_id;
            }
        }

        $studentsByClass = [];
        foreach ($classes as $cls) {
            $codeUpper = strtoupper(trim((string) $cls->class_code));
            $pivotUserIds = $pivotByClassId[(int) $cls->id] ?? [];

            $studentsByClass[$cls->class_code] = $allStudents->filter(function ($st) use ($codeUpper, $pivotUserIds) {
                $stCode = strtoupper(trim((string) ($st->class_code ?? '')));
                return ($stCode !== '' && $stCode === $codeUpper) || in_array((int) $st->id, $pivotUserIds, true);
            })->values();
        }

        return view('admin.class_management', compact('classes', 'studentsByClass', 'search'));
    }

    public function generateCode(Request $request)
    {
        $request->validate([
            'class_name' => 'required|string|max:100',
        ]);

        do {
            $code = 'SR-' . strtoupper(Str::random(4));
        } while (DB::table('classrooms')->where('class_code', $code)->exists());

        DB::table('classrooms')->insert([
            'teacher_id' => Auth::id(),
            'class_name' => $request->class_name,
            'class_code' => $code,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', "Kode kelas baru berhasil dibuat: $code");
    }

    public function destroy($id)
    {
        DB::table('classrooms')->where('id', $id)->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}
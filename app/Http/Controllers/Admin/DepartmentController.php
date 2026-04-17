<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\College;
use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepartmentController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Department::class);

        return view('admin.departments.index', [
            'departments' => Department::with('college')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Department::class);

        return view('admin.departments.create', [
            'colleges' => College::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Department::class);

        $data = $request->validate([
            'college_id' => ['required', 'exists:colleges,id'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        Department::create([
            ...$data,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.departments.index')->with('status', 'เพิ่มสาขาวิชาเรียบร้อยแล้ว');
    }

    public function edit(Department $department): View
    {
        $this->authorize('update', $department);

        return view('admin.departments.edit', [
            'department' => $department,
            'colleges' => College::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Department $department): RedirectResponse
    {
        $this->authorize('update', $department);

        $data = $request->validate([
            'college_id' => ['required', 'exists:colleges,id'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $department->update([
            ...$data,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.departments.index')->with('status', 'อัปเดตสาขาวิชาเรียบร้อยแล้ว');
    }

    public function destroy(Request $request, Department $department): RedirectResponse
    {
        $this->authorize('delete', $department);

        $department->update([
            'updated_by' => $request->user()->id,
        ]);
        $department->delete();

        return redirect()->route('admin.departments.index')->with('status', 'ลบสาขาวิชาและหลักสูตรที่เกี่ยวข้องแล้ว');
    }
}

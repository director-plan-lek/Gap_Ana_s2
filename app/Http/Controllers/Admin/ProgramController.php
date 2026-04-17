<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProgramController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', Program::class);

        return view('admin.programs.index', [
            'programs' => Program::with('department.college')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Program::class);

        return view('admin.programs.create', [
            'departments' => Department::with('college')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', Program::class);

        $data = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'code' => ['nullable', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        Program::create([
            ...$data,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.programs.index')->with('status', 'เพิ่มหลักสูตรเรียบร้อยแล้ว');
    }

    public function edit(Program $program): View
    {
        $this->authorize('update', $program);

        return view('admin.programs.edit', [
            'program' => $program,
            'departments' => Department::with('college')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Program $program): RedirectResponse
    {
        $this->authorize('update', $program);

        $data = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'code' => ['nullable', 'string', 'max:50'],
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['required', 'boolean'],
        ]);

        $program->update([
            ...$data,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.programs.index')->with('status', 'อัปเดตหลักสูตรเรียบร้อยแล้ว');
    }
}

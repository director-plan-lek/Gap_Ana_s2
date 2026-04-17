<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\College;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CollegeController extends Controller
{
    public function index(): View
    {
        $this->authorize('viewAny', College::class);

        return view('admin.colleges.index', [
            'colleges' => College::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', College::class);

        return view('admin.colleges.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorize('create', College::class);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:colleges,code'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        College::create([
            ...$data,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.colleges.index')->with('status', 'เพิ่มวิทยาลัยเรียบร้อยแล้ว');
    }

    public function edit(College $college): View
    {
        $this->authorize('update', $college);

        return view('admin.colleges.edit', compact('college'));
    }

    public function update(Request $request, College $college): RedirectResponse
    {
        $this->authorize('update', $college);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:colleges,code,'.$college->id],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $college->update([
            ...$data,
            'updated_by' => $request->user()->id,
        ]);

        return redirect()->route('admin.colleges.index')->with('status', 'อัปเดตวิทยาลัยเรียบร้อยแล้ว');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\College;
use App\Models\Department;
use App\Models\Program;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function __construct(private readonly AuditLogger $audit)
    {
    }

    public function index(): View
    {
        return view('admin.index', [
            'colleges' => College::orderBy('name')->get(),
            'departments' => Department::with('college')->orderBy('name')->get(),
            'programs' => Program::with('department.college')->orderBy('name')->get(),
            'users' => User::with('college', 'department', 'program')->orderBy('name')->get(),
        ]);
    }

    public function storeCollege(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'max:20', 'unique:colleges,code'],
            'name' => ['required', 'max:255'],
        ]);

        $college = College::create($data);
        $this->audit->log($request, 'college.created', College::class, $college->id, $data);

        return back()->with('status', 'College created');
    }

    public function storeDepartment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'college_id' => ['required', 'exists:colleges,id'],
            'name' => ['required', 'max:255'],
        ]);

        $department = Department::create($data);
        $this->audit->log($request, 'department.created', Department::class, $department->id, $data);

        return back()->with('status', 'Department created');
    }

    public function storeProgram(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'department_id' => ['required', 'exists:departments,id'],
            'code' => ['nullable', 'max:50'],
            'name' => ['required', 'max:255'],
        ]);

        $program = Program::create($data);
        $this->audit->log($request, 'program.created', Program::class, $program->id, $data);

        return back()->with('status', 'Program created');
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'min:8'],
            'role' => ['required'],
            'college_id' => ['nullable', 'exists:colleges,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'program_id' => ['nullable', 'exists:programs,id'],
        ]);

        $user = User::create([
            ...$data,
            'password' => Hash::make($data['password']),
        ]);

        $this->audit->log($request, 'user.created', User::class, $user->id, ['role' => $user->role]);

        return back()->with('status', 'User created');
    }
}

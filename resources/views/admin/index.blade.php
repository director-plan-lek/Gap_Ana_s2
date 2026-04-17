@extends('layouts.mvp')

@section('content')
<h4 class="mb-3">Admin Setup</h4>
<div class="row g-3">
    <div class="col-md-6">
        <div class="card p-3">
            <h6>เพิ่มวิทยาลัย</h6>
            <form method="POST" action="{{ route('admin.setup.colleges.store') }}">@csrf
                <input class="form-control mb-2" name="code" placeholder="COL-01" required>
                <input class="form-control mb-2" name="name" placeholder="College name" required>
                <button class="btn btn-primary btn-sm">Save</button>
            </form>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3">
            <h6>เพิ่มแผนก</h6>
            <form method="POST" action="{{ route('admin.setup.departments.store') }}">@csrf
                <select class="form-select mb-2" name="college_id" required>
                    @foreach($colleges as $college)<option value="{{ $college->id }}">{{ $college->name }}</option>@endforeach
                </select>
                <input class="form-control mb-2" name="name" placeholder="Department" required>
                <button class="btn btn-primary btn-sm">Save</button>
            </form>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3">
            <h6>เพิ่มหลักสูตร</h6>
            <form method="POST" action="{{ route('admin.setup.programs.store') }}">@csrf
                <select class="form-select mb-2" name="department_id" required>
                    @foreach($departments as $department)<option value="{{ $department->id }}">{{ $department->name }}</option>@endforeach
                </select>
                <input class="form-control mb-2" name="code" placeholder="Program code">
                <input class="form-control mb-2" name="name" placeholder="Program name" required>
                <button class="btn btn-primary btn-sm">Save</button>
            </form>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-3">
            <h6>เพิ่มผู้ใช้</h6>
            <form method="POST" action="{{ route('admin.setup.users.store') }}">@csrf
                <input class="form-control mb-2" name="name" placeholder="Name" required>
                <input class="form-control mb-2" name="email" type="email" placeholder="Email" required>
                <input class="form-control mb-2" name="password" type="password" placeholder="Password" required>
                <select class="form-select mb-2" name="role" required>
                    @foreach(['system_admin','college_admin','instructor','committee_college','executive_college','executive_institute','council','program_chair','graduate_voc_director'] as $role)
                        <option value="{{ $role }}">{{ $role }}</option>
                    @endforeach
                </select>
                <select class="form-select mb-2" name="college_id"><option value="">-- College --</option>@foreach($colleges as $college)<option value="{{ $college->id }}">{{ $college->name }}</option>@endforeach</select>
                <select class="form-select mb-2" name="department_id"><option value="">-- Department --</option>@foreach($departments as $department)<option value="{{ $department->id }}">{{ $department->name }}</option>@endforeach</select>
                <select class="form-select mb-2" name="program_id"><option value="">-- Program --</option>@foreach($programs as $program)<option value="{{ $program->id }}">{{ $program->name }}</option>@endforeach</select>
                <button class="btn btn-primary btn-sm">Save</button>
            </form>
        </div>
    </div>
</div>
@endsection

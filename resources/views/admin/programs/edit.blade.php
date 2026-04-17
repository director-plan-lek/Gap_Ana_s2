@extends('layouts.mvp')

@section('content')
<h4 class="mb-3">แก้ไขหลักสูตร</h4>
<form method="POST" action="{{ route('admin.programs.update', $program) }}" class="card p-3">
    @csrf
    @method('PUT')
    <div class="mb-2">
        <label class="form-label">สาขาวิชา</label>
        <select class="form-select" name="department_id" required>
            @foreach($departments as $department)
                <option value="{{ $department->id }}" @selected(old('department_id', $program->department_id) == $department->id)>{{ $department->name }} ({{ $department->college->name }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-2">
        <label class="form-label">รหัสหลักสูตร</label>
        <input class="form-control" name="code" value="{{ old('code', $program->code) }}">
    </div>
    <div class="mb-2">
        <label class="form-label">ชื่อหลักสูตร</label>
        <input class="form-control" name="name" value="{{ old('name', $program->name) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">สถานะ</label>
        <select class="form-select" name="is_active" required>
            <option value="1" @selected((string) old('is_active', (int) $program->is_active) === '1')>เปิดใช้งาน</option>
            <option value="0" @selected((string) old('is_active', (int) $program->is_active) === '0')>ปิดใช้งาน</option>
        </select>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary">บันทึก</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.programs.index') }}">ย้อนกลับ</a>
    </div>
</form>
@endsection

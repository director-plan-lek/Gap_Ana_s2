@extends('layouts.mvp')

@section('content')
<h4 class="mb-3">เพิ่มหลักสูตร</h4>
<form method="POST" action="{{ route('admin.programs.store') }}" class="card p-3">
    @csrf
    <div class="mb-2">
        <label class="form-label">สาขาวิชา</label>
        <select class="form-select" name="department_id" required>
            <option value="">-- เลือกสาขาวิชา --</option>
            @foreach($departments as $department)
                <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>{{ $department->name }} ({{ $department->college->name }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-2">
        <label class="form-label">รหัสหลักสูตร</label>
        <input class="form-control" name="code" value="{{ old('code') }}">
    </div>
    <div class="mb-2">
        <label class="form-label">ชื่อหลักสูตร</label>
        <input class="form-control" name="name" value="{{ old('name') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">สถานะ</label>
        <select class="form-select" name="is_active" required>
            <option value="1" @selected(old('is_active', '1') === '1')>เปิดใช้งาน</option>
            <option value="0" @selected(old('is_active') === '0')>ปิดใช้งาน</option>
        </select>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary">บันทึก</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.programs.index') }}">ย้อนกลับ</a>
    </div>
</form>
@endsection

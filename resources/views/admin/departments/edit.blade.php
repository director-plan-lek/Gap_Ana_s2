@extends('layouts.mvp')

@section('content')
<h4 class="mb-3">แก้ไขสาขาวิชา</h4>
<form method="POST" action="{{ route('admin.departments.update', $department) }}" class="card p-3">
    @csrf
    @method('PUT')
    <div class="mb-2">
        <label class="form-label">วิทยาลัย</label>
        <select class="form-select" name="college_id" required>
            @foreach($colleges as $college)
                <option value="{{ $college->id }}" @selected(old('college_id', $department->college_id) == $college->id)>{{ $college->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">ชื่อสาขาวิชา</label>
        <input class="form-control" name="name" value="{{ old('name', $department->name) }}" required>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary">บันทึก</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.departments.index') }}">ย้อนกลับ</a>
    </div>
</form>
@endsection

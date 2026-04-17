@extends('layouts.mvp')

@section('content')
<h4 class="mb-3">เพิ่มสาขาวิชา</h4>
<form method="POST" action="{{ route('admin.departments.store') }}" class="card p-3">
    @csrf
    <div class="mb-2">
        <label class="form-label">วิทยาลัย</label>
        <select class="form-select" name="college_id" required>
            <option value="">-- เลือกวิทยาลัย --</option>
            @foreach($colleges as $college)
                <option value="{{ $college->id }}" @selected(old('college_id') == $college->id)>{{ $college->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">ชื่อสาขาวิชา</label>
        <input class="form-control" name="name" value="{{ old('name') }}" required>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary">บันทึก</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.departments.index') }}">ย้อนกลับ</a>
    </div>
</form>
@endsection

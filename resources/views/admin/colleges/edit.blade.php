@extends('layouts.mvp')

@section('content')
<h4 class="mb-3">แก้ไขวิทยาลัย</h4>
<form method="POST" action="{{ route('admin.colleges.update', $college) }}" class="card p-3">
    @csrf
    @method('PUT')
    <div class="mb-2">
        <label class="form-label">รหัสวิทยาลัย</label>
        <input class="form-control" name="code" value="{{ old('code', $college->code) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">ชื่อวิทยาลัย</label>
        <input class="form-control" name="name" value="{{ old('name', $college->name) }}" required>
    </div>
    <div class="d-flex gap-2">
        <button class="btn btn-primary">บันทึก</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.colleges.index') }}">ย้อนกลับ</a>
    </div>
</form>
@endsection

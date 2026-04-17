@extends('layouts.mvp')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>จัดการสาขาวิชา</h4>
    <a class="btn btn-primary" href="{{ route('admin.departments.create') }}">เพิ่มสาขาวิชา</a>
</div>
<table class="table table-bordered bg-white">
    <thead>
    <tr>
        <th>ชื่อวิทยาลัย</th>
        <th>ชื่อสาขาวิชา</th>
        <th>จัดการ</th>
    </tr>
    </thead>
    <tbody>
    @forelse($departments as $department)
        <tr>
            <td>{{ $department->college->name }}</td>
            <td>{{ $department->name }}</td>
            <td class="d-flex gap-2">
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.departments.edit', $department) }}">แก้ไข</a>
                <form method="POST" action="{{ route('admin.departments.destroy', $department) }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" onclick="return confirm('ยืนยันการลบสาขาวิชา?')">ลบ</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="3">ไม่พบข้อมูล</td></tr>
    @endforelse
    </tbody>
</table>
@endsection

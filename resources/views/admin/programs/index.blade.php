@extends('layouts.mvp')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>จัดการหลักสูตร</h4>
    <a class="btn btn-primary" href="{{ route('admin.programs.create') }}">เพิ่มหลักสูตร</a>
</div>
<table class="table table-bordered bg-white">
    <thead>
    <tr>
        <th>สาขาวิชา</th>
        <th>รหัสหลักสูตร</th>
        <th>ชื่อหลักสูตร</th>
        <th>สถานะ</th>
        <th>จัดการ</th>
    </tr>
    </thead>
    <tbody>
    @forelse($programs as $program)
        <tr>
            <td>{{ $program->department->name }} ({{ $program->department->college->name }})</td>
            <td>{{ $program->code ?? '-' }}</td>
            <td>{{ $program->name }}</td>
            <td>{{ $program->is_active ? 'เปิดใช้งาน' : 'ปิดใช้งาน' }}</td>
            <td>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.programs.edit', $program) }}">แก้ไข</a>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">ไม่พบข้อมูล</td></tr>
    @endforelse
    </tbody>
</table>
@endsection

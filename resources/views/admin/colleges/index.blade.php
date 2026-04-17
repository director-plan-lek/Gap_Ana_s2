@extends('layouts.mvp')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>จัดการวิทยาลัย</h4>
    <a class="btn btn-primary" href="{{ route('admin.colleges.create') }}">เพิ่มวิทยาลัย</a>
</div>
<table class="table table-bordered bg-white">
    <thead>
    <tr>
        <th>รหัส</th>
        <th>ชื่อวิทยาลัย</th>
        <th>จัดการ</th>
    </tr>
    </thead>
    <tbody>
    @forelse($colleges as $college)
        <tr>
            <td>{{ $college->code }}</td>
            <td>{{ $college->name }}</td>
            <td>
                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.colleges.edit', $college) }}">แก้ไข</a>
            </td>
        </tr>
    @empty
        <tr><td colspan="3">ไม่พบข้อมูล</td></tr>
    @endforelse
    </tbody>
</table>
@endsection

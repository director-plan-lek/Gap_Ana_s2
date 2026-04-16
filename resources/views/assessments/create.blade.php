@extends('layouts.mvp')

@section('content')
<h4>Create Assessment</h4>
<form method="POST" action="{{ route('assessments.store') }}" class="card p-3">
    @csrf
    <div class="mb-2">
        <label class="form-label">Program</label>
        <select class="form-select" name="program_id" required>
            @foreach($programs as $program)
                <option value="{{ $program->id }}">{{ $program->name }} ({{ $program->department->college->name }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-2">
        <label class="form-label">Academic Year</label>
        <input class="form-control" name="academic_year" placeholder="2567" required>
    </div>
    <button class="btn btn-primary">Save</button>
</form>
@endsection

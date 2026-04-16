@extends('layouts.mvp')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Assessments</h4>
    <a class="btn btn-primary" href="{{ route('assessments.create') }}">Create</a>
</div>
<table class="table table-bordered bg-white">
    <thead><tr><th>ID</th><th>Program</th><th>Year</th><th>Status</th><th>Action</th></tr></thead>
    <tbody>
    @forelse($assessments as $assessment)
        <tr>
            <td>{{ $assessment->id }}</td>
            <td>{{ $assessment->program->name }}</td>
            <td>{{ $assessment->academic_year }}</td>
            <td>{{ $assessment->status }}</td>
            <td><a href="{{ route('assessments.show', $assessment) }}" class="btn btn-sm btn-outline-primary">View</a></td>
        </tr>
    @empty
        <tr><td colspan="5">No data</td></tr>
    @endforelse
    </tbody>
</table>
{{ $assessments->links() }}
@endsection

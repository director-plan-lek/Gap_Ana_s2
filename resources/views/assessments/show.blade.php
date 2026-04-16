@extends('layouts.mvp')

@section('content')
<h4>Assessment #{{ $assessment->id }}</h4>
<p><strong>Program:</strong> {{ $assessment->program->name }} | <strong>Year:</strong> {{ $assessment->academic_year }} | <strong>Status:</strong> {{ $assessment->status }}</p>
<div class="d-flex flex-wrap gap-2 mb-3">
    <a class="btn btn-outline-primary btn-sm" href="{{ route('assessments.gap.edit', $assessment) }}">Gap Details</a>
    <a class="btn btn-outline-primary btn-sm" href="{{ route('assessments.review', $assessment) }}">Review</a>
    <a class="btn btn-outline-primary btn-sm" href="{{ route('assessments.requests', $assessment) }}">Requests</a>
    <a class="btn btn-outline-primary btn-sm" href="{{ route('assessments.approvals', $assessment) }}">Approvals</a>
    <a class="btn btn-outline-secondary btn-sm" href="{{ route('assessments.export.csv', $assessment) }}">Export CSV</a>
    <form method="POST" action="{{ route('assessments.submit', $assessment) }}">@csrf<button class="btn btn-success btn-sm">Submit</button></form>
</div>
<table class="table table-sm table-bordered bg-white">
    <thead><tr><th>Requirement</th><th>Rating</th><th>Responsible</th></tr></thead>
    <tbody>
    @forelse($assessment->gapDetails as $gap)
        <tr><td>{{ $gap->requirement->code }}</td><td>{{ $gap->rating }}</td><td>{{ $gap->responsible_person }}</td></tr>
    @empty
        <tr><td colspan="3">No gap detail yet.</td></tr>
    @endforelse
    </tbody>
</table>
@endsection

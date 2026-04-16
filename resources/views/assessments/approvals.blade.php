@extends('layouts.mvp')

@section('content')
<h4>Approvals: Assessment #{{ $assessment->id }}</h4>
<table class="table table-bordered bg-white mb-3">
    <thead><tr><th>Step</th><th>Role</th><th>Status</th><th>Approved at</th></tr></thead>
    <tbody>
    @foreach($assessment->approvals as $approval)
        <tr><td>{{ $approval->step->step_order }}. {{ $approval->step->label }}</td><td>{{ $approval->step->role }}</td><td>{{ $approval->status }}</td><td>{{ $approval->approved_at }}</td></tr>
    @endforeach
    </tbody>
</table>
<form method="POST" action="{{ route('assessments.approvals.store', $assessment) }}" enctype="multipart/form-data" class="card p-3">
    @csrf
    <select class="form-select mb-2" name="approval_step_id" required>
        @foreach($assessment->approvals as $approval)
            <option value="{{ $approval->approval_step_id }}">{{ $approval->step->step_order }} - {{ $approval->step->label }}</option>
        @endforeach
    </select>
    <select class="form-select mb-2" name="status" required>
        <option value="approved">Approve</option>
        <option value="rejected">Reject</option>
    </select>
    <textarea class="form-control mb-2" name="comment" placeholder="Comment"></textarea>
    <input class="form-control mb-2" type="file" name="signed_pdf" accept="application/pdf">
    <button class="btn btn-success btn-sm">Record approval</button>
</form>
@endsection

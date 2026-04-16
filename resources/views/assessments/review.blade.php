@extends('layouts.mvp')

@section('content')
<h4>Review: Assessment #{{ $assessment->id }}</h4>
<form method="POST" action="{{ route('assessments.review.store', $assessment) }}" class="card p-3 mb-3">@csrf
    <select class="form-select mb-2" name="gap_detail_id">
        <option value="">-- Whole assessment --</option>
        @foreach($assessment->gapDetails as $gap)
            <option value="{{ $gap->id }}">{{ $gap->requirement->code }}</option>
        @endforeach
    </select>
    <textarea class="form-control mb-2" name="message" placeholder="Request info message" required></textarea>
    <button class="btn btn-warning btn-sm">Request Info</button>
</form>
<ul class="list-group">
@foreach($assessment->reviewRequests as $request)
    <li class="list-group-item">#{{ $request->id }} {{ $request->status }} - {{ $request->message }}</li>
@endforeach
</ul>
@endsection

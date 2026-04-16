@extends('layouts.mvp')

@section('content')
<h4>Requests & Responses: Assessment #{{ $assessment->id }}</h4>
@foreach($assessment->reviewRequests as $request)
    <div class="card p-3 mb-3">
        <strong>Request #{{ $request->id }} ({{ $request->status }})</strong>
        <p class="mb-2">{{ $request->message }}</p>
        <form method="POST" action="{{ route('assessments.requests.respond', [$assessment, $request]) }}">@csrf
            <textarea class="form-control mb-2" name="message" placeholder="Response" required></textarea>
            <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="confirm" value="1"><label class="form-check-label">Confirm ส่งข้อมูล</label></div>
            <button class="btn btn-primary btn-sm">Send response</button>
        </form>
        @foreach($request->responses as $response)
            <div class="mt-2 p-2 border rounded">{{ $response->message }} @if($response->is_confirmed)<span class="badge bg-success">confirmed</span>@endif</div>
        @endforeach
    </div>
@endforeach
@endsection

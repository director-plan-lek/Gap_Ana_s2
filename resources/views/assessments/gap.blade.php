@extends('layouts.mvp')

@section('content')
<h4>Gap Details: Assessment #{{ $assessment->id }}</h4>
@foreach($requirements as $requirement)
    @php($gap = $existing[$requirement->id] ?? null)
    <form method="POST" action="{{ route('assessments.gap.update', $assessment) }}" enctype="multipart/form-data" class="card p-3 mb-3">
        @csrf
        <input type="hidden" name="requirement_id" value="{{ $requirement->id }}">
        <h6>{{ $requirement->code }} - {{ $requirement->description }}</h6>
        <textarea class="form-control mb-2" name="current_status" placeholder="Current status">{{ $gap?->current_status }}</textarea>
        <textarea class="form-control mb-2" name="gap_description" placeholder="Gap description">{{ $gap?->gap_description }}</textarea>
        <input class="form-control mb-2" type="number" min="1" max="7" name="rating" value="{{ $gap?->rating }}" placeholder="Rating 1-7">
        <textarea class="form-control mb-2" name="action_plan" placeholder="Action plan">{{ $gap?->action_plan }}</textarea>
        <input class="form-control mb-2" name="responsible_person" value="{{ $gap?->responsible_person }}" placeholder="Responsible person">
        <input class="form-control mb-2" type="file" name="evidence">
        <div class="form-check mb-2"><input class="form-check-input" type="checkbox" value="1" name="confirm" {{ $gap?->confirmed_at ? 'checked' : '' }}><label class="form-check-label">Confirm</label></div>
        <button class="btn btn-primary btn-sm">Save</button>
    </form>
@endforeach
@endsection

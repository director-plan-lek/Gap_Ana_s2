@extends('layouts.mvp')

@section('content')
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">สถานะรอบประเมิน</div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($statusCounts as $status => $total)
                        <li class="list-group-item d-flex justify-content-between"><span>{{ $status }}</span><span>{{ $total }}</span></li>
                    @empty
                        <li class="list-group-item">ยังไม่มีข้อมูล</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">คะแนนเฉลี่ยราย Criteria</div>
            <div class="card-body">
                <ul class="list-group list-group-flush">
                    @forelse($criteriaAverages as $item)
                        <li class="list-group-item d-flex justify-content-between"><span>Criteria {{ $item->number }}</span><span>{{ $item->avg_rating ?? '-' }}</span></li>
                    @empty
                        <li class="list-group-item">ยังไม่มีข้อมูล</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection

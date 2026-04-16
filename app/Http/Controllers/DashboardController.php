<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $assessmentIds = Assessment::query()
            ->when(! in_array($user->role, ['system_admin', 'executive_institute', 'council'], true), function ($query) use ($user) {
                $query->whereHas('program.department', fn ($q) => $q->where('college_id', $user->college_id));
            })
            ->pluck('id');

        $criteriaAverages = DB::table('gap_details')
            ->join('requirements', 'requirements.id', '=', 'gap_details.requirement_id')
            ->join('criteria', 'criteria.id', '=', 'requirements.criterion_id')
            ->whereIn('gap_details.assessment_id', $assessmentIds)
            ->groupBy('criteria.number')
            ->orderBy('criteria.number')
            ->selectRaw('criteria.number, round(avg(gap_details.rating), 2) as avg_rating')
            ->get();

        $statusCounts = Assessment::query()
            ->whereIn('id', $assessmentIds)
            ->groupBy('status')
            ->selectRaw('status, count(*) as total')
            ->pluck('total', 'status');

        return view('dashboard', compact('criteriaAverages', 'statusCounts'));
    }
}

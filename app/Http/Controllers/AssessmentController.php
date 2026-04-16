<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\ApprovalStep;
use App\Models\AssessmentApproval;
use App\Models\Program;
use App\Services\AuditLogger;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    public function __construct(private readonly AuditLogger $audit)
    {
    }

    public function index(Request $request): View
    {
        $assessments = $this->scopedQuery($request)
            ->with('program.department.college')
            ->latest()
            ->paginate(20);

        return view('assessments.index', compact('assessments'));
    }

    public function create(Request $request): View
    {
        $programs = Program::query()
            ->with('department.college')
            ->when(! in_array($request->user()->role, ['system_admin', 'executive_institute', 'council'], true), function ($query) use ($request) {
                $query->whereHas('department', fn ($q) => $q->where('college_id', $request->user()->college_id));
            })
            ->orderBy('name')
            ->get();

        return view('assessments.create', compact('programs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'program_id' => ['required', 'exists:programs,id'],
            'academic_year' => ['required', 'max:10'],
        ]);

        $assessment = Assessment::create($data);

        foreach (ApprovalStep::orderBy('step_order')->get() as $step) {
            AssessmentApproval::create([
                'assessment_id' => $assessment->id,
                'approval_step_id' => $step->id,
            ]);
        }

        $this->audit->log($request, 'assessment.created', Assessment::class, $assessment->id, $data);

        return redirect()->route('assessments.show', $assessment)->with('status', 'Assessment created');
    }

    public function show(Assessment $assessment): View
    {
        $assessment->load('program.department.college', 'gapDetails.requirement.criterion');

        return view('assessments.show', compact('assessment'));
    }

    public function submit(Request $request, Assessment $assessment): RedirectResponse
    {
        abort_if($assessment->locked_at, 422, 'Assessment already locked');

        $assessment->update([
            'status' => $assessment->status === 'request_info' ? 'resubmitted' : 'submitted',
            'submitted_by' => $request->user()->id,
            'submitted_at' => now(),
        ]);

        $this->audit->log($request, 'assessment.submitted', Assessment::class, $assessment->id);

        return back()->with('status', 'Assessment submitted');
    }

    public function exportCsv(Assessment $assessment): StreamedResponse
    {
        $assessment->load('program', 'gapDetails.requirement');

        $filename = sprintf('assessment-%d-%s.csv', $assessment->id, $assessment->academic_year);

        return response()->streamDownload(function () use ($assessment) {
            $output = fopen('php://output', 'wb');
            fputcsv($output, ['Assessment ID', $assessment->id]);
            fputcsv($output, ['Program', $assessment->program->name]);
            fputcsv($output, ['Academic Year', $assessment->academic_year]);
            fputcsv($output, []);
            fputcsv($output, ['Requirement', 'Current Status', 'Gap', 'Rating', 'Action Plan', 'Responsible']);

            foreach ($assessment->gapDetails as $gap) {
                fputcsv($output, [
                    $gap->requirement->code,
                    $gap->current_status,
                    $gap->gap_description,
                    $gap->rating,
                    $gap->action_plan,
                    $gap->responsible_person,
                ]);
            }

            fclose($output);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function scopedQuery(Request $request): Builder
    {
        return Assessment::query()->when(
            ! in_array($request->user()->role, ['system_admin', 'executive_institute', 'council'], true),
            fn ($query) => $query->whereHas('program.department', fn ($q) => $q->where('college_id', $request->user()->college_id))
        );
    }
}

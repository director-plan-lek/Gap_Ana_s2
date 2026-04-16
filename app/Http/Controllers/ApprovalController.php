<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\AssessmentApproval;
use App\Models\EvidenceFile;
use App\Services\AuditLogger;
use App\Services\GoogleDriveService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ApprovalController extends Controller
{
    public function __construct(
        private readonly GoogleDriveService $drive,
        private readonly AuditLogger $audit
    ) {
    }

    public function index(Assessment $assessment): View
    {
        $assessment->load('approvals.step');

        return view('assessments.approvals', compact('assessment'));
    }

    public function approve(Request $request, Assessment $assessment): RedirectResponse
    {
        abort_if($assessment->locked_at, 422, 'Assessment already locked');

        $data = $request->validate([
            'approval_step_id' => ['required', 'exists:approval_steps,id'],
            'status' => ['required', 'in:approved,rejected'],
            'comment' => ['nullable', 'string'],
            'signed_pdf' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ]);

        $approval = AssessmentApproval::where('assessment_id', $assessment->id)
            ->where('approval_step_id', $data['approval_step_id'])
            ->firstOrFail();

        $previousPending = AssessmentApproval::where('assessment_id', $assessment->id)
            ->whereHas('step', fn ($q) => $q->where('step_order', '<', $approval->step->step_order))
            ->where('status', '!=', 'approved')
            ->exists();

        abort_if($previousPending, 422, 'Previous step not approved');

        $evidenceId = null;

        if ($request->hasFile('signed_pdf')) {
            $folder = sprintf('%s/College-%s/Program-%s/Approvals', $assessment->academic_year, $assessment->program->department->college->code, $assessment->program->id);
            $result = $this->drive->upload($request->file('signed_pdf'), $folder);

            $evidence = EvidenceFile::create([
                'assessment_id' => $assessment->id,
                'uploaded_by' => $request->user()->id,
                'file_name' => $request->file('signed_pdf')->getClientOriginalName(),
                'drive_file_id' => $result['drive_file_id'],
                'drive_folder_id' => $result['drive_folder_id'],
                'web_view_link' => $result['webViewLink'],
                'mime_type' => $result['mimeType'],
                'size' => $result['size'],
                'sha256' => $result['sha256'],
            ]);

            $evidenceId = $evidence->id;
        }

        $approval->update([
            'status' => $data['status'],
            'comment' => $data['comment'] ?? null,
            'approved_by' => $request->user()->id,
            'approved_at' => now(),
            'signed_pdf_evidence_file_id' => $evidenceId,
        ]);

        if ($data['status'] === 'approved') {
            $hasPending = AssessmentApproval::where('assessment_id', $assessment->id)
                ->where('status', '!=', 'approved')
                ->exists();

            if (! $hasPending) {
                $assessment->update([
                    'status' => 'closed',
                    'locked_at' => now(),
                    'snapshot_version' => [
                        'assessment' => $assessment->fresh()->toArray(),
                        'approvals' => $assessment->approvals()->with('step')->get()->toArray(),
                        'gap_details' => $assessment->gapDetails()->get()->toArray(),
                    ],
                ]);
            } else {
                $assessment->update(['status' => 'approved']);
            }
        }

        $this->audit->log($request, 'assessment.approval.updated', AssessmentApproval::class, $approval->id, ['status' => $data['status']]);

        return back()->with('status', 'Approval recorded');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\GapDetail;
use App\Models\Requirement;
use App\Models\EvidenceFile;
use App\Services\AuditLogger;
use App\Services\GoogleDriveService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GapDetailController extends Controller
{
    public function __construct(
        private readonly GoogleDriveService $drive,
        private readonly AuditLogger $audit
    ) {
    }

    public function edit(Assessment $assessment): View
    {
        $requirements = Requirement::with('criterion')->orderBy('criterion_id')->orderBy('sort_order')->get();
        $existing = $assessment->gapDetails()->get()->keyBy('requirement_id');

        return view('assessments.gap', compact('assessment', 'requirements', 'existing'));
    }

    public function update(Request $request, Assessment $assessment): RedirectResponse
    {
        abort_if($assessment->locked_at, 422, 'Assessment already locked');

        $data = $request->validate([
            'requirement_id' => ['required', 'exists:requirements,id'],
            'current_status' => ['nullable', 'string'],
            'gap_description' => ['nullable', 'string'],
            'rating' => ['nullable', 'integer', 'min:1', 'max:7'],
            'action_plan' => ['nullable', 'string'],
            'responsible_person' => ['nullable', 'string', 'max:255'],
            'confirm' => ['nullable', 'boolean'],
            'evidence' => ['nullable', 'file', 'max:10240'],
        ]);

        $gap = GapDetail::updateOrCreate(
            ['assessment_id' => $assessment->id, 'requirement_id' => $data['requirement_id']],
            [
                'current_status' => $data['current_status'] ?? null,
                'gap_description' => $data['gap_description'] ?? null,
                'rating' => $data['rating'] ?? null,
                'action_plan' => $data['action_plan'] ?? null,
                'responsible_person' => $data['responsible_person'] ?? null,
                'confirmed_at' => ! empty($data['confirm']) ? now() : null,
            ]
        );

        if ($request->hasFile('evidence')) {
            $folder = sprintf('%s/College-%s/Program-%s/Evidence', $assessment->academic_year, $assessment->program->department->college->code, $assessment->program->id);
            $result = $this->drive->upload($request->file('evidence'), $folder);

            EvidenceFile::create([
                'assessment_id' => $assessment->id,
                'gap_detail_id' => $gap->id,
                'uploaded_by' => $request->user()->id,
                'file_name' => $request->file('evidence')->getClientOriginalName(),
                'drive_file_id' => $result['drive_file_id'],
                'drive_folder_id' => $result['drive_folder_id'],
                'web_view_link' => $result['webViewLink'],
                'mime_type' => $result['mimeType'],
                'size' => $result['size'],
                'sha256' => $result['sha256'],
            ]);
        }

        $this->audit->log($request, 'gap_detail.updated', GapDetail::class, $gap->id, ['requirement_id' => $gap->requirement_id]);

        return back()->with('status', 'Gap detail saved');
    }
}

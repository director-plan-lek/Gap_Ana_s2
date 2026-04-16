<?php

namespace Database\Seeders;

use App\Models\ApprovalStep;
use Illuminate\Database\Seeder;

class ApprovalStepSeeder extends Seeder
{
    public function run(): void
    {
        $steps = [
            1 => ['role' => 'program_chair', 'label' => 'Program Chair'],
            2 => ['role' => 'executive_college', 'label' => 'Executive College'],
            3 => ['role' => 'graduate_voc_director', 'label' => 'Graduate Voc Director'],
            4 => ['role' => 'executive_institute', 'label' => 'Institute Director'],
            5 => ['role' => 'council', 'label' => 'Council'],
        ];

        foreach ($steps as $order => $step) {
            ApprovalStep::updateOrCreate(
                ['step_order' => $order],
                ['role' => $step['role'], 'label' => $step['label']]
            );
        }
    }
}

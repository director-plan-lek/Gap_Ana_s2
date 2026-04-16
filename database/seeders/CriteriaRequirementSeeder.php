<?php

namespace Database\Seeders;

use App\Models\Criterion;
use App\Models\Requirement;
use Illuminate\Database\Seeder;

class CriteriaRequirementSeeder extends Seeder
{
    public function run(): void
    {
        $distribution = [1 => 7, 2 => 7, 3 => 7, 4 => 7, 5 => 7, 6 => 6, 7 => 6, 8 => 6];

        foreach ($distribution as $criterionNumber => $count) {
            $criterion = Criterion::updateOrCreate(
                ['number' => $criterionNumber],
                ['title' => 'AUN-QA Criterion '.$criterionNumber]
            );

            foreach (range(1, $count) as $order) {
                Requirement::updateOrCreate(
                    ['criterion_id' => $criterion->id, 'code' => sprintf('C%d-R%02d', $criterionNumber, $order)],
                    ['description' => 'Requirement '.$order.' for criterion '.$criterionNumber, 'sort_order' => $order]
                );
            }
        }
    }
}

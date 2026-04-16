<?php

namespace Tests\Feature;

use App\Models\ApprovalStep;
use App\Models\Assessment;
use App\Models\College;
use App\Models\Department;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssessmentFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_assessment_routes_require_authentication(): void
    {
        $response = $this->get('/assessments');

        $response->assertRedirect('/login');
    }

    public function test_system_admin_can_create_assessment_and_seed_approvals(): void
    {
        $this->seed();

        $college = College::first();
        $department = Department::create(['college_id' => $college->id, 'name' => 'Dept Test']);
        $program = Program::create(['department_id' => $department->id, 'name' => 'Program Test']);

        $admin = User::factory()->create([
            'role' => 'system_admin',
            'college_id' => $college->id,
            'department_id' => $department->id,
            'program_id' => $program->id,
        ]);

        $response = $this->actingAs($admin)->post('/assessments', [
            'program_id' => $program->id,
            'academic_year' => '2569',
        ]);

        $assessment = Assessment::where('program_id', $program->id)->where('academic_year', '2569')->first();

        $response->assertRedirect('/assessments/'.$assessment->id);
        $this->assertNotNull($assessment);
        $this->assertSame(ApprovalStep::count(), $assessment->approvals()->count());
    }
}

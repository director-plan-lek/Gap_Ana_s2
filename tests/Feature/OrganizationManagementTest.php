<?php

namespace Tests\Feature;

use App\Models\College;
use App\Models\Department;
use App\Models\Program;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class OrganizationManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_graduate_voc_director_can_manage_organizations_and_department_delete_cascades(): void
    {
        $director = User::factory()->create(['role' => 'graduate_voc_director']);

        $this->actingAs($director)->post(route('admin.colleges.store'), [
            'code' => 'COL-99',
            'name' => 'วิทยาลัยทดสอบ',
        ])->assertRedirect(route('admin.colleges.index'));

        $college = College::where('code', 'COL-99')->firstOrFail();
        $this->assertSame($director->id, $college->created_by);

        $this->actingAs($director)->post(route('admin.departments.store'), [
            'college_id' => $college->id,
            'name' => 'สาขาทดสอบ',
        ])->assertRedirect(route('admin.departments.index'));

        $department = Department::where('name', 'สาขาทดสอบ')->firstOrFail();

        $this->actingAs($director)->post(route('admin.programs.store'), [
            'department_id' => $department->id,
            'code' => 'PG-01',
            'name' => 'หลักสูตรทดสอบ',
            'is_active' => 1,
        ])->assertRedirect(route('admin.programs.index'));

        $program = Program::where('code', 'PG-01')->firstOrFail();

        $this->actingAs($director)->delete(route('admin.departments.destroy', $department))
            ->assertRedirect(route('admin.departments.index'));

        $this->assertSoftDeleted('departments', ['id' => $department->id]);
        $this->assertSoftDeleted('programs', ['id' => $program->id]);
    }

    public function test_non_director_cannot_access_organization_management_routes(): void
    {
        $user = User::factory()->create(['role' => 'instructor']);
        $college = College::create(['code' => 'COL-10', 'name' => 'Test College']);
        $department = Department::create(['college_id' => $college->id, 'name' => 'Test Department']);

        $this->actingAs($user)->get(route('admin.colleges.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.programs.store'), [
            'department_id' => $department->id,
            'code' => 'P-01',
            'name' => 'Program',
            'is_active' => 1,
        ])->assertForbidden();
    }

    public function test_college_and_program_destroy_routes_are_not_available(): void
    {
        $this->assertFalse(Route::has('admin.colleges.destroy'));
        $this->assertFalse(Route::has('admin.programs.destroy'));
    }
}

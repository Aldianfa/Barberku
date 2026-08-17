<?php

namespace Tests\Feature;

use App\Contract\ReportContract;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\User;
use App\Enums\EmployeeRole;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsCenterTest extends TestCase
{
    use RefreshDatabase;

    private Branch $branch;
    private User $ownerUser;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed basic branch
        $this->branch = Branch::create([
            'name' => 'Test Branch',
            'address' => 'Test Address',
            'phone' => '12345678',
        ]);

        // Seed owner employee & user
        $ownerEmployee = Employee::create([
            'branch_id' => $this->branch->id,
            'employee_code' => 'EMP-OWN-001',
            'name' => 'Owner Manager',
            'phone' => '08123123123',
            'gender' => 'male',
            'birth_date' => '1985-05-05',
            'specialty' => 'Management',
            'hire_date' => '2019-01-01',
            'is_active' => true,
        ]);

        $this->ownerUser = User::create([
            'employee_id' => $ownerEmployee->id,
            'username' => 'ownermanager',
            'email' => 'owner@test.com',
            'password' => bcrypt('password'),
            'role' => EmployeeRole::OWNER,
            'is_active' => true,
        ]);
    }

    public function test_authenticated_user_can_access_reports_center_page(): void
    {
        $response = $this->actingAs($this->ownerUser)->get(route('reports.index'));
        $response->assertStatus(200);
        $response->assertSeeLivewire(\App\Livewire\Reports\Index::class);
    }

    public function test_reports_livewire_can_switch_tabs(): void
    {
        \Livewire\Livewire::actingAs($this->ownerUser)
            ->test(\App\Livewire\Reports\Index::class)
            ->assertSet('activeTab', 'menu')
            ->call('setTab', 'financial')
            ->assertSet('activeTab', 'financial')
            ->call('setTab', 'sales')
            ->assertSet('activeTab', 'sales')
            ->call('setTab', 'closing')
            ->assertSet('activeTab', 'closing')
            ->call('setTab', 'menu')
            ->assertSet('activeTab', 'menu');
    }

    public function test_reports_print_endpoint_resolves_correctly_with_type_parameter(): void
    {
        $response1 = $this->actingAs($this->ownerUser)->get(route('reports.print', [
            'type' => 'sales',
            'start_date' => Carbon::today()->toDateString(),
            'end_date' => Carbon::today()->toDateString()
        ]));
        $response1->assertStatus(200);
        $response1->assertViewHas('type', 'sales');

        $response2 = $this->actingAs($this->ownerUser)->get(route('reports.print', [
            'type' => 'closing',
            'start_date' => Carbon::today()->toDateString(),
            'end_date' => Carbon::today()->toDateString()
        ]));
        $response2->assertStatus(200);
        $response2->assertViewHas('type', 'closing');
    }

    public function test_reports_csv_export_can_be_downloaded(): void
    {
        \Livewire\Livewire::actingAs($this->ownerUser)
            ->test(\App\Livewire\Reports\Index::class)
            ->call('setTab', 'sales')
            ->call('exportCSV')
            ->assertFileDownloaded();

        \Livewire\Livewire::actingAs($this->ownerUser)
            ->test(\App\Livewire\Reports\Index::class)
            ->call('setTab', 'closing')
            ->call('exportCSV')
            ->assertFileDownloaded();
    }
}

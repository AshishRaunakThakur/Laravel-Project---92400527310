<?php

namespace Tests\Feature;

use App\Models\CampusLocation;
use App\Models\CleaningCategory;
use App\Models\CleaningRecord;
use App\Models\CleaningPriority;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CleaningRecordTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private CampusLocation $location;
    private CleaningCategory $category;
    private CleaningPriority $priority;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin=User::create(['name'=>'Test Admin','email'=>'admin@example.test','password'=>'A-secure-test-password','role'=>'admin']);
        $this->location=CampusLocation::create(['name'=>'Science Block']);
        $this->category=CleaningCategory::create(['name'=>'Classroom']);
        $this->priority=CleaningPriority::create(['name'=>'High','sort_order'=>3]);
        $this->actingAs($this->admin);
    }

    private function task(array $overrides=[]): array
    {
        return array_merge(['location_id'=>$this->location->id,'category_id'=>$this->category->id,'description'=>'Sanitize desks and mop the floor.','priority'=>'High','assigned_staff_id'=>null,'status'=>'Pending','scheduled_date'=>now()->addDays(2)->format('Y-m-d')],$overrides);
    }

    public function test_task_can_be_created_viewed_updated_searched_filtered_and_deleted(): void
    {
        $this->get(route('admin.records.create'))->assertOk();
        $this->post(route('admin.records.store'),$this->task())->assertRedirect();
        $record=CleaningRecord::firstOrFail();
        $this->assertDatabaseHas('cleaning_records',['id'=>$record->id,'location_id'=>$this->location->id,'location'=>'Science Block']);
        $this->get(route('admin.records.show',$record))->assertOk()->assertSee('Sanitize desks');
        $this->put(route('admin.records.update',$record),$this->task(['status'=>'Completed']))->assertRedirect(route('admin.records.show',$record));
        $this->assertDatabaseHas('cleaning_records',['id'=>$record->id,'status'=>'Completed']);
        $this->get(route('admin.records.index',['search'=>'Science','status'=>'Completed','priority'=>'High']))->assertOk()->assertSee('Science Block');
        $this->delete(route('admin.records.destroy',$record))->assertRedirect(route('admin.records.index'));
        $this->assertDatabaseMissing('cleaning_records',['id'=>$record->id]);
    }

    public function test_validation_rejects_invalid_foreign_keys_and_fields(): void
    {
        $this->from(route('admin.records.create'))->post(route('admin.records.store'),[
            'location_id'=>99999,'category_id'=>99999,'description'=>'','priority'=>'Critical','assigned_staff_id'=>null,'status'=>'Queued','scheduled_date'=>'not-a-date',
        ])->assertSessionHasErrors(['location_id','category_id','description','priority','status','scheduled_date']);
        $this->assertDatabaseCount('cleaning_records',0);
    }

    public function test_admin_dashboard_statistics_come_from_database(): void
    {
        CleaningRecord::create($this->normalized($this->task(['status'=>'Pending'])));
        CleaningRecord::create($this->normalized($this->task(['status'=>'In Progress'])));
        CleaningRecord::create($this->normalized($this->task(['status'=>'Completed'])));
        $this->get(route('dashboard'))->assertOk()->assertSee('Sign out')->assertViewHas('taskCounts',fn($counts)=>$counts['total']===3 && $counts['pending']===1 && $counts['inProgress']===1 && $counts['completed']===1);
    }

    public function test_filtered_report_and_csv_export_use_database_records(): void
    {
        CleaningRecord::create($this->normalized($this->task(['description'=>'Report row','status'=>'Completed'])));
        $this->get(route('admin.reports.index',['status'=>'Completed','location_id'=>$this->location->id]))
            ->assertOk()->assertSee('Science Block');
        CleaningRecord::create($this->normalized($this->task(['description'=>'=HYPERLINK("https://example.test")','status'=>'Completed'])));
        $response=$this->get(route('admin.reports.export',['status'=>'Completed']))
            ->assertOk()->assertHeader('content-disposition');
        $this->assertStringContainsString("'=HYPERLINK",$response->streamedContent());
    }

    public function test_in_use_campus_catalog_entries_are_preserved_when_deactivated(): void
    {
        $record=CleaningRecord::create($this->normalized($this->task()));
        $this->delete(route('admin.locations.destroy',$this->location))->assertSessionHasErrors('catalog');
        $this->patch(route('admin.locations.toggle',$this->location))->assertRedirect();
        $this->assertDatabaseHas('campus_locations',['id'=>$this->location->id,'is_active'=>0]);
        $this->patch(route('admin.priorities.toggle',$this->priority))->assertRedirect();
        $this->assertDatabaseHas('cleaning_records',['id'=>$record->id,'priority'=>'High']);
        $this->assertDatabaseHas('cleaning_priorities',['id'=>$this->priority->id,'is_active'=>0]);
    }

    private function normalized(array $data): array
    {
        return $data+['location'=>'Science Block','category'=>'Classroom','assigned_staff'=>'Unassigned','priority_id'=>$this->priority->id];
    }
}

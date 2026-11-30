<?php

namespace Tests\Feature;

use App\Models\CampusLocation;
use App\Models\CleaningCategory;
use App\Models\CleaningRecord;
use App\Models\CleaningRequest;
use App\Models\CleaningPriority;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $campus;
    private User $staff;
    private CampusLocation $location;
    private CleaningCategory $category;
    private CleaningPriority $priority;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin=User::create(['name'=>'Admin','email'=>'admin@example.test','password'=>'secure-password-123','role'=>'admin']);
        $this->campus=User::create(['name'=>'Campus User','email'=>'campus@marwadiuniversity.ac.in','password'=>'secure-password-123','role'=>'campus_user']);
        $this->staff=User::create(['name'=>'Cleaning Staff','email'=>'staff@example.test','password'=>'secure-password-123','role'=>'staff']);
        $this->location=CampusLocation::create(['name'=>'Library']);
        $this->category=CleaningCategory::create(['name'=>'Library']);
        $this->priority=CleaningPriority::create(['name'=>'High','sort_order'=>3]);
    }

    public function test_public_registration_creates_only_campus_accounts_and_login_works(): void
    {
        $this->post(route('register.store'),['name'=>'New User','email'=>'new@marwadiuniversity.ac.in','password'=>'password-12345','password_confirmation'=>'password-12345'])->assertRedirect(route('dashboard'));
        $this->assertDatabaseHas('users',['email'=>'new@marwadiuniversity.ac.in','role'=>'campus_user']);
        $this->assertDatabaseMissing('users',['email'=>'new@marwadiuniversity.ac.in','role'=>'admin']);
        auth()->logout();
        $this->post(route('logout'));
        $this->post(route('login.store'),['email'=>'campus@marwadiuniversity.ac.in','password'=>'secure-password-123'])->assertRedirect(route('dashboard'));
    }

    public function test_public_registration_requires_university_email_and_staff_admin_login_is_unrestricted(): void
    {
        $this->from(route('register'))->post(route('register.store'),['name'=>'Outside User','email'=>'user@example.com','password'=>'password-12345','password_confirmation'=>'password-12345'])->assertRedirect(route('register'))->assertSessionHasErrors('email');
        $this->assertDatabaseMissing('users',['email'=>'user@example.com']);

        auth()->logout();
        $this->post(route('login.store'),['email'=>'admin@example.test','password'=>'secure-password-123'])->assertRedirect(route('dashboard'));
        auth()->logout();
        $this->post(route('login.store'),['email'=>'staff@example.test','password'=>'secure-password-123'])->assertRedirect(route('dashboard'));
    }

    public function test_existing_campus_user_without_university_email_cannot_sign_in(): void
    {
        User::create(['name'=>'Legacy Campus User','email'=>'legacy@example.test','password'=>'secure-password-123','role'=>'campus_user']);
        $this->from(route('login'))->post(route('login.store'),['email'=>'legacy@example.test','password'=>'secure-password-123'])->assertRedirect(route('login'))->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_campus_user_can_submit_and_only_view_own_requests(): void
    {
        $this->actingAs($this->campus)->post(route('requests.store'),['location_id'=>$this->location->id,'category_id'=>$this->category->id,'description'=>'Spill near the reading tables','suggested_priority'=>'High'])->assertRedirect(route('dashboard'));
        $own=CleaningRequest::firstOrFail();
        $this->get(route('dashboard'))->assertOk()->assertSee('My requests');
        $this->get(route('requests.show',$own))->assertOk()->assertSee('Spill near the reading tables');
        $other=User::create(['name'=>'Another user','email'=>'other@example.test','password'=>'secure-password-123','role'=>'campus_user']);
        $otherRequest=CleaningRequest::create(['requester_id'=>$other->id,'location_id'=>$this->location->id,'category_id'=>$this->category->id,'description'=>'Private request','status'=>'Submitted']);
        $this->get(route('requests.show',$otherRequest))->assertForbidden();
        $this->get(route('admin.records.index'))->assertForbidden();
    }

    public function test_admin_approval_creates_one_task_and_staff_can_only_update_their_task(): void
    {
        $request=CleaningRequest::create(['requester_id'=>$this->campus->id,'location_id'=>$this->location->id,'category_id'=>$this->category->id,'description'=>'Clean the reading tables','status'=>'Submitted']);
        $this->actingAs($this->admin)->post(route('admin.requests.approve',$request),['assigned_staff_id'=>$this->staff->id,'priority'=>'High','scheduled_date'=>now()->addDay()->format('Y-m-d')])->assertRedirect(route('admin.requests.index'));
        $this->assertDatabaseHas('cleaning_requests',['id'=>$request->id,'status'=>'Assigned']);
        $task=CleaningRecord::where('request_id',$request->id)->firstOrFail();
        $this->assertSame(1,CleaningRecord::where('request_id',$request->id)->count());
        $this->actingAs($this->staff)->get(route('staff.tasks.show',$task))->assertOk();
        $this->get(route('dashboard'))->assertOk()->assertSee('Your cleaning tasks');
        $this->patch(route('staff.tasks.update',$task),['status'=>'In Progress'])->assertSessionHasNoErrors();
        $task->refresh();
        $this->assertSame('In Progress',$task->status);
        $this->assertDatabaseHas('cleaning_requests',['id'=>$request->id,'status'=>'In Progress']);
        $this->patch(route('staff.tasks.update',$task),['status'=>'Completed','completion_remarks'=>'Floors dried and surfaces sanitized'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('cleaning_records',['id'=>$task->id,'status'=>'Completed']);
        $this->assertDatabaseHas('cleaning_requests',['id'=>$request->id,'status'=>'Completed']);
        $this->actingAs($this->admin)->post(route('admin.requests.approve',$request),['assigned_staff_id'=>$this->staff->id,'priority'=>'High','scheduled_date'=>now()->addDay()->format('Y-m-d')])->assertStatus(422);
    }

    public function test_staff_cannot_open_or_update_another_members_task(): void
    {
        $other=User::create(['name'=>'Other Staff','email'=>'other-staff@example.test','password'=>'secure-password-123','role'=>'staff']);
        $task=CleaningRecord::create(['location_id'=>$this->location->id,'category_id'=>$this->category->id,'priority_id'=>$this->priority->id,'location'=>'Library','category'=>'Library','description'=>'Sweep','priority'=>'High','assigned_staff_id'=>$other->id,'assigned_staff'=>$other->name,'status'=>'Pending','scheduled_date'=>now()->addDay()]);
        $this->actingAs($this->staff)->get(route('staff.tasks.show',$task))->assertForbidden();
        $this->patch(route('staff.tasks.update',$task),['status'=>'In Progress'])->assertForbidden();
    }

    public function test_admin_management_pages_render(): void
    {
        $this->actingAs($this->admin);
        $this->get(route('admin.requests.index'))->assertOk();
        $this->get(route('admin.staff.index'))->assertOk();
        $this->get(route('admin.staff.create'))->assertOk();
        $this->get(route('admin.locations.index'))->assertOk();
        $this->get(route('admin.categories.index'))->assertOk();
        $this->get(route('admin.priorities.index'))->assertOk();
        $this->get(route('admin.reports.index'))->assertOk();
    }
}

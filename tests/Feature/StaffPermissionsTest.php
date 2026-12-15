<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\StaffPermissions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class StaffPermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_inheritance_overrides_and_deactivation()
    {
        $user = User::create(['email'=>'staff@example.test','first_name'=>'Staff','user_type'=>2,'is_active'=>1]);
        $this->assertTrue(StaffPermissions::allows($user, 'trips.view'));
        $role = DB::table('staff_roles')->insertGetId(['name'=>'Dispatcher','active'=>1]);
        DB::table('staff_role_permissions')->insert(['role_id'=>$role,'permission'=>'trips.view']);
        DB::table('staff_access_assignments')->insert(['user_id'=>$user->id,'role_id'=>$role]);
        $this->assertTrue(StaffPermissions::allows($user, 'trips.view'));
        $this->assertFalse(StaffPermissions::allows($user, 'trips.delete'));
        DB::table('staff_permission_overrides')->insert(['user_id'=>$user->id,'permission'=>'trips.view','allowed'=>0]);
        $this->assertFalse(StaffPermissions::allows($user, 'trips.view'));
        DB::table('staff_permission_overrides')->insert(['user_id'=>$user->id,'permission'=>'drivers.view','allowed'=>1]);
        $this->assertTrue(StaffPermissions::allows($user, 'drivers.view'));
        DB::table('staff_roles')->where('id',$role)->update(['active'=>0]);
        $this->assertFalse(StaffPermissions::allows($user, 'trips.view'));
    }

    public function test_denied_staff_cannot_open_report_api_or_manage_access()
    {
        $user = User::create(['email'=>'restricted@example.test','first_name'=>'Staff','user_type'=>2,'is_active'=>1]);
        DB::table('staff_access_assignments')->insert(['user_id'=>$user->id]);
        $this->actingAs($user)->get('/reports-api')->assertForbidden();
        $this->get('/superadmin/access-control')->assertForbidden();
    }

    public function test_superadmin_can_manage_role_and_assign_it_to_staff()
    {
        $admin = User::create(['email'=>'super@example.test','first_name'=>'Super','user_type'=>1,'is_active'=>1]);
        $staff = User::create(['email'=>'staff2@example.test','first_name'=>'Staff','user_type'=>2,'is_active'=>1]);
        $this->actingAs($admin)->get('/superadmin/access-control')->assertOk();
        $this->post('/superadmin/access-control/role', ['name'=>'Dispatcher','active'=>1,'permissions'=>['trips.view']])->assertRedirect();
        $id = DB::table('staff_roles')->where('name','Dispatcher')->value('id');
        $this->assertNotNull($id);
        $this->post('/superadmin/access-control/assignment', ['user_id'=>$staff->id,'role_id'=>$id,'overrides'=>['trips.delete'=>'deny']])->assertRedirect();
        $html = $this->get('/superadmin/access-control')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/<option value="'. $id .'"\s+selected\s*>Dispatcher<\/option>/', $html);
        $this->assertTrue(StaffPermissions::allows($staff, 'trips.view'));
        $this->assertFalse(StaffPermissions::allows($staff, 'trips.delete'));
        $this->assertSame(2, DB::table('staff_access_audit')->count());
    }

    public function test_role_permissions_remain_checked_after_editing()
    {
        $admin = User::create(['email'=>'role-owner@example.test','first_name'=>'Super','user_type'=>1,'is_active'=>1]);
        $this->actingAs($admin)->post('/superadmin/access-control/role', ['name'=>'Operations','active'=>1,'permissions'=>['trips.view']])->assertRedirect();
        $id = DB::table('staff_roles')->where('name','Operations')->value('id');
        $this->post('/superadmin/access-control/role', ['id'=>$id,'name'=>'Operations','active'=>1,'permissions'=>['trips.view','drivers.view']])->assertRedirect();
        $html = $this->get('/superadmin/access-control')->assertOk()->getContent();
        $this->assertMatchesRegularExpression('/value="trips\\.view"\\s+checked/', $html);
        $this->assertMatchesRegularExpression('/value="drivers\\.view"\\s+checked/', $html);
        $this->assertDatabaseHas('staff_role_permissions', ['role_id'=>$id,'permission'=>'drivers.view']);
    }
}

<?php

namespace Tests\Feature;

use App\Models\Page;
use App\Models\Driver;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SuperadminReviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_policy_editors_save_and_public_pages_show_the_saved_content()
    {
        $admin = User::create(['first_name'=>'Admin', 'email'=>'policy@example.test', 'user_type'=>1, 'is_active'=>1]);
        foreach (['refund-policy'=>'Refund Policy', 'privacy-policy'=>'Privacy Policy', 'terms-conditions'=>'Terms & Conditions'] as $slug => $name) {
            $this->actingAs($admin)->post('/superadmin/pages/'.$slug, ['body'=>'<p>Review '.$name.'</p>'])->assertRedirect();
            $this->assertDatabaseHas('pages', ['name'=>$name, 'title'=>$name, 'contents'=>'<p>Review '.$name.'</p>']);
            $this->get('/'.$slug)->assertOk()->assertSee('Review '.$name, false);
        }
    }

    public function test_staff_cannot_edit_superadmin_policy_pages()
    {
        $staff = User::create(['first_name'=>'Staff', 'email'=>'policy-staff@example.test', 'user_type'=>3, 'is_active'=>1]);
        $this->actingAs($staff)->post('/superadmin/pages/refund-policy', ['body'=>'unapproved'])->assertForbidden();
        $this->assertDatabaseMissing('pages', ['contents'=>'unapproved']);
    }

    public function test_vehicle_search_returns_only_matching_drivers()
    {
        $admin = User::create(['first_name'=>'Admin', 'email'=>'driver-filter@example.test', 'user_type'=>1, 'is_active'=>1]);
        Driver::create(['first_name'=>'Match', 'vehicle_id'=>'VEH-UNIQUE', 'phone'=>'08012345670']);
        Driver::create(['first_name'=>'Other', 'vehicle_id'=>'VEH-OTHER', 'phone'=>'08012345671']);
        $this->actingAs($admin)->get('/driver-list-detail?search_vehicle=UNIQUE', ['X-Requested-With'=>'XMLHttpRequest'])
            ->assertOk()->assertSee('VEH-UNIQUE')->assertDontSee('VEH-OTHER');
    }

    public function test_change_password_rejects_wrong_password_and_confirmation_then_accepts_valid_change()
    {
        $admin = User::create(['first_name'=>'Admin', 'email'=>'password@example.test', 'user_type'=>1, 'is_active'=>1, 'password'=>Hash::make('OriginalPassword123!')]);
        $this->actingAs($admin)->post('/change-password', ['old_password'=>'wrong', 'new_password'=>'NewPassword123!', 'confirm-new-password'=>'NewPassword123!'])->assertSessionHas('error_message');
        $this->assertTrue(Hash::check('OriginalPassword123!', $admin->fresh()->password));
        $this->post('/change-password', ['old_password'=>'OriginalPassword123!', 'new_password'=>'NewPassword123!', 'confirm-new-password'=>'different'])->assertSessionHasErrors();
        $this->assertTrue(Hash::check('OriginalPassword123!', $admin->fresh()->password));
        $this->post('/change-password', ['old_password'=>'OriginalPassword123!', 'new_password'=>'NewPassword123!', 'confirm-new-password'=>'NewPassword123!'])->assertSessionHas('success_message');
        $this->assertTrue(Hash::check('NewPassword123!', $admin->fresh()->password));
    }

    public function test_superadmin_can_edit_a_driver_without_tracking_provider()
    {
        config(['integrations.tracking_enabled'=>false]);
        $admin = User::create(['first_name'=>'Admin', 'email'=>'driver-admin@example.test', 'user_type'=>1, 'is_active'=>1]);
        $merchant = User::create(['first_name'=>'Merchant', 'email'=>'driver-merchant@example.test', 'user_type'=>4, 'is_active'=>1]);
        $staff = User::create(['first_name'=>'Staff', 'email'=>'driver-staff@example.test', 'user_type'=>3, 'is_active'=>1, 'merchant_assigned'=>$merchant->id]);
        $driver = Driver::create(['first_name'=>'Before', 'phone'=>'08012345678', 'vehicle_id'=>'TEST123', 'user_id'=>$staff->id, 'merchant_id'=>$merchant->id]);
        $this->actingAs($admin)->post('/driver/edit/'.$driver->id, [
            'first_name'=>'After', 'last_name'=>'Driver', 'phone'=>'08012345678', 'vehicle_id'=>'TEST123',
            'user_id'=>$staff->id, 'merchant'=>$merchant->id, 'voice_number'=>'08012345679', 'device_serial_number'=>'TEST1234',
        ])->assertRedirect('/driver-list')->assertSessionHas('success');
        $this->assertSame('After', $driver->fresh()->first_name);
    }

    public function test_superadmin_can_add_a_driver_without_tracking_provider()
    {
        config(['integrations.tracking_enabled'=>false, 'integrations.image_disk'=>'local']);
        \Illuminate\Support\Facades\Storage::fake('local');
        $admin = User::create(['first_name'=>'Admin', 'email'=>'add-driver-admin@example.test', 'user_type'=>1, 'is_active'=>1]);
        $merchant = User::create(['first_name'=>'Merchant', 'email'=>'add-driver-merchant@example.test', 'user_type'=>4, 'is_active'=>1]);
        $staff = User::create(['first_name'=>'Staff', 'email'=>'add-driver-staff@example.test', 'user_type'=>3, 'is_active'=>1, 'merchant_assigned'=>$merchant->id]);
        $this->actingAs($admin)->post('/driver/add', [
            'first_name'=>'Test Driver', 'phone'=>'08012345670', 'vehicle_id'=>'TEST789', 'login_pin'=>'1234',
            'user_id'=>$staff->id, 'merchant'=>$merchant->id, 'voice_number'=>'08012345671', 'device_serial_number'=>'TEST789',
            'crop_image_id'=>'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+/a0kAAAAASUVORK5CYII=',
        ])->assertRedirect('/driver-list')->assertSessionHas('success');
        $this->assertDatabaseHas('drivers', ['first_name'=>'Test Driver', 'vehicle_id'=>'TEST789']);
    }
}

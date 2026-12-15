<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\StaffPermissions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StaffAccessController extends Controller
{
    public function index()
    {
        return view('access-control.index', [
            'roles' => DB::table('staff_roles')->orderBy('name')->get(),
            'rolePermissions' => DB::table('staff_role_permissions')->get()->groupBy('role_id'),
            'users' => User::whereIn('user_type', [2, 3, 5])->orderBy('email')->get(),
            'assignments' => DB::table('staff_access_assignments')->get()->keyBy('user_id'),
            'overrides' => DB::table('staff_permission_overrides')->get()->groupBy('user_id'),
            'catalog' => StaffPermissions::catalog(),
        ]);
    }

    public function role(Request $request)
    {
        $data = $request->validate([
            'id' => ['nullable', 'integer', Rule::exists('staff_roles', 'id')],
            'name' => ['required', 'string', 'max:100', Rule::unique('staff_roles', 'name')->ignore($request->input('id'))],
            'description' => 'nullable|string|max:1000', 'active' => 'nullable|boolean',
            'permissions' => 'array', 'permissions.*' => [Rule::in(StaffPermissions::keys())],
        ]);
        DB::transaction(function () use ($data, $request) {
            $id = $data['id'] ?? null;
            $before = $id ? DB::table('staff_roles')->where('id', $id)->first() : null;
            $values = ['name'=>$data['name'], 'description'=>$data['description'] ?? null, 'active'=>$request->boolean('active'), 'updated_at'=>now()];
            if ($id) DB::table('staff_roles')->where('id', $id)->update($values);
            else $id = DB::table('staff_roles')->insertGetId($values + ['created_at'=>now()]);
            $oldPermissions = DB::table('staff_role_permissions')->where('role_id', $id)->pluck('permission')->all();
            DB::table('staff_role_permissions')->where('role_id', $id)->delete();
            foreach (array_unique($data['permissions'] ?? []) as $permission) DB::table('staff_role_permissions')->insert(['role_id'=>$id, 'permission'=>$permission]);
            $this->audit($request, 'role.save', 'role', $id, ['role'=>$before,'permissions'=>$oldPermissions], ['role'=>$values,'permissions'=>$data['permissions'] ?? []]);
        });
        return back()->with('success', 'Role saved.');
    }

    public function assignment(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', Rule::exists('users', 'id')->whereIn('user_type', [2,3,5])],
            'role_id' => ['nullable', Rule::exists('staff_roles', 'id')->where('active', 1)],
            'overrides' => 'array', 'overrides.*' => [Rule::in(['inherit','allow','deny'])],
        ]);
        foreach (array_keys($data['overrides'] ?? []) as $key) abort_unless(in_array($key, StaffPermissions::keys(), true), 422);
        DB::transaction(function () use ($data, $request) {
            $id = $data['user_id'];
            $before = ['assignment'=>DB::table('staff_access_assignments')->where('user_id',$id)->first(), 'overrides'=>DB::table('staff_permission_overrides')->where('user_id',$id)->get()];
            DB::table('staff_access_assignments')->updateOrInsert(['user_id'=>$id], ['role_id'=>$data['role_id'] ?? null, 'updated_at'=>now()]);
            DB::table('staff_permission_overrides')->where('user_id',$id)->delete();
            foreach ($data['overrides'] ?? [] as $key=>$value) if ($value !== 'inherit') DB::table('staff_permission_overrides')->insert(['user_id'=>$id,'permission'=>$key,'allowed'=>$value === 'allow']);
            $this->audit($request, 'assignment.save', 'user', $id, $before, $data);
        });
        return back()->with('success', 'Staff access saved.');
    }

    private function audit(Request $request, string $action, string $type, int $id, $before, $after): void
    {
        DB::table('staff_access_audit')->insert(['actor_id'=>$request->user()->id,'action'=>$action,'subject_type'=>$type,'subject_id'=>$id,'before'=>json_encode($before),'after'=>json_encode($after),'created_at'=>now(),'updated_at'=>now()]);
    }
}

@extends('layouts/contentLayoutMaster')
@section('title', 'Access Control')
@section('content')
<div class="container-fluid">
    <h2>Access Control</h2>
    <p>Manage staff roles and individual access. Existing staff keep their current access until assigned here.</p>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <h3>Roles</h3>
    @foreach($roles->concat(collect([(object)['id'=>null,'name'=>'','description'=>'','active'=>true]])) as $role)
    <details class="card p-2 mb-2">
        <summary>{{ $role->id ? $role->name : 'Create role' }}</summary>
        <form method="POST" action="{{ route('staff-access.role') }}">@csrf
            <input type="hidden" name="id" value="{{ $role->id }}">
            <label>Role name <input class="form-control" name="name" required value="{{ $role->name }}"></label>
            <label>Description <input class="form-control" name="description" value="{{ $role->description }}"></label>
            <label><input type="checkbox" name="active" value="1" @checked($role->active)> Active</label>
            @foreach($catalog as $area=>$actions)
            <fieldset><legend class="h5">{{ ucfirst(str_replace('_',' ', $area)) }}</legend>
                @foreach($actions as $action)
                @php $key = $area.'.'.$action; $selected = ($rolePermissions[$role->id] ?? collect())->contains('permission', $key); @endphp
                <label class="mr-2"><input type="checkbox" name="permissions[]" value="{{ $key }}" @checked($selected)> {{ ucfirst($action) }}</label>
                @endforeach
            </fieldset>
            @endforeach
            <button class="btn btn-primary" type="submit">Save role</button>
        </form>
    </details>
    @endforeach
    <h3>Staff access</h3>
    @foreach($users as $staff)
    @php $assignment = $assignments[$staff->id] ?? null; $staffOverrides = ($overrides[$staff->id] ?? collect())->keyBy('permission'); @endphp
    <details class="card p-2 mb-2">
        <summary>{{ $staff->full_name }} — {{ $staff->email }} {{ $assignment ? '' : '(existing access)' }}</summary>
        <form method="POST" action="{{ route('staff-access.assignment') }}">@csrf
            <input type="hidden" name="user_id" value="{{ $staff->id }}">
            <label>Role <select class="form-control" name="role_id"><option value="">No role</option>
                @foreach($roles as $role) @if($role->active)<option value="{{ $role->id }}" @selected($assignment && $assignment->role_id == $role->id)>{{ $role->name }}</option>@endif @endforeach
            </select></label>
            @foreach($catalog as $area=>$actions)
            <fieldset><legend class="h5">{{ ucfirst(str_replace('_',' ', $area)) }}</legend>
                @foreach($actions as $action)
                @php $key=$area.'.'.$action; $override=$staffOverrides[$key] ?? null; $value=$override ? ($override->allowed ? 'allow':'deny') : 'inherit'; @endphp
                <label class="mr-2">{{ ucfirst($action) }} <select name="overrides[{{ $key }}]">
                    <option value="inherit" @selected($value === 'inherit')>Inherit</option><option value="allow" @selected($value === 'allow')>Allow</option><option value="deny" @selected($value === 'deny')>Deny</option>
                </select></label>
                @endforeach
            </fieldset>
            @endforeach
            <button class="btn btn-primary" type="submit">Save access</button>
        </form>
    </details>
    @endforeach
</div>
@endsection

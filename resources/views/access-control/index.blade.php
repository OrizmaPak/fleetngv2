@extends('layouts/contentLayoutMaster')
@section('title', 'Access Control')
@section('page-style')
<style>
.access-page{max-width:1120px;margin:auto;color:#23334d}.access-page .access-intro{margin-bottom:26px}.access-page .access-intro h2{font-size:1.8rem;font-weight:700;margin-bottom:8px}.access-page .access-intro p,.access-page .access-help{color:#687993;line-height:1.6}.access-page .access-section{background:#fff;border:1px solid #e1e8f1;border-radius:16px;padding:24px;margin-bottom:22px;box-shadow:0 6px 24px rgba(30,54,90,.05)}.access-page .access-section h3{font-size:1.15rem;font-weight:700;margin:0 0 6px}.access-page .access-section-header{display:flex;align-items:start;justify-content:space-between;gap:16px;margin-bottom:16px}.access-page details.access-item{border:1px solid #e1e8f1;border-radius:12px;margin:10px 0;background:#fff;overflow:hidden}.access-page details[open].access-item{border-color:#b7cceb;box-shadow:0 3px 15px rgba(40,70,115,.07)}.access-page summary{cursor:pointer;list-style:none;padding:16px 18px;font-weight:600;display:flex;align-items:center;justify-content:space-between;gap:12px}.access-page summary::-webkit-details-marker{display:none}.access-page summary:after{content:'+';font-size:22px;color:#4477bd;font-weight:400}.access-page details[open]>summary:after{content:'−'}.access-page .access-form{padding:18px;border-top:1px solid #e8edf4}.access-page .access-fields{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:16px;margin-bottom:20px}.access-page .access-fields label,.access-page .access-role-label{display:block;font-weight:600}.access-page .access-fields input,.access-page select{margin-top:6px}.access-page .access-role-label{max-width:360px;margin-bottom:20px}.access-page .access-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(245px,1fr));gap:12px;margin:16px 0 22px}.access-page fieldset{border:1px solid #e5eaf2;border-radius:10px;padding:14px;min-width:0;background:#f9fbfe}.access-page legend{float:none;width:auto;font-size:.92rem;font-weight:700;color:#344c6c;margin:0 0 10px}.access-page .access-option{display:inline-flex;align-items:center;gap:6px;margin:0 14px 8px 0;font-weight:500}.access-page .access-override{display:flex;align-items:center;justify-content:space-between;gap:12px;margin:8px 0;font-weight:500}.access-page .access-override select{width:115px;max-width:55%;border:1px solid #ccd7e5;border-radius:6px;padding:6px;background:#fff;color:#344c6c}.access-page .access-note{font-size:.85rem;color:#687993}.access-page .access-badge{font-size:.72rem;border-radius:20px;background:#edf3fc;color:#44638a;padding:4px 9px;white-space:nowrap}.access-page .access-person{min-width:0;overflow-wrap:anywhere}.access-page input[type=checkbox]{accent-color:#326fc0}.access-page .access-submit{min-width:130px}.access-page details:focus-within summary{outline-color:#4b82ca}@media(max-width:600px){.access-page .access-section{padding:16px}.access-page .access-fields{grid-template-columns:1fr}.access-page summary{padding:14px}.access-page .access-form{padding:14px}.access-page .access-grid{grid-template-columns:1fr}}
</style>
@endsection
@section('content')
<div class="access-page">
    <div class="access-intro"><h2>Access Control</h2>
    <p>Manage roles and decide what each staff member can access.</p></div>
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
    <section class="access-section"><div class="access-section-header"><div><h3>Roles</h3><p class="access-help">Create reusable roles and select the actions each role can perform.</p></div><span class="access-badge">{{ $roles->count() }} roles</span></div>
    @foreach($roles->concat(collect([(object)['id'=>null,'name'=>'','description'=>'','active'=>true]])) as $role)
    <details class="access-item">
        <summary><span>{{ $role->id ? $role->name : 'Create a new role' }}</span>@if($role->id)<span class="access-badge">{{ $role->active ? 'Active' : 'Inactive' }}</span>@endif</summary>
        <form class="access-form" method="POST" action="{{ route('staff-access.role') }}">@csrf
            <input type="hidden" name="id" value="{{ $role->id }}">
            <div class="access-fields"><label>Role name <input class="form-control" name="name" required value="{{ $role->name }}" placeholder="e.g. Dispatcher"></label>
            <label>Description <input class="form-control" name="description" value="{{ $role->description }}" placeholder="What is this role responsible for?"></label></div>
            <label class="access-option"><input type="checkbox" name="active" value="1" {{ $role->active ? 'checked' : '' }}> Role is active</label>
            <p class="access-note">Select the permissions included in this role.</p><div class="access-grid">
            @foreach($catalog as $area=>$actions)
            <fieldset><legend class="h5">{{ ucfirst(str_replace('_',' ', $area)) }}</legend>
                @foreach($actions as $action)
                @php $key = $area.'.'.$action; $selected = ($rolePermissions[$role->id] ?? collect())->contains('permission', $key); @endphp
                <label class="access-option"><input type="checkbox" name="permissions[]" value="{{ $key }}" {{ $selected ? 'checked' : '' }}> {{ ucfirst($action) }}</label>
                @endforeach
            </fieldset>
            @endforeach
            </div><button class="btn btn-primary access-submit" type="submit">Save role</button>
        </form>
    </details>
    @endforeach
    </section><section class="access-section"><div class="access-section-header"><div><h3>Staff access</h3><p class="access-help">Assign a role, then adjust individual permissions where needed. Existing access remains until you save an assignment.</p></div><span class="access-badge">{{ $users->count() }} staff</span></div>
    <label for="staff-search">Search staff by name or email</label>
    <input id="staff-search" type="search" class="form-control mb-2" placeholder="Type a name or email" autocomplete="off">
    <p id="staff-results" class="access-note" aria-live="polite"></p>
    <div id="staff-list">
    @foreach($users as $staff)
    @php $assignment = $assignments[$staff->id] ?? null; $staffOverrides = ($overrides[$staff->id] ?? collect())->keyBy('permission'); $assignedRole = $assignment ? $roles->firstWhere('id', $assignment->role_id) : null; @endphp
    <details class="access-item staff-item" data-search="{{ mb_strtolower(trim($staff->full_name . ' ' . $staff->email)) }}">
        <summary><span class="access-person">{{ $staff->full_name }}<br><span class="access-note">{{ $staff->email }}</span></span><span class="access-badge">{{ $assignedRole ? $assignedRole->name . ($assignedRole->active ? '' : ' (inactive)') : ($assignment ? 'No role' : 'Existing access') }}</span></summary>
        <form class="access-form" method="POST" action="{{ route('staff-access.assignment') }}">@csrf
            <input type="hidden" name="user_id" value="{{ $staff->id }}">
            <label class="access-role-label">Assign role <select class="form-control" name="role_id"><option value="">No role</option>
                @foreach($roles as $role) @if($role->active || ($assignment && $assignment->role_id == $role->id))<option value="{{ $role->id }}" {{ $assignment && $assignment->role_id == $role->id ? 'selected' : '' }} {{ !$role->active ? 'disabled' : '' }}>{{ $role->name }}{{ !$role->active ? ' (inactive — select an active role)' : '' }}</option>@endif @endforeach
            </select></label>
            @if(!$roles->where('active', true)->count()) <p class="access-note">Create and activate a role above to assign it to staff.</p> @endif
            <p class="access-note">Inherit follows the selected role. Allow grants an action; Deny removes it.</p><div class="access-grid">@foreach($catalog as $area=>$actions)
            <fieldset><legend class="h5">{{ ucfirst(str_replace('_',' ', $area)) }}</legend>
                @foreach($actions as $action)
                @php $key=$area.'.'.$action; $override=$staffOverrides[$key] ?? null; $value=$override ? ($override->allowed ? 'allow':'deny') : 'inherit'; @endphp
                <label class="access-override">{{ ucfirst($action) }} <select name="overrides[{{ $key }}]">
                    <option value="inherit" {{ $value === 'inherit' ? 'selected' : '' }}>Inherit</option><option value="allow" {{ $value === 'allow' ? 'selected' : '' }}>Allow</option><option value="deny" {{ $value === 'deny' ? 'selected' : '' }}>Deny</option>
                </select></label>
                @endforeach
            </fieldset>
            @endforeach
            </div><button class="btn btn-primary access-submit" type="submit">Save access</button>
        </form>
    </details>
    @endforeach
    </div>
    <nav aria-label="Staff list pages" class="d-flex align-items-center" style="gap:12px;margin-top:16px">
        <button type="button" id="staff-prev" class="btn btn-outline-primary">Previous</button>
        <span id="staff-page" aria-live="polite"></span>
        <button type="button" id="staff-next" class="btn btn-outline-primary">Next</button>
    </nav>
    </section>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var items = Array.from(document.querySelectorAll('#staff-list .staff-item'));
    var search = document.getElementById('staff-search'), previous = document.getElementById('staff-prev'), next = document.getElementById('staff-next');
    var page = 1, pageSize = 10;
    function render() {
        var term = search.value.trim().toLocaleLowerCase();
        var matches = items.filter(function (item) { return item.dataset.search.toLocaleLowerCase().includes(term); });
        var pages = Math.max(1, Math.ceil(matches.length / pageSize));
        page = Math.min(page, pages);
        items.forEach(function (item) { item.hidden = true; });
        matches.slice((page - 1) * pageSize, page * pageSize).forEach(function (item) { item.hidden = false; });
        document.getElementById('staff-results').textContent = matches.length ? matches.length + ' staff found' : 'No staff found.';
        document.getElementById('staff-page').textContent = 'Page ' + page + ' of ' + pages;
        previous.disabled = page === 1; next.disabled = page === pages;
    }
    search.addEventListener('input', function () { page = 1; render(); });
    previous.addEventListener('click', function () { page--; render(); });
    next.addEventListener('click', function () { page++; render(); });
    render();
});
</script>
@endsection

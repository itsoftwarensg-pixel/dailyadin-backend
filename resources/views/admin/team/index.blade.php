@extends('layout.admin')
@section('title', 'Manage Team | Daily Adin')
@section('content')
<section class="content-header"><h1>Manage Team</h1><p>Edit the people and departments shown on the public “আমরা” page.</p></section>
<section class="content">
  @if($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
  <div class="box box-primary"><div class="box-header"><h3 class="box-title">Add department</h3></div><div class="box-body">
    <form action="{{ route('team.departments.store') }}" method="post" class="row">@csrf
      <div class="form-group col-sm-3"><label>Slug</label><input class="form-control" name="slug" required placeholder="e.g. reporting"></div>
      <div class="form-group col-sm-4"><label>Title</label><input class="form-control" name="title" required></div>
      <div class="form-group col-sm-2"><label>Order</label><input class="form-control" type="number" min="0" name="sort_order" value="{{ $departments->count() }}" required></div>
      <div class="form-group col-sm-2"><label><input type="checkbox" name="is_visible" value="1" checked> Visible</label><br><button class="btn btn-primary">Add</button></div>
    </form>
  </div></div>
  <div class="box"><div class="box-header"><h3 class="box-title">Departments</h3></div><div class="box-body">
    @foreach($departments as $department)
      <div class="row" style="border-top:1px solid #eee;padding-top:10px">
        <form action="{{ route('team.departments.update', $department) }}" method="post">@csrf @method('PUT')
          <div class="col-sm-3 form-group"><input class="form-control" name="slug" value="{{ $department->slug }}" required></div>
          <div class="col-sm-4 form-group"><input class="form-control" name="title" value="{{ $department->title }}" required></div>
          <div class="col-sm-2 form-group"><input class="form-control" type="number" min="0" name="sort_order" value="{{ $department->sort_order }}" required></div>
          <div class="col-sm-2 form-group"><label><input type="checkbox" name="is_visible" value="1" @checked($department->is_visible)> Visible</label> <button class="btn btn-sm btn-success">Save</button></div>
        </form>
        <div class="col-sm-1"><form action="{{ route('team.departments.destroy', $department) }}" method="post" onsubmit="return confirm('Delete this department?')">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Delete</button></form></div>
      </div>
    @endforeach
  </div></div>
  <div class="box box-primary"><div class="box-header"><h3 class="box-title">Add member</h3></div><div class="box-body">
    <form action="{{ route('team.members.store') }}" method="post" enctype="multipart/form-data">@csrf
      @include('admin.team.member-fields', ['member' => null])
      <button class="btn btn-primary">Add member</button>
    </form>
  </div></div>
  <div class="box"><div class="box-header"><h3 class="box-title">Members</h3></div><div class="box-body">
    @foreach($members as $member)
      <details style="border-bottom:1px solid #ddd;padding:10px 0"><summary style="cursor:pointer"><strong>{{ $member->name }}</strong> — {{ $member->role }} <small>({{ $member->is_leadership ? 'Leadership' : ($member->department->title ?? 'Unassigned') }}) {{ $member->is_visible ? '' : '· Hidden' }}</small></summary>
        <div style="padding:12px 0"><form action="{{ route('team.members.update', $member) }}" method="post" enctype="multipart/form-data">@csrf @method('PUT')
          @include('admin.team.member-fields', ['member' => $member])
          <button class="btn btn-success">Save changes</button>
        </form>
        <form action="{{ route('team.members.destroy', $member) }}" method="post" style="margin-top:8px" onsubmit="return confirm('Delete this member?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Delete member</button></form></div>
      </details>
    @endforeach
  </div></div>
</section>
@endsection

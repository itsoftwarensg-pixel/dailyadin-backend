<div class="row">
  <div class="form-group col-sm-4"><label>Name</label><input class="form-control" name="name" value="{{ $member->name ?? '' }}" required></div>
  <div class="form-group col-sm-4"><label>Role</label><input class="form-control" name="role" value="{{ $member->role ?? '' }}" required></div>
  <div class="form-group col-sm-4"><label>Department</label><select class="form-control" name="team_department_id"><option value="">Select department (or leadership)</option>@foreach($departments as $department)<option value="{{ $department->id }}" @selected(($member->team_department_id ?? null) == $department->id)>{{ $department->title }}</option>@endforeach</select></div>
</div>
<div class="row">
  <div class="form-group col-sm-2"><label>Order</label><input class="form-control" type="number" min="0" name="sort_order" value="{{ $member->sort_order ?? 0 }}" required></div>
  <div class="form-group col-sm-4"><label>Portrait (JPG, PNG or WebP; max 2 MB)</label><input type="file" name="photo" accept="image/jpeg,image/png,image/webp" class="form-control"></div>
  <div class="form-group col-sm-3"><label>Portrait CSS classes (optional)</label><input class="form-control" name="portrait_class_name" value="{{ $member->portrait_class_name ?? '' }}"></div>
  <div class="form-group col-sm-6" style="padding-top:25px">
    <label style="margin-right:15px"><input type="checkbox" name="is_visible" value="1" @checked($member->is_visible ?? true)> Visible</label>
    <label style="margin-right:15px"><input type="checkbox" name="is_leadership" value="1" @checked($member->is_leadership ?? false)> Leadership</label>
    <label style="margin-right:15px"><input type="checkbox" name="is_digital_lead" value="1" @checked($member->is_digital_lead ?? false)> Digital lead</label>
    <label style="margin-right:15px"><input type="checkbox" name="fill_portrait" value="1" @checked($member->fill_portrait ?? false)> Fill portrait frame</label>
    @if($member?->photo)<label><input type="checkbox" name="remove_photo" value="1"> Remove photo</label>@endif
  </div>
</div>
@if($member?->photo)<p>Current photo: <a href="{{ str_starts_with($member->photo, 'team/') ? asset('storage/'.$member->photo) : config('app.web_app_base_url', 'https://www.dailyadin.com').$member->photo }}" target="_blank" rel="noopener">View</a></p>@endif

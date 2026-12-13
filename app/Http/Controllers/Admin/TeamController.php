<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TeamDepartment;
use App\Models\TeamMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    public function index()
    {
        return view('admin.team.index', [
            'departments' => TeamDepartment::orderBy('sort_order')->orderBy('id')->get(),
            'members' => TeamMember::with('department')->orderBy('is_leadership', 'desc')->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }

    public function saveDepartment(Request $request, ?TeamDepartment $department = null)
    {
        $data = $request->validate([
            'slug' => ['required', 'alpha_dash', 'max:100', Rule::unique('team_departments')->ignore($department?->id)],
            'title' => 'required|string|max:255',
            'sort_order' => 'required|integer|min:0',
        ]);
        $data['is_visible'] = $request->boolean('is_visible');
        ($department ?? new TeamDepartment)->fill($data)->save();
        return back()->with('message', 'Department saved.');
    }

    public function deleteDepartment(TeamDepartment $department)
    {
        $department->delete();
        return back()->with('message', 'Department deleted. Its members are now unassigned.');
    }

    public function saveMember(Request $request, ?TeamMember $member = null)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'portrait_class_name' => 'nullable|string|max:255',
            'team_department_id' => 'nullable|exists:team_departments,id',
            'sort_order' => 'required|integer|min:0',
            'photo' => 'nullable|image|mimes:jpeg,png,webp|max:2048',
        ]);
        unset($data['photo']);
        $data['is_visible'] = $request->boolean('is_visible');
        $data['is_leadership'] = $request->boolean('is_leadership');
        $data['is_digital_lead'] = $request->boolean('is_digital_lead');
        $data['fill_portrait'] = $request->boolean('fill_portrait');
        if (!$data['is_leadership'] && !$data['is_digital_lead'] && empty($data['team_department_id'])) {
            return back()->withErrors(['team_department_id' => 'Choose a department for this member.'])->withInput();
        }
        $member ??= new TeamMember;
        if ($request->hasFile('photo')) {
            if ($member->photo && str_starts_with($member->photo, 'team/')) Storage::disk('public')->delete($member->photo);
            $data['photo'] = $request->file('photo')->store('team', 'public');
        }
        if ($request->boolean('remove_photo')) {
            if ($member->photo && str_starts_with($member->photo, 'team/')) Storage::disk('public')->delete($member->photo);
            $data['photo'] = null;
        }
        $member->fill($data)->save();
        return back()->with('message', 'Team member saved.');
    }

    public function deleteMember(TeamMember $member)
    {
        if ($member->photo && str_starts_with($member->photo, 'team/')) Storage::disk('public')->delete($member->photo);
        $member->delete();
        return back()->with('message', 'Team member deleted.');
    }
}

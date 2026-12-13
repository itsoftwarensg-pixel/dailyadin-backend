<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\TeamDepartment;
use App\Models\TeamMember;

class TeamController extends Controller
{
    public function index()
    {
        $departments = TeamDepartment::where('is_visible', true)->orderBy('sort_order')->orderBy('id')
            ->with(['members' => fn ($query) => $query->where('is_visible', true)])->get();
        $leadership = TeamMember::where('is_visible', true)->where('is_leadership', true)
            ->orderBy('sort_order')->orderBy('id')->get();
        $digitalLead = TeamMember::where('is_visible', true)->where('is_digital_lead', true)
            ->orderBy('sort_order')->orderBy('id')->first();

        $photo = fn ($path) => $path && str_starts_with($path, 'team/') ? asset('storage/'.$path) : $path;
        $member = fn ($item) => [
            'id' => $item->id, 'name' => $item->name, 'role' => $item->role,
            'photo' => $photo($item->photo), 'fillPortrait' => $item->fill_portrait,
            'portraitClassName' => $item->portrait_class_name,
        ];

        return response()->json(['success' => true, 'data' => [
            'leadership' => $leadership->map($member),
            'digitalLead' => $digitalLead ? $member($digitalLead) : null,
            'departments' => $departments->map(fn ($department) => [
                'id' => $department->slug, 'title' => $department->title,
                'members' => $department->members->map($member),
            ]),
        ]]);
    }
}

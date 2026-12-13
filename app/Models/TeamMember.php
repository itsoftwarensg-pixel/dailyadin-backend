<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    protected $fillable = ['team_department_id', 'name', 'role', 'photo', 'portrait_class_name', 'sort_order', 'is_visible', 'is_leadership', 'is_digital_lead', 'fill_portrait'];
    protected $casts = ['is_visible' => 'boolean', 'is_leadership' => 'boolean', 'is_digital_lead' => 'boolean', 'fill_portrait' => 'boolean'];

    public function department()
    {
        return $this->belongsTo(TeamDepartment::class, 'team_department_id');
    }
}

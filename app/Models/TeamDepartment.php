<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeamDepartment extends Model
{
    protected $fillable = ['slug', 'title', 'sort_order', 'is_visible'];
    protected $casts = ['is_visible' => 'boolean'];

    public function members()
    {
        return $this->hasMany(TeamMember::class)->orderBy('sort_order')->orderBy('id');
    }
}

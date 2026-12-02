<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectPlan extends Model
{
    protected $table = 'project_plans';

    protected $fillable = ['project', 'outcome', 'first_week', 'risk'];

    protected $casts = [];
}

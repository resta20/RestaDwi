<?php

use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;

Route::get('/', function () {
    return view('welcome', [
        'projects' => Project::all(),
        'skills' => Skill::all(),
        'experiences' => Experience::all(),
    ]);
});
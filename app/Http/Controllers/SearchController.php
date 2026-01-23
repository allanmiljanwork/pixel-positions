<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\JobController;
use App\Models\Job;

class SearchController extends Controller
{
    public function __invoke()
    {
        $jobs = Job::query()
        ->with(['tags', 'employer'])
        ->where('title', 'LIKE', '%'.request('q')."%")
        ->get();

        return view('jobs.results', ['jobs' => $jobs]);
    }
}

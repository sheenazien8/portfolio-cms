<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use App\Models\Post;
use App\Models\Profile;
use App\Models\Project;
use Inertia\Inertia;

class WelcomeController extends Controller
{
    public function __invoke()
    {
        return Inertia::render('Welcome', [
            'profile' => Profile::first(),
            'projects' => Project::limit(3)->get()->map(fn ($p, $i) => array_merge(
                $p->toArray(),
                ['open' => $i === 0]
            )),
            'experiences' => Experience::query()->limit(5)->latest()->get(),
            'articles' => Post::limit(3)->get(),
        ]);
    }
}

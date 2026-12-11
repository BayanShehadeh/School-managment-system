<?php

namespace App\Http\Controllers\Concerns;

use App\Models\Section;
use Illuminate\Http\Request;

trait ScopesSectionsToUser
{
    /**
     * Admins get every section; teachers only the ones assigned to them.
     */
    protected function allowedSections(Request $request)
    {
        $user = $request->user();

        $query = $user->isAdmin()
            ? Section::query()
            : optional($user->teacher)->sections() ?? Section::whereRaw('1 = 0');

        return $query->with('grade', 'classroom')
            ->orderBy('sections.grade_id')->orderBy('sections.classroom_id')->orderBy('sections.name')
            ->get();
    }
}

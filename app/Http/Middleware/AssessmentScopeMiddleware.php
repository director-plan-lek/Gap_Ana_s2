<?php

namespace App\Http\Middleware;

use App\Models\Assessment;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AssessmentScopeMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();
        $assessment = $request->route('assessment');

        if ($assessment && ! $assessment instanceof Assessment) {
            $assessment = Assessment::with('program.department')->findOrFail($assessment);
            $request->route()->setParameter('assessment', $assessment);
        }

        if (! $assessment || ! $user) {
            return $next($request);
        }

        if (in_array($user->role, ['system_admin', 'executive_institute', 'council'], true)) {
            return $next($request);
        }

        $assessmentCollegeId = $assessment->program?->department?->college_id;

        if (! $assessmentCollegeId || $assessmentCollegeId !== $user->college_id) {
            abort(403, 'Out of scope');
        }

        return $next($request);
    }
}

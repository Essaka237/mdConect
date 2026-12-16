<?php

namespace App\Http\Middleware;

use App\Models\Team;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetTeamUrlDefaults
{
    public function handle(Request $request, Closure $next): Response
    {
        $teamSlug = $request->route('current_team');

        if (! $teamSlug && $user = $request->user()) {
            $team = $user->currentTeam
                ?? (method_exists($user, 'personalTeam') ? $user->personalTeam() : null)
                ?? (method_exists($user, 'teams') ? $user->teams()->first() : null)
                ?? Team::query()->first();

            $teamSlug = $team?->slug ?? ($team ? (string) $team->getKey() : 'md-consulting');
        }

        if (! $teamSlug) {
            $teamSlug = 'md-consulting';
        }

        URL::defaults(['current_team' => $teamSlug]);

        return $next($request);
    }
}

<?php

namespace App\Http\Middleware;

use App\Models\Visitor;
use Carbon\Carbon;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisitor
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET') && ! $request->is('admin*') && ! $request->is('api*') && ! $request->ajax()) {
            try {
                $ip = $request->ip() ?: '127.0.0.1';
                $today = Carbon::today()->toDateString();
                $userAgent = substr((string) $request->userAgent(), 0, 255);

                $visitor = Visitor::firstOrCreate(
                    ['ip_address' => $ip, 'visit_date' => $today],
                    ['user_agent' => $userAgent, 'hits' => 0]
                );

                $visitor->increment('hits');
            } catch (\Throwable $e) {
                // Ignore tracking error silently
            }
        }

        return $response;
    }
}

<?php

namespace App\Labs\Planning;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackArticleView
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('GET') && $response->isOk()) {
            ArticleView::create(['url' => $request->url()]);
        }

        return $response;
    }
}

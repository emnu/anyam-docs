<?php

namespace App\Http\Controllers;

use Anyam\Sdk\AnyamManager;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DocsController extends Controller
{
    public function __construct(private readonly AnyamManager $anyam)
    {
    }

    public function overview(Request $request): View
    {
        return view('docs.overview', $this->sharedData($request, 'overview', 'Anyam Platform — AI Writes the Code. Anyam Runs the Enterprise.'));
    }

    public function architecture(Request $request): View
    {
        return view('docs.architecture', $this->sharedData($request, 'architecture', 'Architecture — Anyam Platform Docs'));
    }

    public function setup(Request $request): View
    {
        return view('docs.setup', $this->sharedData($request, 'setup', 'CLI, MCP & Antigravity Setup — Anyam Platform Docs'));
    }

    public function reference(Request $request): View
    {
        return view('docs.reference', $this->sharedData($request, 'reference', 'SDK, RBAC, Timers & Shadow-Users — Anyam Platform Docs'));
    }

    public function workspace(Request $request): View
    {
        return view('docs.workspace', $this->sharedData($request, 'workspace', 'SSO Workspace — Anyam Platform Docs'));
    }

    /**
     * Build shared layout & Anyam SSO context for every page, respecting Traefik's X-Forwarded-Prefix.
     *
     * @return array<string, mixed>
     */
    private function sharedData(Request $request, string $activePage, string $title): array
    {
        $prefix = (string) $request->header('X-Forwarded-Prefix', '');
        if ($prefix === '' && is_string(config('app.url'))) {
            $prefix = (string) (parse_url((string) config('app.url'), PHP_URL_PATH) ?? '');
        }
        $basePath = $prefix !== '' && $prefix !== '/' ? '/'.trim($prefix, '/') : rtrim($request->getBaseUrl(), '/');

        $user = $this->anyam->user();

        return [
            'pageTitle' => $title,
            'activePage' => $activePage,
            'basePath' => $basePath,
            'loginUrl' => $basePath.'/auth/anyam/redirect',
            'logoutUrl' => $basePath.'/auth/anyam/logout',
            'anyamUser' => $user,
            'anyamEnv' => config('anyam.env', 'dev'),
            'controlPlaneUrl' => config('anyam.url', 'http://anyam.localhost'),
            'banner' => env('APP_DISPLAY_BANNER', 'v1.0 · Enterprise Platform'),
            'supportEmail' => env('DOCS_SUPPORT_EMAIL', 'platform@anyam.local'),
        ];
    }
}

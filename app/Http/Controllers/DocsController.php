<?php

namespace App\Http\Controllers;

use Anyam\Sdk\AnyamManager;
use App\Support\DocsCatalog;
use App\Support\TrainingCatalog;
use Illuminate\Http\RedirectResponse;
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

    public function documentation(Request $request): View
    {
        return view('docs.documentation', array_merge(
            $this->sharedData($request, 'documentation', 'Anyam Platform Documentation'),
            [
                'categories' => DocsCatalog::categories(),
            ]
        ));
    }

    public function article(Request $request, string $category, ?string $article = null): View|RedirectResponse
    {
        $resolved = DocsCatalog::findArticle($category, $article);
        abort_if($resolved === null, 404);

        if ($article === null) {
            $basePath = $this->resolveBasePath($request);

            return redirect()->to($basePath.'/docs/'.$resolved['category']['slug'].'/'.$resolved['article']['slug']);
        }

        return view('docs.article', array_merge(
            $this->sharedData(
                $request,
                'documentation',
                $resolved['article']['title'].' — '.$resolved['category']['title'].' | Anyam Docs'
            ),
            [
                'categories' => DocsCatalog::categories(),
                'currentCategory' => $resolved['category'],
                'currentArticle' => $resolved['article'],
                'prevArticle' => $resolved['prev'],
                'nextArticle' => $resolved['next'],
            ]
        ));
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

    public function training(Request $request): View
    {
        return view('docs.training', array_merge(
            $this->sharedData($request, 'training', 'Developer & AI Agent Training — Anyam Platform'),
            [
                'modules' => TrainingCatalog::modules(),
            ]
        ));
    }

    public function trainingModule(Request $request, string $module): View
    {
        $resolved = TrainingCatalog::findModule($module);
        abort_if($resolved === null, 404);

        return view('docs.training-module', array_merge(
            $this->sharedData(
                $request,
                'training',
                $resolved['module']['number'].': '.$resolved['module']['title'].' — Anyam Training'
            ),
            [
                'modules' => TrainingCatalog::modules(),
                'currentModule' => $resolved['module'],
                'prevModule' => $resolved['prev'],
                'nextModule' => $resolved['next'],
            ]
        ));
    }

    /**
     * Build shared layout & Anyam SSO context for every page, respecting Traefik's X-Forwarded-Prefix.
     *
     * @return array<string, mixed>
     */
    private function sharedData(Request $request, string $activePage, string $title): array
    {
        $basePath = $this->resolveBasePath($request);
        $user = $this->anyam->user();
        $runtime = (string) $request->query('runtime', 'laravel');
        if (! in_array($runtime, ['laravel', 'go', 'platform'], true)) {
            $runtime = 'laravel';
        }

        return [
            'pageTitle' => $title,
            'activePage' => $activePage,
            'activeRuntime' => $runtime,
            'basePath' => $basePath,
            'loginUrl' => $basePath.'/auth/anyam/redirect',
            'logoutUrl' => $basePath.'/auth/anyam/logout',
            'anyamUser' => $user,
            'anyamEnv' => config('anyam.environment', env('ANYAM_ENV', 'dev')),
            'controlPlaneUrl' => config('anyam.url', 'http://anyam.localhost'),
            'banner' => env('APP_DISPLAY_BANNER', 'v1.0 · Enterprise Platform'),
            'supportEmail' => env('DOCS_SUPPORT_EMAIL', 'platform@anyam.local'),
        ];
    }

    private function resolveBasePath(Request $request): string
    {
        $prefix = (string) $request->header('X-Forwarded-Prefix', '');
        if ($prefix === '' && is_string(config('app.url'))) {
            $prefix = (string) (parse_url((string) config('app.url'), PHP_URL_PATH) ?? '');
        }

        return $prefix !== '' && $prefix !== '/' ? '/'.trim($prefix, '/') : rtrim($request->getBaseUrl(), '/');
    }
}

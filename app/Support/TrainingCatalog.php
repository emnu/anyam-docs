<?php

namespace App\Support;

final class TrainingCatalog
{
    /**
     * Return all 8 training modules plus the Capstone project.
     *
     * @return list<array<string, mixed>>
     */
    public static function modules(): array
    {
        return [
            [
                'slug' => 'module-01-mental-model-and-guardrails',
                'number' => 'Module 1',
                'title' => 'Platform Mental Model & Guardrails',
                'duration' => '~30–45 min',
                'audience' => 'First-time App Developers & AI Coding Agents',
                'prerequisites' => 'None',
                'summary' => 'Understand how Anyam separates application code from enterprise governance, identity, and infrastructure—plus the 5 non-negotiable guardrails.',
                'objectives' => [
                    'Explain the separation of responsibilities between the Anyam Control Plane, Deployer Agents, Traefik, and App Containers.',
                    'Identify the three runtime environments (dev, staging, prod), their URL patterns, Git branches, and deployer isolation.',
                    'Apply Anyam’s 5 Non-Negotiable Guardrails when designing or generating application code.',
                ],
                'screenshot' => [
                    'src' => 'images/training/control-plane-dashboard.png',
                    'title' => 'Anyam Control Plane — Dashboard & Fleet Overview',
                    'caption' => 'The Control Plane governs SSO, IAM/RBAC, encrypted Site Properties, Timers, and Releases while business apps run in isolated containers behind Traefik v3.',
                ],
                'sections' => [
                    [
                        'heading' => '1. Why Anyam? (Code-First Enterprise Platform)',
                        'paragraphs' => [
                            'Traditional low-code platforms force you into proprietary drag-and-drop editors with vendor lock-in. Anyam takes the opposite approach: you (or your AI agent) write standard code (Laravel 13 + Inertia + Vue 3, Go, or Node) in Antigravity or VS Code, while Anyam handles the enterprise plumbing.',
                        ],
                        'bullets' => [
                            'Centralized OAuth2 PKCE SSO, 2FA, and Microsoft Entra ID federation.',
                            'Per-Environment IAM (member vs. end_user) and encrypted Site Properties/Secrets.',
                            'Managed PostgreSQL databases, Private Gateways, Scheduled Timers, Audit Logs, and zero-downtime blue/green deployments.',
                        ],
                    ],
                    [
                        'heading' => '2. Environment Topology (dev, staging, prod)',
                        'table' => [
                            'headers' => ['Environment', 'URL Pattern', 'Default Branch', 'Deployer', 'Guardrails'],
                            'rows' => [
                                ['Control Plane', 'http://anyam.localhost', '—', '—', 'Accessible only to member (IT) users.'],
                                ['Dev', 'http://dev.anyam.localhost/{slug}', 'develop', 'deployer-nonprod', 'Auto-provisions <slug>_dev DB. AI/CLI publish & timers allowed.'],
                                ['Staging', 'http://stg.anyam.localhost/{slug}', 'staging', 'deployer-nonprod', 'Auto-provisions <slug>_staging DB. publish_staging & run_staging_timer allowed.'],
                                ['Prod', 'http://prod.anyam.localhost/{slug}', 'main', 'deployer-prod', 'Human-gated Promote only. Enforces Config Drift Hard Block.'],
                            ],
                        ],
                    ],
                    [
                        'heading' => '3. The 5 Non-Negotiable Guardrails',
                        'bullets' => [
                            '1. Zero Local users Table or Login Forms — Use anyam/laravel-sdk SSO + read-only anyam_users shadow table.',
                            '2. Manifest-First (platform.json) — Declare permissions, default groups, menus, config keys, and timers in platform.json (never put user emails in platform.json).',
                            '3. Zero-Secret Policy — Never hardcode secrets or ask for raw values in chat; declare "secret": true and let operators set values in Control Plane.',
                            '4. Human-Gated Production — AI agents and PATs are blocked (403) from deploying or running timers in prod; always run check_prod_drift before handoff.',
                            '5. No In-Container cron — Write Artisan commands and let Control Plane dispatch HMAC-signed POST /_anyam/timers/{key}/run.',
                        ],
                    ],
                ],
                'lab' => null,
                'quiz' => [
                    [
                        'q' => 'Why shouldn’t an app hardcode /auth/anyam/redirect as a root-relative path?',
                        'a' => 'Traefik mounts every app under /{slug} (e.g. https://stg.domain.com/my-app). Root-relative /auth/... bypasses /{slug} and returns 404. Always use SDK helpers ($page.props.anyam.login_url or route(\'anyam.sso.redirect\')).',
                    ],
                    [
                        'q' => 'What happens when an AI agent calls list_site_properties to verify if STRIPE_SECRET is configured?',
                        'a' => 'It sees whether STRIPE_SECRET is set (is_set: true/false), while the value is always [REDACTED].',
                    ],
                    [
                        'q' => 'What stops an app from being promoted to Production if a new secret key was added in Staging?',
                        'a' => 'The Config Drift Hard Block rejects the promotion in both the UI and server-side until the key is populated in Production.',
                    ],
                ],
            ],
            [
                'slug' => 'module-02-local-environment-cli-and-mcp',
                'number' => 'Module 2',
                'title' => 'Local Environment, CLI & MCP Setup',
                'duration' => '~30 min',
                'audience' => 'First-time App Developers & AI Coding Agents',
                'prerequisites' => 'Module 1 + running Control Plane',
                'summary' => 'Generate a scoped Personal Access Token, install the unified anyam Go binary, authenticate via anyam login, and connect Antigravity MCP.',
                'objectives' => [
                    'Generate a scoped Personal Access Token (anyam_pat_...) in Control Plane.',
                    'Install and verify the unified anyam binary on macOS, Linux, or Windows.',
                    'Authenticate the CLI (anyam login) and connect Antigravity to anyam mcp.',
                    'Understand how anyam install-skill and the 13 MCP tools onboard AI agents automatically.',
                ],
                'screenshot' => [
                    'src' => 'images/training/developer-tokens.png',
                    'title' => 'Control Plane — Developer Tokens (/developer/tokens)',
                    'caption' => 'Generate scoped Personal Access Tokens (anyam_pat_...) for the anyam CLI and Antigravity MCP server.',
                ],
                'sections' => [
                    [
                        'heading' => '1. Installing the unified anyam binary',
                        'paragraphs' => [
                            'Anyam ships one self-contained Go binary (services/mcp-cli → anyam) powering both developer CLI commands and the stdio JSON-RPC 2.0 MCP server.',
                            'On Apple Silicon macOS, always remove the old inode first and ad-hoc sign with codesign so macOS does not send SIGKILL (signal 9).',
                        ],
                        'code' => [
                            'lang' => 'zsh',
                            'label' => 'macOS build & codesign',
                            'content' => "cd /opt/homebrew/var/www/anyam/services/mcp-cli\ngo test ./...\ngo build -o bin/anyam ./cmd/anyam\n\nrm -f /opt/homebrew/bin/anyam\ncp bin/anyam /opt/homebrew/bin/anyam\ncodesign --force --sign - /opt/homebrew/bin/anyam",
                        ],
                    ],
                    [
                        'heading' => '2. Authenticating & configuring Antigravity mcp_config.json',
                        'code' => [
                            'lang' => 'zsh',
                            'label' => 'Authenticate CLI & verify MCP',
                            'content' => "anyam login --url http://anyam.localhost --token anyam_pat_...\nanyam apps\nanyam install-skill\nprintf '{\"jsonrpc\":\"2.0\",\"id\":1,\"method\":\"initialize\",\"params\":{}}\n' | anyam mcp",
                        ],
                    ],
                ],
                'lab' => [
                    'title' => 'Lab 1: Authenticate CLI & Verify MCP Connection',
                    'steps' => [
                        'Sign into Anyam Control Plane (/developer/tokens) and create a scoped PAT (apps:read, apps:write, config:keys:read, manifest:sync, deploy:staging, logs:read, timers:run).',
                        'Run anyam login --url http://anyam.localhost --token anyam_pat_... and verify anyam apps succeeds.',
                        'Configure ~/.gemini/antigravity/mcp_config.json to run anyam mcp and verify the initialize handshake.',
                        'Run anyam install-skill to install anyam-app-builder SKILL.md locally.',
                    ],
                ],
                'quiz' => [
                    [
                        'q' => 'Why must you run rm -f /opt/homebrew/bin/anyam and codesign on Apple Silicon?',
                        'a' => 'Overwriting an existing signed binary in-place leaves a stale code-signing cache in the macOS kernel, which triggers SIGKILL (signal 9).',
                    ],
                ],
            ],
            [
                'slug' => 'module-03-scaffolding-and-platform-json',
                'number' => 'Module 3',
                'title' => 'Scaffolding & The platform.json Contract',
                'duration' => '~45 min',
                'audience' => 'First-time App Developers & AI Coding Agents',
                'prerequisites' => 'Modules 1 & 2',
                'summary' => 'Bootstrap a new Laravel 13 or Go application with scaffold_app / anyam new, use managed Dockerfiles, and sync platform.json.',
                'objectives' => [
                    'Scaffold a new Anyam app via scaffold_app (MCP), anyam new, or clone_app.',
                    'Author a valid platform.json (v1.0) manifest covering permissions, groups, menus, required_config_keys, and timers.',
                    'Sync platform.json to Control Plane via sync_manifest (manifest_path) or anyam sync.',
                ],
                'screenshot' => [
                    'src' => 'images/training/apps-overview.png',
                    'title' => 'Control Plane — Registered Apps & Manifest Sync',
                    'caption' => 'Apps registered via scaffold_app automatically receive dev, staging, and prod environments plus an OAuth2 PKCE client.',
                ],
                'sections' => [
                    [
                        'heading' => '1. Scaffolding & cloning apps',
                        'paragraphs' => [
                            'Calling scaffold_app (MCP) or anyam new <slug> registers the app in Control Plane, creates dev/staging/prod environments + OAuth2 client, writes platform.json, AGENTS.md, .env, and starter code, and syncs the manifest.',
                            'To join an existing app repository, use clone_app / anyam clone <slug> to clone, check out develop, and auto-write .env. Use confirm_existing: true if binding to an already-registered slug.',
                        ],
                    ],
                    [
                        'heading' => '2. Anatomy of platform.json (v1.0)',
                        'code' => [
                            'lang' => 'json',
                            'label' => 'platform.json',
                            'content' => "{\n  \"schema_version\": \"1.0\",\n  \"app\": \"invoice-portal\",\n  \"name\": \"Invoice Portal\",\n  \"version\": \"0.1.0\",\n  \"runtime\": \"laravel\",\n  \"dockerfile\": \"managed\",\n  \"health_check\": { \"path\": \"/_anyam/health\", \"timeout_seconds\": 5 },\n  \"permissions\": [\n    { \"key\": \"invoice-portal.view\", \"name\": \"View Invoices\", \"module\": \"invoices\" },\n    { \"key\": \"invoice-portal.approve\", \"name\": \"Approve Invoices\", \"module\": \"invoices\" }\n  ],\n  \"groups\": [\n    { \"slug\": \"invoice-approver\", \"name\": \"Invoice Approver\", \"permissions\": [\"invoice-portal.view\", \"invoice-portal.approve\"] }\n  ],\n  \"menus\": [\n    { \"label\": \"Invoices\", \"route\": \"/\", \"permission\": \"invoice-portal.view\" }\n  ],\n  \"required_config_keys\": [\n    { \"key\": \"ERP_WEBHOOK_SECRET\", \"type\": \"string\", \"secret\": true }\n  ]\n}",
                        ],
                    ],
                ],
                'lab' => [
                    'title' => 'Lab 2: Scaffold & Sync Your First Manifest',
                    'steps' => [
                        'Scaffold a new Laravel 13 app via scaffold_app or anyam new and inspect its generated AGENTS.md and platform.json.',
                        'Add a new permission, menu item, and config key to platform.json.',
                        'Run sync_manifest (passing manifest_path: "./platform.json") or anyam sync.',
                        'Confirm the updates appear in Control Plane via get_app_status.',
                    ],
                ],
                'quiz' => [],
            ],
            [
                'slug' => 'module-04-path-based-routing-and-frontend',
                'number' => 'Module 4',
                'title' => 'Path-Based Routing & Frontend Integration',
                'duration' => '~35 min',
                'audience' => 'First-time App Developers & AI Coding Agents',
                'prerequisites' => 'Modules 1–3',
                'summary' => 'Build routes, links, and Inertia/Blade pages that work seamlessly behind Traefik’s /{slug} path prefix and X-Forwarded-Prefix.',
                'objectives' => [
                    'Explain how Traefik v3 routes /{slug} traffic using StripPrefix and X-Forwarded-Prefix.',
                    'Prevent 404 page not found errors on SSO redirects, assets, and Inertia links.',
                    'Use anyam/laravel-sdk shared props (login_url, logout_url, base_path, menus) to build path-aware UIs.',
                ],
                'screenshot' => null,
                'sections' => [
                    [
                        'heading' => '1. How Traefik v3 routes /{slug}',
                        'paragraphs' => [
                            'When a user visits https://stg.domain.com/invoice-portal/orders, Traefik matches Host(stg.domain.com) && PathPrefix(/invoice-portal), strips /invoice-portal, forwards /orders to your container, and injects X-Forwarded-Prefix: /invoice-portal.',
                            'Never hardcode root-relative paths like href="/auth/anyam/redirect" or router.visit(\'/orders\')—they strip /{slug} and return 404.',
                        ],
                    ],
                    [
                        'heading' => '2. Path-aware Vue 3 + Inertia navigation',
                        'code' => [
                            'lang' => 'vue',
                            'label' => 'Using $page.props.anyam',
                            'content' => "<script setup>\nimport { computed } from 'vue'\nimport { Link, usePage } from '@inertiajs/vue3'\n\nconst page = usePage()\nconst anyam = computed(() => page.props.anyam ?? {})\nconst withBase = (path) => `\${anyam.value.base_path ?? ''}\${path}`\n</script>\n\n<template>\n  <Link v-for=\"item in anyam.menus\" :key=\"item.route\" :href=\"withBase(item.route)\">\n    {{ item.label }}\n  </Link>\n  <a v-if=\"!anyam.user\" :href=\"anyam.login_url\">Sign in with Anyam SSO</a>\n</template>",
                        ],
                    ],
                ],
                'lab' => [
                    'title' => 'Lab 3: Build a Path-Aware Layout & Dynamic Sidebar',
                    'steps' => [
                        'Bind SSO Sign-In / Sign-Out links to $page.props.anyam.login_url and logout_url (or route(\'anyam.sso.redirect\')).',
                        'Render a dynamic sidebar iterating over $page.props.anyam.menus prefixed with base_path.',
                        'Verify no hardcoded root-relative /auth/anyam/redirect paths remain in your templates.',
                    ],
                ],
                'quiz' => [
                    [
                        'q' => 'Why do some sidebar items declared in platform.json not appear for certain users?',
                        'a' => 'Control Plane filters menus against the user’s granted permissions for that environment before returning them to the app.',
                    ],
                ],
            ],
            [
                'slug' => 'module-05-authentication-iam-and-anyam-users',
                'number' => 'Module 5',
                'title' => 'Authentication, Per-Env IAM & anyam_users',
                'duration' => '~45 min',
                'audience' => 'First-time App Developers & AI Coding Agents',
                'prerequisites' => 'Modules 1–4',
                'summary' => 'Enforce centralized RBAC with anyam.auth and anyam.permission, isolate member vs. end_user planes, and join against anyam_users.',
                'objectives' => [
                    'Protect Laravel routes and UI actions using anyam.auth, anyam.permission:<key>, $user->can(), and $page.props.anyam.permissions.',
                    'Explain Anyam’s two user planes (member vs. end_user) and per-environment group isolation (dev, staging, prod).',
                    'Use the read-only anyam_users shadow table (AnyamUserRecord) for SQL JOINs and foreign keys.',
                ],
                'screenshot' => [
                    'src' => 'images/training/access-identity.png',
                    'title' => 'Control Plane — Access & Identity (Users & Groups)',
                    'caption' => 'Assign member (IT) and end_user (app-only) accounts to groups scoped per environment (dev, staging, prod).',
                ],
                'sections' => [
                    [
                        'heading' => '1. Stateless SSO & Middleware',
                        'code' => [
                            'lang' => 'php',
                            'label' => 'routes/web.php',
                            'content' => "Route::middleware(['anyam.auth'])->group(function () {\n    Route::get('/invoices', [InvoiceController::class, 'index'])\n        ->middleware('anyam.permission:invoice-portal.view');\n\n    Route::post('/invoices/{invoice}/approve', [InvoiceController::class, 'approve'])\n        ->middleware('anyam.permission:invoice-portal.approve');\n});",
                        ],
                    ],
                    [
                        'heading' => '2. Read-only anyam_users shadow table',
                        'paragraphs' => [
                            'AnyamServiceProvider auto-loads the anyam_users migration, upserts users on SSO login, and provides php artisan anyam:sync-users (environment-scoped via GET /api/v1/sdk/users).',
                        ],
                        'code' => [
                            'lang' => 'php',
                            'label' => 'SQL JOIN against anyam_users',
                            'content' => "\$invoices = DB::table('invoices')\n    ->join('anyam_users', 'invoices.created_by_user_id', '=', 'anyam_users.id')\n    ->select('invoices.*', 'anyam_users.name as creator_name')\n    ->get();",
                        ],
                    ],
                ],
                'lab' => [
                    'title' => 'Lab 4: Permission-Gated Route & anyam_users Join',
                    'steps' => [
                        'Declare a default group (e.g. invoice-approver) in platform.json and sync it.',
                        'Protect an approval endpoint with anyam.auth and anyam.permission:<key>.',
                        'Assign a test user to that group in Control Plane → Access & Identity for dev only.',
                        'Query a domain table joined against anyam_users after signing in via SSO.',
                    ],
                ],
                'quiz' => [
                    [
                        'q' => 'Why can’t an end_user account log into http://anyam.localhost?',
                        'a' => 'Control Plane is restricted to member (IT) users; end_user accounts are scoped to deployed apps only.',
                    ],
                ],
            ],
            [
                'slug' => 'module-06-site-properties-databases-and-gateways',
                'number' => 'Module 6',
                'title' => 'Site Properties, Managed DBs & Gateways',
                'duration' => '~40 min',
                'audience' => 'First-time App Developers & AI Coding Agents',
                'prerequisites' => 'Modules 1–5',
                'summary' => 'Manage encrypted Site Properties, auto-provisioned <slug>_<env> Postgres DBs, additive migrations, and Private Gateways.',
                'objectives' => [
                    'Declare and inspect environment-scoped Site Properties and Secrets without exposing raw secret values.',
                    'Work with Managed Databases (<slug>_<env>), DB_HOST overrides, and additive (rollback-safe) migrations.',
                    'Connect an Anyam app to on-prem or private VPC databases and internal APIs via Private Gateways.',
                ],
                'screenshot' => [
                    'src' => 'images/training/site-properties.png',
                    'title' => 'Control Plane — Site Properties & Secrets',
                    'caption' => 'Secrets are encrypted at rest in Control Plane, masked in the UI and MCP ([REDACTED]), and injected at container runtime.',
                ],
                'sections' => [
                    [
                        'heading' => '1. Managed DBs vs. Override Wins',
                        'bullets' => [
                            'Managed Mode (DB_HOST unset): deployer uses a least-privilege role (CREATEDB + CREATEROLE) to create <slug>_<env> and anyam_<slug>_<env> (never DROP DATABASE).',
                            'Override Wins (DB_HOST set): deployer skips auto-provisioning and injects the operator-configured DB_* values.',
                            'Additive Migrations: keep migrations expand-and-contract so 1-Click Rollback to previous_release_id stays schema-compatible.',
                        ],
                    ],
                    [
                        'heading' => '2. Private Gateways (Fixed-Port Tunnels & Auto-Injected Env Vars)',
                        'paragraphs' => [
                            'Discover registered gateways and routes with list_gateways (MCP) or anyam gateways (CLI) (GET /api/v1/gateways) to inspect online status, tunnel_host, tunnel_port, and env_var_prefix.',
                            'Operators run anyam-connector-agent inside the private VPC, opening an outbound WebSocket tunnel to anyam-tunnel-server (/_tunnel) with 45-second heartbeats. Control Plane assigns a fixed port (31000+ via POST /forward or Activate / Refresh Port) for app-specific or All Apps (Shared) routes.',
                            'At deploy time, anyam/deployer injects ANYAM_TUNNEL_SERVER_URL, ANYAM_GATEWAY_ROUTES (JSON), and per-route vars: ANYAM_GATEWAY_<ROUTE_NAME>_HOST, _PORT, and _URL (for http routes). Store only credentials/DB name in Site Properties & Secrets; never hardcode 127.0.0.1.',
                        ],
                    ],
                ],
                'lab' => [
                    'title' => 'Lab 5: Config Keys, Secret Redaction & Additive Migration',
                    'steps' => [
                        'Add one plain key and one secret key ("secret": true) to platform.json and sync.',
                        'Set values in Control Plane for staging and verify list_site_properties returns [REDACTED] for the secret.',
                        'Write an additive Laravel migration adding a nullable column to a domain table.',
                    ],
                ],
                'quiz' => [
                    [
                        'q' => 'Does connecting to an on-prem database via Anyam Private Gateway require opening inbound firewall ports?',
                        'a' => 'No—anyam-connector-agent opens an outbound encrypted reverse tunnel to anyam-tunnel-server (/_tunnel).',
                    ],
                ],
            ],
            [
                'slug' => 'module-07-timers-preflight-and-debugging',
                'number' => 'Module 7',
                'title' => 'Scheduled Timers, Pre-Flight & Debugging',
                'duration' => '~45 min',
                'audience' => 'First-time App Developers & AI Coding Agents',
                'prerequisites' => 'Modules 1–6',
                'summary' => 'Build centralized Artisan timers, run anyam doctor pre-flight checks, and inspect deployment & signed runtime logs.',
                'objectives' => [
                    'Build, allowlist, sync, and test scheduled Artisan timers without running cron inside app containers.',
                    'Catch configuration and routing issues early using anyam doctor / doctor (MCP).',
                    'Diagnose build, health-probe, and runtime failures using get_deployment_logs and get_app_logs.',
                ],
                'screenshot' => [
                    'src' => 'images/training/timers-schedules.png',
                    'title' => 'Control Plane — Timers & Schedules',
                    'caption' => 'Manage centralized cron schedules, pause/resume timers per environment, trigger Run Now, and inspect run history.',
                ],
                'sections' => [
                    [
                        'heading' => '1. Centralized Timers & HMAC Execution',
                        'paragraphs' => [
                            'Write a standard Artisan command, allowlist it in config/anyam.php, declare it under "timers" in platform.json, and sync. Control Plane’s scheduler dispatches HMAC-SHA256 signed POST /_anyam/timers/{key}/run requests (60s replay protection).',
                        ],
                    ],
                    [
                        'heading' => '2. Pre-flight checks (doctor) & log streams',
                        'bullets' => [
                            'anyam doctor / doctor (MCP): checks platform.json, APP_URL path prefixes, SSO links, and /_anyam/health.',
                            'get_deployment_logs / anyam logs <slug>: shows git clone, Docker build, migrate, and the last 30 container log lines on failed health probes.',
                            'get_app_logs / anyam app-logs <slug>: streams live Laravel logs via HMAC-signed GET /_anyam/logs.',
                        ],
                    ],
                ],
                'lab' => [
                    'title' => 'Lab 6: Timer Setup, doctor & Log Inspection',
                    'steps' => [
                        'Create an Artisan command (e.g. app:heartbeat) that logs via Log::info(...).',
                        'Allowlist it in config/anyam.php, add it to platform.json, and run sync_manifest / anyam sync.',
                        'Run anyam doctor (or MCP doctor) and resolve any warnings.',
                        'Inspect get_deployment_logs and get_app_logs.',
                    ],
                ],
                'quiz' => [
                    [
                        'q' => 'Why register a timer in both platform.json and config/anyam.php?',
                        'a' => 'platform.json registers the schedule in Control Plane, while config/anyam.php allowlists the Artisan command in the app SDK so signed /_anyam/timers/{key}/run requests can execute it.',
                    ],
                ],
            ],
            [
                'slug' => 'module-08-staging-deploy-and-prod-readiness',
                'number' => 'Module 8',
                'title' => 'Deploying to Staging & Production Readiness',
                'duration' => '~45 min',
                'audience' => 'First-time App Developers & AI Coding Agents',
                'prerequisites' => 'Modules 1–7',
                'summary' => 'Ship to Staging with publish_staging, understand zero-downtime blue/green swaps, and clear Production Config Drift for human promotion.',
                'objectives' => [
                    'Publish an application to dev or staging using publish_staging (MCP) or anyam publish (CLI).',
                    'Explain anyam/deployer’s build-once, zero-downtime blue/green swap lifecycle.',
                    'Run check_prod_drift / anyam drift to clear the Config Drift Hard Block and hand off cleanly for human Promote → Prod.',
                ],
                'screenshot' => [
                    'src' => 'images/training/releases-promote.png',
                    'title' => 'Control Plane — Releases & Promote Board',
                    'caption' => 'Review Dev → Staging → Prod releases, inspect deployment logs, run pre-flight drift checks, and approve Production promotions or 1-Click Rollbacks.',
                ],
                'sections' => [
                    [
                        'heading' => '1. Blue/Green Swap Lifecycle',
                        'bullets' => [
                            '1. deployer-nonprod claims the job and fetches decrypted runtime env vars.',
                            '2. Builds the immutable Docker image once (app_releases).',
                            '3. Starts the Green container with Traefik PathPrefix(/{slug}) and StripPrefix(/{slug}) labels.',
                            '4. Runs php artisan migrate --force and probes GET /_anyam/health until 200 OK.',
                            '5. Swaps Traefik traffic to Green and stops Blue (keeping Blue for 1-Click Rollback).',
                        ],
                    ],
                    [
                        'heading' => '2. Production Drift Check & Handoff',
                        'code' => [
                            'lang' => 'zsh',
                            'label' => 'Publish to Staging & check Prod drift',
                            'content' => "anyam publish --env staging --version v0.2.0\nanyam logs <slug>\nanyam drift <slug>",
                        ],
                    ],
                ],
                'lab' => [
                    'title' => 'Lab 7: Staging Deploy, Timer Verification & Drift Check',
                    'steps' => [
                        'Publish your training app to staging using publish_staging / anyam publish --env staging.',
                        'Verify the build and /_anyam/health swap succeeded via get_deployment_logs.',
                        'Trigger your timer with run_staging_timer and verify execution in get_app_logs.',
                        'Run check_prod_drift / anyam drift and list any missing Production keys for a human operator.',
                    ],
                ],
                'quiz' => [],
            ],
            [
                'slug' => 'capstone',
                'number' => 'Capstone',
                'title' => 'Capstone: Expense / Order Approval App',
                'duration' => '~60–90 min',
                'audience' => 'Human Developers & AI Coding Agents',
                'prerequisites' => 'Modules 1–8',
                'summary' => 'Build and deploy an Expense / Order Approval application on Anyam from scratch, demonstrating mastery of all 8 modules.',
                'objectives' => [
                    'Scaffold an enterprise app with zero local users table or password forms.',
                    'Declare permissions, default groups, menus, secret config keys, and timers in platform.json.',
                    'Protect routes, join against anyam_users, pass doctor, deploy to staging, and run check_prod_drift.',
                ],
                'screenshot' => null,
                'sections' => [
                    [
                        'heading' => 'Scenario & Functional Requirements',
                        'paragraphs' => [
                            'Build and deploy a small Expense / Order Approval application on Anyam from scratch:',
                        ],
                        'bullets' => [
                            'Scaffold via scaffold_app / anyam new (Laravel 13 + Inertia + Vue 3).',
                            'Additive migration for expense_requests (id, title, amount, status, created_by_user_id, approved_by_user_id, timestamps).',
                            'Permissions: expense.view, expense.submit, expense.approve + default group expense-approver.',
                            '1 secret config key (e.g. APPROVAL_WEBHOOK_SECRET) + 1 Artisan timer (e.g. expense:daily-summary).',
                        ],
                    ],
                ],
                'lab' => [
                    'title' => 'Capstone Pass Criteria Checklist',
                    'steps' => [
                        'App is scaffolded with scaffold_app / anyam new and has no local users table or password login form.',
                        'platform.json declares at least 2 permissions, 1 default group, 2 menu items, 1 secret config key, and 1 timer, all synced via sync_manifest / anyam sync.',
                        'Routes are protected with anyam.auth and anyam.permission:*, and UI links respect /{slug} (login_url / base_path).',
                        'Domain records join cleanly to anyam_users via additive migrations.',
                        'doctor passes with zero errors.',
                        'publish_staging succeeds, run_staging_timer executes cleanly, and get_app_logs confirms healthy runtime behavior.',
                        'check_prod_drift is executed and reported before requesting human Promote → Prod.',
                    ],
                ],
                'quiz' => [],
            ],
        ];
    }

    /**
     * Find a module by slug, plus previous/next modules.
     *
     * @return array{module: array<string, mixed>, prev: ?array<string, string>, next: ?array<string, string>}|null
     */
    public static function findModule(?string $slug = null): ?array
    {
        $modules = self::modules();
        if ($slug === null) {
            return [
                'module' => $modules[0],
                'prev' => null,
                'next' => isset($modules[1]) ? ['slug' => $modules[1]['slug'], 'title' => $modules[1]['title'], 'number' => $modules[1]['number']] : null,
            ];
        }

        foreach ($modules as $i => $mod) {
            if ($mod['slug'] === $slug) {
                return [
                    'module' => $mod,
                    'prev' => isset($modules[$i - 1]) ? ['slug' => $modules[$i - 1]['slug'], 'title' => $modules[$i - 1]['title'], 'number' => $modules[$i - 1]['number']] : null,
                    'next' => isset($modules[$i + 1]) ? ['slug' => $modules[$i + 1]['slug'], 'title' => $modules[$i + 1]['title'], 'number' => $modules[$i + 1]['number']] : null,
                ];
            }
        }

        return null;
    }
}

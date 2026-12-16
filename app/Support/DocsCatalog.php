<?php

namespace App\Support;

final class DocsCatalog
{
    /**
     * Return all 13 documentation categories and their articles.
     *
     * @return list<array<string, mixed>>
     */
    public static function categories(): array
    {
        return [
            [
                'slug' => 'getting-started',
                'title' => 'Getting started',
                'description' => 'Platform overview, core container images, and installation guides for macOS, Linux Server, 2-VM Production, and Windows.',
                'articles' => [
                    [
                        'slug' => 'platform-overview',
                        'title' => 'Platform overview & why code-first beats drag-and-drop',
                        'summary' => 'How Anyam pairs AI coding in Antigravity or VS Code with enterprise governance, central identity, and zero lock-in.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'AI writes the code. Anyam runs the enterprise.',
                                'paragraphs' => [
                                    'Traditional low-code platforms force teams into proprietary visual editors and runtime lock-in. Anyam flips the model: your team codes standard Laravel 13, Go, or Node applications in Antigravity or VS Code, while Anyam provides the central Control Plane, OAuth2 PKCE SSO, per-environment RBAC, encrypted configuration, and pull-based zero-downtime deployments.',
                                    'Every app lives in its own independent Git repository with a single declarative platform.json contract at the root.',
                                ],
                                'bullets' => [
                                    'Zero vendor lock-in: standard Git repositories, Docker containers, and PostgreSQL databases.',
                                    'Built-in AI guardrails: the anyam MCP server blocks Production deployments/timers and redacts all secrets.',
                                    'One-command scaffolding: scaffold_app or anyam new registers OAuth2 clients, environments, and starter code in seconds.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'core-images-and-containers',
                        'title' => 'Core image & container inventory',
                        'summary' => 'Understand the 4 core Anyam platform images, shared Laravel base image, and backing PostgreSQL & Redis services.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Platform runtime stack',
                                'paragraphs' => [
                                    'The Anyam Platform runs on 4 core platform images plus 1 shared application base image, backed by PostgreSQL 18 and Redis 7.',
                                ],
                                'bullets' => [
                                    'traefik:v3 — Reverse proxy, TLS termination, /{slug} path-prefix routing, and /_auth/* SSO proxy.',
                                    'anyam/control-plane:latest — Central Identity, OAuth2 PKCE SSO, Site Properties, Audit Logs, Release/Promote UI, and Timer orchestration.',
                                    'anyam/deployer:latest — Pull-based Go Deployer agent polling via ANYAM_NODE_TOKEN for zero-downtime blue/green swaps.',
                                    'anyam/tunnel-server:latest — Private Gateway WebSocket/HTTP tunnel broker (:8090) for on-prem & VPC connectors.',
                                    'anyam/laravel-base:8.5 — Shared PHP 8.5 + extensions + Composer base image for Laravel applications.',
                                    'postgres:18-alpine & redis:7-alpine — Relational storage, session/cache/queue backing.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'installing-on-macos',
                        'title' => 'Installing on macOS',
                        'summary' => 'Run the full Anyam stack locally on Apple Silicon using Colima, Homebrew PostgreSQL 18, and Redis.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Prerequisites & database setup',
                                'paragraphs' => [
                                    'On macOS, docker-compose.mac.yml connects containers to your host Homebrew PostgreSQL (5432) and Redis (6379) via host.docker.internal.',
                                ],
                                'code' => [
                                    'lang' => 'zsh',
                                    'label' => 'macOS local stack startup',
                                    'content' => "colima start\n\ncd /opt/homebrew/var/www/anyam/control-plane\ncomposer install && npm install && npm run build\nphp artisan migrate --force && php artisan db:seed\n\ncd /opt/homebrew/var/www/anyam\ndocker-compose --env-file .env.mac -f docker-compose.mac.yml up -d --build",
                                ],
                            ],
                            [
                                'heading' => 'Local endpoints',
                                'bullets' => [
                                    'Control Plane: http://anyam.localhost',
                                    'Dev Apps: http://dev.anyam.localhost/{slug}',
                                    'Staging Apps: http://stg.anyam.localhost/{slug}',
                                    'Prod Apps: http://prod.anyam.localhost/{slug}',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'installing-on-linux-server',
                        'title' => 'Installing on Linux Server',
                        'summary' => 'Deploy the production Docker Compose stack with Traefik v3, Let’s Encrypt TLS, and host timer cron.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Docker Compose production stack',
                                'paragraphs' => [
                                    'Point DNS for anyam, dev, stg, prod, and tunnel subdomains to your Ubuntu/Debian server, ensure anyam/laravel-base:8.5 is available for your architecture (amd64 or arm64), and configure .env.',
                                ],
                                'code' => [
                                    'lang' => 'bash',
                                    'label' => 'Linux server deployment',
                                    'content' => "cd /path/to/anyam\ndocker compose -f docker-compose.prod.yml up -d --build\ndocker compose -f docker-compose.prod.yml exec control-plane php artisan migrate --force\ndocker compose -f docker-compose.prod.yml exec control-plane php artisan db:seed",
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'two-vm-production-topology',
                        'title' => '2-VM Production topology',
                        'summary' => 'Isolate non-production builds from Production workloads by splitting deployer-nonprod and deployer-prod across two VMs.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Non-Prod VM + Dedicated Prod VM',
                                'paragraphs' => [
                                    'Because anyam/deployer is pull-based, you can run Control Plane and deployer-nonprod (["dev", "staging"]) on one VM and place deployer-prod (["prod"]) on a locked-down Production VM with zero inbound SSH ports.',
                                ],
                                'bullets' => [
                                    'deployer-nonprod uses ANYAM_NONPROD_NODE_TOKEN and handles AI/CLI dev and staging builds.',
                                    'deployer-prod uses ANYAM_PROD_NODE_TOKEN and only executes human-approved Promote to Prod jobs.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'windows-developer-setup',
                        'title' => 'Windows Developer setup',
                        'summary' => 'Install anyam.exe on Windows (or optionally run Docker Desktop with WSL 2) and connect to your team Control Plane.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'CLI & optional Docker Desktop setup',
                                'paragraphs' => [
                                    'Most Windows developers only install anyam.exe and authenticate against the team Linux Control Plane via anyam login. If hosting locally, enable WSL 2 in Docker Desktop.',
                                ],
                                'code' => [
                                    'lang' => 'powershell',
                                    'label' => 'Windows PowerShell',
                                    'content' => "cd C:\\path\\to\\anyam\\services\\mcp-cli\nNew-Item -ItemType Directory -Force -Path \"\$env:LOCALAPPDATA\\anyam\" | Out-Null\ngo build -o \"\$env:LOCALAPPDATA\\anyam\\anyam.exe\" .\\cmd\\anyam",
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'ai-agentic-development',
                'title' => 'AI & Agentic development',
                'description' => 'Install the unified anyam CLI/MCP binary, authenticate with Developer PATs, onboard skills, and use all 11 MCP tools.',
                'articles' => [
                    [
                        'slug' => 'installing-anyam-cli-and-mcp',
                        'title' => 'Installing anyam CLI & MCP binary',
                        'summary' => 'Build and install the single dependency-free Go binary on macOS (with codesign), Linux, and Windows.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Build from services/mcp-cli',
                                'paragraphs' => [
                                    'On Apple Silicon macOS, always remove the old binary inode before copying and apply an ad-hoc codesign signature so macOS does not terminate the process with SIGKILL (signal 9).',
                                ],
                                'code' => [
                                    'lang' => 'zsh',
                                    'label' => 'macOS build & codesign',
                                    'content' => "cd /opt/homebrew/var/www/anyam/services/mcp-cli\ngo test ./...\ngo build -o bin/anyam ./cmd/anyam\n\nrm -f /opt/homebrew/bin/anyam\ncp bin/anyam /opt/homebrew/bin/anyam\ncodesign --force --sign - /opt/homebrew/bin/anyam",
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'authenticating-and-mcp-config',
                        'title' => 'Authenticating & Antigravity mcp_config.json',
                        'summary' => 'Generate a Personal Access Token (anyam_pat_...), run anyam login, and configure Antigravity MCP.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Login & MCP configuration',
                                'paragraphs' => [
                                    'Create a scoped token in Control Plane (/developer/tokens), run anyam login, and register anyam mcp in ~/.gemini/antigravity/mcp_config.json.',
                                ],
                                'code' => [
                                    'lang' => 'json',
                                    'label' => '~/.gemini/antigravity/mcp_config.json',
                                    'content' => "{\n  \"mcpServers\": {\n    \"anyam\": {\n      \"command\": \"/opt/homebrew/bin/anyam\",\n      \"args\": [\"mcp\"]\n    }\n  }\n}",
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'automatic-onboarding',
                        'title' => 'Automatic onboarding & AGENTS.md',
                        'summary' => 'Install the anyam-app-builder skill, verify MCP initialize instructions, and use scaffolded AGENTS.md.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Skill & workspace conventions',
                                'bullets' => [
                                    'Run anyam install-skill to install SKILL.md into your Antigravity skills directory.',
                                    'Every scaffolded app includes AGENTS.md documenting /{slug} path routing, Anyam RBAC, anyam_users, and timers.',
                                    'Verify stdio handshake with: printf \'{"jsonrpc":"2.0","id":1,"method":"initialize","params":{}}\n\' | anyam mcp.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'using-the-11-mcp-tools',
                        'title' => 'Using the 11 anyam MCP tools effectively',
                        'summary' => 'Follow the low-token AI workflow: scaffold_app, sync_manifest, doctor, publish_staging, logs, and check_prod_drift.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Recommended AI workflow',
                                'bullets' => [
                                    'Use scaffold_app to register and bootstrap a new app in one step.',
                                    'Edit platform.json and run sync_manifest with manifest_path to minimize token usage.',
                                    'Run doctor before publish_staging to catch missing SDK or root-relative link bugs early.',
                                    'Run check_prod_drift before asking a human operator to promote Staging to Production.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'building-apps',
                'title' => 'Building apps',
                'description' => 'Scaffold apps, define platform.json contracts, implement /{slug} path-based routing, and use managed Dockerfiles.',
                'articles' => [
                    [
                        'slug' => 'scaffolding-a-new-app',
                        'title' => 'Scaffolding a new app',
                        'summary' => 'Use scaffold_app or anyam new with empty workspace support and confirm_existing slug reuse.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Low-token app creation',
                                'paragraphs' => [
                                    'Calling scaffold_app (or anyam new <slug>) registers the app in Control Plane, provisions dev/staging/prod environments and an OAuth2 client, generates platform.json, AGENTS.md, .env, and starter code, and syncs the manifest.',
                                    'If the slug already exists in Control Plane, scaffold_app returns a confirmation_required warning; pass confirm_existing: true only after confirming reuse.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'platform-json-contract',
                        'title' => 'The platform.json contract',
                        'summary' => 'Declare permissions, default groups, menus, required_config_keys, timers, and managed Dockerfile settings.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Manifest-first governance',
                                'code' => [
                                    'lang' => 'json',
                                    'label' => 'platform.json',
                                    'content' => "{\n  \"schema_version\": \"1.0\",\n  \"app\": \"invoice-portal\",\n  \"name\": \"Invoice Portal\",\n  \"runtime\": \"laravel\",\n  \"health_check\": \"/_anyam/health\",\n  \"permissions\": [\"invoice-portal.view\", \"invoice-portal.approve\"],\n  \"groups\": [{\"slug\": \"approver\", \"name\": \"Approver\", \"permissions\": [\"invoice-portal.approve\"]}],\n  \"menus\": [{\"label\": \"Invoices\", \"route\": \"/\", \"permission\": \"invoice-portal.view\"}],\n  \"required_config_keys\": [{\"key\": \"STRIPE_SECRET\", \"type\": \"string\", \"is_secret\": true}],\n  \"timers\": [{\"key\": \"daily-digest\", \"command\": \"app:daily-digest\", \"cron\": \"0 8 * * *\"}]\n}",
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'path-based-routing',
                        'title' => 'Path-based routing (/{slug})',
                        'summary' => 'Handle Traefik StripPrefix and X-Forwarded-Prefix so SSO redirects, links, and API calls never 404.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Never hardcode root-relative paths',
                                'paragraphs' => [
                                    'Traefik mounts every app under /{slug} with StripPrefix and X-Forwarded-Prefix. Hardcoding href="/auth/anyam/redirect" or href="/dashboard" strips /{slug} and returns 404.',
                                ],
                                'bullets' => [
                                    'In Blade/PHP: use route(\'anyam.sso.redirect\') or url(\'/auth/anyam/redirect\').',
                                    'In Vue/Inertia: use $page.props.anyam.login_url and $page.props.anyam.base_path.',
                                    'In bootstrap/app.php: configure trustProxies(at: \'*\', headers: ... | Request::HEADER_X_FORWARDED_PREFIX).',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'managed-runtime-dockerfiles',
                        'title' => 'Managed Runtime Dockerfile templates',
                        'summary' => 'Deploy Laravel, Go, or Node repositories with zero Dockerfile maintenance using built-in deployer templates.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Zero-Dockerfile deployments',
                                'paragraphs' => [
                                    'When a repository omits Dockerfile or sets "dockerfile": "managed" in platform.json, anyam/deployer automatically selects the hardened built-in template for laravel, go, or node.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'debugging-preflight',
                'title' => 'Debugging & pre-flight checks',
                'description' => 'Run anyam doctor, inspect /_anyam/health probe failures, and validate SSO redirects and path prefixes.',
                'articles' => [
                    [
                        'slug' => 'running-anyam-doctor',
                        'title' => 'Running anyam doctor',
                        'summary' => 'Catch missing SDK packages, Dockerfile issues, and unprefixed SSO links before deploying.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'CLI, MCP & automatic pre-flight',
                                'paragraphs' => [
                                    'anyam doctor inspects your local app directory for anyam/laravel-sdk installation, Dockerfile or managed template readiness, and /{slug} path-prefix safety. It also runs automatically during publish / publish_staging.',
                                ],
                                'code' => [
                                    'lang' => 'zsh',
                                    'label' => 'Run doctor locally',
                                    'content' => 'anyam doctor --dir /opt/homebrew/var/www/anyam-docs --slug docs',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'inspecting-health-probe-failures',
                        'title' => 'Inspecting /_anyam/health probe failures',
                        'summary' => 'Read WaitHealthy HTTP status codes and the last 30 lines of container logs directly in deployment output.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Diagnosing green container startup',
                                'paragraphs' => [
                                    'Before Traefik swaps traffic to a new green container, anyam/deployer polls /_anyam/health. If the probe fails, WaitHealthy captures the HTTP status code and the last 30 lines of container logs and surfaces them in get_deployment_logs.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'validating-sso-redirects',
                        'title' => 'Validating SSO redirects & APP_URL prefixes',
                        'summary' => 'Verify X-Forwarded-Prefix, trustProxies, and /_auth/* routing when behind Traefik.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Checklist for seamless SSO',
                                'bullets' => [
                                    'Ensure APP_URL includes /{slug} in deployed environments.',
                                    'Ensure TrustProxies includes Request::HEADER_X_FORWARDED_PREFIX.',
                                    'Verify login links point to /{slug}/auth/anyam/redirect.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'deploying-releases',
                'title' => 'Deploying & releases',
                'description' => 'Pull-based deployer nodes, blue/green Traefik swaps, private Git auth, and Dev → Staging → Prod promotion.',
                'articles' => [
                    [
                        'slug' => 'pull-based-deployer-architecture',
                        'title' => 'Pull-based Deployer architecture',
                        'summary' => 'How deployer-nonprod and deployer-prod poll Control Plane over HTTPS with zero inbound SSH.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Outbound polling with scoped node tokens',
                                'paragraphs' => [
                                    'Deployer agents poll /api/v1/deployer/jobs/claim using a hashed anyam_node_... token. Only the node assigned to an active deployment can fetch decrypted runtime secrets for that job.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'blue-green-traefik-swaps',
                        'title' => 'Zero-downtime blue/green Traefik swaps',
                        'summary' => 'Build immutable images once, migrate, health-probe green, swap Traefik routes, and keep blue for instant rollback.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Swap lifecycle',
                                'bullets' => [
                                    '1. Build immutable image (e.g. anyam/docs:v0.1.4).',
                                    '2. Start green container with Host({env_host}) && PathPrefix(/{slug}) labels.',
                                    '3. Execute php artisan migrate --force inside green.',
                                    '4. Poll /_anyam/health until 200 OK, then swap Traefik and stop the old blue container.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'private-git-repositories',
                        'title' => 'Private Git repositories & token overrides',
                        'summary' => 'Configure an org-wide Git deploy token or per-app GIT_DEPLOY_TOKEN with Clear Override support.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'In-memory clone credentials',
                                'paragraphs' => [
                                    'Control Plane supports a default organization Git token (ANYAM_GIT_TOKEN) plus optional per-app encrypted GIT_DEPLOY_TOKEN overrides (with a Clear Override action in the UI). Tokens are delivered in-memory during git clone only and never injected into runtime containers.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'promoting-and-rollback',
                        'title' => 'Promoting Dev → Staging → Prod & rollback',
                        'summary' => 'Human-gated Production promotion with pre-flight drift checks and one-click rollback to previous_release_id.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Release Promote Board',
                                'paragraphs' => [
                                    'AI agents and developer tokens can publish to dev and staging only. Production promotion requires a human operator to click Promote in the Control Plane UI after passing the Config Drift check. Every deployment records previous_release_id for instant one-click rollback.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'private-gateways',
                'title' => 'Private Gateways & external systems',
                'description' => 'Connect Anyam apps to on-prem databases and internal ERP APIs via outbound reverse-tunnel VPN.',
                'articles' => [
                    [
                        'slug' => 'outbound-reverse-tunnel-vpn',
                        'title' => 'How outbound reverse-tunnel VPN works',
                        'summary' => 'Reach private VPCs and on-prem networks via fixed-port TCP forwarding and 45s heartbeats with zero inbound firewall ports.',
                        'updated_at' => '2026-12-16',
                        'sections' => [
                            [
                                'heading' => 'Architecture & 45-second heartbeats',
                                'paragraphs' => [
                                    'anyam-connector-agent runs inside your private network and opens an outbound encrypted WebSocket tunnel to anyam/tunnel-server (wss://{dev|stg|prod}.domain.com/_tunnel). tunnel-server sends periodic 45-second heartbeats so Control Plane reflects live online status with zero inbound firewall ports.',
                                    'Note on HTTPS: tunnel-server forwards raw TCP streams, so https targets work over a tcp route (or connect over http:// inside the already-encrypted wss:// tunnel).',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'registering-a-private-gateway',
                        'title' => 'Registering a Private Gateway & fixed-port routes',
                        'summary' => 'Create gateway tokens (anyam_gw_...), bind app-specific or All Apps (Shared) routes, and auto-inject ANYAM_GATEWAY_<ROUTE>_* env vars.',
                        'updated_at' => '2026-12-16',
                        'sections' => [
                            [
                                'heading' => 'Fixed-port forwarding (31000+) & Activate / Refresh Port',
                                'bullets' => [
                                    'Register a gateway in Control Plane (/gateways) to receive a one-time anyam_gw_... agent token.',
                                    'Create tcp (MySQL, Oracle, MSSQL, Postgres) or http (internal REST/ERP) routes, bound to a specific app or marked All Apps (Shared) (app_id = null).',
                                    'Control Plane assigns a fixed port (31000+ persisted on gateway_routes.forwarded_port) and calls POST /forward on tunnel-server on creation, during deployment, or via Activate / Refresh Port in the UI.',
                                    'Discover available gateways and routes anytime via list_gateways (MCP) or anyam gateways (CLI) (GET /api/v1/gateways).',
                                ],
                            ],
                            [
                                'heading' => 'Auto-injected per-route environment variables',
                                'paragraphs' => [
                                    'anyam/deployer injects ANYAM_TUNNEL_SERVER_URL, ANYAM_GATEWAY_ROUTES (JSON), and per-route convenience variables derived from the Route Name:',
                                ],
                                'bullets' => [
                                    'ANYAM_GATEWAY_<ROUTE_NAME>_HOST (e.g. tunnel-server)',
                                    'ANYAM_GATEWAY_<ROUTE_NAME>_PORT (e.g. 31000)',
                                    'ANYAM_GATEWAY_<ROUTE_NAME>_URL (for http routes, e.g. http://tunnel-server:31001)',
                                    'Examples: route mySQL -> ANYAM_GATEWAY_MYSQL_HOST / _PORT; route Oracle DB -> ANYAM_GATEWAY_ORACLE_DB_HOST / _PORT; route test_api (http) -> ANYAM_GATEWAY_TEST_API_HOST / _PORT / _URL.',
                                ],
                                'code' => [
                                    'lang' => 'php',
                                    'label' => 'config/database.php / Http::baseUrl()',
                                    'content' => "'host' => env('ANYAM_GATEWAY_MYSQL_HOST', env('DB_HOST', '127.0.0.1')),\n'port' => env('ANYAM_GATEWAY_MYSQL_PORT', env('DB_PORT', '3306')),",
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'per-environment-tunnel-routing',
                        'title' => 'Per-environment /_tunnel routing',
                        'summary' => 'Connect agents via wss://{dev|stg|prod}.domain.com/_tunnel using environment-isolated gateway routes.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Environment isolation',
                                'paragraphs' => [
                                    'Traefik routes /_tunnel WebSocket traffic per environment to anyam/tunnel-server so dev, staging, and prod connectors remain cleanly separated.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'running-connector-agent',
                        'title' => 'Running anyam-connector-agent',
                        'summary' => 'Start the lightweight connector agent inside your private VPC to bridge internal DBs and APIs.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Connector startup',
                                'code' => [
                                    'lang' => 'bash',
                                    'label' => 'Run connector agent',
                                    'content' => "ANYAM_TUNNEL_URL=wss://stg.domain.com/_tunnel \\\nANYAM_GATEWAY_TOKEN=anyam_gw_... \\\n./anyam-connector-agent",
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'managed-databases',
                'title' => 'Managed databases',
                'description' => 'Zero-ticket Postgres DB auto-provisioning, dedicated DB_HOST overrides, and safe additive migrations.',
                'articles' => [
                    [
                        'slug' => 'zero-ticket-db-auto-provisioning',
                        'title' => 'Zero-ticket DB auto-provisioning',
                        'summary' => 'Automatically create <slug>_<env> databases and least-privilege anyam_<slug>_<env> roles.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Production safety guardrails',
                                'bullets' => [
                                    'Least-privilege bootstrap role: deployer uses CREATEDB + CREATEROLE only (never SUPERUSER).',
                                    'Strictly CREATE IF NOT EXISTS: deployer never runs DROP DATABASE.',
                                    'Managed DB_* credentials are persisted encrypted into AppConfigEntry.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'external-db-overrides',
                        'title' => 'External DB overrides (DB_HOST)',
                        'summary' => 'Override Wins: set DB_HOST in Site Properties to point any environment at a dedicated RDS or external database.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Override Wins policy',
                                'paragraphs' => [
                                    'If an operator configures DB_HOST in Control Plane Site Properties for an environment, anyam/deployer skips managed provisioning and injects the admin-configured DB_* values.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'safe-additive-migrations',
                        'title' => 'Safe additive migrations & rollback compatibility',
                        'summary' => 'Use expand-and-contract migrations so one-click rollbacks stay schema-compatible.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Expand-and-contract pattern',
                                'paragraphs' => [
                                    'Because one-click rollback swaps back to the previous container image against the existing database, always keep migrations additive (avoid destructive column drops in the same release as code changes).',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'security-governance',
                'title' => 'Security & governance',
                'description' => 'OAuth2 PKCE SSO, Entra ID & 2FA, encrypted Site Properties, Config Drift Hard Block, and immutable Audit Logs.',
                'articles' => [
                    [
                        'slug' => 'centralized-oauth2-pkce-sso',
                        'title' => 'Centralized OAuth2 PKCE SSO (/_auth/*)',
                        'summary' => 'First-party Passport PKCE flow with seamless /_auth/* proxy routing on app domains.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'First-party SSO without consent prompts',
                                'paragraphs' => [
                                    'Registered Anyam apps use first-party OAuth2 PKCE clients (skipping third-party consent screens) and route /_auth/* through Traefik so end-users stay on the environment host.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'entra-id-and-2fa-policies',
                        'title' => 'Microsoft Entra ID federation & 2FA policies',
                        'summary' => 'Enforce Email TAC or Authenticator TOTP centrally, or federate login with Microsoft Entra ID.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Centralized MFA enforcement',
                                'paragraphs' => [
                                    'Control Plane enforces Email TAC or TOTP with encrypted recovery codes before issuing any app OAuth2 authorization code, and supports Microsoft Entra ID OIDC SSO out of the box.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'encrypted-site-properties',
                        'title' => 'Encrypted Site Properties & reserved keys',
                        'summary' => 'Store secrets encrypted at rest while platform-managed APP_KEY and ANYAM_* keys auto-inject at runtime.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Zero-secret AI guardrail',
                                'paragraphs' => [
                                    'Declare secret keys in platform.json with "is_secret": true. Operators set raw values in Control Plane; MCP tools always return [REDACTED]. Reserved keys like APP_KEY and ANYAM_* are managed automatically by the platform.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'production-config-drift-hard-block',
                        'title' => 'Production Config Drift Hard Block',
                        'summary' => 'Prevent broken Production releases by blocking Promote when Staging/manifest keys are missing in Prod.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Pre-flight drift detection',
                                'code' => [
                                    'lang' => 'zsh',
                                    'label' => 'Check Production drift',
                                    'content' => 'anyam drift docs',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'immutable-audit-logs',
                        'title' => 'Immutable Audit Logs',
                        'summary' => 'Append-only audit trail for every manifest sync, secret update, role assignment, and deployment.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Full accountability without secret leakage',
                                'paragraphs' => [
                                    'Control Plane records actor_type (user, api_token, system), actor_id, action, target, IP address, and metadata in append-only audit_logs—never logging raw secret values.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'user-management-rbac',
                'title' => 'User management & RBAC',
                'description' => 'Access & Identity workspace, Member vs End-User planes, Laravel RBAC middleware, and anyam_users shadow table.',
                'articles' => [
                    [
                        'slug' => 'access-and-identity-workspace',
                        'title' => 'Access & Identity workspace',
                        'summary' => 'Manage users via the slide-over detail drawer and configure Groups & Permissions per environment.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Two-tab identity management',
                                'paragraphs' => [
                                    'Control Plane provides a unified Access & Identity workspace with a Users tab (including Effective Permissions preview) and a Groups & Permissions master-detail tab with app accordions.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'user-planes-and-per-env-isolation',
                        'title' => 'User planes & per-environment group isolation',
                        'summary' => 'Separate Member (IT) from End-User (Apps) accounts and scope group memberships to dev, staging, or prod.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Single identity, isolated environments',
                                'bullets' => [
                                    'member — IT staff and developers who can sign into Control Plane and deployed apps.',
                                    'end_user — Business users who can sign into deployed apps only (blocked from Control Plane).',
                                    'group_user.environment scopes memberships independently across dev, staging, and prod.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'enforcing-rbac-in-laravel',
                        'title' => 'Enforcing RBAC in Laravel',
                        'summary' => 'Protect routes with anyam.auth and anyam.permission:<key>, and check $user->can() or Inertia props.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Middleware & Gate integration',
                                'code' => [
                                    'lang' => 'php',
                                    'label' => 'routes/web.php',
                                    'content' => "Route::middleware(['anyam.auth', 'anyam.permission:invoice-portal.approve'])\n    ->post('/invoices/{invoice}/approve', [InvoiceController::class, 'approve']);",
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'anyam-users-shadow-table',
                        'title' => 'Read-only anyam_users shadow table',
                        'summary' => 'Use AnyamUserRecord for SQL JOINs and foreign keys without creating a local users table.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Auto-migrated & environment-scoped',
                                'paragraphs' => [
                                    'anyam/laravel-sdk auto-loads the anyam_users migration, upserts users on SSO login, and provides php artisan anyam:sync-users to mirror environment-authorized users for fast SQL JOIN queries.',
                                ],
                                'code' => [
                                    'lang' => 'php',
                                    'label' => 'Eloquent JOIN with anyam_users',
                                    'content' => "\$orders = Order::query()\n    ->join('anyam_users', 'orders.approved_by', '=', 'anyam_users.id')\n    ->select('orders.*', 'anyam_users.name as approver_name')\n    ->get();",
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'scheduled-timers',
                'title' => 'Scheduled timers',
                'description' => 'Build Artisan commands, declare timers in platform.json, and run them centrally via HMAC-signed HTTP.',
                'articles' => [
                    [
                        'slug' => 'building-artisan-commands',
                        'title' => 'Building Artisan commands for scheduled jobs',
                        'summary' => 'Write standard Laravel Artisan commands instead of running cron inside app containers.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'No in-container cron required',
                                'code' => [
                                    'lang' => 'php',
                                    'label' => 'routes/console.php',
                                    'content' => "Artisan::command('app:daily-digest', function () {\n    \$this->info('Digest sent at '.now()->toIso8601String());\n});",
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'declaring-timers-in-platform-json',
                        'title' => 'Declaring "timers" in platform.json',
                        'summary' => 'Register timer keys, cron schedules, and commands via sync_manifest while preserving per-env overrides.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Manifest declaration',
                                'code' => [
                                    'lang' => 'json',
                                    'label' => 'platform.json timers block',
                                    'content' => "\"timers\": [\n  {\n    \"key\": \"daily-digest\",\n    \"command\": \"app:daily-digest\",\n    \"cron\": \"0 8 * * *\",\n    \"timeout_seconds\": 60\n  }\n]",
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'centralized-scheduler-and-run-now',
                        'title' => 'Scheduler execution & Run Now / run_staging_timer',
                        'summary' => 'How Control Plane dispatches HMAC-signed POST /_anyam/timers/{key}/run requests with 60s replay protection.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'HMAC-signed dispatch',
                                'paragraphs' => [
                                    'Control Plane runs php artisan schedule:work (or host cron) and triggers POST /_anyam/timers/{key}/run signed with X-Anyam-Timestamp and X-Anyam-Signature. Operators can also click Run Now in Control Plane, or AI agents can call run_staging_timer on dev/staging.',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'monitoring-logs',
                'title' => 'Monitoring & logs',
                'description' => 'Live Platform Mesh dashboard, deployment/build logs, and signed /_anyam/logs runtime log streaming.',
                'articles' => [
                    [
                        'slug' => 'live-platform-mesh-dashboard',
                        'title' => 'Live Platform Mesh dashboard',
                        'summary' => 'Monitor app environment health, deployer heartbeats, and active release versions from Control Plane.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Fleet visibility',
                                'paragraphs' => [
                                    'The Control Plane dashboard aggregates dev, staging, and prod status across all registered applications, deployer node heartbeats, and recent audit events.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'deployment-and-build-logs',
                        'title' => 'Deployment & build logs',
                        'summary' => 'Inspect git clone, Docker build, migration, and /_anyam/health probe logs via get_deployment_logs or anyam logs.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'CLI & MCP access',
                                'code' => [
                                    'lang' => 'zsh',
                                    'label' => 'Fetch deployment logs',
                                    'content' => 'anyam logs docs',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'signed-runtime-application-logs',
                        'title' => 'Signed runtime application logs (/_anyam/logs)',
                        'summary' => 'View filtered error, warning, info, and debug logs in Control Plane, get_app_logs, or anyam app-logs.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'HMAC-signed runtime log access',
                                'code' => [
                                    'lang' => 'zsh',
                                    'label' => 'Fetch runtime logs',
                                    'content' => 'anyam app-logs docs --env dev --level error --lines 100',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'cli-mcp-reference',
                'title' => 'CLI & MCP reference',
                'description' => 'Complete command reference for the anyam CLI and schemas for all 11 MCP tools.',
                'articles' => [
                    [
                        'slug' => 'anyam-cli-command-reference',
                        'title' => 'anyam CLI command reference',
                        'summary' => 'All 13 subcommands: login, apps, gateways, new, clone, sync, publish, drift, logs, app-logs, doctor, install-skill, and mcp.',
                        'updated_at' => '2026-12-16',
                        'sections' => [
                            [
                                'heading' => 'CLI commands',
                                'bullets' => [
                                    'anyam login --url <url> --token <pat> — Save credentials to ~/.anyam/config.json (0600).',
                                    'anyam apps — List registered apps and dev/staging/prod versions.',
                                    'anyam gateways — List registered Private Gateways, online status, tunnel_host/port, and env_var_prefix.',
                                    'anyam new <slug> [--runtime laravel|go] — Register, scaffold, and sync a new app.',
                                    'anyam clone <slug> [--dir <path>] — Clone an existing Anyam repo and auto-configure .env.',
                                    'anyam sync — Validate and sync local platform.json to Control Plane.',
                                    'anyam publish --env dev|staging --version <tag> — Queue build_and_deploy (blocks prod).',
                                    'anyam drift <slug> — Check Staging/manifest keys missing in Production.',
                                    'anyam logs <slug> — Show recent deployment statuses and build/swap logs.',
                                    'anyam app-logs <slug> — Stream signed /_anyam/logs runtime logs.',
                                    'anyam doctor — Run pre-flight SDK, Dockerfile, and path-prefix checks.',
                                    'anyam install-skill — Install the anyam-app-builder Antigravity skill.',
                                    'anyam mcp — Start the JSON-RPC 2.0 stdio MCP server.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'anyam-mcp-tool-schemas',
                        'title' => 'anyam MCP tool schemas & payloads',
                        'summary' => 'All 13 MCP tools exposed over stdio JSON-RPC 2.0 with required scopes and guardrails.',
                        'updated_at' => '2026-12-16',
                        'sections' => [
                            [
                                'heading' => 'MCP tool catalog',
                                'bullets' => [
                                    'list_apps / get_app_status (apps:read)',
                                    'list_gateways (apps:read — online status, tunnel_host, tunnel_port, env_var_prefix)',
                                    'list_site_properties (config:keys:read — secrets [REDACTED])',
                                    'check_prod_drift (apps:read)',
                                    'sync_manifest (manifest:sync)',
                                    'publish_staging (deploy:staging — hard 403 on prod)',
                                    'get_deployment_logs / get_app_logs (logs:read)',
                                    'run_staging_timer (timers:run — hard 403 on prod)',
                                    'scaffold_app (apps:write — supports confirm_existing)',
                                    'clone_app (apps:read — clones repo & writes .env)',
                                    'doctor (local pre-flight check)',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            [
                'slug' => 'errors-troubleshooting',
                'title' => 'Errors & troubleshooting',
                'description' => 'Solutions for 404 SSO redirects, private Git clone errors, Config Drift blocks, health probe failures, and macOS SIGKILL.',
                'articles' => [
                    [
                        'slug' => '404-on-auth-anyam-redirect',
                        'title' => '404 page not found on /auth/anyam/redirect',
                        'summary' => 'Fix missing /{slug} path prefixes on SSO links and redirects behind Traefik.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Cause & fix',
                                'paragraphs' => [
                                    'Traefik routes apps at /{slug} with StripPrefix. A root-relative link to /auth/anyam/redirect bypasses the /{slug} prefix and hits Traefik’s 404.',
                                    'Always use route(\'anyam.sso.redirect\'), $page.props.anyam.login_url, or prefix with $basePath resolved from X-Forwarded-Prefix.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'repository-not-found-private-git',
                        'title' => 'remote: Repository not found on private Git repos',
                        'summary' => 'Resolve missing or mismatched organization/per-app Git deploy tokens.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Cause & fix',
                                'paragraphs' => [
                                    'Verify ANYAM_GIT_TOKEN on deployer-nonprod/prod or set a per-app GIT_DEPLOY_TOKEN in Control Plane. If switching back to the org token, click Clear Override.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'hard-block-production-config-drift',
                        'title' => 'Hard Block: Production Config Drift Detected',
                        'summary' => 'Unblock Promote → Prod by populating missing Staging/manifest keys in Production.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Cause & fix',
                                'paragraphs' => [
                                    'Run anyam drift <slug> (or check_prod_drift) to list missing keys, then set each key in Control Plane → App → Site Properties & Secrets (Prod) before retrying Promote.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'failed-health-probe',
                        'title' => 'failed health probe /_anyam/health',
                        'summary' => 'Ensure anyam/laravel-sdk is installed and inspect WaitHealthy container logs.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Cause & fix',
                                'paragraphs' => [
                                    '/_anyam/health is registered by anyam/laravel-sdk. Verify composer.json includes emnu/anyam-laravel-sdk (VCS repo, not a local macOS path) and check get_deployment_logs for the last 30 lines of container output.',
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'macos-sigkill-signal-9',
                        'title' => 'macOS SIGKILL (signal 9) on anyam binary',
                        'summary' => 'Prevent macOS kernel signature cache kills when replacing /opt/homebrew/bin/anyam.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Remove inode & ad-hoc codesign',
                                'code' => [
                                    'lang' => 'zsh',
                                    'label' => 'Fix macOS SIGKILL',
                                    'content' => "rm -f /opt/homebrew/bin/anyam\ncp bin/anyam /opt/homebrew/bin/anyam\ncodesign --force --sign - /opt/homebrew/bin/anyam",
                                ],
                            ],
                        ],
                    ],
                    [
                        'slug' => 'corporate-proxy-tls-go-docker-builds',
                        'title' => 'Corporate proxy TLS errors during Go Docker builds',
                        'summary' => 'Use go mod vendor and -mod=vendor when building Go services behind TLS-inspecting proxies.',
                        'updated_at' => '2026-12-10',
                        'sections' => [
                            [
                                'heading' => 'Offline/vendored Go builds',
                                'code' => [
                                    'lang' => 'bash',
                                    'label' => 'Vendor Go modules',
                                    'content' => "go mod vendor\ngo build -mod=vendor -o bin/anyam ./cmd/anyam",
                                ],
                            ],
                        ],
                    ],
                ],
            ],
        ];
    }

    /**
     * Find a category and article, plus previous/next articles for pagination.
     *
     * @return array{category: array<string, mixed>, article: array<string, mixed>, prev: ?array<string, string>, next: ?array<string, string>}|null
     */
    public static function findArticle(string $categorySlug, ?string $articleSlug = null): ?array
    {
        $categories = self::categories();
        $flat = [];
        $matchedCategory = null;
        $matchedArticle = null;

        foreach ($categories as $cat) {
            foreach ($cat['articles'] as $art) {
                $flat[] = [
                    'category_slug' => $cat['slug'],
                    'category_title' => $cat['title'],
                    'slug' => $art['slug'],
                    'title' => $art['title'],
                ];

                if ($cat['slug'] === $categorySlug) {
                    $matchedCategory = $cat;
                    if ($articleSlug === null && $matchedArticle === null) {
                        $matchedArticle = $art;
                    } elseif ($art['slug'] === $articleSlug) {
                        $matchedArticle = $art;
                    }
                }
            }
        }

        if ($matchedCategory === null || $matchedArticle === null) {
            return null;
        }

        $prev = null;
        $next = null;
        foreach ($flat as $i => $item) {
            if ($item['category_slug'] === $matchedCategory['slug'] && $item['slug'] === $matchedArticle['slug']) {
                $prev = $flat[$i - 1] ?? null;
                $next = $flat[$i + 1] ?? null;
                break;
            }
        }

        return [
            'category' => $matchedCategory,
            'article' => $matchedArticle,
            'prev' => $prev,
            'next' => $next,
        ];
    }
}

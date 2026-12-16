@extends('layouts.docs')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8 space-y-14">
    <header class="max-w-3xl space-y-4">
        <p class="text-xs font-mono uppercase tracking-wider text-emerald-400">Installation &amp; Setup</p>
        <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
            CLI, MCP &amp; Antigravity Setup
        </h1>
        <p class="text-base text-slate-300 leading-relaxed">
            Install the Anyam Platform stack and unified <code class="font-mono text-emerald-300">anyam</code> Go binary, authenticate with your Control Plane Personal Access Token, and wire <code class="font-mono text-emerald-300">anyam mcp</code> into Antigravity or VS Code.
        </p>
    </header>

    <section aria-labelledby="os-setup-heading" class="space-y-6" data-tabs>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between border-b border-white/10">
            <div>
                <h2 id="os-setup-heading" class="text-xl font-bold text-white">1. Platform Stack &amp; <code class="font-mono text-emerald-300">anyam</code> Binary by OS</h2>
                <p class="text-sm text-slate-400 mt-1 pb-3">Select your operating system (supports arrow keys &amp; Find-in-page).</p>
            </div>

            <div role="tablist" aria-label="Operating system setup instructions" class="flex gap-1 overflow-x-auto">
                <button type="button" role="tab" id="tab-macos" aria-selected="true" tabindex="0"
                        class="px-4 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-colors min-h-[44px] whitespace-nowrap">
                    macOS (Apple Silicon)
                </button>
                <button type="button" role="tab" id="tab-linux" aria-selected="false" tabindex="-1"
                        class="px-4 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-colors min-h-[44px] whitespace-nowrap">
                    Linux (Server / Dev)
                </button>
                <button type="button" role="tab" id="tab-windows" aria-selected="false" tabindex="-1"
                        class="px-4 py-2.5 text-sm font-medium text-slate-300 hover:text-white transition-colors min-h-[44px] whitespace-nowrap">
                    Windows (PowerShell)
                </button>
            </div>
        </div>

        <!-- macOS Panel -->
        <div role="tabpanel" aria-labelledby="tab-macos" tabindex="0">
            <div class="space-y-6 pt-2">
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
                    <h3 class="text-base font-semibold text-white">Platform Stack (Colima + Homebrew PostgreSQL 18 &amp; Redis)</h3>
                    <p class="text-sm text-slate-300">
                        Create <code class="font-mono">anyam_control_plane</code> in PostgreSQL, configure <code class="font-mono">.env.mac</code> (<code class="font-mono">APP_KEY</code>, <code class="font-mono">DB_USERNAME</code>, <code class="font-mono">DB_PASSWORD</code>, <code class="font-mono">ANYAM_NONPROD_NODE_TOKEN</code>, <code class="font-mono">ANYAM_PROD_NODE_TOKEN</code>), build Control Plane, and start the stack:
                    </p>
                    <div class="code-block">
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                            <span class="font-mono">zsh</span>
                            <button type="button" data-copy-target="cmd-mac-stack" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>
                        <pre><code id="cmd-mac-stack">colima start

cd /opt/homebrew/var/www/anyam/control-plane
composer install && npm install && npm run build
php artisan migrate --force && php artisan db:seed

cd /opt/homebrew/var/www/anyam
docker-compose --env-file .env.mac -f docker-compose.mac.yml up -d --build</code></pre>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
                    <h3 class="text-base font-semibold text-white">Build, Install &amp; Ad-Hoc Sign <code class="font-mono text-emerald-300">anyam</code></h3>
                    <p class="text-sm text-slate-300">Remove the previous inode before copying so macOS does not send <code class="font-mono">SIGKILL</code> (signal 9) due to a stale code-signing cache.</p>
                    <div class="code-block">
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                            <span class="font-mono">zsh</span>
                            <button type="button" data-copy-target="cmd-mac-bin" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>
                        <pre><code id="cmd-mac-bin">cd /opt/homebrew/var/www/anyam/services/mcp-cli
go test ./...
go build -o bin/anyam ./cmd/anyam

rm -f /opt/homebrew/bin/anyam
cp /opt/homebrew/var/www/anyam/services/mcp-cli/bin/anyam /opt/homebrew/bin/anyam
codesign --force --sign - /opt/homebrew/bin/anyam</code></pre>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
                    <h3 class="text-base font-semibold text-white">Antigravity <code class="font-mono text-emerald-300">mcp_config.json</code> (macOS)</h3>
                    <div class="code-block">
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                            <span class="font-mono">~/.gemini/antigravity/mcp_config.json</span>
                            <button type="button" data-copy-target="cmd-mac-mcp" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>
                        <pre><code id="cmd-mac-mcp">{
  "mcpServers": {
    "anyam": {
      "command": "/opt/homebrew/bin/anyam",
      "args": ["mcp"]
    }
  }
}</code></pre>
                    </div>
                </div>
            </div>
        </div>

        <!-- Linux Panel -->
        <div role="tabpanel" aria-labelledby="tab-linux" hidden="until-found">
            <div class="space-y-6 pt-2">
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
                    <h3 class="text-base font-semibold text-white">Production / Server Stack (Docker Engine + Compose)</h3>
                    <p class="text-sm text-slate-300">Point DNS for <code class="font-mono">anyam</code>, <code class="font-mono">dev</code>, <code class="font-mono">stg</code>, <code class="font-mono">prod</code>, and <code class="font-mono">tunnel</code> subdomains, ensure <code class="font-mono">anyam/laravel-base:8.5</code> is available (<code class="font-mono">amd64</code>/<code class="font-mono">arm64</code>), and enable the 1-minute timer cron:</p>
                    <div class="code-block">
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                            <span class="font-mono">bash</span>
                            <button type="button" data-copy-target="cmd-linux-stack" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>
                        <pre><code id="cmd-linux-stack">cd /path/to/anyam
docker compose -f docker-compose.prod.yml up -d --build
docker compose -f docker-compose.prod.yml exec control-plane php artisan migrate --force
docker compose -f docker-compose.prod.yml exec control-plane php artisan db:seed

# Host cron (every minute) for centralized Anyam Timers:
# * * * * * docker compose -f /path/to/anyam/docker-compose.prod.yml exec -T control-plane php artisan schedule:run &gt;&gt; /dev/null 2&gt;&amp;1</code></pre>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
                    <h3 class="text-base font-semibold text-white">Build &amp; Install <code class="font-mono text-emerald-300">anyam</code> to <code class="font-mono">/usr/local/bin/anyam</code></h3>
                    <div class="code-block">
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                            <span class="font-mono">bash</span>
                            <button type="button" data-copy-target="cmd-linux-bin" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>
                        <pre><code id="cmd-linux-bin">cd /path/to/anyam/services/mcp-cli
go test ./...
go build -o bin/anyam ./cmd/anyam
sudo install -m 755 bin/anyam /usr/local/bin/anyam</code></pre>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
                    <h3 class="text-base font-semibold text-white">Antigravity <code class="font-mono text-emerald-300">mcp_config.json</code> (Linux)</h3>
                    <div class="code-block">
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                            <span class="font-mono">~/.gemini/antigravity/mcp_config.json</span>
                            <button type="button" data-copy-target="cmd-linux-mcp" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>
                        <pre><code id="cmd-linux-mcp">{
  "mcpServers": {
    "anyam": {
      "command": "/usr/local/bin/anyam",
      "args": ["mcp"]
    }
  }
}</code></pre>
                    </div>
                </div>
            </div>
        </div>

        <!-- Windows Panel -->
        <div role="tabpanel" aria-labelledby="tab-windows" hidden="until-found">
            <div class="space-y-6 pt-2">
                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
                    <h3 class="text-base font-semibold text-white">Optional Local Stack (Docker Desktop + WSL 2)</h3>
                    <p class="text-sm text-slate-300">Most Windows developers only install <code class="font-mono">anyam.exe</code> and connect to the team's Linux Control Plane via <code class="font-mono">anyam login</code>. To host locally:</p>
                    <div class="code-block">
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                            <span class="font-mono">PowerShell</span>
                            <button type="button" data-copy-target="cmd-win-stack" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>
                        <pre><code id="cmd-win-stack">cd C:\path\to\anyam
docker compose -f docker-compose.prod.yml up -d --build
docker compose -f docker-compose.prod.yml exec control-plane php artisan migrate --force
docker compose -f docker-compose.prod.yml exec control-plane php artisan db:seed</code></pre>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
                    <h3 class="text-base font-semibold text-white">Build Native <code class="font-mono text-emerald-300">anyam.exe</code> (or Cross-Compile from Mac/Linux)</h3>
                    <p class="text-sm text-slate-300">Add <code class="font-mono">%LOCALAPPDATA%\anyam</code> to your Windows User <code class="font-mono">PATH</code>.</p>
                    <div class="code-block">
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                            <span class="font-mono">PowerShell</span>
                            <button type="button" data-copy-target="cmd-win-bin" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>
                        <pre><code id="cmd-win-bin">cd C:\path\to\anyam\services\mcp-cli
New-Item -ItemType Directory -Force -Path "$env:LOCALAPPDATA\anyam" | Out-Null
go build -o "$env:LOCALAPPDATA\anyam\anyam.exe" .\cmd\anyam

# Or cross-compile from Mac/Linux:
# GOOS=windows GOARCH=amd64 go build -o anyam.exe ./cmd/anyam</code></pre>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
                    <h3 class="text-base font-semibold text-white">Antigravity <code class="font-mono text-emerald-300">mcp_config.json</code> (Windows)</h3>
                    <div class="code-block">
                        <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                            <span class="font-mono">%USERPROFILE%\.gemini\antigravity\mcp_config.json</span>
                            <button type="button" data-copy-target="cmd-win-mcp" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                                <span data-copy-label>Copy</span>
                            </button>
                        </div>
                        <pre><code id="cmd-win-mcp">{
  "mcpServers": {
    "anyam": {
      "command": "C:\\Users\\<you>\\AppData\\Local\\anyam\\anyam.exe",
      "args": ["mcp"]
    }
  }
}</code></pre>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
            <h2 class="text-xl font-bold text-white">2. Authenticate CLI &amp; MCP (<code class="font-mono text-emerald-300">anyam login</code>)</h2>
            <p class="text-sm text-slate-300">
                Sign into Control Plane (<code class="font-mono">http://anyam.localhost</code>), open <strong>Developer Tokens</strong> (<code class="font-mono">/developer/tokens</code>), and create a Personal Access Token (<code class="font-mono">anyam_pat_...</code>). Credentials are saved to <code class="font-mono">~/.anyam/config.json</code> (<code class="font-mono">%USERPROFILE%\.anyam\config.json</code> on Windows) with <code class="font-mono">0600</code> permissions.
            </p>
            <div class="code-block">
                <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                    <span class="font-mono">shell</span>
                    <button type="button" data-copy-target="cmd-login" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                        <span data-copy-label>Copy</span>
                    </button>
                </div>
                <pre><code id="cmd-login">anyam login --url http://anyam.localhost --token anyam_pat_...
anyam apps
anyam doctor</code></pre>
            </div>
        </div>

        <div class="rounded-2xl border border-white/10 bg-white/[0.03] p-6 space-y-4">
            <h2 class="text-xl font-bold text-white">3. Verify MCP Handshake &amp; Skill</h2>
            <p class="text-sm text-slate-300">
                Verify the <code class="font-mono">stdio</code> JSON-RPC 2.0 handshake and ensure <code class="font-mono">~/.gemini/config/skills/anyam-app-builder/SKILL.md</code> is installed so AI agents follow Anyam conventions automatically.
            </p>
            <div class="code-block">
                <div class="flex items-center justify-between border-b border-white/10 px-4 py-2 text-xs text-slate-400">
                    <span class="font-mono">shell</span>
                    <button type="button" data-copy-target="cmd-handshake" class="rounded-md border border-white/10 px-2.5 py-1 text-xs text-slate-300 hover:bg-white/10 hover:text-white min-h-[28px]">
                        <span data-copy-label>Copy</span>
                    </button>
                </div>
                <pre><code id="cmd-handshake">printf '{"jsonrpc":"2.0","id":1,"method":"initialize","params":{}}\n' | anyam mcp</code></pre>
            </div>
        </div>
    </section>

    <section class="space-y-4">
        <h2 class="text-2xl font-bold text-white">Unified <code class="font-mono text-emerald-300">anyam</code> MCP Tools Reference</h2>
        <div class="overflow-x-auto rounded-2xl border border-white/10 bg-white/[0.02]">
            <table class="w-full text-left text-sm">
                <caption class="visually-hidden">MCP tools exposed by anyam mcp</caption>
                <thead class="border-b border-white/10 bg-white/[0.03] text-xs uppercase tracking-wider text-slate-300">
                    <tr>
                        <th scope="col" class="px-6 py-4">Tool</th>
                        <th scope="col" class="px-6 py-4">Scope</th>
                        <th scope="col" class="px-6 py-4">Purpose &amp; Guardrail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/10 text-slate-300">
                    <tr><th scope="row" class="px-6 py-3.5 font-mono text-emerald-300">scaffold_app</th><td class="px-6 py-3.5 font-mono text-xs">apps:write</td><td class="px-6 py-3.5">Register app in Control Plane, scaffold Laravel 13 or Go starter, and sync <code class="font-mono">platform.json</code>.</td></tr>
                    <tr><th scope="row" class="px-6 py-3.5 font-mono text-emerald-300">clone_app</th><td class="px-6 py-3.5 font-mono text-xs">apps:read</td><td class="px-6 py-3.5">Clone an existing Anyam repo and auto-configure <code class="font-mono">.env</code> and dependencies.</td></tr>
                    <tr><th scope="row" class="px-6 py-3.5 font-mono text-emerald-300">list_apps / get_app_status</th><td class="px-6 py-3.5 font-mono text-xs">apps:read</td><td class="px-6 py-3.5">Inspect registered apps, environment statuses, permissions, menus, and timers.</td></tr>
                    <tr><th scope="row" class="px-6 py-3.5 font-mono text-emerald-300">list_gateways</th><td class="px-6 py-3.5 font-mono text-xs">apps:read</td><td class="px-6 py-3.5">List Private Gateways, online status, <code class="font-mono">tunnel_host</code>/<code class="font-mono">tunnel_port</code>, and <code class="font-mono">env_var_prefix</code>.</td></tr>
                    <tr><th scope="row" class="px-6 py-3.5 font-mono text-emerald-300">sync_manifest</th><td class="px-6 py-3.5 font-mono text-xs">manifest:sync</td><td class="px-6 py-3.5">Upsert permissions, default groups, menus, config keys, and timers from <code class="font-mono">platform.json</code>.</td></tr>
                    <tr><th scope="row" class="px-6 py-3.5 font-mono text-emerald-300">list_site_properties</th><td class="px-6 py-3.5 font-mono text-xs">config:keys:read</td><td class="px-6 py-3.5">List Site Property key names and <code class="font-mono">is_set</code> status; secrets always return <code class="font-mono text-amber-300">[REDACTED]</code>.</td></tr>
                    <tr><th scope="row" class="px-6 py-3.5 font-mono text-emerald-300">publish_staging</th><td class="px-6 py-3.5 font-mono text-xs">deploy:staging</td><td class="px-6 py-3.5">Queue <code class="font-mono">build_and_deploy</code> to <code class="font-mono">dev</code> or <code class="font-mono">staging</code> (hard 403 on <code class="font-mono">prod</code>).</td></tr>
                    <tr><th scope="row" class="px-6 py-3.5 font-mono text-emerald-300">get_deployment_logs / get_app_logs</th><td class="px-6 py-3.5 font-mono text-xs">logs:read</td><td class="px-6 py-3.5">Read build/swap deployment logs or live signed <code class="font-mono">/_anyam/logs</code> runtime logs.</td></tr>
                    <tr><th scope="row" class="px-6 py-3.5 font-mono text-emerald-300">run_staging_timer</th><td class="px-6 py-3.5 font-mono text-xs">timers:run</td><td class="px-6 py-3.5">Trigger an allowlisted timer on <code class="font-mono">dev</code> or <code class="font-mono">staging</code> (hard 403 on <code class="font-mono">prod</code>).</td></tr>
                    <tr><th scope="row" class="px-6 py-3.5 font-mono text-emerald-300">check_prod_drift</th><td class="px-6 py-3.5 font-mono text-xs">apps:read</td><td class="px-6 py-3.5">Surface missing Production keys before a human clicks <strong>Promote → Prod</strong>.</td></tr>
                    <tr><th scope="row" class="px-6 py-3.5 font-mono text-emerald-300">doctor</th><td class="px-6 py-3.5 font-mono text-xs">local</td><td class="px-6 py-3.5">Verify SDK install, Dockerfile/managed template readiness, and <code class="font-mono">/{slug}</code> SSO links.</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection

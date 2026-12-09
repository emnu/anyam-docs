# AGENTS.md — Anyam Docs (docs)

This repository is an **Anyam Platform** enterprise application (`runtime: laravel`).

## Golden Rules for AI Coding Agents (Antigravity / VS Code)

1. **Zero Local Auth / Zero Local Users Table:** Authentication and RBAC are centralized in the Anyam Control Plane via OAuth2 PKCE + `anyam/laravel-sdk` (or bearer JWT validation for Go services). Never add a local login form or `users` password table.
2. **Manifest-First Governance:** Whenever you add a new permission, menu item, Site Property / secret key, or scheduled timer, declare it in `platform.json` and run `anyam sync` (or call the `sync_manifest` MCP tool).
3. **Zero-Secret Rule:** Never hardcode API keys, passwords, or private keys. Declare required keys in `platform.json` with `"is_secret": true` and read them via `env()` / `os.Getenv()`.
4. **Safe Deployment Flow:** You may deploy to `dev` or `staging` via `anyam publish --env staging --version vX.Y.Z` (or `publish_staging` MCP tool). Production promotion is always human-approved in the Control Plane UI after `check_prod_drift` passes.
5. **Path-Based Routing:** In Staging and Production, Traefik mounts this app at `/{slug}` (`/docs`) with `X-Forwarded-Prefix`. Always build relative/base-aware links.

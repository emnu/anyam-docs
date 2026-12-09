<?php

namespace Tests\Feature;

use Tests\TestCase;

class DocsPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'http://localhost']);
    }

    public function test_public_documentation_pages_render_successfully(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Why drag-and-drop when AI codes it faster?')
            ->assertSee('AI writes the code. Anyam runs the enterprise.')
            ->assertSee('Code in Antigravity or VS Code.')
            ->assertDontSee('OutSystems')
            ->assertDontSee('LifeTime')
            ->assertDontSee('ODC');

        $this->get('/architecture')
            ->assertOk()
            ->assertSee('How Anyam Connects AI Coding to Enterprise Runtime')
            ->assertSee('End-to-End Platform Topology')
            ->assertSee('Anyam Platform Architecture Diagram')
            ->assertSee('Platform Images &amp; Container Architecture', false)
            ->assertSee('anyam/tunnel-server:latest')
            ->assertDontSee('project-x')
            ->assertDontSee('OutSystems')
            ->assertDontSee('LifeTime')
            ->assertDontSee('ODC');

        $this->get('/setup')
            ->assertOk()
            ->assertSee('CLI, MCP &amp; Antigravity Setup', false)
            ->assertSee('macOS (Apple Silicon)')
            ->assertSee('Linux (Server / Dev)')
            ->assertSee('Windows (PowerShell)')
            ->assertDontSee('project-x');

        $this->get('/reference')
            ->assertOk()
            ->assertSee('SDK, RBAC, Timers &amp; Shadow-Users Reference', false)
            ->assertSee('anyam_users');
    }

    public function test_workspace_requires_anyam_sso_authentication(): void
    {
        $this->get('/workspace')
            ->assertRedirect();
    }
}

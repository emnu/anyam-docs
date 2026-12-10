<?php

namespace Tests\Feature;

use App\Support\DocsCatalog;
use Tests\TestCase;

class DocsPagesTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.url' => 'http://localhost']);
    }

    public function test_overview_page_renders_original_product_landing(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Why drag-and-drop when AI codes it faster?')
            ->assertSee('AI writes the code. Anyam runs the enterprise.')
            ->assertSee('Code in Antigravity or VS Code.')
            ->assertSee('Enterprise-grade governance, open-source code')
            ->assertDontSee('OutSystems')
            ->assertDontSee('LifeTime')
            ->assertDontSee('Service Center')
            ->assertDontSee('ODC');
    }

    public function test_documentation_hub_renders_hero_search_and_13_category_cards(): void
    {
        $response = $this->get('/documentation');

        $response->assertOk()
            ->assertSee('Anyam Platform Documentation')
            ->assertSee('id="docs-search-input"', false)
            ->assertSee('13 categories')
            ->assertDontSee('OutSystems')
            ->assertDontSee('LifeTime')
            ->assertDontSee('Service Center')
            ->assertDontSee('ODC');

        foreach (DocsCatalog::categories() as $category) {
            $response->assertSee($category['title']);
        }
    }

    public function test_inner_documentation_pages_render_two_column_reader_without_forbidden_terms(): void
    {
        $this->get('/docs/getting-started')
            ->assertRedirect('/docs/getting-started/platform-overview');

        $this->get('/docs/getting-started/platform-overview')
            ->assertOk()
            ->assertSee('Documentation Navigation')
            ->assertSee('Platform overview &amp; why code-first beats drag-and-drop', false)
            ->assertSee('Next →')
            ->assertDontSee('OutSystems')
            ->assertDontSee('LifeTime')
            ->assertDontSee('Service Center')
            ->assertDontSee('ODC')
            ->assertDontSee('project-x');

        $this->get('/docs/errors-troubleshooting/macos-sigkill-signal-9')
            ->assertOk()
            ->assertSee('macOS SIGKILL (signal 9) on anyam binary')
            ->assertSee('← Previous')
            ->assertDontSee('OutSystems')
            ->assertDontSee('LifeTime')
            ->assertDontSee('Service Center')
            ->assertDontSee('ODC');

        $this->get('/docs/non-existent-category/nope')
            ->assertNotFound();
    }

    public function test_existing_reference_pages_still_render_cleanly(): void
    {
        $this->get('/architecture')
            ->assertOk()
            ->assertSee('End-to-End Platform Topology')
            ->assertDontSee('project-x')
            ->assertDontSee('OutSystems')
            ->assertDontSee('LifeTime')
            ->assertDontSee('Service Center')
            ->assertDontSee('ODC');

        $this->get('/setup')
            ->assertOk()
            ->assertSee('CLI, MCP &amp; Antigravity Setup', false)
            ->assertDontSee('project-x');

        $this->get('/reference')
            ->assertOk()
            ->assertSee('anyam_users');
    }

    public function test_workspace_requires_anyam_sso_authentication(): void
    {
        $this->get('/workspace')
            ->assertRedirect();
    }
}

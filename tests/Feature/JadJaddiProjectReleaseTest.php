<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Support\PortfolioAtlas;
use Database\Seeders\ProjectSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class JadJaddiProjectReleaseTest extends TestCase
{
    use RefreshDatabase;

    private const string MIGRATION = 'migrations/2026_12_22_060000_publish_jad_jaddi_project.php';

    public function test_release_adds_jad_jaddi_as_the_first_featured_project_with_managed_media(): void
    {
        Storage::fake('public');
        $this->seed(ProjectSeeder::class);
        $previousOrder = Project::query()->orderBy('sort_order')->pluck('key')->all();

        $this->migration()->up();

        $project = Project::query()->where('key', 'jad-jaddi')->firstOrFail();

        $this->assertSame(0, $project->sort_order);
        $this->assertTrue($project->featured);
        $this->assertTrue($project->is_active);
        $this->assertSame('product', $project->lens);
        $this->assertSame('جد-جدي', $project->getTranslation('slug', 'ar'));
        $this->assertSame('jad-jaddi', $project->getTranslation('slug', 'en'));
        $this->assertTrue($project->hasMedia(Project::IMAGE_COLLECTION));
        $this->assertTrue($project->hasMedia(Project::LOGO_COLLECTION));
        $this->assertTrue($project->mayRenderImage());
        $this->assertTrue($project->mayRenderLogo());
        $this->assertSame(
            ['jad-jaddi', ...$previousOrder],
            Project::query()->orderBy('sort_order')->pluck('key')->all(),
        );

        app()->setLocale('ar');
        $firstProject = PortfolioAtlas::projects()[0];

        $this->assertSame('جد جدي', $firstProject['title']);
        $this->assertSame('ذاكرة العائلة والأنساب', $firstProject['sector']);
        $this->assertStringContainsString('/storage/', $firstProject['image']);
        $this->assertSame('jad-jaddi', PortfolioAtlas::homepageProjects()[0]['key']);

        $this->get('/work')
            ->assertOk()
            ->assertSee('id="project-jad-jaddi"', false)
            ->assertSeeInOrder(['جد جدي', 'الموسوعة الرقمية'], false);
    }

    public function test_release_runs_once_and_keeps_later_admin_edits(): void
    {
        Storage::fake('public');
        $this->seed(ProjectSeeder::class);

        $this->migration()->up();
        Project::query()->where('key', 'jad-jaddi')->firstOrFail()->update(['sort_order' => 7]);

        $this->migration()->up();

        $this->assertSame(1, Project::query()->where('key', 'jad-jaddi')->count());
        $this->assertSame(7, Project::query()->where('key', 'jad-jaddi')->value('sort_order'));
    }

    public function test_release_skips_a_fresh_database_without_projects(): void
    {
        $this->migration()->up();

        $this->assertDatabaseMissing('projects', ['key' => 'jad-jaddi']);
    }

    public function test_release_media_files_match_their_recorded_hashes(): void
    {
        $this->assertSame(
            '9be105d1d30c181755aa2177aa8f3aa2a9e0c6f78208525d4b2125a66537ee61',
            hash_file('sha256', public_path('images/projects/atlas/jad-jaddi-family-tree.webp')),
        );
        $this->assertSame(
            'f8713a9006b0f98143947e59e64ddea901529a07443d05b7abed109fdaba3e1a',
            hash_file('sha256', public_path('images/brands/projects/jad-jaddi.webp')),
        );
    }

    private function migration(): Migration
    {
        return require database_path(self::MIGRATION);
    }
}

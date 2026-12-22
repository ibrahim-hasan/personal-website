<?php

namespace Tests\Unit\Support;

use App\Models\Project;
use App\Support\PortfolioAtlas;
use Database\Seeders\ProjectSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortfolioAtlasTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(ProjectSeeder::class);
    }

    public function test_project_ids_are_unique_and_the_selection_is_stable(): void
    {
        $projectKeys = array_column(PortfolioAtlas::projects(), 'key');

        $this->assertSame([
            'digi-pedia',
            'wafaa',
            'rannan',
            'maazim',
            'rafid-360',
            'taifk',
            'bosalty',
            '2060-investments',
        ], $projectKeys);
        $this->assertCount(count($projectKeys), array_unique($projectKeys));
    }

    public function test_projects_only_use_declared_decision_lenses(): void
    {
        $allowedLenses = ['ai-adoption', 'transformation', 'product', 'operations'];

        $this->assertSame($allowedLenses, array_column(PortfolioAtlas::lenses(), 'id'));
        $this->assertSame([
            'digi-pedia' => 'ai-adoption',
            'wafaa' => 'transformation',
            'rannan' => 'product',
            'maazim' => 'operations',
            'rafid-360' => 'transformation',
            'taifk' => 'operations',
            'bosalty' => 'product',
            '2060-investments' => 'operations',
        ], collect(PortfolioAtlas::projects())
            ->mapWithKeys(fn (array $project): array => [$project['key'] => $project['lens']])
            ->all());

        foreach (PortfolioAtlas::projects() as $project) {
            $this->assertContains($project['lens'], $allowedLenses);
        }
    }

    public function test_project_lenses_use_the_refined_bilingual_taxonomy(): void
    {
        $expectedLabels = [
            'ar' => [
                'ai-adoption' => 'المعرفة والذكاء الاصطناعي',
                'transformation' => 'المنصات والمنظومات',
                'product' => 'المنتجات وتجارب العملاء',
                'operations' => 'أنظمة الأعمال والتشغيل',
            ],
            'en' => [
                'ai-adoption' => 'Knowledge & AI',
                'transformation' => 'Platforms & Ecosystems',
                'product' => 'Products & Customer Experiences',
                'operations' => 'Business Systems & Operations',
            ],
        ];

        foreach ($expectedLabels as $locale => $labels) {
            app()->setLocale($locale);

            $this->assertSame($labels, collect(PortfolioAtlas::lenses())
                ->mapWithKeys(fn (array $lens): array => [$lens['id'] => $lens['label']])
                ->all());

            foreach ($labels as $lens => $label) {
                $this->assertSame($label, PortfolioAtlas::lensLabel($lens));
            }
        }
    }

    public function test_public_content_resolves_required_fields_in_arabic_and_english(): void
    {
        foreach (['ar', 'en'] as $locale) {
            app()->setLocale($locale);

            $this->assertCount(4, PortfolioAtlas::companies());
            $this->assertCount(4, PortfolioAtlas::experience());
            $this->assertCount(8, PortfolioAtlas::projects());
            $this->assertCount(4, PortfolioAtlas::lenses());

            $this->assertResolvedItems(
                PortfolioAtlas::companies(),
                ['id', 'role', 'name', 'relationship', 'tagline', 'summary'],
                'focus',
            );
            $this->assertResolvedItems(
                PortfolioAtlas::experience(),
                ['id', 'step', 'title', 'summary'],
            );
            $projects = PortfolioAtlas::projects();

            $this->assertResolvedItems(
                $projects,
                ['key', 'id', 'title', 'sector', 'summary', 'challenge', 'response', 'outcome', 'lens'],
                'tags',
            );

            foreach ($projects as $project) {
                $this->assertNotSame('', $project['image']);
                $this->assertNotSame('', $project['alt']);
                $this->assertNotSame('', $project['logo']);
                $this->assertNotSame('', $project['logo_alt']);
                $this->assertNotSame('', $project['image_media']['src']);
                $this->assertNotSame('', $project['logo_media']['src']);
            }
            $this->assertResolvedItems(
                PortfolioAtlas::lenses(),
                ['id', 'label', 'description', 'question'],
            );
        }
    }

    public function test_unsupported_locale_uses_the_configured_fallback(): void
    {
        config()->set('app.fallback_locale', 'en');

        app()->setLocale('en');
        $englishProjects = PortfolioAtlas::projects();
        $englishCompanies = PortfolioAtlas::companies();

        app()->setLocale('fr');

        $this->assertSame($englishProjects, PortfolioAtlas::projects());
        $this->assertSame($englishCompanies, PortfolioAtlas::companies());
    }

    public function test_featured_projects_support_lens_filtering_and_limits(): void
    {
        Project::query()
            ->where('key', 'taifk')
            ->update(['featured' => true]);

        $this->assertCount(4, PortfolioAtlas::featuredProjects());

        $operationsProjects = PortfolioAtlas::featuredProjects('operations', 2);

        $this->assertCount(2, $operationsProjects);
        $this->assertSame(['operations'], array_values(array_unique(array_column($operationsProjects, 'lens'))));
        $this->assertSame([], PortfolioAtlas::featuredProjects('unknown'));
        $this->assertSame([], PortfolioAtlas::featuredProjects(limit: 0));
    }

    public function test_homepage_projects_fill_a_balanced_six_case_grid(): void
    {
        $this->assertSame(
            ['digi-pedia', 'wafaa', 'rannan', 'maazim', 'rafid-360', 'taifk'],
            array_column(PortfolioAtlas::homepageProjects(), 'key'),
        );
        $this->assertSame([], PortfolioAtlas::homepageProjects(0));
    }

    public function test_company_chapters_describe_concrete_operating_outcomes(): void
    {
        app()->setLocale('en');

        $companies = collect(PortfolioAtlas::companies())->keyBy('id');

        $this->assertSame('Turning the goal into a product roadmap', $companies['code-moments']['focus'][0]);
        $this->assertSame('An operating model built to support growth', $companies['from-scratch']['focus'][0]);
        $this->assertSame('A private tree the family writes together', $companies['jad-jaddi']['focus'][0]);
        $this->assertSame('Assessing the viability of AI use cases', $companies['independent-strategic-practice']['focus'][0]);
    }

    public function test_code_moments_precedes_from_scratch_in_the_company_chapters(): void
    {
        $this->assertSame(
            ['code-moments', 'from-scratch', 'jad-jaddi', 'independent-strategic-practice'],
            array_column(PortfolioAtlas::companies(), 'id'),
        );
    }

    public function test_home_atlas_keeps_founded_products_out_of_the_role_chapters(): void
    {
        $this->assertSame(
            ['code-moments', 'from-scratch', 'independent-strategic-practice'],
            array_column(PortfolioAtlas::homeAtlasCompanies(), 'id'),
        );
    }

    public function test_company_actions_link_external_sites_or_the_consultation_route(): void
    {
        app()->setLocale('en');

        $companies = collect(PortfolioAtlas::companies())->keyBy('id');

        $this->assertSame('https://fromscratch-solutions.com', $companies['from-scratch']['action']['url']);
        $this->assertTrue($companies['from-scratch']['action']['external']);
        $this->assertSame('https://codemoments.com', $companies['code-moments']['action']['url']);
        $this->assertTrue($companies['code-moments']['action']['external']);
        $this->assertSame('https://jaddjaddi.com', $companies['jad-jaddi']['action']['url']);
        $this->assertTrue($companies['jad-jaddi']['action']['external']);
        $this->assertNull($companies['independent-strategic-practice']['action']['url']);
        $this->assertFalse($companies['independent-strategic-practice']['action']['external']);
    }

    public function test_public_content_does_not_expose_banned_technical_terms(): void
    {
        foreach (['ar', 'en'] as $locale) {
            app()->setLocale($locale);

            $publicContent = json_encode([
                PortfolioAtlas::companies(),
                PortfolioAtlas::experience(),
                PortfolioAtlas::projects(),
                PortfolioAtlas::lenses(),
            ], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);

            $this->assertDoesNotMatchRegularExpression(
                '/\b(?:Laravel|GitHub|API|framework|database)\b/i',
                $publicContent,
            );
        }
    }

    public function test_project_defaults_reference_existing_atlas_media_assets(): void
    {
        foreach (PortfolioAtlas::projectDefaults() as $project) {
            $this->assertNotSame('', trim($project['image']));
            $this->assertMatchesRegularExpression(
                '#^images/projects/atlas/[a-z0-9-]+\.webp$#',
                $project['image'],
            );
            $this->assertMatchesRegularExpression(
                '#^images/brands/projects/[a-z0-9-]+\.webp$#',
                $project['logo'],
            );
            $this->assertFileExists(public_path($project['image']));
            $this->assertFileExists(public_path($project['logo']));
        }
    }

    public function test_company_chapters_use_current_names_roles_and_authentic_marks(): void
    {
        app()->setLocale('en');

        $companies = collect(PortfolioAtlas::companies())->keyBy('id');

        $this->assertSame('CEO', $companies['code-moments']['relationship']);
        $this->assertSame('From Scratch', $companies['from-scratch']['name']);
        $this->assertSame('Co-founder & CEO', $companies['from-scratch']['relationship']);
        $this->assertSame('Jad Jaddi', $companies['jad-jaddi']['name']);
        $this->assertSame('Founder', $companies['jad-jaddi']['relationship']);
        $this->assertSame('Technical Expertise with Clients', $companies['independent-strategic-practice']['name']);

        app()->setLocale('ar');

        $arabicCompanies = collect(PortfolioAtlas::companies())->keyBy('id');

        $this->assertSame('الرئيس التنفيذي', $arabicCompanies['code-moments']['relationship']);
        $this->assertSame('الشريك المؤسس والرئيس التنفيذي', $arabicCompanies['from-scratch']['relationship']);
        $this->assertSame('جد جدي', $arabicCompanies['jad-jaddi']['name']);
        $this->assertSame('المؤسس', $arabicCompanies['jad-jaddi']['relationship']);
        foreach (['code-moments', 'from-scratch', 'jad-jaddi'] as $companyId) {
            foreach (['logo_on_light', 'logo_on_dark'] as $logoVariant) {
                $logoPath = $companies[$companyId][$logoVariant];

                $this->assertIsString($logoPath);
                $this->assertMatchesRegularExpression(
                    '#^images/brands/companies/[a-z0-9-]+-on-(light|dark)\.svg$#',
                    $logoPath,
                );
                $this->assertFileExists(public_path($logoPath));
            }
        }

        $this->assertSame('', $companies['independent-strategic-practice']['logo_on_light']);
        $this->assertSame('', $companies['independent-strategic-practice']['logo_on_dark']);
        $this->assertArrayNotHasKey('from-scratch-solutions', $companies->all());
    }

    /**
     * @param  list<array<string, mixed>>  $items
     * @param  list<string>  $requiredStringFields
     */
    private function assertResolvedItems(array $items, array $requiredStringFields, ?string $listField = null): void
    {
        foreach ($items as $item) {
            foreach ($requiredStringFields as $field) {
                $this->assertArrayHasKey($field, $item);
                $this->assertIsString($item[$field]);
                $this->assertNotSame('', trim($item[$field]));
            }

            if ($listField === null) {
                continue;
            }

            $this->assertArrayHasKey($listField, $item);
            $this->assertIsArray($item[$listField]);
            $this->assertNotEmpty($item[$listField]);

            foreach ($item[$listField] as $value) {
                $this->assertIsString($value);
                $this->assertNotSame('', trim($value));
            }
        }
    }
}

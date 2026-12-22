<?php

use App\Enums\ProjectAssetPermissionStatus;
use App\Enums\ProjectDeliveryEntity;
use App\Models\Project;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const string PROJECT_KEY = 'jad-jaddi';

    /** @var array<string, array{path: string, hash: string}> */
    private const array MEDIA = [
        Project::IMAGE_COLLECTION => [
            'path' => 'images/projects/atlas/jad-jaddi-family-app.webp',
            'hash' => '7fd8d494d3f059998b7da69ce242d957d806352d8161eef889e3a023acf3c6f3',
        ],
        Project::LOGO_COLLECTION => [
            'path' => 'images/brands/projects/jad-jaddi.webp',
            'hash' => 'f8713a9006b0f98143947e59e64ddea901529a07443d05b7abed109fdaba3e1a',
        ],
    ];

    public function up(): void
    {
        if (! Schema::hasTable('projects') || ! Schema::hasTable('media')) {
            return;
        }

        if (! DB::table('projects')->exists()) {
            return;
        }

        if (Project::withTrashed()->where('key', self::PROJECT_KEY)->exists()) {
            return;
        }

        DB::transaction(function (): void {
            if (Project::withTrashed()->where('sort_order', 0)->exists()) {
                Project::withTrashed()->increment('sort_order');
            }

            $project = Project::query()->create([
                'key' => self::PROJECT_KEY,
                'slug' => ['ar' => 'جد-جدي', 'en' => 'jad-jaddi'],
                'title' => ['ar' => 'جد جدي', 'en' => 'Jad Jaddi'],
                'sector' => ['ar' => 'ذاكرة العائلة والأنساب', 'en' => 'Family memory & lineage'],
                'summary' => [
                    'ar' => 'منصة عربية لشجرة العائلة يكتبها الأقارب معاً في مساحة خاصة، وتحفظ حكايات الأجداد وأنسابهم للأجيال القادمة. أسستها وأقود تطويرها.',
                    'en' => 'An Arabic-first family tree platform where relatives write their tree together in a private space, keeping their elders’ stories and lineage for the generations to come. I founded it and lead its development.',
                ],
                'challenge' => [
                    'ar' => 'تتوزع معرفة العائلة بين ذاكرة الكبار والأوراق ورسائل المجموعات، وأكثر أدوات الشجرة لا تراعي الأسماء العربية والنسب والتقويم الهجري وخصوصية العائلة.',
                    'en' => 'Family knowledge is scattered across elders’ memories, papers, and group chats, and most tree tools overlook Arabic names, lineage, the Hijri calendar, and family privacy.',
                ],
                'response' => [
                    'ar' => 'بُنيت جد جدي عربية من الأساس: شجرة خاصة يكتبها الأقارب معاً، مع النسب وصلة القرابة وحكاية لكل اسم، وصلاحيات واضحة لمن يرى ومن يعدّل.',
                    'en' => 'Jad Jaddi was built Arabic-first: a private tree relatives write together, with lineage, kinship, a story for every name, and clear permissions for who views and who edits.',
                ],
                'outcome' => [
                    'ar' => 'مساحة واحدة تجتمع فيها العائلة حول تاريخها بالعربية والإنجليزية والتركية، والشجرة فيها مجانية للأبد.',
                    'en' => 'One place where a family gathers around its history in Arabic, English, and Turkish, with the tree free forever.',
                ],
                'lens' => 'product',
                'image_alt' => [
                    'ar' => 'واجهات جد جدي على آيباد وآيفون: شجرة العائلة والنسب والعزوة ومساحة العائلة',
                    'en' => 'Jad Jaddi on iPad and iPhone: the family tree, lineage, Izwa, and the family space',
                ],
                'logo_alt' => ['ar' => 'شعار جد جدي', 'en' => 'Jad Jaddi logo'],
                'ibrahim_role' => ['ar' => 'المؤسس', 'en' => 'Founder'],
                'delivery_entity' => ProjectDeliveryEntity::Direct,
                'tags' => [
                    ['ar' => 'شجرة العائلة', 'en' => 'Family tree'],
                    ['ar' => 'عربية أولاً', 'en' => 'Arabic first'],
                    ['ar' => 'خصوصية العائلة', 'en' => 'Family privacy'],
                ],
                'sort_order' => 0,
                'featured' => true,
                'is_active' => true,
                'image_permission_status' => ProjectAssetPermissionStatus::Approved,
                'image_permission_reference' => 'Founder-owned product. Composed from Jad Jaddi brand art and a demo-family screen.',
                'logo_permission_status' => ProjectAssetPermissionStatus::Approved,
                'logo_permission_reference' => 'Founder-owned product. Official Jad Jaddi logo.',
            ]);

            foreach (self::MEDIA as $collection => $media) {
                $this->attachManagedMedia($project, $collection, $media);
            }
        });
    }

    public function down(): void
    {
        throw new LogicException(
            'The Jad Jaddi project release is intentionally irreversible. Use a forward migration or the admin panel for corrections.',
        );
    }

    /** @param array{path: string, hash: string} $media */
    private function attachManagedMedia(Project $project, string $collection, array $media): void
    {
        $source = public_path($media['path']);
        $actualHash = is_file($source) ? hash_file('sha256', $source) : false;

        if (! is_string($actualHash) || ! hash_equals($media['hash'], $actualHash)) {
            throw new RuntimeException("Managed media for [{$project->key}] is unavailable or changed: {$media['path']}.");
        }

        $project
            ->addMedia($source)
            ->preservingOriginal()
            ->usingName($project->key)
            ->usingFileName($project->key.'-'.basename($source))
            ->toMediaCollection($collection);

        if (! $project->refresh()->hasMedia($collection)) {
            throw new RuntimeException("Managed media for [{$project->key}] did not persist in [{$collection}].");
        }
    }
};

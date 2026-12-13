<?php

use App\Enums\FeatureFlagKey;
use App\Models\CurriculumItem;
use App\Models\FeatureFlag;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Program;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Support\Facades\Lang;

beforeEach(function (): void {
    $this->seed(DatabaseSeeder::class);
});

it('seeds the clinic name, active non-Arabic program, empty prices, and source institute levels', function (): void {
    expect(Program::query()->where('slug', 'clinic')->value('name'))->toBe('بيوتات مطمئنة')
        ->and(Program::query()->where('slug', 'non-arabic-education')->value('availability'))->toBe('active')
        ->and(Program::query()->where('slug', 'non-arabic-education')->value('feature_flag'))->toBeNull()
        ->and(Plan::query()->count())->toBe(0)
        ->and(Plan::query()->whereNotNull('price')->count())->toBe(0)
        ->and(Product::query()->count())->toBe(0)
        ->and(Product::query()->whereNotNull('price')->count())->toBe(0)
        ->and(FeatureFlag::query()->count())->toBe(3)
        ->and(FeatureFlag::query()->where('key', FeatureFlagKey::HomeschoolingNextYear->value)->value('enabled'))->toBeFalse();

    $childrenProgram = Program::query()->where('slug', 'sharia-children')->firstOrFail();
    $childrenTrack = $childrenProgram->tracks()->where('slug', 'children')->firstOrFail();

    expect($childrenTrack->levels()->count())->toBe(6)
        ->and($childrenTrack->levels()->where('slug', 'level-6')->firstOrFail()->age_min)->toBe(11)
        ->and(CurriculumItem::query()
            ->whereHas('level', fn ($query) => $query->where('slug', 'level-6'))
            ->whereIn('subject', ['الفقه', 'الحديث'])
            ->count())->toBe(0);

    expect(Lang::get('content.about_us.mission', [], 'ar'))->toContain('معتزًّا');
});

it('renders the named clinic page', function (): void {
    $this->get('/services/clinic')
        ->assertOk()
        ->assertSee('بيوتات مطمئنة');
});

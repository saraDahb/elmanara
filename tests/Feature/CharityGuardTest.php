<?php

use App\Enums\ContentAvailability;
use App\Enums\FeatureFlagKey;
use App\Enums\PaymentSubmissionStatus;
use App\Enums\RegistrationFlow;
use App\Enums\RegistrationRequestStatus;
use App\Enums\RoleName;
use App\Enums\SubscriptionStatus;
use App\Models\Program;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

it('contains no prohibited charity routes, schema names, enum values, slugs, or content', function (): void {
    $prohibited = [
        'الجمعيات الخيرية',
        'خدمات خيرية',
        'حج محيى – منال',
        'حج محيى - منال',
        'قسم الكفالة',
        'قسم المنشئات',
        'قسم المنشآت',
        'قسم الإطعام',
        'خطوط المياه',
        'خطوط المياة',
        'charity',
        'charities',
        'donation',
        'donations',
        'sponsorship',
        'feeding-section',
        'water-lines',
    ];

    $routeText = collect(Route::getRoutes()->getRoutes())
        ->flatMap(fn ($route) => [$route->uri(), $route->getName() ?? ''])
        ->implode(' ');
    $tableText = implode(' ', Schema::getTableListing());
    $enumClasses = [
        ContentAvailability::class,
        FeatureFlagKey::class,
        PaymentSubmissionStatus::class,
        RegistrationFlow::class,
        RegistrationRequestStatus::class,
        RoleName::class,
        SubscriptionStatus::class,
    ];
    $enumText = collect($enumClasses)
        ->flatMap(fn (string $class) => array_map(fn ($case) => $case->value, $class::cases()))
        ->implode(' ');
    $slugText = Program::query()->pluck('slug')->implode(' ');

    foreach ($prohibited as $phrase) {
        expect(Str::contains($routeText, $phrase, true))->toBeFalse()
            ->and(Str::contains($tableText, $phrase, true))->toBeFalse()
            ->and(Str::contains($enumText, $phrase, true))->toBeFalse()
            ->and(Str::contains($slugText, $phrase, true))->toBeFalse();
    }

    $sourceFiles = collect([
        ...File::allFiles(base_path('routes')),
        ...File::allFiles(database_path('migrations')),
        ...File::allFiles(database_path('seeders')),
        ...File::allFiles(app_path('Enums')),
        ...File::allFiles(lang_path()),
        ...File::allFiles(resource_path('views')),
    ]);

    foreach ($sourceFiles as $sourceFile) {
        $source = File::get($sourceFile->getPathname());
        foreach ($prohibited as $phrase) {
            expect(Str::contains($source, $phrase, true))->toBeFalse(
                "Prohibited content found in {$sourceFile->getRelativePathname()}.",
            );
        }
    }

    expect($prohibited)->not->toContain('اشتراك شهري');
});

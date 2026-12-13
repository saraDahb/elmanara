<?php

namespace Database\Seeders;

use App\Models\CurriculumItem;
use App\Models\Program;
use App\Models\ProgramLevel;
use App\Models\ProgramTrack;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Lang;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Lang::get('content.programs', [], 'ar') as $slug => $data) {
            $program = Program::query()->firstOrNew(['slug' => $slug]);
            $program->forceFill([
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'availability' => $data['availability'] ?? 'active',
                'feature_flag' => $data['feature_flag'] ?? null,
                'age_min' => $data['age_min'] ?? null,
                'age_max' => $data['age_max'] ?? null,
                'is_active' => true,
            ])->save();

            foreach ($data['tracks'] ?? [] as $trackSlug => $trackData) {
                $track = ProgramTrack::query()->firstOrNew([
                    'program_id' => $program->getKey(),
                    'slug' => $trackSlug,
                ]);
                $track->forceFill([
                    'program_id' => $program->getKey(),
                    'slug' => $trackSlug,
                    'name' => $trackData['name'],
                    'availability' => $trackData['availability'] ?? 'active',
                    'age_min' => $trackData['age_min'] ?? null,
                    'age_max' => $trackData['age_max'] ?? null,
                    'sort_order' => $trackData['sort_order'] ?? 0,
                ])->save();

                foreach ($trackData['levels'] ?? [] as $sortOrder => $levelData) {
                    $level = ProgramLevel::query()->firstOrNew([
                        'track_id' => $track->getKey(),
                        'slug' => $levelData['slug'],
                    ]);
                    $level->forceFill([
                        'track_id' => $track->getKey(),
                        'slug' => $levelData['slug'],
                        'name' => $levelData['name'],
                        'availability' => $levelData['availability'] ?? 'active',
                        'age_min' => $levelData['age_min'] ?? null,
                        'age_max' => $levelData['age_max'] ?? null,
                        'sort_order' => $sortOrder,
                    ])->save();

                    if (isset($levelData['description'])) {
                        $item = CurriculumItem::query()->firstOrNew(
                            [
                                'level_id' => $level->getKey(),
                                'term' => null,
                                'subject' => 'مدة الختم',
                            ]
                        );
                        $item->forceFill([
                            'level_id' => $level->getKey(),
                            'term' => null,
                            'subject' => 'مدة الختم',
                            'content' => $levelData['description'],
                            'sort_order' => 0,
                        ])->save();
                    }

                    foreach ($levelData['items'] ?? [] as $itemOrder => $item) {
                        $curriculumItem = CurriculumItem::query()->firstOrNew(
                            [
                                'level_id' => $level->getKey(),
                                'term' => $item['term'],
                                'subject' => $item['subject'],
                            ],
                        );
                        $curriculumItem->forceFill([
                            'level_id' => $level->getKey(),
                            'term' => $item['term'],
                            'subject' => $item['subject'],
                            'content' => $item['content'],
                            'sort_order' => $itemOrder,
                        ])->save();
                    }
                }
            }
        }
    }
}

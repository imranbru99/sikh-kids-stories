<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DeskSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\ChildSakhi::query()->updateOrCreate(
            ['story_title' => 'Sakhi 1'],
            [
                'story_title' => 'Sakhi 1',
                'guru_name' => 'Guru 1',
                'moral_line' => 'Moral 1',
                'age_band' => '4to6',
                'told_on' => '2026-12-02',
                'told' => true,
                'script' => 'Notes for script on record 1.'
            ]
        );
        \App\Models\ChildSakhi::query()->updateOrCreate(
            ['story_title' => 'Sakhi 2'],
            [
                'story_title' => 'Sakhi 2',
                'guru_name' => 'Guru 2',
                'moral_line' => 'Moral 2',
                'age_band' => '7to9',
                'told_on' => '2026-12-03',
                'told' => false,
                'script' => 'Notes for script on record 2.'
            ]
        );
        \App\Models\ChildSakhi::query()->updateOrCreate(
            ['story_title' => 'Sakhi 3'],
            [
                'story_title' => 'Sakhi 3',
                'guru_name' => 'Guru 3',
                'moral_line' => 'Moral 3',
                'age_band' => '10to12',
                'told_on' => '2026-12-04',
                'told' => true,
                'script' => 'Notes for script on record 3.'
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Amira Cole'],
            [
                'full_name' => 'Amira Cole',
                'role' => 'member',
                'place_name' => 'Sakhikids Gurdwara',
                'reach' => 'desk1@sikh-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Jonas Abebe'],
            [
                'full_name' => 'Jonas Abebe',
                'role' => 'granthi',
                'place_name' => 'Sakhikids Gurdwara',
                'reach' => 'desk2@sikh-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
        \App\Models\CircleMember::query()->updateOrCreate(
            ['full_name' => 'Leah Rahman'],
            [
                'full_name' => 'Leah Rahman',
                'role' => 'sevadar',
                'place_name' => 'Sakhikids Gurdwara',
                'reach' => 'desk3@sikh-kids-stories.test',
                'active' => true,
                'pastoral_note' => 'Sample row for the Sikhism desk.',
            ]
        );
    }
}

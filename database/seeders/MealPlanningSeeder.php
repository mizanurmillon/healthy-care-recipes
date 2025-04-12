<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;

class MealPlanningSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CMS::insert([
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::MEAL_PLANNING_BY_AGE_GROUP->value,
                'title'         => 'Meal Planning by Age Group',
                'description'   => 'A revolutionary approach to meal planning. Cutting-edge organization tools crafted to save time and tailor your weekly menu to your dietary preferences and habits. A game-changing 3-step meal planning process for effortless simplicity. All fueled by our extensive collection of 3,000+ recipes.',
                'created_at'    => now(),
                'updated_at'    => now()
            ]
        ]);

        CMS::insert([
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::MEAL_PLANNER_CARD->value,
                'title'         => 'Choose your meals by age group',
                'image'         => 'backend/images/cms/card_one.png',
                'created_at'    => now(),
                'updated_at'    => now()
            ],
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::MEAL_PLANNER_CARD->value,
                'title'         => 'Add to the meal planner',
                'image'         => 'backend/images/cms/card_two.png',
                'created_at'    => now(),
                'updated_at'    => now()
            ],
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::MEAL_PLANNER_CARD->value,
                'title'         => 'Download or share your meal plan',
                'image'         => 'backend/images/cms/card_three.png',
                'created_at'    => now(),
                'updated_at'    => now()
            ]
        ]);
    }
}

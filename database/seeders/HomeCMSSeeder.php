<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;

class HomeCMSSeeder extends Seeder
{
    public function run(): void
    {
        CMS::insert([
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::HOME_BANNER->value,
                'title'         => '<p>Baby Bites to Golden Delights – Healthy Recipes &amp; Tips for All thys</p>',
                'description'   => '<p>Discover delicious, age-appropriate recipes tailored to every stage of life. Eat healthier, plan smarter, and enjoy meals that fit your lifestyle!</p>',
                'btn_text'      => 'Explore all recipes',
                'image'         => 'backend/images/cms/banner_one.png',
                'image_one'         => 'backend/images/cms/banner_two.png',
                'image_two'         => 'backend/images/cms/banner_three.png',
                'image_three'         => 'backend/images/cms/banner_four.png',  
                'created_at'    => now(),
                'updated_at'    => now()
            ]
        ]);

        CMS::insert([
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::WHY_CHOOSE_US->value,
                'title'         => 'Recipe library',
                'description'   => 'A recipe-sharing website helps food lovers discover, create, and share recipes while growing a community.',
                'image'         => 'backend/images/cms/frame_one.png',
                'created_at'    => now(),
                'updated_at'    => now()
            ],
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::WHY_CHOOSE_US->value,
                'title'         => 'Recipe Sharing',
                'description'   => 'A recipe-sharing website helps food lovers discover, create, and share recipes while growing a community.',
                'image'         => 'backend/images/cms/frame_two.png',
                'created_at'    => now(),
                'updated_at'    => now()
            ],
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::WHY_CHOOSE_US->value,
                'title'         => 'Meal planner',
                'description'   => 'A recipe-sharing website helps food lovers discover, create, and share recipes while growing a community.',
                'image'         => 'backend/images/cms/frame_three.png',
                'created_at'    => now(),
                'updated_at'    => now()
            ],
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::WHY_CHOOSE_US->value,
                'title'         => 'Dietary filters',
                'description'   => 'A recipe-sharing website helps food lovers discover, create, and share recipes while growing a community.',
                'image'         => 'backend/images/cms/frame_four.png',
                'created_at'    => now(),
                'updated_at'    => now()
            ],
        ]);

        CMS::insert([
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::OUR_MEAL_PLANNER->value,
                'title'         => 'Our Meal Planner',
                'description'   => '<p>Our Meal Planner tool is designed to make healthy eating effortless and personalized for every age group.Whether you\'re planning meals for your toddler, teen, or aging parents, you can easily browse recipes based on dietary needs,nutritional goals, and personal preferences.</p>
                                    <p>Simply select your desired meals for the week, and our tool automatically organizes them into a structured meal plan. Plus,with the built-in grocery list feature, you can generate a shopping list in seconds—no more forgetting key ingredients!</p>
                                    <p>Adjust portion sizes, swap recipes, and track your nutritional intake to ensure balanced meals for the whole family. With our Meal Planner, cooking becomes stress-free, organized, and fun!</p>',
                'btn_text'      => 'Explore more',
                'image'         => 'backend/images/cms/meal_planner.png',
                'created_at'    => now(),
                'updated_at'    => now()
            ]
        ]);

        CMS::insert([
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::SHARE_YOUR_RECIPE->value,
                'description'   => '<p>‘Your Healthy Recipe’ is what you need for you and your family members dietary foods, even you can share your healthy foods with community or people</p>',
                'btn_text'      => 'Share your recipe',
                'image'         => 'backend/images/cms/share_your_recipe.png',
                'created_at'    => now(),
                'updated_at'    => now()
            ]
        ]);
        
        CMS::insert([
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::TESTIMONIALS->value,
                'title'         => 'Sarah Jamil',
                'sub_title'     => 'Freelancer',
                'description'   => 'I love that this site tailors recipes by age! It’s a lifesaver for finding nutritious meals my kids enjoy while meeting my own dietary needs.',
                'image'         => 'backend/images/cms/client_one.png',
                'created_at'    => now(),
                'updated_at'    => now()
            ],
            [
                'page'          => PageEnum::HOME->value,
                'section'       => SectionEnum::TESTIMONIALS->value,
                'title'         => 'John Doe',
                'sub_title'     => 'Businessman',
                'description'   => 'I love that this site tailors recipes by age! It’s a lifesaver for finding nutritious meals my kids enjoy while meeting my own dietary needs.',
                'image'         => 'backend/images/cms/client_two.png',
                'created_at'    => now(),
                'updated_at'    => now()
            ]
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(UsersTableSeeder::class);
        $this->call(SocialMediaSeeder::class);
        $this->call(SystemSettingSeeder::class);
        $this->call(DynamicPageSeeder::class);
        $this->call(FaqSeeder::class);
        $this->call(HomeCMSSeeder::class);
        $this->call(RecipeLibrarySeeder::class);
        $this->call(RecipeCategorySeeder::class);
        $this->call(BlogsTableSeeder::class);
        $this->call(RecipeSeeder::class);
        $this->call(MealPlanningSeeder::class);
    }
}

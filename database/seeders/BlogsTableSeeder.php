<?php

namespace Database\Seeders;

use App\Models\Blog;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class BlogsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Blog::insert([
            [
                'category_id'   => 1,
                'author_name'   => 'Olivia Rhye',
                'author_image'  => 'backend/images/Avatar.png',
                'title'         => 'Delicious Recipes & Tips for a Healthier You',
                'slug'          => 'delicious-recipes-tips-for-a-healthier-you',
                'description'   => '<p>Eating healthy doesn’t have to be boring or restrictive! A well-balanced diet filled with nutritious, delicious meals can help you feel your best. Whether you’re looking to lose weight, boost energy, or simply improve your overall well-being, incorporating wholesome recipes and smart eating habits can make a big difference. In this blog, we’ll explore some tasty, nutritious recipes and essential tips to guide you on your journey to a healthier you.</p><p><strong>Healthy Eating Tips</strong></p><p><strong>1. Focus on Whole Foods</strong></p><p>Prioritize fresh fruits, vegetables, whole grains, lean proteins, and healthy fats over processed and refined foods. Whole foods provide essential nutrients that keep your body functioning optimally.</p><p><strong>2. Stay Hydrated</strong></p><p>Drinking enough water is crucial for digestion, metabolism, and overall health. Aim for at least 8 glasses per day, and include herbal teas or infused water for variety.</p><p><strong>3. Practice Portion Control</strong></p><p>Even healthy foods can lead to weight gain if consumed in excess. Use smaller plates, measure portions, and eat mindfully to avoid overeating.</p><p><strong>Delicious &amp; Nutritious Foods</strong></p><p>1. Avocado Toast with Poached Egg</p><p>2. Quinoa &amp; Chickpea Salad</p><p>3. Berry Yogurt Smoothie</p><p>Eating healthier doesn’t mean sacrificing flavor or satisfaction. By incorporating wholesome ingredients and simple cooking techniques, you can enjoy delicious meals while nourishing your body. Start with these recipes and tips, and make small changes that lead to lasting benefits. Here’s to a healthier, happier you!</p>',
                'image'         => 'backend/images/Image.png',
                'status'        => 'active',
                'created_at'    => now(),
            ],
            [
                'category_id'   => 2,
                'author_name'   => 'Olivia Rhye',
                'author_image'  => 'backend/images/Avatar.png',
                'title'         => 'Delicious Recipes & Tips for a Healthier You',
                'slug'          => 'delicious-recipes-tips-for-a-healthier-you',
                'description'   => '<p>Eating healthy doesn’t have to be boring or restrictive! A well-balanced diet filled with nutritious, delicious meals can help you feel your best. Whether you’re looking to lose weight, boost energy, or simply improve your overall well-being, incorporating wholesome recipes and smart eating habits can make a big difference. In this blog, we’ll explore some tasty, nutritious recipes and essential tips to guide you on your journey to a healthier you.</p><p><strong>Healthy Eating Tips</strong></p><p><strong>1. Focus on Whole Foods</strong></p><p>Prioritize fresh fruits, vegetables, whole grains, lean proteins, and healthy fats over processed and refined foods. Whole foods provide essential nutrients that keep your body functioning optimally.</p><p><strong>2. Stay Hydrated</strong></p><p>Drinking enough water is crucial for digestion, metabolism, and overall health. Aim for at least 8 glasses per day, and include herbal teas or infused water for variety.</p><p><strong>3. Practice Portion Control</strong></p><p>Even healthy foods can lead to weight gain if consumed in excess. Use smaller plates, measure portions, and eat mindfully to avoid overeating.</p><p><strong>Delicious &amp; Nutritious Foods</strong></p><p>1. Avocado Toast with Poached Egg</p><p>2. Quinoa &amp; Chickpea Salad</p><p>3. Berry Yogurt Smoothie</p><p>Eating healthier doesn’t mean sacrificing flavor or satisfaction. By incorporating wholesome ingredients and simple cooking techniques, you can enjoy delicious meals while nourishing your body. Start with these recipes and tips, and make small changes that lead to lasting benefits. Here’s to a healthier, happier you!</p>',
                'image'         => 'backend/images/Image (1).png',
                'status'        => 'active',
                'created_at'    => now(),
            ],
            [
                'category_id'   => 3,
                'author_name'   => 'Olivia Rhye',
                'author_image'  => 'backend/images/Avatar.png',
                'title'         => 'Delicious Recipes & Tips for a Healthier You',
                'slug'          => 'delicious-recipes-tips-for-a-healthier-you',
                'description'   => '<p>Eating healthy doesn’t have to be boring or restrictive! A well-balanced diet filled with nutritious, delicious meals can help you feel your best. Whether you’re looking to lose weight, boost energy, or simply improve your overall well-being, incorporating wholesome recipes and smart eating habits can make a big difference. In this blog, we’ll explore some tasty, nutritious recipes and essential tips to guide you on your journey to a healthier you.</p><p><strong>Healthy Eating Tips</strong></p><p><strong>1. Focus on Whole Foods</strong></p><p>Prioritize fresh fruits, vegetables, whole grains, lean proteins, and healthy fats over processed and refined foods. Whole foods provide essential nutrients that keep your body functioning optimally.</p><p><strong>2. Stay Hydrated</strong></p><p>Drinking enough water is crucial for digestion, metabolism, and overall health. Aim for at least 8 glasses per day, and include herbal teas or infused water for variety.</p><p><strong>3. Practice Portion Control</strong></p><p>Even healthy foods can lead to weight gain if consumed in excess. Use smaller plates, measure portions, and eat mindfully to avoid overeating.</p><p><strong>Delicious &amp; Nutritious Foods</strong></p><p>1. Avocado Toast with Poached Egg</p><p>2. Quinoa &amp; Chickpea Salad</p><p>3. Berry Yogurt Smoothie</p><p>Eating healthier doesn’t mean sacrificing flavor or satisfaction. By incorporating wholesome ingredients and simple cooking techniques, you can enjoy delicious meals while nourishing your body. Start with these recipes and tips, and make small changes that lead to lasting benefits. Here’s to a healthier, happier you!</p>',
                'image'         => 'backend/images/Image (2).png',
                'status'        => 'active',
                'created_at'    => now(),
            ],
            [
                'category_id'   => 4,
                'author_name'   => 'Olivia Rhye',
                'author_image'  => 'backend/images/Avatar.png',
                'title'         => 'Delicious Recipes & Tips for a Healthier You',
                'slug'          => 'delicious-recipes-tips-for-a-healthier-you',
                'description'   => '<p>Eating healthy doesn’t have to be boring or restrictive! A well-balanced diet filled with nutritious, delicious meals can help you feel your best. Whether you’re looking to lose weight, boost energy, or simply improve your overall well-being, incorporating wholesome recipes and smart eating habits can make a big difference. In this blog, we’ll explore some tasty, nutritious recipes and essential tips to guide you on your journey to a healthier you.</p><p><strong>Healthy Eating Tips</strong></p><p><strong>1. Focus on Whole Foods</strong></p><p>Prioritize fresh fruits, vegetables, whole grains, lean proteins, and healthy fats over processed and refined foods. Whole foods provide essential nutrients that keep your body functioning optimally.</p><p><strong>2. Stay Hydrated</strong></p><p>Drinking enough water is crucial for digestion, metabolism, and overall health. Aim for at least 8 glasses per day, and include herbal teas or infused water for variety.</p><p><strong>3. Practice Portion Control</strong></p><p>Even healthy foods can lead to weight gain if consumed in excess. Use smaller plates, measure portions, and eat mindfully to avoid overeating.</p><p><strong>Delicious &amp; Nutritious Foods</strong></p><p>1. Avocado Toast with Poached Egg</p><p>2. Quinoa &amp; Chickpea Salad</p><p>3. Berry Yogurt Smoothie</p><p>Eating healthier doesn’t mean sacrificing flavor or satisfaction. By incorporating wholesome ingredients and simple cooking techniques, you can enjoy delicious meals while nourishing your body. Start with these recipes and tips, and make small changes that lead to lasting benefits. Here’s to a healthier, happier you!</p>',
                'image'         => 'backend/images/Image (3).png',
                'status'        => 'active',
                'created_at'    => now(),
            ]
        ]);
    }
}

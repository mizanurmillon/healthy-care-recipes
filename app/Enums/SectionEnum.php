<?php

namespace App\Enums;

enum SectionEnum: string
{
    case HOME_BANNER = 'home_banner';
    case WHY_CHOOSE_US = 'why_choose_us';
    case OUR_MEAL_PLANNER = 'our_meal_planner';
    case TESTIMONIALS = 'testimonials';
    case SHARE_YOUR_RECIPE = 'share_your_recipe';
    case MEAL_PLANNING_BY_AGE_GROUP = 'meal_planning_by_age_group';
    case MEAL_PLANNER_CARD = 'meal_planner_card';

    public static function HomePage()
    {
        return [
            self::HOME_BANNER->value => ['item' => 1, 'type' => 'first'],
            self::WHY_CHOOSE_US->value => ['item' => 3, 'type' => 'get'],
            self::OUR_MEAL_PLANNER->value => ['item' => 1, 'type' => 'first'],
            self::SHARE_YOUR_RECIPE->value => ['item' => 1, 'type' => 'first'],
            self::MEAL_PLANNING_BY_AGE_GROUP->value => ['item' => 1, 'type' => 'first'],
            self::TESTIMONIALS->value => ['item' => 3, 'type' => 'get'],
            self::MEAL_PLANNER_CARD->value => ['item' => 3, 'type' => 'get'],
        ];
    }
}

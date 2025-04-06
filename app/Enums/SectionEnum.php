<?php

namespace App\Enums;

enum SectionEnum: string
{
    case HOME_BANNER = 'home_banner';
    case WHY_CHOOSE_US = 'why_choose_us';
    case OUR_MEAL_PLANNER = 'our_meal_planner';
    case TESTIMONIALS = 'testimonials';

    public static function HomePage()
    {
        return [
            self::HOME_BANNER->value => ['item' => 1, 'type' => 'first'],
            self::WHY_CHOOSE_US->value => ['item' => 3, 'type' => 'get'],
            self::OUR_MEAL_PLANNER->value => ['item' => 1, 'type' => 'first'],
            self::TESTIMONIALS->value => ['item' => 3, 'type' => 'get'],
        ];
    }
}

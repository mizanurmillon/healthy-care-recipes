<?php

namespace App\Http\Controllers\Api\Web\CMS;

use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use Exception;

class HomeController extends Controller
{
    use ApiResponse;

    public function getHomeBanner()
    {
        try {
            $data = CMS::where('page', PageEnum::HOME->value)
                        ->where('section', SectionEnum::HOME_BANNER->value)
                        ->get(['title', 'description', 'btn_text', 'image']);

            if (!$data) {
                return $this->error([], 'Home Banner not found', 404);
            }

            return $this->success($data, 'Home Banner fetched successfully', 200);

        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    public function getMealPlanner()
    {
        try {
            $data = CMS::where('page', PageEnum::HOME->value)
                              ->where('section', SectionEnum::OUR_MEAL_PLANNER->value)
                              ->get(['title', 'description', 'btn_text', 'image']);

            if (!$data) {
                return $this->error([], 'Meal Planner not found', 404);
            }

            return $this->success($data, 'Meal Planner fetched successfully', 200);

        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}

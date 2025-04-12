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
                        ->get(['title', 'description', 'btn_text', 'image', 'image_one', 'image_two', 'image_three']);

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

    public function getShareYourRecipe()
    {
        try {
            $data = CMS::where('page', PageEnum::HOME->value)
                              ->where('section', SectionEnum::SHARE_YOUR_RECIPE->value)
                              ->get(['description', 'btn_text', 'image']);

            if (!$data) {
                return $this->error([], 'Share Your Recipe not found', 404);
            }

            return $this->success($data, 'Share Your Recipe cms fetched successfully', 200);

        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
    public function getMealPlanningByAgeGroup()
    {
        try {
            $data = CMS::where('page', PageEnum::HOME->value)
                              ->where('section', SectionEnum::MEAL_PLANNING_BY_AGE_GROUP->value)
                              ->get(['title','description']);

            if (!$data) {
                return $this->error([], 'Meal Planning By Age Group not found', 404);
            }

            return $this->success($data, 'Meal Planning By Age Group cms fetched successfully', 200);

        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}

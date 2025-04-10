<?php

namespace App\Http\Controllers\Api\Web\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Traits\ApiResponse;
use App\Models\CMS;
use Exception;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;

class MealPlanningCardController extends Controller
{
    use ApiResponse;

    public function getMealPlanningCard()
    {
        try {
            $data = CMS::where('page', PageEnum::HOME->value)
                ->where('section', SectionEnum::MEAL_PLANNER_CARD->value)
                ->where('status', 'active')
                ->latest()
                ->get(['title', 'image']);

            if (!$data) {
                return $this->error([], 'Data not found', 404);
            }

            return $this->success($data, 'Data fetched successfully', 200);

        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}

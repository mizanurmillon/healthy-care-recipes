<?php

namespace App\Http\Controllers\Api\Web\CMS;

use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use Illuminate\Http\Request;
use Exception;
use App\Traits\ApiResponse;

class WhyChooseUsController extends Controller
{
    use ApiResponse;

    public function getWhyChooseUs()
    {
        try {
            $data = CMS::where('page', PageEnum::HOME->value)
                ->where('section', SectionEnum::WHY_CHOOSE_US->value)
                ->where('status', 'active')
                ->latest()
                ->get(['title', 'description', 'image']);

            if (!$data) {
                return $this->error([], 'Data not found', 404);
            }

            return $this->success($data, 'Data fetched successfully', 200);

        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}

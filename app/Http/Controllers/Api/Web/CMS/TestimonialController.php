<?php

namespace App\Http\Controllers\Api\Web\CMS;

use App\Http\Controllers\Controller;
use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Traits\ApiResponse;
use Exception;

class TestimonialController extends Controller
{
    use ApiResponse;
    public function getTestimonials()
    {
        try {
            $data = CMS::where('page', PageEnum::HOME->value)
                ->where('section', SectionEnum::TESTIMONIALS->value)
                ->where('status', 'active')
                ->latest()
                ->get(['title','sub_title', 'description', 'image']);

            if ($data->isEmpty()) {
                return $this->error([], 'No testimonials found', 404);
            }

            return $this->success($data, 'Testimonials fetched successfully', 200);
        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}


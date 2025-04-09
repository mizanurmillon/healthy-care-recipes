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

    public function homeBanner(Request $request)
    {
        $validatedData = $request->validate([
            'title'         => 'nullable|string|max:255',
            'description'   => 'nullable',
            'btn_text'      => 'nullable|string|max:255',
            'image'         => 'image|mimes:jpeg,png,jpg|max:4096',
        ]);

        try {
            $validatedData['page'] = PageEnum::HOME->value;
            $validatedData['section'] = SectionEnum::HOME_BANNER->value;

            if ($request->hasFile('image')) {
                $banner = CMS::where('page', PageEnum::HOME->value)
                            ->where('section', SectionEnum::HOME_BANNER->value)
                            ->first();

                if (isset($banner->image)) {
                    deleteImage($banner->image);
                }

                $validatedData['image'] = uploadImage(
                    $request->file('image'),
                    'cms/home/banner',
                    time() . '_' . $request->file('image')->getClientOriginalName()
                );
            }

            $pageSection = CMS::where('page', $validatedData['page'])
                            ->where('section', $validatedData['section']);

            if ($pageSection->exists()) {
                $pageSection->update($validatedData);
            } else {
                CMS::create($validatedData);
            }

            return $this->success([], 'Banner updated successfully', 200);
        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }

    public function mealPlanner(Request $request)
    {
        $validatedData = $request->validate([
            'title'         => 'nullable|string|max:255',
            'description'   => 'nullable',
            'btn_text'      => 'nullable|string|max:255',
            'image'         => 'image|mimes:jpeg,png,jpg|max:4096',
        ]);

        try {
            $validatedData['page'] = PageEnum::HOME->value;
            $validatedData['section'] = SectionEnum::OUR_MEAL_PLANNER->value;

            // Handle file upload if image exists
            if ($request->hasFile('image')) {
                $mealPlanner = CMS::where('page', PageEnum::HOME->value)
                                  ->where('section', SectionEnum::OUR_MEAL_PLANNER->value)
                                  ->first();

                // Delete existing image if it exists
                if (isset($mealPlanner->image)) {
                    deleteImage($mealPlanner->image);
                }

                // Upload new image
                $validatedData['image'] = uploadImage(
                    $request->file('image'),
                    'cms/home/meal_planner',
                    time() . '_' . $request->file('image')->getClientOriginalName()
                );
            }

            // Check if the section already exists and update or create new
            $pageSection = CMS::where('page', $validatedData['page'])
                            ->where('section', $validatedData['section']);

            if ($pageSection->exists()) {
                $pageSection->update($validatedData);
            } else {
                CMS::create($validatedData);
            }

            return $this->success([], 'Meal planner section updated successfully', 200);
        } catch (Exception $e) {
            return $this->error([], $e->getMessage(), 500);
        }
    }
}


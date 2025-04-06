<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use Exception;


class HomeOurMealPlannerController extends Controller
{
    public function ourMealPlanner()
    {
        $planner = CMS::where('page', PageEnum::HOME->value)->where('section', SectionEnum::OUR_MEAL_PLANNER->value)->first();
        return view('backend.layouts.cms.ourMealPlanner',compact('planner'));
    }

    public function update(Request $request)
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
            if ($request->hasFile('image')) {
                $banner = CMS::where('page', PageEnum::HOME->value)->where('section', SectionEnum::OUR_MEAL_PLANNER->value)->first();
                if(isset($banner->image)){
                    deleteImage($banner->image);
                }

                $validatedData['image'] = uploadImage($request->file('image'), 'cms/home/meal_planner', time() . '_' . $request->file('image')->getClientOriginalName());
            }

            $pageSection = CMS::where('page', $validatedData['page'])->where('section', $validatedData['section']);

            if ($pageSection->exists()) {
                $pageSection->update($validatedData);
            } else {
                CMS::create($validatedData);
            }
            
            return redirect()->route('cms.ourMealPlanner')->with('t-success', 'Meal planner section updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }
}

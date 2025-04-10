<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use Exception;

class MealPlanningByAgeGroupController extends Controller
{
    public function mealPlanning()
    {
        $planner = CMS::where('page', PageEnum::HOME->value)->where('section', SectionEnum::MEAL_PLANNING_BY_AGE_GROUP->value)->first();
        return view('backend.layouts.cms.mealPlanning',compact('planner'));
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'title'         => 'nullable|string|max:255',
            'description'   => 'nullable',
        ]);
        try {
            $validatedData['page'] = PageEnum::HOME->value;
            $validatedData['section'] = SectionEnum::MEAL_PLANNING_BY_AGE_GROUP->value;

            $pageSection = CMS::where('page', $validatedData['page'])->where('section', $validatedData['section']);

            if ($pageSection->exists()) {
                $pageSection->update($validatedData);
            } else {
                CMS::create($validatedData);
            }
            
            return redirect()->route('cms.mealPlanning')->with('t-success', 'Meal planning by age group section updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }
}

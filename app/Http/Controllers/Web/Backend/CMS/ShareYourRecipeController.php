<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use App\Models\CMS;
use Exception;

class ShareYourRecipeController extends Controller
{
    public function shareYourRecipe()
    {
        $recipe = CMS::where('page', PageEnum::HOME->value)->where('section', SectionEnum::SHARE_YOUR_RECIPE->value)->first();
        return view('backend.layouts.cms.shareYourRecipe',compact('recipe'));
    }

    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'description'   => 'nullable',
            'btn_text'      => 'nullable|string|max:255',
            'image'         => 'image|mimes:jpeg,png,jpg|max:4096',
        ]);
        try {
            $validatedData['page'] = PageEnum::HOME->value;
            $validatedData['section'] = SectionEnum::SHARE_YOUR_RECIPE->value;
            if ($request->hasFile('image')) {
                $banner = CMS::where('page', PageEnum::HOME->value)->where('section', SectionEnum::SHARE_YOUR_RECIPE->value)->first();
                if(isset($banner->image)){
                    deleteImage($banner->image);
                }

                $validatedData['image'] = uploadImage($request->file('image'), 'cms/home/share_your_recipe', time() . '_' . $request->file('image')->getClientOriginalName());
            }

            $pageSection = CMS::where('page', $validatedData['page'])->where('section', $validatedData['section']);

            if ($pageSection->exists()) {
                $pageSection->update($validatedData);
            } else {
                CMS::create($validatedData);
            }
            
            return redirect()->route('cms.shareYourRecipe')->with('t-success', 'Share your recipe section updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }
}

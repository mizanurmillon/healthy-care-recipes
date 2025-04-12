<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use Exception;

class HomeBannerController extends Controller
{
    public function update(Request $request)
    {
        $validatedData = $request->validate([
            'title'       => 'nullable|string|max:255',
            'description' => 'nullable',
            'btn_text'    => 'nullable|string|max:255',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
            'image_one'   => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
            'image_two'   => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
            'image_three' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        try {
            $validatedData['page'] = PageEnum::HOME->value;
            $validatedData['section'] = SectionEnum::HOME_BANNER->value;

            $banner = CMS::where('page', $validatedData['page'])
                ->where('section', $validatedData['section'])
                ->first();

            if ($request->hasFile('image')) {
                if ($banner && $banner->image) {
                    deleteImage($banner->image);
                }
                $validatedData['image'] = uploadImage(
                    $request->file('image'),
                    'cms/home/banner',
                    time() . '_' . $request->file('image')->getClientOriginalName()
                );
            }

            if ($request->hasFile('image_one')) {
                if ($banner && $banner->image_one) {
                    deleteImage($banner->image_one);
                }
                $validatedData['image_one'] = uploadImage(
                    $request->file('image_one'),
                    'cms/home/banner',
                    time() . '_' . $request->file('image_one')->getClientOriginalName()
                );
            }

            if ($request->hasFile('image_two')) {
                if ($banner && $banner->image_two) {
                    deleteImage($banner->image_two);
                }
                $validatedData['image_two'] = uploadImage(
                    $request->file('image_two'),
                    'cms/home/banner',
                    time() . '_' . $request->file('image_two')->getClientOriginalName()
                );
            }

            if ($request->hasFile('image_three')) {
                if ($banner && $banner->image_three) {
                    deleteImage($banner->image_three);
                }
                $validatedData['image_three'] = uploadImage(
                    $request->file('image_three'),
                    'cms/home/banner',
                    time() . '_' . $request->file('image_three')->getClientOriginalName()
                );
            }

            if ($banner) {
                $banner->update($validatedData);
            } else {
                CMS::create($validatedData);
            }

            return redirect()->route('cms.home')->with('t-success', 'Banner updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }
}

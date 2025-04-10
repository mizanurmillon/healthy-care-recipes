<?php

namespace App\Http\Controllers\Web\Backend\CMS;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CMS;
use App\Enums\PageEnum;
use App\Enums\SectionEnum;
use Yajra\DataTables\Facades\DataTables;
use Exception;
use Symfony\Component\HttpFoundation\JsonResponse;

class HomeTestimonialController extends Controller
{
    public function testimonial(Request $request)
    {
        try {
            if ($request->ajax()) {
            $data = CMS::where('page', PageEnum::HOME)->where('section', SectionEnum::TESTIMONIALS)->latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('title', function ($data) {
                    return $data->title;
                })
                ->addColumn('image', function ($data) {
                    if ($data->image) {
                        $imageUrl = url($data->image);
                        return '<img src="' . $imageUrl . '" width="50px" height="50px">';
                    }
                    return '<span class="text-muted">No Image</span>';
                })
                ->addColumn('description', function ($data) {
                    return $data->description;
                })
                ->addColumn('status', function ($data) {
                    $backgroundColor = $data->status === "active" ? '#F08630' : '#ccc';
                    $sliderTranslateX = $data->status === "active" ? '26px' : '2px';
                    $sliderStyles = "position: absolute; top: 2px; left: 2px; width: 20px; height: 20px; background-color: white; border-radius: 50%; transition: transform 0.3s ease; transform: translateX($sliderTranslateX);";
                    $status = '<div class="form-check form-switch" style="margin-left:40px; position: relative; width: 50px; height: 24px; background-color: ' . $backgroundColor . '; border-radius: 12px; transition: background-color 0.3s ease; cursor: pointer;">';
                    $status .= '<input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" data-area-id="' . $data->id . '" name="status" style="position: absolute; width: 100%; height: 100%; opacity: 0; z-index: 2; cursor: pointer;">';
                    $status .= '<span style="' . $sliderStyles . '"></span>';
                    $status .= '<label for="customSwitch' . $data->id . '" class="form-check-label" style="margin-left: 10px;"></label>';
                    $status .= '</div>';
                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                        <a href="' . route('cms.home.testimonial.edit', $data->id) . '" class="text-white btn btn-primary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" class="text-white btn btn-danger" title="Delete">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>';
                })                
                ->rawColumns(['title', 'image', 'description', 'status', 'action'])
                ->make(true);
        }
    
            return view('backend.layouts.cms.testimonials.index');
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
        return view('backend.layouts.cms.testimonials.index');
    }

    public function create()
    {
        return view("backend.layouts.cms.testimonials.create");
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:50',
            'sub_title' => 'required|string|max:50',
            'description' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            $validatedData['page'] = PageEnum::HOME->value;
            $validatedData['section'] = SectionEnum::TESTIMONIALS->value;

            $counting = CMS::where('page', $validatedData['page'])->where('section', $validatedData['section'])->count();
            if ($counting >= 3) {
                return redirect()->back()->with('t-error', 'Maximum 3 Item You Can Add');
            }

            if ($request->hasFile('image')) {
                $banner = CMS::where('page', PageEnum::HOME->value)->where('section', SectionEnum::TESTIMONIALS->value)->first();
                if(isset($banner->image)){
                    deleteImage($banner->image);
                }

                $validatedData['image'] = uploadImage($request->file('image'), 'cms/home/testimonials', time() . '_' . $request->file('image')->getClientOriginalName());
            }

            CMS::create($validatedData);
            return redirect()->route('cms.testimonial')->with('t-success', 'Created successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }


    public function show(string $id)
    {
        $testimonial = CMS::findOrFail($id);
        return view("backend.layouts.cms.testimonials.update", compact("testimonial"));
    }

    public function edit(string $id)
    {
        $testimonial = CMS::findOrFail($id);
        return view("backend.layouts.cms.testimonials.update", compact("testimonial"));
    }

    public function update(Request $request, $id)
    {

        $validatedData = $request->validate([
            'title' => 'nullable|string|max:50',
            'sub_title' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            $icon = CMS::findOrFail($id);

            $validatedData['page'] = PageEnum::HOME->value;
            $validatedData['section'] = SectionEnum::TESTIMONIALS->value;

            if ($request->hasFile('image')) {
                if (isset($icon->image)) {
                    deleteImage($icon->image);
                }

                $validatedData['image'] = uploadImage($request->file('image'), 'cms/home/testimonials', time() . '_' . $request->file('image')->getClientOriginalName());
            }

            $icon->update($validatedData);
            return redirect()->route('cms.testimonial')->with('t-success', 'Updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }


    public function destroy(string $id)
    {
        try {
            $data = CMS::findOrFail($id);

            if ($data->image && file_exists(public_path($data->image))) {
                deleteImage(public_path($data->image));
            }

            $data->delete();

            return response()->json([
                't-success' => true,
                'message' => 'Deleted successfully.',
            ]);
        } catch (Exception $e) {
            return response()->json([
                't-success' => false,
                'message' => 'Failed to delete.',
            ]);
        }
    }

    public function status(int $id): JsonResponse
    {
        $data = CMS::findOrFail($id);
        if (!$data) {
            return response()->json([
                "success" => false,
                "message" => "Item not found.",
                "data" => $data,
            ]);
        }
        $data->status = $data->status === 'active' ? 'inactive' : 'active';
        $data->save();
        return response()->json([
            't-success' => true,
            'message' => 'Item status changed successfully.',
            'data'    => $data,
        ]);
    }
}

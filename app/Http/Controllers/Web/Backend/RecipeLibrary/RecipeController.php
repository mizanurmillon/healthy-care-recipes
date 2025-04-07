<?php

namespace App\Http\Controllers\Web\Backend\RecipeLibrary;

use App\Http\Controllers\Controller;
use App\Models\Recipe;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class RecipeController extends Controller
{
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
            $data = Recipe::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('recipe_image', function ($row) {
                    $imagePath = $row->recipe_image;
                    $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset('backend/images/placeholder/image_placeholder.png');
                    return '<img src="' . $imageUrl . '" height="40" width="40" class="rounded" />';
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
                        <a href="' . route('recipe.edit', $data->id) . '" class="text-white btn btn-primary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" class="text-white btn btn-danger" title="Delete">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>';
                })                
                ->rawColumns(['recipe_name','recipe_image','status', 'action'])
                ->make(true);
        }
    
            return view('backend.layouts.recipe.recipes.index');
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
        return view('backend.layouts.index');
    }

    public function create()
    {
        return view("backend.layouts.recipe.recipes.create");
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'user_id'           => 'required|exists:users,id',
            'recipe_library_id' => 'required|exists:recipe_libraries,id',
            'recipe_name'       => 'required|string|max:100',
            'recipe_image'      => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'recipe_video'      => 'nullable|video',
            'serving_number'    => 'nullable|integer',   
            'preparation_time'  => 'nullable|integer',
            'cooking_time'      => 'nullable|integer',     
            'age_group'         => 'nullable',
            'views'             => 'nullable'
        ]);

        try {
            if ($request->hasFile('recipe_image')) {
                $recipe = Recipe::where('status', 'active')->first();
                if(isset($recipe->recipe_image)){
                    deleteImage($recipe->recipe_image);
                }

                $validatedData['recipe_image'] = uploadImage($request->file('recipe_image'), 'recipe/recipes', time() . '_' . $request->file('recipe_image')->getClientOriginalName());
            }

            Recipe::create($validatedData);
            return redirect()->route('recipe.index')->with('t-success', 'Created successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }


    public function show(string $id)
    {
        $recipe = Recipe::findOrFail($id);
        return view("backend.layouts.recipe.recipes.update", compact("recipe"));
    }

    public function edit(string $id)
    {
        $recipe = Recipe::findOrFail($id);
        return view("backend.layouts.recipe.recipes.update", compact("recipe"));
    }

    public function update(Request $request, $id)
    {

        $validatedData = $request->validate([
            'recipe_name' => 'nullable|string|max:50',
            'recipe_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            $recipe = Recipe::findOrFail($id);

            if ($request->hasFile('recipe_image')) {
                if (isset($recipe->recipe_image)) {
                    deleteImage($recipe->recipe_image);
                }

                $validatedData['recipe_image'] = uploadImage($request->file('recipe_image'), 'recipe/recipes', time() . '_' . $request->file('recipe_image')->getClientOriginalName());
            }

            $recipe->update($validatedData);
            return redirect()->route('recipe.index')->with('t-success', 'Updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }


    public function destroy(string $id)
    {
        try {
            $data = Recipe::findOrFail($id);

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
        $data = Recipe::findOrFail($id);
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

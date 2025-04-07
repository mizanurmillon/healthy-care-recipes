<?php

namespace App\Http\Controllers\Web\Backend\RecipeLibrary;

use App\Http\Controllers\Controller;
use App\Models\RecipeLibrary;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class RecipeLibraryController extends Controller
{
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
            $data = RecipeLibrary::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('image', function ($row) {
                    $imagePath = $row->image;
                    $imageUrl = file_exists(public_path($imagePath)) ? asset($imagePath) : asset('backend/images/placeholder/image_placeholder.png');
                    return '<img src="' . $imageUrl . '" height="40" width="40" class="rounded" />';
                })
                ->addColumn('status', function ($data) {
                    $backgroundColor = $data->status === "active" ? '#4CAF50' : '#ccc';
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
                        <a href="' . route('recipe.library.edit', $data->id) . '" class="text-white btn btn-primary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" class="text-white btn btn-danger" title="Delete">
                            <i class="fa fa-times"></i>
                        </a>
                    </div>';
                })                
                ->rawColumns(['diet_name','image','status', 'action'])
                ->make(true);
        }
    
            return view('backend.layouts.recipe.library.index');
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
        return view('backend.layouts.recipe.library.index');
    }

    public function create()
    {
        return view("backend.layouts.recipe.library.create");
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'diet_name' => 'required|string|max:100',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            if ($request->hasFile('image')) {
                $library = RecipeLibrary::where('status', 'active')->first();
                if(isset($library->image)){
                    deleteImage($library->image);
                }

                $validatedData['image'] = uploadImage($request->file('image'), 'recipe/library', time() . '_' . $request->file('image')->getClientOriginalName());
            }

            RecipeLibrary::create($validatedData);
            return redirect()->route('recipe.library.index')->with('t-success', 'Created successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }


    public function show(string $id)
    {
        $library = RecipeLibrary::findOrFail($id);
        return view("backend.layouts.recipe.library.update", compact("library"));
    }

    public function edit(string $id)
    {
        $library = RecipeLibrary::findOrFail($id);
        return view("backend.layouts.recipe.library.update", compact("library"));
    }

    public function update(Request $request, $id)
    {

        $validatedData = $request->validate([
            'diet_name' => 'nullable|string|max:50',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            $library = RecipeLibrary::findOrFail($id);

            if ($request->hasFile('image')) {
                if (isset($library->image)) {
                    deleteImage($library->image);
                }

                $validatedData['image'] = uploadImage($request->file('image'), 'recipe/library', time() . '_' . $request->file('image')->getClientOriginalName());
            }

            $library->update($validatedData);
            return redirect()->route('recipe.library.index')->with('t-success', 'Updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }


    public function destroy(string $id)
    {
        try {
            $data = RecipeLibrary::findOrFail($id);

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
        $data = RecipeLibrary::findOrFail($id);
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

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
                    $status = ' <div class="form-check form-switch">';
                    $status .= ' <input onclick="showStatusChangeAlert(' . $data->id . ')" type="checkbox" class="form-check-input" id="customSwitch' . $data->id . '" getAreaid="' . $data->id . '" name="status"';
                    if ($data->status == "active") {
                        $status .= "checked";
                    }
                    $status .= '><label for="customSwitch' . $data->id . '" class="form-check-label" for="customSwitch"></label></div>';

                    return $status;
                })
                ->addColumn('action', function ($data) {
                    return '<div class="btn-group btn-group-sm" role="group" aria-label="Basic example">
                        <a href="' . route('recipe.library.edit', $data->id) . '" class="text-white btn btn-primary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" class="text-white btn btn-danger" title="Delete">
                            <i class="bi bi-trash"></i>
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
        if ($data->status == 'active') {
            $data->status = 'inactive';
            $data->save();

            return response()->json([
                'success' => false,
                'message' => 'Unpublished Successfully.',
                'data'    => $data,
            ]);
        } else {
            $data->status = 'active';
            $data->save();

            return response()->json([
                'success' => true,
                'message' => 'Published Successfully.',
                'data'    => $data,
            ]);
        }
    }
}

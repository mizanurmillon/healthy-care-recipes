<?php

namespace App\Http\Controllers\Web\Backend\RecipeLibrary;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;
use Exception;
use Illuminate\Http\JsonResponse;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        try {
            if ($request->ajax()) {
            $data = Category::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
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
                        <a href="' . route('recipe.library.category.edit', $data->id) . '" class="text-white btn btn-primary" title="Edit">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" class="text-white btn btn-danger" title="Delete">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>';
                })                
                ->rawColumns(['category_name', 'status', 'action'])
                ->make(true);
        }
    
            return view('backend.layouts.recipe.category.index');
        } catch (\Throwable $th) {
            return response()->json(['error' => $th->getMessage()], 500);
        }
        return view('backend.layouts.recipe.category.index');
    }

    public function create()
    {
        return view("backend.layouts.recipe.category.create");
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'category_name' => 'required|string|max:100',
        ]);

        try {
            $counting = Category::all()->count();
            if ($counting >= 7) {
                return redirect()->back()->with('t-error', 'Maximum 7 Item You Can Add');
            }

            Category::create($validatedData);
            return redirect()->route('recipe.library.category.index')->with('t-success', 'Created successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }


    public function show(string $id)
    {
        $category = Category::findOrFail($id);
        return view("backend.layouts.recipe.category.index", compact("category"));
    }

    public function edit(string $id)
    {
        $category = Category::findOrFail($id);
        return view("backend.layouts.recipe.category.update", compact("category"));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'category_name' => 'nullable|string|max:100',
        ]);

        try {
            $category = Category::findOrFail($id);
            $category->update($validatedData);
            return redirect()->route('recipe.library.category.index')->with('t-success', 'Updated successfully');
        } catch (Exception $e) {
            return redirect()->back()->with('t-error', $e->getMessage());
        }
    }


    public function destroy(string $id)
    {
        try {
            $data = Category::findOrFail($id);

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
        $data = Category::findOrFail($id);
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

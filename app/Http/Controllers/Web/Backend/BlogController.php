<?php

namespace App\Http\Controllers\Web\Backend;

use App\Models\Blog;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Blog::latest()->get();
        
            // Apply the search filter if there's a search term
            if (!empty($request->input('search.value'))) {
                $searchTerm = $request->input('search.value');
                $data->where('title', 'LIKE', "%$searchTerm%");
            }
        
            // Get the data and return it to DataTables
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('author_image', function ($data) {
                    $author_image = $data->author_image;
                    if ($author_image) {
                        $author_image = url($author_image);
                    }
                    return '<img src="' . $author_image . '" width="50px" height="50px">';
                })
                ->addColumn('image', function ($data) {
                    $image = $data->image;
                    if ($image) {
                        $image = url($image);
                    }
                    return '<img src="' . $image . '" width="50px" height="50px">'; 
                })
                ->addColumn('category_name', function ($data) {
                    return $data->category->name;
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
                                <a href="' . route('dynamic_page.edit', ['id' => $data->id]) . '" type="button" class="btn text-white btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['author_image', 'image', 'status', 'action','category_name'])
                ->make();
        }
        

        return view('backend.layouts.blog.index');
    }
}

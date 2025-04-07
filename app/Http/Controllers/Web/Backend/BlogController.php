<?php
namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = Blog::latest()->get();

            // Apply the search filter if there's a search term
            if (! empty($request->input('search.value'))) {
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
                    return $data->category->category_name;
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
                                <a href="' . route('admin.blogs.edit', ['id' => $data->id]) . '" type="button" class="btn text-white btn-primary" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <a href="#" onclick="showDeleteConfirm(' . $data->id . ')" type="button" class="text-white btn btn-danger" title="Delete">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </div>';
                })
                ->rawColumns(['author_image', 'image', 'status', 'action', 'category_name'])
                ->make();
        }

        return view('backend.layouts.blog.index');
    }

    public function create()
    {
        $categories = Category::all();

        return view('backend.layouts.blog.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'author_name'  => 'required|string|max:255',
            'author_image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'title'        => 'required|string|max:255',
            'image'        => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'category_id'  => 'required',
            'description'  => 'required|string',
        ]);

        if ($request->hasFile('author_image')) {
            $authorImage     = $request->file('author_image');
            $authorImageName = uploadImage($authorImage, 'blog');
        }

        if ($request->hasFile('image')) {
            $image     = $request->file('image');
            $imageName = uploadImage($image, 'blog');
        }
        $blog               = new Blog;
        $blog->author_name  = $request->author_name;
        $blog->author_image = $authorImageName;
        $blog->title        = $request->title;
        $blog->slug         = str_replace(' ', '-', strtolower($request->title));
        $blog->image        = $imageName;
        $blog->category_id  = $request->category_id;
        $blog->description  = $request->description;
        $blog->save();

        return redirect()->route('admin.blogs.index')->with('t-success', 'Blog created successfully');
    }

    public function edit($id)
    {
        $blog       = Blog::find($id);
        $categories = Category::all();

        return view('backend.layouts.blog.edit', compact('blog', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'author_name'  => 'required|string|max:255',
            'author_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
            'title'        => 'required|string|max:255',
            'category_id'  => 'required',
            'description'  => 'required|string',
            'image'        => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:20480',
        ]);

        $data = Blog::find($id);

        if ($request->hasFile('author_image')) {

            if (isset($data->author_image)) {
                $previousImagePath = public_path($data->author_image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $authorImage     = $request->file('author_image');
            $authorImageName = uploadImage($authorImage, 'blog');
        } else {
            $authorImageName = $data->author_image;
        }

        if ($request->hasFile('image')) {
            if (isset($data->image)) {
                $previousImagePath = public_path($data->image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $image     = $request->file('image');
            $imageName = uploadImage($image, 'blog');
        } else {
            $imageName = $data->image;
        }

        $blog               = Blog::find($id);
        $blog->author_name  = $request->author_name;
        $blog->author_image = $authorImageName;
        $blog->title        = $request->title;
        $blog->slug         = str_replace(' ', '-', strtolower($request->title));
        $blog->category_id  = $request->category_id;
        $blog->description  = $request->description;
        $blog->image        = $imageName;

        $blog->save();

        return redirect()->route('admin.blogs.index')->with('t-success', 'Blog updated successfully');
    }

    /**
     * Change the status of the specified dynamic page.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function status(int $id): JsonResponse
    {
        $data = Blog::findOrFail($id);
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

    /**
     * Remove the specified dynamic page from the database.
     *
     * @param int $id
     * @return JsonResponse
     */
    public function destroy(int $id): JsonResponse
    {
        $data = Blog::findOrFail($id);

        if (isset($data->image)) {
            $previousImagePath = public_path($data->image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }

        if (isset($data->author_image)) {
            $previousImagePath = public_path($data->author_image);
            if (file_exists($previousImagePath)) {
                unlink($previousImagePath);
            }
        }

        $data->delete();
        return response()->json([
            't-success' => true,
            'message'   => 'Deleted successfully.',
        ]);
    }
}

<?php
namespace App\Http\Controllers\Api\Web;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Traits\ApiResponse;
use Carbon\Carbon;

class BlogController extends Controller
{

    use ApiResponse;

    public function getAllBlogs()
    {
        $data = Blog::with('category')->where('status', 'active')->get();

        if ($data->isEmpty()) {
            return $this->error([], 'Blog not found', 200);
        }

        // Format created_date and time_ago for each blog
        $data->each(function ($blog) {
            $blog->created_date = $blog->created_at->format('F d Y');
            $blog->time_ago     = Carbon::parse($blog->created_at)->diffForHumans();
        });

        return $this->success($data, 'Blog fetch Successful!', 200);
    }

    public function getBlogById($slug)
    {
        $data = Blog::with('category')->where('slug', $slug)->first();

        if (!$data) {
            return $this->error([], 'Blog not found', 200);
        }

        return $this->success($data, 'Blog fetch Successful!', 200);
    }

}

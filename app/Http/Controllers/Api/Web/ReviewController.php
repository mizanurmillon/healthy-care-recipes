<?php

namespace App\Http\Controllers\Api\Web;

use App\Models\Review;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class ReviewController extends Controller
{
    use ApiResponse;
    
    public function store(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'comment' => 'required|string|max:3000',
            'rating'  => 'required|integer',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 422);
        }

        $user = auth()->user();

        if (!$user) {
            return $this->error([], "User Not Found", 404);
        }

        $review = Review::create([
            'user_id' => $user->id,
            'comment' => $request->comment,
            'rating'  => $request->rating,
            'recipe_id' => $id,
        ]);

        if (!$review) {
            return $this->error([], "Review Not Created", 500);
        }

        return $this->success($review, "Review Created Successfully", 200);

    }

    public function getReviewsByPagination($id)
    {
        $data = Review::with('user:id,name,avatar')->where('recipe_id', $id)->paginate(5);

        if (!$data) {
            return $this->error([], "Review Not Found", 404);
        }

        $data->each(function ($blog) {
            $blog->created_date = $blog->created_at->format('F d Y');
        });

        return $this->success($data, "Review Found Successfully", 200);
    }
    public function getReviews($id)
    {
        $data = Review::with('user:id,name,avatar')->where('recipe_id', $id)->get();

        if (!$data) {
            return $this->error([], "Review Not Found", 404);
        }

        $data->each(function ($blog) {
            $blog->created_date = $blog->created_at->format('F d Y');
        });

        return $this->success($data, "Review Found Successfully", 200);
    }
}

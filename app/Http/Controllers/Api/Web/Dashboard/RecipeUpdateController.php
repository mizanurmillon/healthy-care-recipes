<?php

namespace App\Http\Controllers\Api\Web\Dashboard;

use App\Models\Recipe;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class RecipeUpdateController extends Controller
{
    use ApiResponse;

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'recipe_name'       => 'required|string|max:100',
            'recipe_image'      => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'recipe_video'      => 'nullable|mimes:mp4,mov,avi,wmv|max:20480',
            'category_id'       => 'required|exists:categories,id',
            'recipe_library_id' => 'required|exists:recipe_libraries,id',
            'tags'              => 'nullable|array',
            'tags.*'            => 'nullable|string|max:50',
            'age_group'         => 'required',
            'serving_number'    => 'nullable|integer',
            'preparation_time'  => 'nullable|integer',
            'cooking_time'      => 'nullable|integer',
            'ingredients'       => 'nullable|array',
            'ingredients.*'     => 'nullable|string|max:255',
            'instructions'      => 'nullable|array',
            'instructions.*'    => 'nullable|string|max:500',
            'nutrition_info'    => 'nullable|string',
            'resource_link'     => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return $this->error($validator->errors(), $validator->errors()->first(), 404);
        }

        $user = auth()->user(); 

        if (! $user) {
            return $this->error(null, 'User not found', 404);
        }

        $recipe = Recipe::where('id', $id)->where('user_id', $user->id)->first();

        if (! $recipe) {
            return $this->error(null, 'Recipe not found', 404);
        }

        if($request->hasFile('recipe_image')) {
            if($recipe->recipe_image) {
                $previousImagePath = public_path($recipe->recipe_image);
                if (file_exists($previousImagePath)) {
                    unlink($previousImagePath);
                }
            }
            $image     = $request->file('recipe_image');
            $imageName = uploadImage($image, 'recipe');
        }else{
            $imageName = $recipe->recipe_image;
        }

        if($request->hasFile('recipe_video')) {
            if($recipe->recipe_video) {
                $previousVideoPath = public_path($recipe->recipe_video);
                if (file_exists($previousVideoPath)) {
                    unlink($previousVideoPath);
                }
            }
            $video     = $request->file('recipe_video');
            $videoName = uploadImage($video, 'recipe');
        }else{
            $videoName = $recipe->recipe_video;
        }

        $recipe->update([
            'recipe_name'       => $request->recipe_name,
            'recipe_image'      => $imageName,
            'recipe_video'      => $videoName,
            'category_id'       => $request->category_id,
            'recipe_library_id' => $request->recipe_library_id,
            'age_group'         => $request->age_group,
            'serving_number'    => $request->serving_number,
            'preparation_time'  => $request->preparation_time,
            'cooking_time'      => $request->cooking_time,
            'nutrition_info'    => $request->nutrition_info,
            'resource_link'     => $request->resource_link,
        ]);

        if($request->has('tags')) {
            $recipe->tags()->delete();
            foreach ($request->tags as $tag) {
                $recipe->tags()->create(['tag_name' => $tag]);
            }
        }

        if($request->has('ingredients')) {
            foreach ($request->ingredients as $ingredient) {
                $recipe->ingredients()->create(['ingredient_name' => $ingredient]);
            }
        }

        if($request->has('instructions')) {
            foreach ($request->instructions as $instruction) {
                $recipe->instructions()->create(['step' => $instruction]);
            }
        }
        $recipe->load('tags', 'ingredients', 'instructions');
        return $this->success($recipe, 'Recipe updated successfully', 200);
    }

    
}

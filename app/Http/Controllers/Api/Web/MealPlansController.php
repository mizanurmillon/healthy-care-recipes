<?php
namespace App\Http\Controllers\Api\Web;

use App\Http\Controllers\Controller;
use App\Models\Meal;
use App\Models\MealPlan;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MealPlansController extends Controller
{
    use ApiResponse;

    public function store(Request $request, $id)
    {
        $validated = Validator::make($request->all(), [
            'day'         => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($validated->fails()) {
            return $this->error($validated->errors(), 'Validation Failed', 200);
        }

        $user = auth()->user();

        if (! $user) {
            return $this->error([], "User Not Found", 404);
        }

        $existingPlans = MealPlan::where('user_id', $user->id)
            ->where('category_id', $request->category_id)
            ->where('day', $request->day)
            ->get();

        foreach ($existingPlans as $plan) {
            if ($plan->meals()->where('recipe_id', $id)->exists()) {
                return $this->error([], 'Meal plan already exists for this recipe on selected date(s)', 200);
            }
        }

        $mealPlan = MealPlan::create([
            'user_id'     => $user->id,
            'category_id' => $request->category_id,
            'day'         => $request->day,
        ]);

        $meal = $mealPlan->meals()->create([
            'recipe_id' => $id,
        ]);

        $mealPlan->load('meals');

        return $this->success($mealPlan, 'Meal plan created successfully', 200);
    }

    public function getPlans(Request $request)
    {
        $user = auth()->user();

        if (! $user) {
            return $this->error([], "User Not Found", 404);
        }

        $mealPlans = MealPlan::with('meals:id,meal_plan_id,recipe_id,name', 'meals.recipe:id,recipe_name', 'category:id,category_name')
            ->where('user_id', $user->id)
            ->get();

        $groupedPlans = $mealPlans->groupBy('day');

       

        return $this->success($groupedPlans, 'Grouped meal plan by day and category', 200);
    }

    public function destroy($id)
    {
        $user = auth()->user();

        if (! $user) {
            return $this->error([], "User Not Found", 404);
        }
        $data = MealPlan::where('id', $id)->first();

        if (! $data) {
            return $this->error([], "Meal Plan Not Found", 404);
        }
        $data->delete();
        return $this->success([], 'Meal plan deleted successfully', 200);
    }

    public function update(Request $request, $id)
    {
        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
        ]);

        if ($validated->fails()) {
            return $this->error($validated->errors(), $validated->errors()->first(), 422);
        }

        $user = auth()->user();

        if (! $user) {
            return $this->error([], "User Not Found", 404);
        }
        $data = Meal::where('id', $id)->first();

        if (! $data) {
            return $this->error([], "Meal Not Found", 404);
        }

        $data->name = $request->name;
        $data->save();

        return $this->success($data, 'Meal updated successfully', 200);
    }

}

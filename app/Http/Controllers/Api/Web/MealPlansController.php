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
            'date'        => 'required|array',
            'date.*'      => 'required|date',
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
            ->whereIn('date', $request->date)
            ->get();

        foreach ($existingPlans as $plan) {
            if ($plan->meals()->where('recipe_id', $id)->exists()) {
                return $this->error([], 'Meal plan already exists for this recipe on selected date(s)', 200);
            }
        }
        $mealCount = MealPlan::where('user_id', $user->id)
            ->where('category_id', $request->category_id)
            ->withCount('meals')
            ->get()
            ->sum('meals_count');

        if ($mealCount + count($request->date) >= 7) {
            return $this->error([], 'You can add maximum 7 recipes under this category', 200);
        }
        $createdMeals = [];

        foreach ($request->date as $date) {
            $mealPlan = MealPlan::create([
                'user_id'     => $user->id,
                'category_id' => $request->category_id,
                'date'        => $date,
            ]);

            $meal = $mealPlan->meals()->create([
                'recipe_id' => $id,
            ]);

            $mealPlan->load('meals');

            $createdMeals[] = $mealPlan;

        }

        return $this->success($createdMeals, 'Meal plan created successfully', 200);
    }

    public function getPlans(Request $request)
    {
        $user = auth()->user();

        if (! $user) {
            return $this->error([], "User Not Found", 404);
        }

        $mealPlans = MealPlan::with('meals:id,meal_plan_id,recipe_id,name', 'meals.recipe:id,recipe_name', 'category:id,category_name')
            ->where('user_id', $user->id);

        if ($request->category_id) {
            $mealPlans = $mealPlans->where('category_id', $request->category_id);
        }

        if ($request->filled('month')) {
            $mealPlans = $mealPlans->whereMonth('date', intval($request->month));
        }

        $mealPlans = $mealPlans->get();

        // Group by date
        $groupedByDate = $mealPlans->groupBy('date');

        // Format for tableData style
        $formatted = [];
        $idCounter = 1;

        foreach ($groupedByDate as $date => $plans) {
            $items = collect();

            foreach ($plans as $plan) {
                foreach ($plan->meals as $meal) {
                    if ($meal->recipe) {
                        $items->push([
                            'id'           => $meal->id,
                            'meal_plan_id' => $meal->meal_plan_id,
                            'recipe_id'    => $meal->recipe_id,
                            'name'         => $meal->name,
                            'item'         => $meal->recipe->recipe_name,
                        ]);
                    }
                }
            }

            $formatted[] = [
                'id'    => $idCounter++,
                'date'  => \Carbon\Carbon::parse($date)->format('j/n/Y'), // like 4/5/2025
                'items' => $items,
            ];
        }

        return $this->success($formatted, 'Formatted meal plan for table view', 200);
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

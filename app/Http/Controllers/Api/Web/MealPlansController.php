<?php
namespace App\Http\Controllers\Api\Web;

use App\Http\Controllers\Controller;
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

        $totalPlansCount = MealPlan::where('user_id', $user->id)->count();

        if (($totalPlansCount + count($request->date)) > 7) {
            return $this->error([], 'You can add only 7 meals in total', 200);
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

        
        $mealPlans = MealPlan::with('meals.recipe:id,recipe_name')
            ->where('user_id', $user->id)
            ->get();

        
        $groupedByDate = $mealPlans->groupBy('date')->map(function ($plans, $date) {
            
            $allMeals = $plans->flatMap(function ($plan) {
                return $plan->meals;
            });

            
            $mealNames = collect($allMeals)->pluck('recipe.recipe_name')->filter()->values();

            
            $finalMeals = [];
            for ($i = 0; $i < 7; $i++) {
                $finalMeals[] = $mealNames[$i] ?? 'No meal';
            }

            return [
                'date'  => $date,
                'meals' => $finalMeals,
            ];
        })->values();

        return $this->success($groupedByDate, 'Formatted meal plan for table view', 200);
    }

}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Food;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class FoodController extends Controller
{
    public function index(Request $request)
    {
        $query = Food::available();

        if ($request->has('category')) {
            $query->byCategory($request->category);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $foods = $query->orderBy('category')->orderBy('name')->get();

        return response()->json([
            'foods' => $foods,
            'categories' => ['appetizers', 'main_course', 'desserts', 'beverages', 'salads']
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category' => 'required|in:appetizers,main_course,desserts,beverages,salads',
            'is_available' => 'boolean',
            'image_url' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $food = Food::create($request->all());

        return response()->json($food, 201);
    }

    public function show(Food $food)
    {
        return response()->json($food);
    }

    public function update(Request $request, Food $food)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'sometimes|required|numeric|min:0',
            'category' => 'sometimes|required|in:appetizers,main_course,desserts,beverages,salads',
            'is_available' => 'boolean',
            'image_url' => 'nullable|url',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $food->update($request->all());

        return response()->json($food);
    }

    public function destroy(Food $food)
    {
        $food->delete();

        return response()->json(['message' => 'Food item deleted successfully']);
    }
}

<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Categories;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;


class CategoriesController extends Controller
{
    public function index()
    {
        $category = Categories::all();

        if ($category->isEmpty()) {
            return response()->json(['message' => 'No Categories found'], 404);
        }

        return response()->json($category);
    }

    public function show($id)
    {
        $category = Categories::find($id);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        return response()->json($category);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validatedData = $validator->validated();
        $category = Categories::create($validatedData);
        return response(['message' => 'Category created successfully', 'data' => $category], 201);
    }

    public function update(Request $request, $id)
    {
        //retrive the Category
        $category = Categories::find($id);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

         // Update basic fields
         $fieldsToUpdate = [
            'name',
            'description',
        ];
        foreach ($fieldsToUpdate as $field) {
            if ($request->has($field)) {
                $category->$field = $request->$field;
            }
        }

        $category->save();

        return response(['message' => 'Category updated successfully', 'data' => $category->refresh()], 200);
    }

    public function destroy($id)
    {
        $category = Categories::find($id);

        if (!$category) {
            return response()->json(['message' => 'Category not found'], 404);
        }

        $category->delete();

        return response()->json(['message' => 'Category deleted successfully'], 200);
    }
}

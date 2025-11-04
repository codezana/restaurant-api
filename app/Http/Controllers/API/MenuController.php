<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\MenuItems;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class MenuController extends Controller
{
    public function index()
    {
        $menu_items = MenuItems::all();

        if ($menu_items->isEmpty()) {
            return response()->json(['message' => 'No menu items found'], 404);
        }

        return response()->json($menu_items);
    }

    public function show($id)
    {
        $menu_items = MenuItems::find($id);

        if (!$menu_items) {
            return response()->json(['message' => 'Menu item not found'], 404);
        }

        return response()->json($menu_items);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'is_available' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validatedData = $validator->validated();

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = str_replace(' ', '_', $image->getClientOriginalName());
            $path = 'menu';

            if (!file_exists(storage_path('app/public/' . $path))) {
                mkdir(storage_path('app/public/' . $path), 0777, true);
            }

            $validatedData['image'] = $image->storeAs('public/' . $path, $name);
        }

        $menu_items = MenuItems::create($validatedData);
        return response(['message' => 'Menu item created successfully', 'data' => $menu_items], 201);
    }

    // Menu Management
    public function update(Request $request, $id)
    {
        // Retrieve the menu item
        $menu_items = MenuItems::find($id);

        if (!$menu_items) {
            return response()->json(['message' => 'Menu item not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'is_available' => 'required|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validatedData = $validator->validated();

        if ($request->hasFile('image')) {
            $image = $request->file('image');

            $name = str_replace(' ', '_', $image->getClientOriginalName());
            $path = 'menu';

            if (!file_exists(storage_path('app/public/' . $path))) {
                mkdir(storage_path('app/public/' . $path), 0777, true);
            }

            // Remove old image
            if ($menu_items->image) {
                $old_image_path = storage_path('app/' . $menu_items->image);
                Log::info($old_image_path);
                if (file_exists($old_image_path)) {
                    unlink($old_image_path);
                }
            }

            $validatedData['image'] = $image->storeAs('public/' . $path, $name);
        }

        $menu_items->update($validatedData);

        return response(['message' => 'Menu item updated successfully', 'data' => $menu_items], 200);
    }

    public function destroy($id)
    {
        $menu_items = MenuItems::find($id);

        if (!$menu_items) {
            return response()->json(['message' => 'Menu item not found'], 404);
        }

        // Remove the image if it exists
        if ($menu_items->image) {
            $image_path = storage_path('app/' . $menu_items->image);
            Log::info($image_path);
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }

        $menu_items->delete();

        return response()->json(['message' => 'Menu item deleted successfully'], 200);
    }
}

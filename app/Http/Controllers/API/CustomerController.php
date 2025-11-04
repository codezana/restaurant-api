<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Customers;
use Illuminate\Support\Facades\Validator;

class CustomerController extends Controller
{
    public function index()
    {
        $customer = Customers::all();

        if ($customer->isEmpty()) {
            return response()->json(['message' => 'No Customers found'], 404);
        }

        return response()->json($customer);
    }

    public function show($id)
    {
        $customer = Customers::find($id);

        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        return response()->json($customer);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone'=>'nullable|string|max:255',
            'email'=>'nullable|string|max:255',
            'address'=>'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $validatedData = $validator->validated();
        $customer = Customers::create($validatedData);
        return response(['message' => 'Customer created successfully', 'data' => $customer], 201);
    }

    public function update(Request $request, $id)
    {
        //retrive the Customer
        $customer = Customers::find($id);

        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone'=>'nullable|string|max:255',
            'email'=>'nullable|string|max:255',
            'address'=>'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

         // Update basic fields
         $fieldsToUpdate = [
            'name',
            'phone',
            'email',
            'address',
        ];
        foreach ($fieldsToUpdate as $field) {
            if ($request->has($field)) {
                $customer->$field = $request->$field;
            }
        }

        $customer->save();

        return response(['message' => 'Customer updated successfully', 'data' => $customer->refresh()], 200);
    }

    public function destroy($id)
    {
        $customer = Customers::find($id);

        if (!$customer) {
            return response()->json(['message' => 'Customer not found'], 404);
        }

        $customer->delete();

        return response()->json(['message' => 'Customer deleted successfully'], 200);
    }
}

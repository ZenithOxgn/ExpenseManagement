<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException; // We'll use this for type hinting

class ExpenseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //// Retrieve all expenses, ordered by the date they were spent
        $expenses = Expense::orderBy('spent_on','desc')->get();
         // Return the list as a JSON array
        return response()->json($expenses);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validation: Ensures the data is safe and correctly formatted
        try {
            $validatedData =$request->validate([
                'description' => 'required|string|max:255',
                'amount' => 'required|numeric|min:0.01',
                'category' => 'nullable|string|max:100',
                'spent_on' => 'required|date',
            ]);
        } catch (ValidationException $e) {
            // If validation fails, Laravel automatically returns a 422 Unprocessable Entity response
            return response()->json(['error'=>$e->errors()],422);
        }
        // 2. Creation: Create the expense record in the database
        $expense = Expense::create($validatedData);

        // 3. Response: Return the new expense with a 201 "Created" status

        return response()->json([
            'message' => 'Expense is created successfully!',
            'expense' => $expense
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Find the expense by ID. `findOrFail` automatically returns a 404
        // response if the record is not found.
        $expense = Expense::findOrFail($id);

        return response()->json($expense);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $expense = Expense::findOrFail($id);

        // 1. Validation: Use the same validation rules
        $validatedData =$request->validate([
                'description' => 'required|string|max:255',
                'amount' => 'required|numeric|min:0.01',
                'category' => 'nullable|string|max:100',
                'spent_on' => 'required|date',
            ]);
        // 2. Update: Apply the validated changes
        $expense->update($validatedData);

        // 3. Response: Return the updated expense
        return response()->json([
            'message' => 'Expense updated successfully',
            'expense' => $expense
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        $expense = Expense::findOrFail($id);
        // Delete the record
        $expense->delete();
        // Return a 204 "No Content" response, which is standard for successful deletions
        return response()->json(null , 204);
    }
}

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Resources\CategoryResource;
use App\Http\Requests\CategoryRequest;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with(["users"])->get();
        return CategoryResource::collection($categories)->additional(['meta' => 'Categoria mostrada correctament']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        $category->load('users');
        return (new CategoryResource($category))->additional(['meta' => 'Categoria mostrada correctament']);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $category = Category::firstOrCreate(['name' => $request->category]);
            $userId = User::where('email', $request->email)->value('id');

            $category->users()->attach($userId, [
                                'description' => $request->description,
                                'priority' => $request->priority,
                                'created_at' => now(),
                                'updated_at' => now()
                            ]);

            return (new CategoryResource($category))->additional(['meta' => 'Categoria creada correctament']);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Error al crear la categoria: ' . $e->getMessage()], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryRequest $request, Category $category)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CategoryRequest $request, Category $category)
    {
        //
    }
}

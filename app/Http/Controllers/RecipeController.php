<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Models\Tribe;
use App\Models\Comment;
use App\Models\Ingredient;

class RecipeController extends Controller
{
     public function index()
    {
      $recipes = Recipe::all();
      $tribes = Tribe::all();
      $comments = Comment::all();
       $unreadComment = Comment::where('status', 0)
                            ->orderBy('created_at', 'desc')
                            ->get();  
         $unreadCount = $unreadComment->count();  
         $unreadComments = Comment::where('status', 0)->get();
         return view('admin.recipe.table', compact('recipes', 'tribes', 'comments','unreadComments','unreadCount'));
    }

    public function show($id)
    {
         $unreadComment = Comment::where('status', 0)
                            ->orderBy('created_at', 'desc')
                            ->get();  
         $unreadCount = $unreadComment->count();  
         $unreadComments = Comment::where('status', 0)->get();
          $recipe = Recipe::with('ingredients')->findOrFail($id);
         $comments = $recipe->comments()->latest()->get();
         return view('admin.recipe.Recipedetail', compact('recipe','comments','unreadComments','unreadCount'));
    }

   public function delete($id)
{
    $comment = Comment::findOrFail($id);
    $comment->delete();

    return redirect()->back()->with('success', 'Comment deleted successfully.');
}



  public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string',
        'description' => 'required|string',
        'ingredients' => 'required|array',
        'ingredients.*' => 'required|string',
        'cooking_time' => 'required|string',
        'difficulty' => 'required|string',
        'image' => 'nullable|image',
        'instructions' => 'required|string',
        'type'=>'required|string',
        'tribe'=>'required|string',
    ]);

    // Save Recipe first
    $recipe = Recipe::create([
        'name' => $request->name,
        'description' => $request->description,
        'cooking_time' => $request->cooking_time,
        'difficulty' => $request->difficulty,
        'instructions' => $request->instructions,
        'type'=> $request->type,
        'tribe'=>$request->tribe,
    ]);

    //move image into uploads
   if ($request->hasFile('image')) {
    $file = $request->file('image');
    $filename = time().'_'.$file->getClientOriginalName();
    $file->move(public_path('uploads/recipes'), $filename);

    $recipe->update(['image' => $filename]);
}


    // Save ingredients in loop
    foreach ($request->ingredients as $ingredient) {
        Ingredient::create([
            'recipe_id' => $recipe->id,
            'name' => $ingredient,
        ]);
    }

    return redirect()->back()->with('success', 'Recipe saved successfully!');
}

public function update(Request $request, $id)
{
    $recipe = Recipe::findOrFail($id);

    // Validate input
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'cooking_time' => 'required|string',
        'difficulty' => 'required|string',
        'ingredients.*' => 'required|string',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
    ]);

    // Update recipe fields
    $recipe->update([
        'name' => $request->name,
        'description' => $request->description,
        'cooking_time' => $request->cooking_time,
        'difficulty' => $request->difficulty,
    ]);

    // Update image if uploaded
    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($recipe->image && Storage::disk('public')->exists('uploads/recipes/'.$recipe->image)) {
            Storage::disk('public')->delete('uploads/recipes/'.$recipe->image);
        }

        $file = $request->file('image');
        $filename = time().'_'.$file->getClientOriginalName();
        $file->move(public_path('uploads/recipes'), $filename);

        $recipe->update(['image' => $filename]);
    }

    // Update ingredients
    if ($request->ingredients) {
        // Delete old ingredients
        $recipe->ingredients()->delete();

        // Insert new ingredients
        foreach ($request->ingredients as $ingredientName) {
            $recipe->ingredients()->create([
                'name' => $ingredientName
            ]);
        }
    }

    return redirect()->route('recipe.show', $recipe->id)
                     ->with('success', 'Recipe updated successfully!');
}

public function destroy($id)
{
    $recipe = Recipe::findOrFail($id);

    // Delete ingredients first (if using related table)
    $recipe->ingredients()->delete();

    // Delete image if exists
    if ($recipe->image && file_exists(public_path('uploads/recipes/'.$recipe->image))) {
        unlink(public_path('uploads/recipes/'.$recipe->image));
    }

    // Delete recipe
    $recipe->delete();

    return redirect()->route('recipe.index')->with('success', 'Recipe deleted successfully.');
}


}

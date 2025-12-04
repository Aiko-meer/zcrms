<?php

namespace App\Http\Controllers;
use App\Models\Recipe;
use App\Models\Tribe;
use App\Models\Ingredient;
use App\Models\Comment;
use App\Models\Visit;
use Illuminate\Http\Request;

class LandingpageController extends Controller
{
    //
    public function index()
    {
        // Log every visitor
    Visit::create([
        'ip' => request()->ip(),
        'user_agent' => request()->userAgent(),
    ]);
         $recipes = Recipe::all();
         $tribes = Tribe::all();
        return view('index', compact('recipes','tribes'));
    }
    public function about()
    {
         $recipes = Recipe::all();
         $tribes = Tribe::all();
        return view('aboutus', compact('recipes','tribes'));
    }
     public function recipe($id)
    {
        $recipes = Recipe::with('ingredients', 'comments')->findOrFail($id);

        // Split instructions into sentences
        $sentence = explode('.', $recipes->description);
         $tribes = Tribe::all();
         $sentences = preg_split('/(?<=[.!?])\s+/', $recipes->instructions);
        return view('recipe', compact('recipes','tribes','sentences','sentence'));
    }

    public function comment(Request $request)
    {
         $request->validate([
        'recipe_id'=> 'required|string',
        'name' => 'required|string',
         'email' => 'required|email|max:255|unique:users,email',
        'subject' => 'required|string',
        'message' => 'required|string',
        ]);

        Comment::create([
            'recipe_id'=> $request->recipe_id,
            'name'=> $request->name,
            'email'=> $request->email,
            'subject'=> $request->subject,
            'message'=> $request->message,
            'status'=> 0,

        ]);

        return redirect()->back()->with('success', 'Comment successfully Sent!');
    }

   public function recipesearch(Request $request)
{
    $request->validate([
        'name'=> 'required|string',
    ]);

    $search = $request->name;

    $recipes = Recipe::where('name', 'like', '%' . $search . '%')->first();
     $tribes = Tribe::all();

if (!$recipes) {
    return back()->with('error', 'No recipe found.');
}



return redirect()->route('recipe.view', $recipes->id);
}
 

}

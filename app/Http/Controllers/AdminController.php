<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tribe;
use App\Models\Recipe;
use App\Models\Visit;
use App\Models\Comment;
use Illuminate\Support\Facades\Auth;
class AdminController extends Controller
{
    public function index()
    {
         $tribes = Tribe::all();
         $tribeCount = Tribe::count();
         $recipeCount = Recipe::count();
        $visitorCount = Visit::count();
         $unreadComment = Comment::where('status', 0)
                            ->orderBy('created_at', 'desc')
                            ->get();  
         $unreadCount = $unreadComment->count();  
         $unreadComments = Comment::where('status', 0)->get();
        return view('admin.admin', compact('tribes','tribeCount','recipeCount','visitorCount','unreadComments','unreadCount'));
    }

    public function markRead($id)
{
    $comment = Comment::find($id);
    if ($comment) {
        $comment->status = 1; // read
        $comment->save();
    }

    return response()->json(['success' => true]);
}


    public function login()
    {
         
    return view('admin.login');
    }

     public function validate(Request $request)
    {
        $request->validate([
            'login' => 'required',
            'password' => 'required'
        ]);

        // Allow login via username OR email
        $loginField = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $loginField => $request->login,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.index')->with('success', 'Logged in successfully!');
        }

        return back()->withErrors([
            'login' => 'Invalid username/email or password.'
        ]);
    }
      public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index');
    }
    
}

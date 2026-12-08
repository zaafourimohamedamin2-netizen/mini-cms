<?php
namespace App\Http\Controllers;
use App\Models\Post;
use Illuminate\View\View;
class PageController extends Controller
{
 public function home(): View { return view('home',['posts'=>Post::published()->with('user','category','tags')->latest('published_at')->take(3)->get()]); }
 public function about(): View { return view('about'); }
}

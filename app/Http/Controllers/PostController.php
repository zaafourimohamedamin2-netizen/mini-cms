<?php
namespace App\Http\Controllers;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
class PostController extends Controller
{
 public function index(): View
 {
  $user=request()->user();
  $query=Post::with('user','category','tags')->latest('id');
  if (! $user) $query->published();
  elseif (! $user->isAdmin()) $query->where(fn($q)=>$q->where('is_published',true)->orWhere('user_id',$user->id));
  return view('posts.index',['heading'=>'Tous les articles','posts'=>$query->paginate(6)]);
 }
 public function archive(string $year): View { return view('posts.index',['heading'=>'Articles de '.$year,'posts'=>Post::published()->with('user','category','tags')->whereYear('published_at',$year)->latest('id')->paginate(6)]); }
 public function byCategory(Category $category): View { return view('posts.index',['heading'=>'Catégorie : '.$category->name,'posts'=>$category->posts()->published()->with('user','category','tags')->latest('published_at')->paginate(6)]); }
 public function byTag(Tag $tag): View { return view('posts.index',['heading'=>'Tag : '.$tag->name,'posts'=>$tag->posts()->published()->with('user','category','tags')->latest('published_at')->paginate(6)]); }
 public function create(): View { return view('posts.create',['categories'=>Category::orderBy('name')->get(),'tags'=>Tag::orderBy('name')->get()]); }
 public function store(StorePostRequest $request): RedirectResponse
 {
  $data=$request->validated(); $data['is_published']=$request->boolean('is_published'); $data['published_at']=$data['is_published']?now():null;
  $post=$request->user()->posts()->create(Arr::except($data,['tags'])); $post->tags()->sync($data['tags']??[]);
  return redirect()->route('posts.show',$post)->with('success','Article créé.');
 }
 public function show(Post $post): View
 {
  Gate::authorize('view',$post); $post->load('user','category','tags');
  $related=$post->category ? $post->category->posts()->published()->where('id','!=',$post->id)->with('user','category','tags')->latest('published_at')->take(3)->get() : collect();
  return view('posts.show',compact('post','related'));
 }
 public function edit(Post $post): View
 {
  Gate::authorize('update',$post); $post->load('tags');
  return view('posts.edit',['post'=>$post,'categories'=>Category::orderBy('name')->get(),'tags'=>Tag::orderBy('name')->get()]);
 }
 public function update(UpdatePostRequest $request, Post $post): RedirectResponse
 {
  $data=$request->validated(); $data['is_published']=$request->boolean('is_published'); $data['published_at']=$data['is_published']?($post->published_at??now()):null;
  $post->update(Arr::except($data,['tags'])); $post->tags()->sync($data['tags']??[]);
  return redirect()->route('posts.show',$post)->with('success','Article mis à jour.');
 }
 public function destroy(Post $post): RedirectResponse { Gate::authorize('delete',$post); $post->delete(); return redirect()->route('posts.index')->with('success','Article supprimé.'); }
 public function togglePublication(Post $post): RedirectResponse
 {
  Gate::authorize('update',$post); $post->is_published=!$post->is_published; $post->published_at=$post->is_published?now():null; $post->save();
  return redirect()->route('posts.show',$post)->with('success',$post->is_published?'Article publié.':'Article dépublié.');
 }
}

<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
class CategoryController extends Controller
{
 public function index(): View { Gate::authorize('manage-categories'); return view('admin.categories.index',['categories'=>Category::withCount('posts')->orderBy('name')->get()]); }
 public function create(): View { Gate::authorize('manage-categories'); return view('admin.categories.form',['category'=>new Category,'action'=>route('admin.categories.store'),'method'=>'POST']); }
 public function store(StoreCategoryRequest $request): RedirectResponse { Category::create($request->validated()); return redirect()->route('admin.categories.index')->with('success','Catégorie créée.'); }
 public function edit(Category $category): View { Gate::authorize('manage-categories'); return view('admin.categories.form',['category'=>$category,'action'=>route('admin.categories.update',$category),'method'=>'PUT']); }
 public function update(UpdateCategoryRequest $request,Category $category): RedirectResponse { $category->update($request->validated()); return redirect()->route('admin.categories.index')->with('success','Catégorie mise à jour.'); }
 public function destroy(Category $category): RedirectResponse { Gate::authorize('manage-categories'); $category->posts()->update(['category_id'=>null]); $category->delete(); return back()->with('success','Catégorie supprimée.'); }
}

<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\IndexPostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;
class PostController extends Controller
{
 public function index(IndexPostRequest $request): AnonymousResourceCollection
 {
  $perPage=(int)$request->validated('per_page',10);
  return PostResource::collection(Post::published()->with('user','category','tags')->latest('published_at')->paginate($perPage));
 }
 public function show(Post $post): PostResource|JsonResponse
 {
  abort_unless($post->is_published,403,'Cet article n’est pas publié.');
  $post->load('user','category','tags');
  return new PostResource($post);
 }
}

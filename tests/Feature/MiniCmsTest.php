<?php
use App\Models\User;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;

it('shows only published posts to guests', function () {
 $published=Post::factory()->published()->create();
 Post::factory()->create(['slug'=>'draft-only','is_published'=>false]);
 $this->get('/posts')->assertOk()->assertSee($published->title)->assertDontSee('draft-only');
});
it('allows an author to edit only their own post', function () {
 $author=User::factory()->create(['role'=>'author']);
 $other=User::factory()->create(['role'=>'author']);
 $post=Post::factory()->create(['user_id'=>$other->id]);
 $this->actingAs($author)->get(route('posts.edit',$post))->assertForbidden();
});
it('allows an admin to open category management', function () {
 $admin=User::factory()->create(['role'=>'admin']);
 $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
});
it('denies an author from category management', function () {
 $author=User::factory()->create(['role'=>'author']);
 $this->actingAs($author)->get(route('admin.categories.index'))->assertForbidden();
});
it('returns paginated JSON from the API', function () {
 Post::factory(3)->published()->create();
 $this->getJson('/api/posts?per_page=2')->assertOk()->assertJsonStructure(['data','links','meta']);
});
it('rejects an invalid API page size', function () {
 $this->getJson('/api/posts?per_page=500')->assertUnprocessable();
});
it('does not expose draft posts through the API', function () {
 $draft=Post::factory()->create(['slug'=>'private-draft']);
 $this->getJson('/api/posts/'.$draft->id)->assertForbidden();
});

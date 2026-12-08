<?php
namespace Database\Seeders;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class DatabaseSeeder extends Seeder
{
 public function run(): void {
  $admin=User::create(['name'=>'Administrateur','email'=>'test@example.com','password'=>Hash::make('password'),'role'=>'admin']);
  $author=User::create(['name'=>'Auteur Démo','email'=>'auteur@example.com','password'=>Hash::make('password'),'role'=>'author']);
  $this->call([CategorySeeder::class,TagSeeder::class]);
  $categories=Category::all();$tags=Tag::all();
  foreach(range(1,9) as $i){$post=Post::create(['title'=>"Article de démonstration $i",'slug'=>"article-demonstration-$i",'excerpt'=>"Un aperçu de l'article numéro $i.",'body'=>"Voici le contenu complet de l'article de démonstration numéro $i. Ce texte dépasse vingt caractères et permet de tester le Mini CMS.",'is_published'=>true,'published_at'=>now()->subDays($i),'user_id'=>$i%2?$admin->id:$author->id,'category_id'=>$categories->random()->id]);$post->tags()->attach($tags->random(2)->pluck('id'));}
  Post::create(['title'=>'Brouillon de démonstration','slug'=>'brouillon-demo','excerpt'=>'Article non publié','body'=>'Ceci est un brouillon réservé à son auteur et à l’administrateur.','is_published'=>false,'user_id'=>$author->id]);
 }
}

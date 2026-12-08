<div class="page-heading"><span class="eyebrow">ESPACE AUTEUR</span><h1>{{ $post->exists?'Modifier l’article':'Créer un article' }}</h1></div>
<form class="form-panel" method="POST" action="{{ $post->exists?route('posts.update',$post):route('posts.store') }}">
 @csrf @if($post->exists)@method('PUT')@endif
 <label>Titre<input name="title" value="{{ old('title',$post->title) }}" required></label>
 <label>Slug (minuscules, chiffres et tirets)<input name="slug" value="{{ old('slug',$post->slug) }}" required></label>
 <label>Résumé<input name="excerpt" value="{{ old('excerpt',$post->excerpt) }}"></label>
 <label>Contenu<textarea name="body" rows="10" required>{{ old('body',$post->body) }}</textarea></label>
 <label>Catégorie<select name="category_id"><option value="">Sans catégorie</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(old('category_id',$post->category_id)==$category->id)>{{ $category->name }}</option>@endforeach</select></label>
 <fieldset><legend>Tags</legend><div class="check-grid">@foreach($tags as $tag)<label class="check"><input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id,old('tags',$post->tags->pluck('id')->all())))> {{ $tag->name }}</label>@endforeach</div></fieldset>
 <label class="check"><input type="checkbox" name="is_published" value="1" @checked(old('is_published',$post->is_published))> Publier immédiatement</label>
 <div class="action-row"><button class="button primary">Enregistrer</button><a class="button secondary" href="{{ route('posts.index') }}">Annuler</a></div>
</form>

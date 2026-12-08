<x-layouts.app>
<a class="back-link" href="{{ route('posts.index') }}">← Retour aux articles</a>
<article class="article">
 <div class="post-meta"><span>{{ $post->category?->name ?? 'Sans catégorie' }}</span><span>·</span><span>{{ $post->published_at?->format('d/m/Y') ?? 'Brouillon' }}</span></div>
 <h1>{{ $post->title }}</h1><p class="muted">Publié par {{ $post->user?->name ?? 'Auteur inconnu' }}</p>
 @if(! $post->is_published)<span class="badge">Brouillon</span>@endif
 @if($post->tags->isNotEmpty())<div class="tags">@foreach($post->tags as $tag)<a class="tag" href="{{ route('posts.tag',$tag) }}">#{{ $tag->name }}</a>@endforeach</div>@endif
 <div class="article-body">{!! nl2br(e($post->body)) !!}</div>
 @can('update',$post)<div class="action-row"><a class="button secondary" href="{{ route('posts.edit',$post) }}">Modifier</a><form method="POST" action="{{ route('posts.publication',$post) }}">@csrf @method('PATCH')<button class="button secondary">{{ $post->is_published?'Dépublier':'Publier' }}</button></form>@endcan
 @can('delete',$post)<form method="POST" action="{{ route('posts.destroy',$post) }}" onsubmit="return confirm('Supprimer cet article ?')">@csrf @method('DELETE')<button class="button danger">Supprimer</button></form>@endcan</div>
</article>
@if($related->isNotEmpty())<h2 class="section-title">Articles de la même catégorie</h2><div class="post-grid">@foreach($related as $item)<x-post-card :post="$item"/>@endforeach</div>@endif
</x-layouts.app>

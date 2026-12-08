@props(['post'])
<article class="post-card">
 <div class="post-meta"><span>{{ $post->category?->name ?? 'Sans catégorie' }}</span><span>·</span><span>{{ $post->published_at?->format('d/m/Y') ?? 'Brouillon' }}</span></div>
 <h2><a href="{{ route('posts.show',$post) }}">{{ $post->title }}</a></h2>
 <p class="muted">Par {{ $post->user?->name ?? 'Auteur inconnu' }}</p>
 <p>{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body),150) }}</p>
 @if($post->tags->isNotEmpty())<div class="tags">@foreach($post->tags as $tag)<a class="tag" href="{{ route('posts.tag',$tag) }}">#{{ $tag->name }}</a>@endforeach</div>@endif
 @if(! $post->is_published)<span class="badge">Brouillon</span>@endif
 <a class="read-more" href="{{ route('posts.show',$post) }}">Lire l'article →</a>
</article>

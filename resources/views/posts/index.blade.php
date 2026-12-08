<x-layouts.app>
<div class="page-heading row-between"><div><span class="eyebrow">BIBLIOTHÈQUE</span><h1>{{ $heading }}</h1><p>Découvrez les contenus publiés sur notre plateforme.</p></div>@auth<a class="button primary" href="{{ route('posts.create') }}">+ Nouvel article</a>@endauth</div>
<div class="post-grid">@forelse($posts as $post)<x-post-card :post="$post"/>@empty<div class="empty-state">Aucun article à afficher.</div>@endforelse</div>
<div class="pagination">{{ $posts->links() }}</div>
</x-layouts.app>

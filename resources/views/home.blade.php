<x-layouts.app>
<section class="hero"><div><span class="eyebrow">PLATEFORME DE PUBLICATION</span><h1>Vos idées méritent<br><em>une belle vitrine.</em></h1><p>Mini CMS est une application de gestion et de publication de contenu construite avec Laravel.</p><a class="button primary" href="{{ route('posts.index') }}">Découvrir les articles</a></div><div class="hero-art"><div class="hero-card"><span class="hero-dot"></span><span class="hero-dot"></span><span class="hero-dot"></span><div class="hero-lines"></div><div class="hero-block"></div><div class="hero-lines short"></div></div></div></section>
<div class="section-heading"><div><span class="eyebrow">À LA UNE</span><h2>Derniers articles</h2></div><a href="{{ route('posts.index') }}">Tous les articles →</a></div>
<div class="post-grid">@forelse($posts as $post)<x-post-card :post="$post"/>@empty<p>Aucun article publié pour le moment.</p>@endforelse</div>
</x-layouts.app>

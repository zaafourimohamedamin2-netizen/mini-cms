<!doctype html>
<html lang="fr">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title ?? 'Mini CMS' }} · Mini CMS</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<header class="topbar">
 <a class="brand" href="{{ route('home') }}"><span class="brand-mark">M</span> Mini CMS</a>
 <nav class="nav">
  <a href="{{ route('home') }}">Accueil</a><a href="{{ route('posts.index') }}">Articles</a><a href="{{ route('about') }}">À propos</a>
  @auth
   <a href="{{ route('posts.create') }}">Nouvel article</a>
   @can('manage-categories')<a href="{{ route('admin.categories.index') }}">Catégories</a><a href="{{ route('admin.tags.index') }}">Tags</a>@endcan
   <span class="user-chip">{{ auth()->user()->name }} · {{ auth()->user()->role }}</span>
   <form method="POST" action="{{ route('logout') }}">@csrf<button class="link-button">Déconnexion</button></form>
  @else
   <a href="{{ route('login') }}">Connexion</a><a class="nav-cta" href="{{ route('register') }}">Inscription</a>
  @endauth
 </nav>
</header>
<main class="container">
 @if(session('success'))<div class="alert success">{{ session('success') }}</div>@endif
 @if($errors->any())<div class="alert error"><strong>Veuillez corriger les erreurs :</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
 {{ $slot }}
</main>
<footer class="footer">Mini CMS · Projet pédagogique Laravel · ISET</footer>
</body></html>

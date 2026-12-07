<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width" initial-scale=1">
    <link rel="stylesheet" href="{{asset('css/style.css')}} ">
    <title>@yield('titre')</title>
</head>
<body>
    <header>
        <a href="{{route('index')}}"> <div class="logo_header">
            <img src="{{asset('media/logo.png')}}">
        </div> </a>
    <div class="liste_case">
        <div class="case_header">
            <a href="{{route('index')}}"><p class="titre_header">VEM</p>
            <p class="sous_titre_header">L'avenir se joue au Vercors</p></a>
        </div>
        <div class="case_header simple">
            <a href="{{route('index')}}"><p>Présentation</p></a>
        </div>
        <div class="case_header simple">
            <a href="{{route('decouverte')}}"><p>Découvrir VEM</p> </a>
        </div>
        <div class="case_header simple">
            <a href="{{route('actualite')}}"><p>Nos actualités</p></a>
        </div>
        <div class="case_header simple">
            <a href="{{route('index')}}"><p>Nous contacter</p> </a>
        </div>
    </div>
    </header>

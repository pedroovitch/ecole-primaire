@extends('layouts.app')

@section('content')

<h2>Accueil</h2>

<x-article
image="https://picsum.photos/200"
titre="Activités scolaires"
texte="Nos élèves participent à plusieurs activités."
url="#"
/>

<x-article
image="https://picsum.photos/201"
titre="Sortie éducative"
texte="Organisation de sorties pédagogiques."
url="#"
/>

<x-article
image="https://picsum.photos/202"
titre="Nouveaux programmes"
texte="Introduction de nouveaux programmes."
url="#"
/>

@endsection
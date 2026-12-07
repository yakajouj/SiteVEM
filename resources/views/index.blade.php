@extends('assets.layout')
@section('titre', "VEM - Présentation")
@section('contenu')
    <div class="contenu_presentation">
        <h1>Rejoignez l'aventure Vercorium</h1>
        <img src="{{asset('media/img.png')}}">
        <p>Minage, recherche, innovation et nouvelles technologies, Vercorium Extraction & Modélisation est au cœur du changement.</p>
    </div>
    <div class="transition_couleur">
        <br>
        <br>
    </div>
    <div class="qui_presentation">
        <div class="qui_boite_presentation1">
            <h1>C'est quoi le Vercorium ?</h1>
            <p>Le vercorium, c'est un nouveau minérai qui a été trouvé dans le Vercors en 2024. Ses propriétés électrochimiques surprenantes et sa facilité de manipulation en font un matériel au potentiel multiple. Il permet notamment :</p>
            <ul>
                <li>L'amélioration de la durée de vie des batteries lithium-ion</li>
                <li>La conception d’alliages ultralégers pour l’aéronautique</li>
                <li>La création de nouveaux semi-conducteurs expérimentaux</li>
            </ul>
        </div>
        <div class="qui_boite_presentation2">
            <img src="{{asset('media/img.png')}}">
        </div>
    </div>
    <div class="histoire_presentation">
        <div class="histoire_boite_presentation2">
            <img src="{{asset('media/img.png')}}">
        </div>
        <div class="histoire_boite_presentation1">
            <h1>L'histoire du Vercorium et de VEM</h1>
            <p>Découvert à la suite d'une expédition dans le Vercors en 2024, le minerai a tout de suite attisé l'attention des équipes l'ayant extrait.</p>
            <br>
            <p>Après de nombreuses expériences, les équipes savaient qu'ils étaient en possession d'un matériel révolutionnaire. Jean-Baptiste Maurin, ingénieur en géoscience, s'est donc décidé à fonder VEM en septembre 2024 pour structurer les travaux sur le Vercorium.</p>
            <br>
            <p>Depuis, l'entreprise a énormement évolué, grâce au soutien de nombreux investisseurs et de la région. Collaborant avec une trentaine de salarié·es réparti·es sur 4 sites, VEM continue de faire vivre le territoire autour de l'innovation du Vercorium.</p>
        </div>
    </div>
    <div class="transition_couleur2">
        <br>
        <br>
        <br>
    </div>
    <div class="presentation_contact">
        <h1>Vous souhaitez nous rejoindre ?</h1>
        <img src="{{asset('media/img.png')}}">
        <p>VEM est une jeune start-up, de nouveaux venues sont toujours la bienvenue ! Postulez à l'adresse suivante : <b>recrutement@vem.fr</b> </p>
    </div>
    <div class="presentation_soutien">
        <h1>Ils nous soutiennent</h1>
        <div class="liste_soutien">
            <div class="soutien">
                <img src="{{asset('media/uga.png')}}">
            </div>
            <div class="soutien">
                <img src="{{asset('media/ara.png')}}">
            </div>
            <div class="soutien">
                <img src="{{asset('media/cnrs.png')}}">
            </div>
            <div class="soutien">
                <img src="{{asset('media/vra.png')}}">
            </div>
        </div>
    </div>
@endsection

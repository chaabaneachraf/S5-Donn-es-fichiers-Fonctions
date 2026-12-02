<?php
function getProjects (){
     $fichier = __DIR__ . '/data/projets.json';
    
     // 1. Vérification de sécurité
    if (!file_exists($fichier)) {
        return [];
    }
    
    // 2. Lecture du fichier texte
    $contenu_json = file_get_contents($fichier);
    
    // 3. Décodage en tableau associatif
    $Projet = json_decode($contenu_json, true);
    
    // 4. Renvoi des données ou d'un tableau vide en cas d'erreur
    return is_array($Projet) ? $Projet : [];
}


function getSkills() {
    $fichier = __DIR__ . '/data/skills.json';
    
     // 1. Vérification de sécurité
    if (!file_exists($fichier)) {
        return [];
    }
    
    // 2. Lecture du fichier texte
    $contenu_json = file_get_contents($fichier);
    
    // 3. Décodage en tableau associatif
    $Skill = json_decode($contenu_json, true);
    
    // 4. Renvoi des données ou d'un tableau vide en cas d'erreur
    return is_array($Skill ) ? $Skill  : [];
}

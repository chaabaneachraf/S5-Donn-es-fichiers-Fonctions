<?php
function get_derniers_articles()
{
 $fichier = __DIR__ . '/data/articles.json';
   if (!file_exists($fichier)) {
        return [];
    }
    
    // 2. Lecture du fichier texte
    $contenu_json = file_get_contents($fichier);
    
    // 3. Décodage en tableau associatif
    $articles = json_decode($contenu_json, true);
    
    // 4. Renvoi des données ou d'un tableau vide en cas d'erreur
    return is_array($articles) ? $articles : [];
}

function get_categories()
{
 $fichier = __DIR__ . '/data/categories.json';
   if (!file_exists($fichier)) {
        return [];
    }
    
    // 2. Lecture du fichier texte
    $contenu_json = file_get_contents($fichier);
    
    // 3. Décodage en tableau associatif
    $categorie = json_decode($contenu_json, true);
    
    // 4. Renvoi des données ou d'un tableau vide en cas d'erreur
    return is_array($categorie) ? $categorie : [];
}
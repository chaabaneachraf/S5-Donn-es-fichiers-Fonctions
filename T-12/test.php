<?php
require_once 'function.php';
$article= get_derniers_articles();
$categoty= get_categories();

echo "Articles trouvés : " . count($articles) . "\n";
echo "Catégories trouvées : " . count($categories) . "\n";;
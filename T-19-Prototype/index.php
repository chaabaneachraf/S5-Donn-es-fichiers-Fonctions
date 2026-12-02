<?php

require_once('function.php');

$projets= getProjects();
$skills= getSkills() ;
require 'template.php';

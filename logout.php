<?php
// Détruit la session utilisateur puis redirige vers l'accueil
require_once __DIR__ . '/includes/config.php';

session_unset();
session_destroy();
header('Location: index.php');
exit;
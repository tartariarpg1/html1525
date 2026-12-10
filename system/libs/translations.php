<?php
/**
 * Sistema de Traducciones para Thaloria-Global
 * 
 * @package   MyAAC
 * @author    Thaloria-Global
 */

defined('MYAAC') or die('Direct access not allowed!');

// Traducciones disponibles
$translations = [
    'en' => [
        'welcome' => 'Welcome',
        'news' => 'News',
        'account' => 'Account',
        'community' => 'Community',
        'forum' => 'Forum',
        'library' => 'Library',
        'shop' => 'Shop',
        'char_bazaar' => 'Char Bazaar',
        'login' => 'Login',
        'create_account' => 'Create Account',
        'download' => 'Download',
        'online' => 'Online',
        'players' => 'Players',
        'server_info' => 'Server Info',
        'rules' => 'Rules',
        'commands' => 'Commands',
    ],
    'es' => [
        'welcome' => 'Bienvenido',
        'news' => 'Noticias',
        'account' => 'Cuenta',
        'community' => 'Comunidad',
        'forum' => 'Foro',
        'library' => 'Biblioteca',
        'shop' => 'Tienda',
        'char_bazaar' => 'Bazar de Personajes',
        'login' => 'Iniciar Sesión',
        'create_account' => 'Crear Cuenta',
        'download' => 'Descargar',
        'online' => 'En Línea',
        'players' => 'Jugadores',
        'server_info' => 'Info del Servidor',
        'rules' => 'Reglas',
        'commands' => 'Comandos',
    ],
    'pt_br' => [
        'welcome' => 'Bem-vindo',
        'news' => 'Notícias',
        'account' => 'Conta',
        'community' => 'Comunidade',
        'forum' => 'Fórum',
        'library' => 'Biblioteca',
        'shop' => 'Loja',
        'char_bazaar' => 'Bazar de Personagens',
        'login' => 'Entrar',
        'create_account' => 'Criar Conta',
        'download' => 'Baixar',
        'online' => 'Online',
        'players' => 'Jogadores',
        'server_info' => 'Info do Servidor',
        'rules' => 'Regras',
        'commands' => 'Comandos',
    ],
];

/**
 * Obtener traducción
 * 
 * @param string $key Clave de traducción
 * @param string $default Texto por defecto si no existe
 * @return string Texto traducido
 */
function t($key, $default = '') {
    global $translations;
    $lang = isset($_SESSION['language']) ? $_SESSION['language'] : 'en';
    
    if (isset($translations[$lang][$key])) {
        return $translations[$lang][$key];
    }
    
    // Fallback a inglés
    if (isset($translations['en'][$key])) {
        return $translations['en'][$key];
    }
    
    return $default ?: $key;
}

/**
 * Obtener idioma actual
 * 
 * @return string Código de idioma
 */
function getCurrentLanguage() {
    return isset($_SESSION['language']) ? $_SESSION['language'] : 'en';
}


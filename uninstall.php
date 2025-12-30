<?php
/**
 * Archivo de desinstalación.
 * Se ejecuta solo cuando el usuario confirma la eliminación del plugin.
 */

// Si WordPress no llama a este archivo, morir.
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

// Borrar la opción de la base de datos para no dejar rastro
delete_option('asm_scripts_data');
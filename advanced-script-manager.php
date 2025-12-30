<?php
/**
 * Plugin Name: Advanced Script Manager
 * Description: Gestión individual de scripts en el head con interruptores de activación.
 * Version: 2.5
 * Author: Zenx5
 */

if (!defined('ABSPATH')) exit;

class AdvancedScriptManager {
    constructor() {
        register_activation_hook(__FILE__, ['AdvancedScriptManager', 'activate']);

        add_action('admin_menu', () => this.add_menu());
        add_action('admin_init', () => this.register_settings());
        add_action('wp_head', () => this.execute_scripts());
    }

    /**
     * Se ejecuta al activar el plugin.
     */
    public static function activate() {
        if (!get_option('asm_scripts_data')) {
            update_option('asm_scripts_data', []);
        }
        // Puedes añadir aquí tareas iniciales como flush_rewrite_rules() si fuera necesario.
    }

    /**
     * Se ejecuta al desactivar el plugin.
     * Registrado por requerimiento, actualmente sin acciones.
     */
    public static function deactivate() {
        // Por ahora no realiza ninguna acción.
        // No borramos datos aquí para permitir la reactivación sin pérdida de info.
    }

    add_menu() {
        add_options_page('Scripts Manager', 'Scripts Manager', 'manage_options', 'asm-scripts', () => this.render_page());
    }

    register_settings() {
        register_setting('asm_settings_group', 'asm_scripts_data');
    }

    render_page() {
        $scripts = get_option('asm_scripts_data', []);
        ?>
        <div class="wrap">
            <h1>Gestor de Scripts Individuales</h1>
            <form method="post" action="options.php" id="asm-form">
                <?php settings_fields('asm_settings_group'); ?>
                
                <table class="wp-list-table widefat fixed striped" style="margin-top: 20px;">
                    <thead>
                        <tr>
                            <th style="width: 80px; text-align: center;">Estado</th>
                            <th style="width: 25%;">Nombre / Identificador</th>
                            <th>Código del Script (HTML/JS)</th>
                            <th style="width: 100px; text-align: center;">Acción</th>
                        </tr>
                    </thead>
                    <tbody id="asm-container">
                        <?php 
                        if (!empty($scripts)) : 
                            foreach ($scripts as $index => $script) : 
                                $enabled = isset($script['enabled']) ? 'checked' : '';
                        ?>
                            <tr>
                                <td style="text-align: center;">
                                    <input type="checkbox" name="asm_scripts_data[<?php echo $index; ?>][enabled]" value="1" <?php echo $enabled; ?>>
                                </td>
                                <td>
                                    <input type="text" name="asm_scripts_data[<?php echo $index; ?>][name]" 
                                           value="<?php echo esc_attr($script['name']); ?>" class="large-text" placeholder="Ej: Meta Pixel">
                                </td>
                                <td>
                                    <textarea name="asm_scripts_data[<?php echo $index; ?>][code]" 
                                              rows="4" class="large-text" style="font-family: monospace; font-size: 12px;"><?php echo esc_textarea($script['code']); ?></textarea>
                                </td>
                                <td style="text-align: center;">
                                    <button type="button" class="button remove-row" style="color: #a00; border-color: #a00;">Eliminar</button>
                                </td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>

                <p style="margin-top: 20px;">
                    <button type="button" id="add-script" class="button button-secondary">+ Agregar Nuevo Script</button>
                    <?php submit_button('Guardar todos los cambios', 'primary', 'submit', false); ?>
                </p>
            </form>
        </div>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('asm-container');
            const addButton = document.getElementById('add-script');

            addButton.addEventListener('click', function() {
                // Generamos un ID único basado en el timestamp para evitar conflictos de índice al borrar/agregar
                const uid = Date.now();
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td style="text-align: center;">
                        <input type="checkbox" name="asm_scripts_data[${uid}][enabled]" value="1" checked>
                    </td>
                    <td>
                        <input type="text" name="asm_scripts_data[${uid}][name]" class="large-text" placeholder="Nuevo Script">
                    </td>
                    <td>
                        <textarea name="asm_scripts_data[${uid}][code]" rows="4" class="large-text" style="font-family: monospace; font-size: 12px;"></textarea>
                    </td>
                    <td style="text-align: center;">
                        <button type="button" class="button remove-row" style="color: #a00; border-color: #a00;">Eliminar</button>
                    </td>
                `;
                container.appendChild(row);
            });

            container.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-row')) {
                    if(confirm('¿Estás seguro de eliminar este script?')) {
                        e.target.closest('tr').remove();
                    }
                }
            });
        });
        </script>
        <?php
    }

    execute_scripts() {
        $scripts = get_option('asm_scripts_data', []);
        if (!is_array($scripts)) return;

        foreach ($scripts as $script) {
            // Solo imprimir si el checkbox 'enabled' está marcado
            if (isset($script['enabled']) && !empty($script['code'])) {
                echo "\n\n";
                echo $script['code'] . "\n";
            }
        }
    }
}

// Registro de hooks de ciclo de vida (fuera de la clase)
register_activation_hook(__FILE__, ['AdvancedScriptManager', 'activate']);
register_deactivation_hook(__FILE__, ['AdvancedScriptManager', 'deactivate']);

new AdvancedScriptManager();
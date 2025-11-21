<?php
class Theme_model extends CI_Model {
    public function __construct() {
        $this->load->database();
    }

    public function get_theme($outlet_id) {
        $this->db->where('outlet_id', $outlet_id);
        $query = $this->db->get('theme_settings');
        $theme = $query->row_array();
        
        if (!$theme) {
            // Si no existe un tema para esta tienda, crea uno con los valores por defecto
            $default_theme = $this->get_default_theme();
            $default_theme['outlet_id'] = $outlet_id;
            $this->db->insert('theme_settings', $default_theme);
            return $default_theme;
        }
        return $theme;
    }

    public function update_theme($data, $outlet_id) {
        $this->db->where('outlet_id', $outlet_id);
        if ($this->db->update('theme_settings', $data)) {
            return true;
        }
        
        // Si la actualización falla (porque no existe el registro), intenta crear uno nuevo
        $data['outlet_id'] = $outlet_id;
        if ($this->db->insert('theme_settings', $data)) {
            return true;
        }
        return false;
    }

    public function get_default_theme() {
        $CI =& get_instance();
        $CI->load->config('theme');
        return $CI->config->item('theme_colors');
    }
}

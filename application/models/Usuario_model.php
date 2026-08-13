<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuario_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Obtiene todos los usuarios ordenados por ID de manera descendente.
     */
    public function get_all() {
        $query = $this->db->order_by('id', 'DESC')->get('usuarios');
        return $query->result_array();
    }

    /**
     * Obtiene un usuario específico por su ID.
     */
    public function get_by_id($id) {
        $query = $this->db->get_where('usuarios', array('id' => $id));
        return $query->row_array();
    }

    /**
     * Inserta un nuevo usuario en la base de datos.
     */
    public function insert($data) {
        return $this->db->insert('usuarios', $data);
    }

    /**
     * Actualiza la información de un usuario existente.
     */
    public function update($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('usuarios', $data);
    }

    /**
     * Elimina un usuario por su ID.
     */
    public function delete($id) {
        $this->db->where('id', $id);
        return $this->db->delete('usuarios');
    }
}

<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Usuarios extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->model('Usuario_model');
    }

    /**
     * Vista principal: muestra el listado y el formulario (modo creación o edición).
     */
    public function index($id = null) {
        $data['usuarios'] = $this->Usuario_model->get_all();
        $data['usuario_editar'] = null;
        $data['alert'] = null;

        // Gestionar notificaciones vía parámetros de URL
        $msg = $this->input->get('msg');
        if ($msg === 'insertado') {
            $data['alert'] = ['type' => 'success', 'message' => '¡Usuario registrado con éxito!'];
        } elseif ($msg === 'modificado') {
            $data['alert'] = ['type' => 'success', 'message' => '¡Usuario actualizado con éxito!'];
        } elseif ($msg === 'eliminado') {
            $data['alert'] = ['type' => 'success', 'message' => '¡Usuario eliminado con éxito!'];
        } elseif ($msg === 'error') {
            $data['alert'] = ['type' => 'danger', 'message' => 'Ha ocurrido un error al procesar la solicitud.'];
        }

        // Si se recibe un ID, estamos en modo de edición
        if ($id !== null) {
            $data['usuario_editar'] = $this->Usuario_model->get_by_id($id);
            if (!$data['usuario_editar']) {
                redirect('usuarios?msg=error');
            }
        }

        $this->load->view('usuarios/index', $data);
    }

    /**
     * Inserta un nuevo usuario.
     */
    public function insertar() {
        $this->form_validation->set_rules('nombre', 'Nombre', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('apellidos', 'Apellidos', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('telefono', 'Teléfono', 'required|min_length[7]|max_length[20]');
        $this->form_validation->set_rules('correo', 'Correo', 'required|valid_email|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $data['usuarios'] = $this->Usuario_model->get_all();
            $data['usuario_editar'] = null;
            $data['alert'] = ['type' => 'danger', 'message' => 'Por favor, corrija los errores del formulario.'];
            $this->load->view('usuarios/index', $data);
        } else {
            $insert_data = array(
                'nombre' => $this->input->post('nombre'),
                'apellidos' => $this->input->post('apellidos'),
                'telefono' => $this->input->post('telefono'),
                'correo' => $this->input->post('correo')
            );
            
            if ($this->Usuario_model->insert($insert_data)) {
                redirect('usuarios?msg=insertado');
            } else {
                redirect('usuarios?msg=error');
            }
        }
    }

    /**
     * Modifica un usuario existente.
     */
    public function modificar($id) {
        $this->form_validation->set_rules('nombre', 'Nombre', 'required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('telefono', 'Teléfono', 'required|min_length[7]|max_length[20]');
        $this->form_validation->set_rules('correo', 'Correo', 'required|valid_email|max_length[100]');

        if ($this->form_validation->run() == FALSE) {
            $data['usuarios'] = $this->Usuario_model->get_all();
            $data['usuario_editar'] = $this->Usuario_model->get_by_id($id);
            
            if (!$data['usuario_editar']) {
                redirect('usuarios?msg=error');
            }
            
            if ($this->input->method() === 'post') {
                $data['alert'] = ['type' => 'danger', 'message' => 'Por favor, corrija los errores del formulario.'];
            }
            
            $this->load->view('usuarios/index', $data);
        } else {
            $update_data = array(
                'nombre' => $this->input->post('nombre'),
                'telefono' => $this->input->post('telefono'),
                'correo' => $this->input->post('correo')
            );
            
            if ($this->Usuario_model->update($id, $update_data)) {
                redirect('usuarios?msg=modificado');
            } else {
                redirect('usuarios?msg=error');
            }
        }
    }

    /**
     * Elimina un usuario específico.
     */
    public function eliminar($id) {
        if ($this->Usuario_model->delete($id)) {
            redirect('usuarios?msg=eliminado');
        } else {
            redirect('usuarios?msg=error');
        }
    }
}

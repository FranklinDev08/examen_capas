<?php
include '../DATOS/dCliente.php';

class nCliente {
    public $obj;

    function __construct() {
        $this->obj = new dCliente();
    }

    function AdicionarCliente($nombre, $nit_ci, $empresa, $telefono, $correo, $direccion, $ciudad) {
        $valoresCiudad = $this->obj->obtenerValoresEnumCiudad();
        if (!in_array($ciudad, $valoresCiudad)) {
            echo 'El valor de ciudad no es válido.';
            return false;
        }

        $this->obj->setNombre($nombre);
        $this->obj->setNitCi($nit_ci);
        $this->obj->setEmpresa($empresa);
        $this->obj->setTelefono($telefono);
        $this->obj->setCorreo($correo);
        $this->obj->setDireccion($direccion);
        $this->obj->setCiudad($ciudad);

        $respuesta = $this->obj->Adicionar();
        if ($respuesta) {
            return true;
        } else {
            echo 'No se puede guardar al cliente';
            return false;
        }
    }

    function obtenerValoresCiudad() {
        return $this->obj->obtenerValoresEnumCiudad();
    }

    function ModificarCliente($id_cliente, $nombre, $nit_ci, $empresa, $telefono, $correo, $direccion, $ciudad) {
        $valoresCiudad = $this->obj->obtenerValoresEnumCiudad();
        if (!in_array($ciudad, $valoresCiudad)) {
            echo 'El valor de ciudad no es válido.';
            return false;
        }

        $this->obj->setIdCliente($id_cliente);
        $this->obj->setNombre($nombre);
        $this->obj->setNitCi($nit_ci);
        $this->obj->setEmpresa($empresa);
        $this->obj->setTelefono($telefono);
        $this->obj->setCorreo($correo);
        $this->obj->setDireccion($direccion);
        $this->obj->setCiudad($ciudad);

        $respuesta = $this->obj->Modificar();
        if ($respuesta) {
            return true;
        } else {
            echo 'No se puede modificar el cliente';
            return false;
        }
    }
        
        function EliminarCliente($id_cliente) {
            $this->obj->setIdCliente($id_cliente);
    
            try {
                $respuesta = $this->obj->EliminarCliente();
        
                if ($respuesta) {
                    echo 'Se ha eliminado el cliente';
                } else {
                    echo 'Error. No se pudo eliminar el cliente';
                }
            } catch (Exception $e) {
                // Manejo de excepciones
                echo 'Excepción capturada: ',  $e->getMessage(), "\n";
            }
        }

        public static function CargarTabla() {
            $dCliente = new dCliente(null, null, null, null, null, null, null, null, null);
            return $dCliente->CargarTabla(); 
        }
    
            public function BuscarCliente($nombre) {
                return $this->obj->Buscar($nombre);
            }
    }

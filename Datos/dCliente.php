<?php
include_once 'dConexion.php';

class dCliente {
    private $id_cliente;
    private $nombre;
    private $nit_ci;
    private $empresa;
    private $telefono;
    private $correo;
    private $direccion;
    private $ciudad;
    private $fecha;
    private $estado;

    function __construct($id_cliente = null, $nombre = null, $nit_ci = null, $empresa = null, $telefono = null, $correo = null, $direccion = null, $ciudad = null, $fecha = null, $estado = 1) {
        $this->id_cliente = $id_cliente;
        $this->nombre = $nombre;
        $this->nit_ci = $nit_ci;
        $this->empresa = $empresa;
        $this->telefono = $telefono;    
        $this->correo = $correo;
        $this->direccion = $direccion;
        $this->ciudad = $ciudad;
        $this->fecha = $fecha;
        $this->estado = $estado;
    }

    public function setIdCliente($id_cliente) {
        $this->id_cliente = $id_cliente;
    }

    public function getIdCliente() {
        return $this->id_cliente;
    }
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    public function getNombre() {
        return $this->nombre;
    }

    public function setNitCi($nit_ci) {
        $this->nit_ci = $nit_ci;
    }

    public function getNitCi() {
        return $this->nit_ci;
    }

    public function setEmpresa($empresa) {
        $this->empresa = $empresa;
    }

    public function getEmpresa() {
        return $this->empresa;
    }

    public function setTelefono($telefono) {
        $this->telefono = $telefono;
    }

    public function getTelefono() {
        return $this->telefono;
    }

    public function setCorreo($correo) {
        $this->correo = $correo;
    }

    public function getCorreo() {
        return $this->correo;
    }

    public function setDireccion($direccion) {
        $this->direccion = $direccion;
    }

    public function getDireccion() {
        return $this->direccion;
    }

    public function setCiudad($ciudad) {
        $this->ciudad = $ciudad;
    }

    public function getCiudad() {
        return $this->ciudad;
    }

    
    public function obtenerValoresEnumCiudad() {
        $cone = new dConexion();
        $con = $cone->Conectar();

        $consulta = "SHOW COLUMNS FROM tb_cliente LIKE 'ciudad'";
        $resultado = mysqli_query($con, $consulta);

        if (!$resultado) {
            mysqli_close($con);
            throw new Exception("Error al ejecutar la consulta para obtener valores del ENUM.");
        }

        $fila = mysqli_fetch_array($resultado);
        $tipo = $fila['Type'];
        mysqli_close($con);

        preg_match('/^enum\((.*)\)$/', $tipo, $matches);
        $enum = str_getcsv($matches[1], ',', "'");

        return $enum;
    }

    function Adicionar() {
        $cone = new dConexion();
        $respuesta = true;
        try {
            $con = $cone->Conectar();
            mysqli_begin_transaction($con);

            $valoresCiudad = $this->obtenerValoresEnumCiudad();

            if (!in_array($this->ciudad, $valoresCiudad)) {
                throw new Exception("El valor de ciudad no es válido.");
            }

            date_default_timezone_set('America/Caracas');
            $fecha = date('Y-m-d H:i:s');
            $consulta = "INSERT INTO tb_cliente (nombre, nit_ci, empresa, telefono, correo, direccion, ciudad, fecha, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)";
            $stmt = mysqli_prepare($con, $consulta);
            mysqli_stmt_bind_param($stmt, "sisissss", $this->nombre, $this->nit_ci, $this->empresa, $this->telefono, $this->correo, $this->direccion, $this->ciudad, $fecha);
            $resultado = mysqli_stmt_execute($stmt);

            if (!$resultado) {
                mysqli_rollback($con);
                $respuesta = false;
            } else {
                mysqli_commit($con);
            }
            mysqli_close($con);
        } catch (Exception $exc) {
            try {
                mysqli_close($con);
            } catch (Exception $ex) {
                echo 'Error en el cierre de conexión: ' . $exc->getMessage();
            }
            $respuesta = false;
            echo "Error: " . $exc->getMessage();
        }
        return $respuesta;
    }

    function Modificar() {
        $cone = new dConexion();
        $respuesta = true;
        try {
            $con = $cone->Conectar();
            mysqli_begin_transaction($con);
    
            $valoresCiudad = $this->obtenerValoresEnumCiudad();
    
            if (!in_array($this->ciudad, $valoresCiudad)) {
                throw new Exception("El valor de ciudad no es válido.");
            }
    
            $consulta = "UPDATE tb_cliente SET nombre=?, nit_ci=?, empresa=?, telefono=?, correo=?, direccion=?, ciudad=? WHERE id_cliente=?";
            $stmt = mysqli_prepare($con, $consulta);
            mysqli_stmt_bind_param($stmt, "sisisssi", $this->nombre, $this->nit_ci, $this->empresa, $this->telefono, $this->correo, $this->direccion, $this->ciudad, $this->id_cliente);
            $resultado = mysqli_stmt_execute($stmt);
    
            if (!$resultado) {
                mysqli_rollback($con);
                $respuesta = false;
            } else {
                mysqli_commit($con);
            }
    
            mysqli_stmt_close($stmt);
            mysqli_close($con);
        } catch (Exception $exc) {
            mysqli_rollback($con);
            mysqli_close($con);
            echo 'Error en la operación: ' . $exc->getMessage();
            $respuesta = false;
        }
        return $respuesta;
    }

    function EliminarCliente() {
        $cone = new dConexion();
        $respuesta = true;
    
        try {
            $con = $cone->Conectar();
            mysqli_begin_transaction($con);
            $consulta = "CALL ELIMINARCLIENTE(?)";
            $stmt = mysqli_prepare($con, $consulta);
            mysqli_stmt_bind_param($stmt, "i", $this->id_cliente);
            $resultado = mysqli_stmt_execute($stmt);
    
            if (!$resultado) {
                mysqli_rollback($con);
                $respuesta = false;
            } else {
                mysqli_commit($con);
            }
    
            mysqli_stmt_close($stmt);
            mysqli_close($con);
        } catch (Exception $exc) {
            mysqli_rollback($con);
            mysqli_close($con);
            echo 'Error en la operación: ' . $exc->getMessage();
            $respuesta = false;
        }
        return $respuesta;
    }

    public static function CargarTabla() {
        $cone = new dConexion();
        try {
            $con = $cone->Conectar();
            $consulta = "SELECT * FROM tb_cliente where estado = 1";
           // $consulta = "call CARGARTABLA()";
            $resultado = mysqli_query($con, $consulta);

            $usuario = array();

            while ($fila = mysqli_fetch_assoc($resultado)) {
                $usuario[] = $fila;
            }

            mysqli_close($con);
            return $usuario; 
        } catch (Exception $exc) {
            echo 'Error al obtener personas: '.$exc->getMessage();
            return array(); 
        }
    }
    
    function Buscar($nombre) {
        $cone = new dConexion();
        try {
            $con = $cone->Conectar();
            //$consulta = "SELECT * FROM tb_cliente WHERE nombre LIKE ? OR nit_ci LIKE ?";
            $consulta = "SELECT * FROM tb_cliente WHERE (nombre LIKE ? OR nit_ci LIKE ?) AND estado = 1";
            $stmt = mysqli_prepare($con, $consulta);
            $param = '%' . $nombre . '%';
            $param_codigo = $nombre . '%';
            mysqli_stmt_bind_param($stmt, "ss", $param, $param_codigo);
            mysqli_stmt_execute($stmt);
            $resultado = mysqli_stmt_get_result($stmt);
    
            $clientes = array();
            while ($fila = mysqli_fetch_assoc($resultado)) {
                $clientes[] = $fila;
            }
    
            mysqli_stmt_close($stmt);
            mysqli_close($con);
    
            return $clientes;
        } catch (Exception $exc) {
            echo 'Error al buscar cliente: ' . $exc->getMessage();
            return array(); 
        }
    }
}

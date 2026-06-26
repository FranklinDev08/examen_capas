<?php

class dConexion {
    private $servidor;
    private $usuario;
    private $clave;
    private $basedatos;
    private $puerto;
    private $con; 
    
    public function __construct() {
        $this->servidor = 'localhost';
        $this->usuario = 'root';
        $this->clave = '';
        $this->basedatos = 'examen_capas';
        $this->puerto = '3366'; 
    }
    
    public function Conectar() {
        $this->con = new mysqli($this->servidor, $this->usuario, $this->clave, $this->basedatos, $this->puerto);
        
        if ($this->con->connect_error) {
            error_log('Fallo de conexión BD: ' . $this->con->connect_error);
            throw new Exception('Error interno del sistema: No se pudo establecer comunicación con el almacenamiento de datos.');
        }

        $this->con->set_charset("utf8mb4");

        return $this->con;
    }
    
    public function Cerrar() {
        if ($this->con) {
            $this->con->close();
        }
    }

    public function Ejecutar($sql) {
        
        if (!$this->con) {
            $this->Conectar();
        }

        $resultado = $this->con->query($sql);
        
        if (!$resultado) {
            error_log('Error SQL Ejecutado: ' . $this->con->error . ' -> Consulta: ' . $sql);
            throw new Exception('Error en la transacción: La operación no pudo ser procesada de forma segura.');
        }
        return $resultado;
    }
}
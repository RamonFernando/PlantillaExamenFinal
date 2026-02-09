<?php
    class Inscripcion {

        // Atributos
        private $id;
        private $nombre;

        private $edad;
        private $actividad = array("pintura", "musica", "robotica");
        private $precioPagado;

        // Constructor
        public function __construct($id, $nombre, $edad, $actividad, $precioPagado) {
            $this->id = $id;
            $this->nombre = $nombre;
            $this->edad = $edad;
            $this->actividad = $actividad;
            $this->precioPagado = $precioPagado;

            
        }

        // Métodos getters
        public function getId() {
            return $this->id;
        }

        public function getNombre() {
            return $this->nombre;
        }

        public function getEdad() {
            return $this->edad;
        }

        public function getActividad() {
            return $this->actividad;
        }

        public function getPrecioPagado() {
            return $this->precioPagado;
        }
    }
?>
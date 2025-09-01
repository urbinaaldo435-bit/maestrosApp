<?php

class Maestro {
    public $id;
    public $nombre;
    public $apellido;
    public $edad;
    public $foto;
    public $grado;
    public $telefono;

    private static $dataFile = __DIR__ . '/../data/maestros.json';

    public function __construct($data) {
        $this->id = $data['id'];
        $this->nombre = $data['nombre'];
        $this->apellido = $data['apellido'];
        $this->edad = $data['edad'];
        $this->foto = $data['foto'];
        $this->grado = $data['grado'];
        $this->telefono = $data['telefono'];
    }

    public static function all() {
        if(!file_exists(self::$dataFile)) return [];
        $json = file_get_contents(self::$dataFile);
        $data = json_decode($json, true);
        $maestros = [];
        if($data){
            foreach ($data as $item) {
                $maestros[] = new Maestro($item);
            }
        }
        return $maestros;
    }

    public static function find($id) {
        $maestros = self::all();
        foreach ($maestros as $m) {
            if ($m->id == $id) return $m;
        }
        return null;
    }

    public static function search($keyword) {
        $maestros = self::all();
        $results = [];
        foreach ($maestros as $m) {
            if (stripos($m->nombre, $keyword) !== false || stripos($m->apellido, $keyword) !== false) {
                $results[] = $m;
            }
        }
        return $results;
    }
}

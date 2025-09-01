<?php
require_once __DIR__ . '/../models/Maestro.php';

class MaestroController {

    public function listar() {
        $maestros = Maestro::all();
        include __DIR__ . '/../views/layout.php';
    }

    public function detalle($id) {
        $maestro = Maestro::find($id);
        include __DIR__ . '/../views/layout.php';
    }

    public function buscar($keyword) {
        $resultados = Maestro::search($keyword);
        include __DIR__ . '/../views/layout.php';
    }

    public function crear() {
        $crear = true;
        include __DIR__ . '/../views/layout.php';
    }

    public function guardar() {
        $maestros = Maestro::all();

        $nombreFoto = '';
        if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
            $nombreFoto = 'assets/images/' . time() . '_' . $_FILES['foto']['name'];
            move_uploaded_file($_FILES['foto']['tmp_name'], $nombreFoto);
        }

        $nuevo = [
            'id' => count($maestros) + 1,
            'nombre' => $_POST['nombre'],
            'apellido' => $_POST['apellido'],
            'edad' => $_POST['edad'],
            'foto' => $nombreFoto,
            'grado' => $_POST['grado'],
            'telefono' => $_POST['telefono']
        ];

        $maestros[] = $nuevo;

        file_put_contents(__DIR__ . '/../data/maestros.json', json_encode($maestros, JSON_PRETTY_PRINT));

        header("Location: index.php");
    }

    public function editar($id) {
        $maestro = Maestro::find($id);
        if(!$maestro){
            header("Location: index.php");
            exit;
        }
        $editar = true;
        include __DIR__ . '/../views/layout.php';
    }

    public function actualizar() {
        $maestros = Maestro::all();
        $id = $_POST['id'];

        foreach($maestros as &$m){
            if($m->id == $id){
                $m->nombre = $_POST['nombre'];
                $m->apellido = $_POST['apellido'];
                $m->edad = $_POST['edad'];
                $m->grado = $_POST['grado'];
                $m->telefono = $_POST['telefono'];

                if(isset($_FILES['foto']) && $_FILES['foto']['error'] == 0){
                    $nombreFoto = 'assets/images/' . time() . '_' . $_FILES['foto']['name'];
                    move_uploaded_file($_FILES['foto']['tmp_name'], $nombreFoto);
                    $m->foto = $nombreFoto;
                }
                break;
            }
        }
        file_put_contents(__DIR__ . '/../data/maestros.json', json_encode($maestros, JSON_PRETTY_PRINT));
        header("Location: index.php");
    }

    public function eliminar($id) {
        $maestros = Maestro::all();
        foreach($maestros as $key => $m){
            if($m->id == $id){
                if(file_exists($m->foto)) unlink($m->foto);
                unset($maestros[$key]);
                break;
            }
        }
        $maestros = array_values($maestros);
        file_put_contents(__DIR__ . '/../data/maestros.json', json_encode($maestros, JSON_PRETTY_PRINT));
        header("Location: index.php");
    }
}

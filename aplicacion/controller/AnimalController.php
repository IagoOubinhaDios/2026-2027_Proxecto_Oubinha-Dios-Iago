<?php
namespace controller;

use core\Request;
use core\Response;
use model\AnimalModel;
use model\EnfermedadModel;
use model\AnimalEnfermedadModel;
use model\RefugioModel;
use model\vo\AnimalVo;
use model\EstadosAnimalModel;
use Exception;

class AnimalController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    public function index()
    {
        try {

            $filters = [
                'id_animal' => $_GET['id_animal'] ?? null,
                'nombre' => $_GET['nombre'] ?? null,
                'raza' => $_GET['raza'] ?? null,
                'peso_min' => $_GET['peso_min'] ?? null,
                'peso_max' => $_GET['peso_max'] ?? null,
                'tamano_min' => $_GET['tamano_min'] ?? null,
                'tamano_max' => $_GET['tamano_max'] ?? null,
                'edad_min' => $_GET['edad_min'] ?? null,
                'edad_max' => $_GET['edad_max'] ?? null,
                'id_estado' => $_GET['id_estado'] ?? null,
                'id_refugio' => $_GET['id_refugio'] ?? null,
                'especie' => $_GET['especie'] ?? null,
                'sexo' => $_GET['sexo'] ?? null,
            ];

            $animales = AnimalModel::getFilter($filters);

            $refugios = RefugioModel::getFilter();

            $estados = EstadosAnimalModel::get();

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'animales',
                    'animales' => $animales,
                    'refugios' => $refugios,
                    'estados' => $estados
                ]
            );

        } catch (\Throwable $th) {

            error_log("AnimalController->index() " . $th->getMessage());

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'animales',
                    'animales' => [],
                    'refugios' => [],
                    'estados' => [],
                    'errores' => [
                        'Error al mostrar animales'
                    ]
                ]
            );
        }
    }

    public function show(int $idAnimal)
    {
        try {

            $animal = AnimalModel::getById($idAnimal);

            $refugios = RefugioModel::getFilter();

            $estados = EstadosAnimalModel::get();

            $enfermedades = EnfermedadModel::getFilter();

            $enfermedades_animal =
                AnimalEnfermedadModel::getEnfermedadesByAnimal($idAnimal);

            if (!$animal) {

                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'animales',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'errores' => [
                            'Animal no encontrado'
                        ]
                    ]
                );

                return;
            }

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'animal',
                    'animal' => $animal,
                    'refugios' => $refugios,
                    'estados' => $estados,
                    'enfermedades' => $enfermedades,
                    'enfermedades_animal' => $enfermedades_animal
                ]
            );

        } catch (\Throwable $th) {

            error_log("AnimalController->show() " . $th->getMessage());

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'animal',
                    'animal' => AnimalModel::getById($idAnimal),
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get(),
                    'enfermedades' => EnfermedadModel::getFilter(),
                    'enfermedades_animal' => AnimalEnfermedadModel::getEnfermedadesByAnimal($idAnimal),
                    'errores' => [
                        $th->getMessage()
                    ]
                ]
            );
        }
    }

    public function create()
    {
        try {

            $this->vista->showView(
                "formulario",
                [
                    'tipo' => 'animal',
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get()
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "AnimalController->create(): "
                . $th->getMessage()
            );

            $this->vista->showView(
                "formulario",
                [
                    'tipo' => 'animal',
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get(),
                    'errores' => [
                        $th->getMessage()
                    ]
                ]
            );
        }
    }

    public function store()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            /*
            |--------------------------------------------------------------------------
            | FOTO
            |--------------------------------------------------------------------------
            */

            $fotografia = null;

            if (
                isset($_FILES['fotografia']) &&
                $_FILES['fotografia']['error'] === UPLOAD_ERR_OK
            ) {

                $nombreTmp =
                    $_FILES['fotografia']['tmp_name'];

                $nombreArchivo =
                    time() . "_" .
                    basename($_FILES['fotografia']['name']);

                $rutaDestino =
                    __DIR__ .
                    "/../uploads/animales/" .
                    $nombreArchivo;

                if (
                    move_uploaded_file(
                        $nombreTmp,
                        $rutaDestino
                    )
                ) {

                    // guardar SOLO animales/foto.jpg
                    $fotografia =
                        "animales/" . $nombreArchivo;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | DATOS
            |--------------------------------------------------------------------------
            */

            $nombre = trim($_POST['nombre'] ?? '');

            $especie = trim($_POST['especie'] ?? '');

            $raza = trim($_POST['raza'] ?? '');

            $sexo = trim($_POST['sexo'] ?? '');

            $edad = (int) ($_POST['edad'] ?? 0);

            $tamano = trim($_POST['tamano'] ?? '');

            $peso = (float) ($_POST['peso'] ?? 0);

            $descripcion = trim($_POST['descripcion'] ?? '');

            $id_estado = (int) ($_POST['id_estado'] ?? 0);

            if ($_SESSION['usuario']['tipo'] === 3) {
                $id_refugio = (int) $_SESSION['usuario']['id_refugio'];
            } else {
                $id_refugio = (int) ($_POST['id_refugio'] ?? 0);
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDACIONES
            |--------------------------------------------------------------------------
            */

            if ($nombre === '')
                $errores[] = 'Nombre vacío';

            if ($especie === '')
                $errores[] = 'Especie vacía';

            if ($raza === '')
                $errores[] = 'Raza vacía';

            if ($sexo === '')
                $errores[] = 'Sexo vacío';

            if ($edad <= 0)
                $errores[] = 'Edad inválida';

            if ($tamano === '')
                $errores[] = 'Tamaño vacío';

            if ($peso <= 0)
                $errores[] = 'Peso inválido';

            if ($id_estado <= 0)
                $errores[] = 'Estado inválido';

            if ($id_refugio <= 0)
                $errores[] = 'Refugio inválido';

            if (!empty($errores)) {

                $this->vista->showView(
                    "formulario",
                    [
                        'tipo' => 'animal',
                        'errores' => $errores,
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get()
                    ]
                );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | VO
            |--------------------------------------------------------------------------
            */

            $animal = new AnimalVo(
                null,
                $nombre,
                $especie,
                $raza,
                $sexo,
                $edad,
                $tamano,
                $peso,
                $descripcion,
                $id_estado,
                date('Y-m-d H:i:s'),
                $fotografia,
                $id_refugio
            );

            /*
            |--------------------------------------------------------------------------
            | INSERT
            |--------------------------------------------------------------------------
            */

            if (!AnimalModel::add($animal)) {

                $this->vista->showView("formulario", ['tipo' => 'animal', 'errores' => ['Error al añadir animal']]);

            } else {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'animales',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'success' => 'Animal ' . $animal->getNombre() . ' insertado correctamente'
                    ]
                );
            }

        } else {

            $this->vista->showView(
                "formulario",
                [
                    'tipo' => 'animal',
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get()
                ]
            );
        }
    }

    public function update(int $idAnimal)
    {
        try {

            $animalActual = AnimalModel::getById($idAnimal);
            $fotografia = $animalActual->getFotografia();

            if (
                isset($_FILES['fotografia']) &&
                $_FILES['fotografia']['error'] === UPLOAD_ERR_OK
            ) {

                $nombreTmp = $_FILES['fotografia']['tmp_name'];

                $nombreArchivo =
                    time() . "_" .
                    basename($_FILES['fotografia']['name']);

                $rutaDestino =
                    __DIR__ .
                    "/../uploads/animales/" .
                    $nombreArchivo;

                if (move_uploaded_file($nombreTmp, $rutaDestino)) {
                    $fotografia = $nombreArchivo;
                }
            }

            $animal = new AnimalVo();

            $animal
                ->setIdAnimal($idAnimal)
                ->setNombre(trim($_POST['nombre']))
                ->setEspecie(trim($_POST['especie']))
                ->setRaza(trim($_POST['raza']))
                ->setSexo(trim($_POST['sexo']))
                ->setEdad((int) $_POST['edad'])
                ->setTamano((float) $_POST['tamano'])
                ->setPeso((float) $_POST['peso'])
                ->setDescripcion(trim($_POST['descripcion']))
                ->setIdEstado((int) $_POST['id_estado'])
                ->setFechaPublicacion(date('Y-m-d H:i:s'))
                ->setFotografia($fotografia)
                ->setIdRefugio((int) $_POST['id_refugio']);

            $ok = AnimalModel::update($animal);

            if ($ok) {

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'animal',
                        'animal' => AnimalModel::getById($idAnimal),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'enfermedades' => EnfermedadModel::getFilter(),
                        'enfermedades_animal' =>
                            AnimalEnfermedadModel::getEnfermedadesByAnimal($idAnimal),
                        'success' => 'Animal modificado correctamente'
                    ]
                );

                exit;
            }

            $this->vista->showView("detalle", ['tipo' => 'animal', 'errores' => ['No se pudo modificar el animal']]);

        } catch (\Throwable $th) {

            error_log(
                "AnimalController->update(): " .
                $th->getMessage()
            );

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'animal',
                    'animal' => AnimalModel::getById($idAnimal),
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get(),
                    'enfermedades' => EnfermedadModel::getFilter(),
                    'enfermedades_animal' =>
                        AnimalEnfermedadModel::getEnfermedadesByAnimal($idAnimal),
                    'errores' => [
                        $th->getMessage()
                    ]
                ]
            );
        }
    }

    public function destroy(int $id)
    {
        try {

            $errores = [];

            if ($id <= 0) {

                $errores[] = "ID de animal inválido";

                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'animales',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'errores' => $errores
                    ]
                );

                return;
            }

            if (AnimalModel::delete($id)) {

                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'animales',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'success' => 'Animal eliminado correctamente'
                    ]
                );

                return;
            }

            $errores[] = "No se pudo eliminar el animal";

            $animal = AnimalModel::getById($id);

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'animal',
                    'animal' => $animal,
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get(),
                    'enfermedades' => EnfermedadModel::getFilter(),
                    'enfermedades_animal' => AnimalEnfermedadModel::getEnfermedadesByAnimal($id),
                    'errores' => $errores
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "AnimalController->destroy(): " .
                $th->getMessage()
            );

            $animal = AnimalModel::getById($id);

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'animal',
                    'animal' => $animal,
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get(),
                    'enfermedades' => EnfermedadModel::getFilter(),
                    'enfermedades_animal' => AnimalEnfermedadModel::getEnfermedadesByAnimal($id),
                    'errores' => [
                        $th->getMessage()
                    ]
                ]
            );
        }
    }
}
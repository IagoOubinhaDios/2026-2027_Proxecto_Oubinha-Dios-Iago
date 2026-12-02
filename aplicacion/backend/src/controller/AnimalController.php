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

    public function index(): void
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
                'sexo' => $_GET['sexo'] ?? null
            ];

            $animales = AnimalModel::getFilter($filters);

            // Petición AJAX
            if (($_GET['ajax'] ?? '') === '1') {

                header('Content-Type: application/json; charset=utf-8');

                if ($animales === null) {

                    http_response_code(500);

                    echo json_encode([
                        'error' => 'No se pudieron obtener los animales'
                    ]);

                    return;
                }

                $datos = [];

                foreach ($animales as $animal) {

                    $datos[] = [
                        'id_animal' => $animal->getIdAnimal(),
                        'nombre' => $animal->getNombre(),
                        'especie' => $animal->getEspecie(),
                        'raza' => $animal->getRaza(),
                        'edad' => $animal->getEdad(),
                        'sexo' => $animal->getSexo(),
                        'fotografia' => $animal->getFotografia()
                    ];

                }

                echo json_encode($datos, JSON_UNESCAPED_UNICODE);

                return;
            }

            // Navegación normal
            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'animal',
                    'animales' => $animales ?? [],
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get()
                ]
            );

        } catch (\Throwable $th) {

            error_log('AnimalController->index() ' . $th->getMessage());

            if (($_GET['ajax'] ?? '') === '1') {

                http_response_code(500);

                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'error' => 'Error al cargar los animales'
                ]);

                return;
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'animal',
                    'animales' => [],
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get(),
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
                    'listado',
                    [
                        'tipo' => 'animal',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => $refugios,
                        'estados' => $estados,
                        'errores' => [
                            'Animal no encontrado'
                        ]
                    ]
                );

                return;
            }

            $this->vista->showView(
                'detalle',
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

            error_log('AnimalController->show() ' . $th->getMessage());

            $this->vista->showView(
                'detalle',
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

    public function create()
    {
        try {

            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'animal',
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get()
                ]
            );

        } catch (\Throwable $th) {

            error_log('AnimalController->create(): ' . $th->getMessage());

            $this->vista->showView(
                'formulario',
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

    public function store(): void
    {
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        $errores = [];

        try {

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'animal',
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get()
                    ]
                );

                return;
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

            if ((int) ($_SESSION['usuario']['tipo'] ?? 0) === 3) {

                $id_refugio = (int) $_SESSION['usuario']['id_refugio'];

            } else {

                $id_refugio = (int) ($_POST['id_refugio'] ?? 0);

            }

            /*
            |--------------------------------------------------------------------------
            | VALIDACIONES
            |--------------------------------------------------------------------------
            */

            if ($nombre === '') {
                $errores[] = 'Nombre vacío';
            }

            if ($especie === '') {
                $errores[] = 'Especie vacía';
            }

            if ($raza === '') {
                $errores[] = 'Raza vacía';
            }

            if ($sexo === '') {
                $errores[] = 'Sexo vacío';
            }

            if ($edad <= 0) {
                $errores[] = 'Edad inválida';
            }

            if ($tamano === '') {
                $errores[] = 'Tamaño vacío';
            }

            if ($peso <= 0) {
                $errores[] = 'Peso inválido';
            }

            if ($id_estado <= 0) {
                $errores[] = 'Estado inválido';
            }

            if ($id_refugio <= 0) {
                $errores[] = 'Refugio inválido';
            }

            if (!empty($errores)) {

                if ($esAjax) {

                    http_response_code(422);

                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'errors' => $errores
                    ], JSON_UNESCAPED_UNICODE);

                    return;
                }

                $this->vista->showView(
                    'formulario',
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
            | FOTOGRAFÍA
            |--------------------------------------------------------------------------
            */

            $fotografia = null;

            if (
                isset($_FILES['fotografia']) &&
                $_FILES['fotografia']['error'] === UPLOAD_ERR_OK
            ) {

                $nombreTmp = $_FILES['fotografia']['tmp_name'];

                $nombreArchivo = time() . '_' .
                    basename($_FILES['fotografia']['name']);

                $directorio = dirname(__DIR__, 2) . '/uploads/animales/';

                if (!is_dir($directorio)) {
                    mkdir($directorio, 0755, true);
                }

                $rutaDestino = $directorio . $nombreArchivo;

                if (move_uploaded_file($nombreTmp, $rutaDestino)) {

                    $fotografia = $nombreArchivo;

                }

            } elseif (
                isset($_FILES['fotografia']) &&
                $_FILES['fotografia']['error'] !== UPLOAD_ERR_NO_FILE
            ) {

                throw new Exception('No se pudo subir la fotografía');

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

                if ($esAjax) {

                    http_response_code(500);

                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'error' => 'No se pudo crear el animal'
                    ], JSON_UNESCAPED_UNICODE);

                    return;
                }

                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'animal',
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'errores' => [
                            'No se pudo crear el animal'
                        ]
                    ]
                );

                return;
            }

            $_SESSION['flash_success'] =
                'Animal ' . $animal->getNombre() . ' insertado correctamente';

            if ($esAjax) {

                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => true,
                    'redirect' => '/animales'
                ], JSON_UNESCAPED_UNICODE);

                return;
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'animal',
                    'animales' => AnimalModel::getFilter(),
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get()
                ]
            );

        } catch (\Throwable $th) {

            error_log('AnimalController->store() ' . $th->getMessage());

            if ($esAjax) {

                http_response_code(500);

                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => false,
                    'error' => 'Error al crear el animal'
                ], JSON_UNESCAPED_UNICODE);

                return;
            }

            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'animal',
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get(),
                    'errores' => [
                        'Error al crear el animal'
                    ]
                ]
            );
        }
    }

    public function update(int $idAnimal)
    {
        $animalActual = null;
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        try {
            $animalActual = AnimalModel::getById($idAnimal);

            if (!$animalActual) {

                if ($esAjax) {
                    http_response_code(404);
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'error' => 'Animal no encontrado'
                    ], JSON_UNESCAPED_UNICODE);

                    return;
                }

                $this->vista->showView(
                'listado', 
                [
                    'tipo' => 'animal',
                    'animales' => AnimalModel::getFilter(),
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get(),
                    'errores' => ['Animal no encontrado']
                ]);

                return;
            }

            // Conservar la fotografía actual si no se selecciona otra
            $fotografia = $animalActual->getFotografia();

            if (
                isset($_FILES['fotografia']) &&
                $_FILES['fotografia']['error'] === UPLOAD_ERR_OK
            ) {
                $nombreTmp = $_FILES['fotografia']['tmp_name'];

                $nombreArchivo = time() . '_' .
                    basename($_FILES['fotografia']['name']);

                $directorio = dirname(__DIR__, 2) . '/uploads/animales/';

                if (!is_dir($directorio)) {
                    mkdir($directorio, 0755, true);
                }

                $rutaDestino = $directorio . $nombreArchivo;

                if (move_uploaded_file($nombreTmp, $rutaDestino)) {
                    $fotografia = $nombreArchivo;
                }

            } elseif (
                isset($_FILES['fotografia']) &&
                $_FILES['fotografia']['error'] !== UPLOAD_ERR_NO_FILE
            ) {
                throw new Exception('No se pudo subir la fotografía');
            }

            // Crear el animal actualizado
            $animal = new AnimalVo();

            $animal
                ->setIdAnimal($idAnimal)
                ->setNombre(trim($_POST['nombre'] ?? ''))
                ->setEspecie(trim($_POST['especie'] ?? ''))
                ->setRaza(trim($_POST['raza'] ?? ''))
                ->setSexo(trim($_POST['sexo'] ?? ''))
                ->setEdad((int) ($_POST['edad'] ?? 0))
                ->setTamano(trim($_POST['tamano'] ?? ''))
                ->setPeso((float) ($_POST['peso'] ?? 0))
                ->setDescripcion(trim($_POST['descripcion'] ?? ''))
                ->setIdEstado((int) ($_POST['id_estado'] ?? 0))
                ->setFechaPublicacion($animalActual->getFechaPublicacion())
                ->setFotografia($fotografia)
                ->setIdRefugio($animalActual->getIdRefugio());

            // Actualizar en la base de datos
            if (!AnimalModel::update($animal)) {

                if ($esAjax) {
                    http_response_code(500);
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'error' => 'No se pudo actualizar el animal'
                    ], JSON_UNESCAPED_UNICODE);

                    return;
                }

                $this->vista->showView('detalle', [
                    'tipo' => 'animal',
                    'animal' => $animalActual,
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get(),
                    'enfermedades' => EnfermedadModel::getFilter(),
                    'enfermedades_animal' =>
                        AnimalEnfermedadModel::getEnfermedadesByAnimal($idAnimal),
                    'errores' => ['No se pudo modificar el animal']
                ]);

                return;
            }

            // Respuesta AJAX
            if ($esAjax) {
                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => true,
                    'message' => 'Animal modificado correctamente',
                    'nombre' => $animal->getNombre(),
                    'fotografia' => $animal->getFotografia()
                ], JSON_UNESCAPED_UNICODE);

                return;
            }

            // Navegación normal
            $this->vista->showView('detalle', [
                'tipo' => 'animal',
                'animal' => AnimalModel::getById($idAnimal),
                'refugios' => RefugioModel::getFilter(),
                'estados' => EstadosAnimalModel::get(),
                'enfermedades' => EnfermedadModel::getFilter(),
                'enfermedades_animal' =>
                    AnimalEnfermedadModel::getEnfermedadesByAnimal($idAnimal),
                'success' => 'Animal modificado correctamente'
            ]);

        } catch (\Throwable $th) {
            error_log('AnimalController->update() ' . $th->getMessage());

            if ($esAjax) {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => false,
                    'error' => 'Error al actualizar el animal'
                ], JSON_UNESCAPED_UNICODE);

                return;
            }

            $this->vista->showView('detalle', [
                'tipo' => 'animal',
                'animal' => $animalActual,
                'refugios' => RefugioModel::getFilter(),
                'estados' => EstadosAnimalModel::get(),
                'enfermedades' => EnfermedadModel::getFilter(),
                'enfermedades_animal' =>
                    AnimalEnfermedadModel::getEnfermedadesByAnimal($idAnimal),
                'errores' => ['Error al modificar el animal']
            ]);
        }
    }

    public function destroy(int $id): void
    {
        $esAjax = ($_GET['ajax'] ?? '') === '1';

        try {

            if ($id <= 0) {

                if ($esAjax) {

                    http_response_code(400);

                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'error' => 'ID de animal inválido'
                    ]);

                    return;
                }

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'animal',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'errores' => [
                            'ID de animal inválido'
                        ]
                    ]
                );

                return;
            }

            if (!AnimalModel::delete($id)) {

                if ($esAjax) {

                    http_response_code(500);

                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'error' => 'No se pudo eliminar el animal'
                    ]);

                    return;
                }

                $animal = AnimalModel::getById($id);

                $this->vista->showView(
                    'detalle',
                    [
                        'tipo' => 'animal',
                        'animal' => $animal,
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'enfermedades' => EnfermedadModel::getFilter(),
                        'enfermedades_animal' =>
                            AnimalEnfermedadModel::getEnfermedadesByAnimal($id),
                        'errores' => [
                            'No se pudo eliminar el animal'
                        ]
                    ]
                );

                return;
            }

            // Mensaje para el listado
            $_SESSION['flash_success'] = 'Animal eliminado correctamente';

            if ($esAjax) {

                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => true,
                    'redirect' => '/animales'
                ], JSON_UNESCAPED_UNICODE);

                return;
            }

            // Navegación normal
            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'animal',
                    'animales' => AnimalModel::getFilter(),
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get()
                ]
            );

        } catch (\Throwable $th) {

            error_log('AnimalController->destroy() ' . $th->getMessage());

            if ($esAjax) {

                http_response_code(500);

                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => false,
                    'error' => 'Error al eliminar el animal'
                ]);

                return;
            }

            $animal = AnimalModel::getById($id);

            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'animal',
                    'animal' => $animal,
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get(),
                    'enfermedades' => EnfermedadModel::getFilter(),
                    'enfermedades_animal' =>
                        AnimalEnfermedadModel::getEnfermedadesByAnimal($id),
                    'errores' => [
                        $th->getMessage()
                    ]
                ]
            );
        }
    }
}

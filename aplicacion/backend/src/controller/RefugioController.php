<?php

namespace controller;

use core\Request;
use model\RefugioModel;
use model\vo\RefugioVo;

class RefugioController extends Controller
{
    private Request $request;

    public function __construct(Request $request)
    {
        parent::__construct();
        $this->request = $request;
    }

    /*
    |--------------------------------------------------------------------------
    | GET /refugios
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        try {

            $filters = [
                'nombre' => $_GET['nombre'] ?? null,
                'ciudad' => $_GET['ciudad'] ?? null,
                'provincia' => $_GET['provincia'] ?? null,
                'comunidad' => $_GET['comunidad'] ?? null
            ];

            $refugios = RefugioModel::getFilter($filters);

            if ($refugios === null) {
                $refugios = [];
            }

            // Respuesta AJAX
            if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {

                $resultado = [];

                foreach ($refugios as $refugio) {
                    $resultado[] = [
                        'id_refugio' => $refugio->getIdRefugio(),
                        'nombre' => $refugio->getNombre(),
                        'ciudad' => $refugio->getCiudad(),
                        'provincia' => $refugio->getProvincia(),
                        'comunidad' => $refugio->getComunidad(),
                        'telefono' => $refugio->getTelefono(),
                        'email' => $refugio->getEmail(),
                        'fotografia' => $refugio->getFotografia()
                    ];
                }

                header('Content-Type: application/json; charset=utf-8');
                echo json_encode($resultado);
                exit;
            }

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'refugio',
                    'refugios' => $refugios
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "RefugioController->index(): "
                . $th->getMessage()
            );

            if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'error' => 'Error al filtrar los refugios'
                ]);

                exit;
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET /refugios/{id_refugio}
    |--------------------------------------------------------------------------
    */

    public function show(int $id_refugio)
    {
        try {

            $data = RefugioModel::get($id_refugio);

            if ($data !== null) {

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'refugio',
                        'refugio' => $data['refugio'],
                        'total_animales' => $data['total_animales']
                    ]
                );

            } else {

                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'refugio',
                        'refugios' => RefugioModel::getFilter(),
                        'errores' => ['Refugio no encontrado']
                    ]
                );
            }

        } catch (\Throwable $th) {

            error_log(
                "RefugioController->show(): "
                . $th->getMessage()
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | POST /refugios
    |--------------------------------------------------------------------------
    */

    public function add()
    {
        try {

            $this->vista->showView(
                "formulario",
                ['tipo' => 'refugio']
            );

        } catch (\Throwable $th) {

            error_log(
                "RefugioController->add(): "
                . $th->getMessage()
            );

            $this->vista->showView(
                "formulario",
                [
                    'tipo' => 'refugio',
                    'errores' => [
                        'Error al intentar abrir formulario'
                    ]
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | POST /refugios - CREAR
    |--------------------------------------------------------------------------
    */

    public function store()
    {
        try {

            $ajax = isset($_POST['ajax']) && $_POST['ajax'] === '1';

            $errores = [];

            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $direccion = trim($_POST['direccion'] ?? '');
            $ciudad = trim($_POST['ciudad'] ?? '');
            $provincia = trim($_POST['provincia'] ?? '');
            $comunidad = trim($_POST['comunidad'] ?? '');

            /*
            |--------------------------------------------------------------------------
            | VALIDACIONES
            |--------------------------------------------------------------------------
            */

            if ($nombre === '') {
                $errores[] = 'Nombre vacío';
            }

            if (
                $email === '' ||
                !filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {
                $errores[] = 'Email inválido';
            }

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
                $nombreTmp = $_FILES['fotografia']['tmp_name'];

                $nombreArchivo =
                    time() . "_" .
                    basename($_FILES['fotografia']['name']);

                // Ruta física: backend/uploads/refugios/
                $directorio =
                    dirname(__DIR__, 2) . "/uploads/refugios/";

                if (!is_dir($directorio)) {
                    mkdir($directorio, 0755, true);
                }

                $rutaDestino = $directorio . $nombreArchivo;

                if (move_uploaded_file($nombreTmp, $rutaDestino)) {
                    $fotografia = $nombreArchivo;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | ERRORES DE VALIDACIÓN
            |--------------------------------------------------------------------------
            */

            if (!empty($errores)) {

                if ($ajax) {
                    http_response_code(400);
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'errors' => $errores
                    ]);

                    exit;
                }

                $this->vista->showView(
                    "formulario",
                    [
                        'tipo' => 'refugio',
                        'errores' => $errores
                    ]
                );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | VO
            |--------------------------------------------------------------------------
            */

            $refugio = new RefugioVo(
                null,
                $nombre,
                $descripcion,
                $email,
                $telefono,
                $direccion,
                $ciudad,
                $provincia,
                $comunidad,
                date('Y-m-d H:i:s')
            );

            $refugio->setFotografia($fotografia);

            /*
            |--------------------------------------------------------------------------
            | INSERT
            |--------------------------------------------------------------------------
            */

            if (!RefugioModel::add($refugio)) {

                if ($ajax) {
                    http_response_code(500);
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'error' => 'No se pudo añadir el refugio'
                    ]);

                    exit;
                }

                $this->vista->showView(
                    "formulario",
                    [
                        'tipo' => 'refugio',
                        'errores' => ['No se pudo añadir el refugio']
                    ]
                );

            } else {

                if ($ajax) {
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => true,
                        'redirect' => '/refugios'
                    ]);

                    exit;
                }

                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'refugio',
                        'refugios' => RefugioModel::getFilter(),
                        'success' => 'Refugio ' . $refugio->getNombre() . ' insertado correctamente'
                    ]
                );

                exit;
            }

        } catch (\Throwable $th) {

            error_log(
                "RefugioController->store(): "
                . $th->getMessage()
            );

            if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => false,
                    'error' => 'Error al añadir refugio'
                ]);

                exit;
            }

            $this->vista->showView(
                "formulario",
                [
                    'tipo' => 'refugio',
                    'errores' => ['Error al añadir refugio']
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PUT /refugios/{id_refugio}
    |--------------------------------------------------------------------------
    */

    public function update(int $id_refugio)
    {
        try {

            $ajax = isset($_POST['ajax']) && $_POST['ajax'] === '1';

            $refugioActual = RefugioModel::getById($id_refugio);

            if (!$refugioActual) {

                if ($ajax) {
                    http_response_code(404);
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'error' => 'Refugio no encontrado'
                    ]);

                    exit;
                }

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'refugio',
                        'errores' => ['Refugio no encontrado']
                    ]
                );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | FOTO
            |--------------------------------------------------------------------------
            */

            $fotografia = $refugioActual->getFotografia();

            if (
                isset($_FILES['fotografia']) &&
                $_FILES['fotografia']['error'] === UPLOAD_ERR_OK
            ) {
                $nombreTmp = $_FILES['fotografia']['tmp_name'];

                $nombreArchivo =
                    time() . "_" .
                    basename($_FILES['fotografia']['name']);

                // Ruta física: backend/uploads/refugios/
                $directorio =
                    dirname(__DIR__, 2) . "/uploads/refugios/";

                if (!is_dir($directorio)) {
                    mkdir($directorio, 0755, true);
                }

                $rutaDestino = $directorio . $nombreArchivo;

                if (move_uploaded_file($nombreTmp, $rutaDestino)) {
                    $fotografia = $nombreArchivo;
                }
            }

            /*
            |--------------------------------------------------------------------------
            | VO
            |--------------------------------------------------------------------------
            */

            $refugio = new RefugioVo();

            $refugio
                ->setIdRefugio($id_refugio)
                ->setNombre(trim($_POST['nombre'] ?? ''))
                ->setDescripcion(trim($_POST['descripcion'] ?? ''))
                ->setEmail(trim($_POST['email'] ?? ''))
                ->setTelefono(trim($_POST['telefono'] ?? ''))
                ->setDireccion(trim($_POST['direccion'] ?? ''))
                ->setCiudad(trim($_POST['ciudad'] ?? ''))
                ->setProvincia(trim($_POST['provincia'] ?? ''))
                ->setComunidad(trim($_POST['comunidad'] ?? ''))
                ->setFotografia($fotografia);

            /*
            |--------------------------------------------------------------------------
            | UPDATE
            |--------------------------------------------------------------------------
            */

            $ok = RefugioModel::update($refugio);

            if ($ok) {

                if ($ajax) {
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => true,
                        'message' => 'Refugio modificado correctamente',
                        'nombre' => $refugio->getNombre(),
                        'fotografia' => $refugio->getFotografia()
                    ]);

                    exit;
                }

                $data = RefugioModel::get($id_refugio);

                $this->vista->showView(
                    'detalle',
                    [
                        'tipo' => 'refugio',
                        'refugio' => $data['refugio'],
                        'total_animales' => $data['total_animales'],
                        'success' => 'Refugio modificado correctamente'
                    ]
                );

                exit;
            }

            if ($ajax) {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => false,
                    'error' => 'No se pudo modificar el refugio'
                ]);

                exit;
            }

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'refugio',
                    'errores' => ['No se pudo modificar refugio']
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "RefugioController->update(): "
                . $th->getMessage()
            );

            if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => false,
                    'error' => 'Error al modificar refugio'
                ]);

                exit;
            }

            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'refugio',
                    'errores' => ['Error al modificar refugio']
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE /refugios/{id_refugio}
    |--------------------------------------------------------------------------
    */

    public function destroy(int $id_refugio)
    {
        try {

            $ajax = isset($_GET['ajax']) && $_GET['ajax'] === '1';

            if (!RefugioModel::delete($id_refugio)) {

                if ($ajax) {
                    http_response_code(500);
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'error' => 'No se pudo eliminar el refugio'
                    ]);

                    exit;
                }

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'refugio',
                        'errores' => ["No se pudo eliminar"]
                    ]
                );

            } else {

                if ($ajax) {
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => true,
                        'redirect' => '/refugios'
                    ]);

                    exit;
                }

                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'refugio',
                        'refugios' => RefugioModel::getFilter(),
                        "success" => 'Refugio eliminado correctamente'
                    ]
                );
            }

        } catch (\Throwable $th) {

            error_log(
                "RefugioController->destroy(): "
                . $th->getMessage()
            );

            if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => false,
                    'error' => 'Error al eliminar refugio'
                ]);

                exit;
            }

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'refugio',
                    'errores' => ["Error al eliminar"]
                ]
            );
        }
    }
}

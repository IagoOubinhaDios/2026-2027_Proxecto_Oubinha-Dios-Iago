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
                'id_refugio' => $_GET['id_refugio'] ?? null,
                'nombre' => $_GET['nombre'] ?? null,
                'ciudad' => $_GET['ciudad'] ?? null,
                'provincia' => $_GET['provincia'] ?? null,
                'comunidad' => $_GET['comunidad'] ?? null
            ];

            $refugios = RefugioModel::getFilter($filters);

            if ($refugios !== null) {
                $this->vista->showView(
                    "listado",
                    ['tipo' => 'refugios', 'refugios' => $refugios]
                );
            } else {
                $this->vista->showView(
                    "listado",
                    ['tipo' => 'refugios', 'refugios' => [], 'errores' => ['No se pudo encontrar refugios']]
                );
            }

        } catch (\Throwable $th) {

            error_log(
                "RefugioController->index(): "
                . $th->getMessage()
            );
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
                        'tipo' => 'refugios',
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
                "formulario", ['tipo' => 'refugio']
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

    public function store()
    {
        try {

            $errores = [];

            $nombre =
                trim($_POST['nombre'] ?? '');

            $descripcion =
                trim($_POST['descripcion'] ?? '');

            $email =
                trim($_POST['email'] ?? '');

            $telefono =
                trim($_POST['telefono'] ?? '');

            $direccion =
                trim($_POST['direccion'] ?? '');

            $ciudad =
                trim($_POST['ciudad'] ?? '');

            $provincia =
                trim($_POST['provincia'] ?? '');

            $comunidad =
                trim($_POST['comunidad'] ?? '');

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
                !filter_var(
                    $email,
                    FILTER_VALIDATE_EMAIL
                )
            ) {
                $errores[] = 'Email inválido';
            }

            /*
            |--------------------------------------------------------------------------
            | FOTO
            |--------------------------------------------------------------------------
            */

            $fotografia = null;

            if (isset($_FILES['fotografia']) && $_FILES['fotografia']['error'] === UPLOAD_ERR_OK) {
                $nombreTmp = $_FILES['fotografia']['tmp_name'];
                $nombreArchivo = time() . "_" . basename($_FILES['fotografia']['name']);
                $rutaDestino = __DIR__ . "/../uploads/refugios/" . $nombreArchivo;

                if (move_uploaded_file($nombreTmp, $rutaDestino)) {
                    $fotografia = $nombreArchivo;
                }
            }

            if (!empty($errores)) {

                $this->vista->showView(
                    "formulario",
                    ['tipo' => 'refugio', 'errores' => $errores]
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

            $refugio->setFotografia(
                $fotografia
            );

            /*
            |--------------------------------------------------------------------------
            | INSERT
            |--------------------------------------------------------------------------
            */

            if (
                !RefugioModel::add($refugio)
            ) {

                $this->vista->showView(
                    "formulario",
                    ['tipo' => 'refugio', 'errores' => ['No se pudo añadir el refugio']]
                );

            } else {

                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'refugios', 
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

            $this->vista->showView(
                "formulario",
                ['tipo' => 'refugio', 'errores' => ['Error al añadir refugio']]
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

            $refugioActual =
                RefugioModel::getById(
                    $id_refugio
                );

            if (!$refugioActual) {

                $this->vista->showView(
                    "detalle",
                    ['tipo' => 'refugio', 'errores' => ['Refugio no encontrado']]
                );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | FOTO
            |--------------------------------------------------------------------------
            */

            $fotografia =
                $refugioActual->getFotografia();

            if (
                isset($_FILES['fotografia']) &&
                $_FILES['fotografia']['error']
                === UPLOAD_ERR_OK
            ) {

                $nombreTmp =
                    $_FILES['fotografia']['tmp_name'];

                $nombreArchivo =
                    time() . "_" .
                    basename(
                        $_FILES['fotografia']['name']
                    );

                $rutaDestino =
                    __DIR__
                    . "/../uploads/refugios/"
                    . $nombreArchivo;

                if (
                    move_uploaded_file(
                        $nombreTmp,
                        $rutaDestino
                    )
                ) {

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
                ->setIdRefugio(
                    $id_refugio
                )
                ->setNombre(
                    trim($_POST['nombre'] ?? '')
                )
                ->setDescripcion(
                    trim($_POST['descripcion'] ?? '')
                )
                ->setEmail(
                    trim($_POST['email'] ?? '')
                )
                ->setTelefono(
                    trim($_POST['telefono'] ?? '')
                )
                ->setDireccion(
                    trim($_POST['direccion'] ?? '')
                )
                ->setCiudad(
                    trim($_POST['ciudad'] ?? '')
                )
                ->setProvincia(
                    trim($_POST['provincia'] ?? '')
                )
                ->setComunidad(
                    trim($_POST['comunidad'] ?? '')
                )
                ->setFotografia(
                    $fotografia
                );

            $ok = RefugioModel::update($refugio);

            if ($ok) {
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

            $this->vista->showView(
                "detalle",
                ['tipo' => 'refugio', 'errores' => ['No se pudo modificar refugio']]
            );

        } catch (\Throwable $th) {

            error_log(
                "RefugioController->update(): "
                . $th->getMessage()
            );

            $this->vista->showView('detalle', ['tipo' => 'refugio', 'errores' => ['Error al modificar refugio']]);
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

            if (
                !RefugioModel::delete(
                    $id_refugio
                )
            ) {

                $this->vista->showView(
                    "detalle",
                    ['tipo' => 'refugio','errores' => ["No se pudo eliminar"]]
                );

            } else {

                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'refugios',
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

            $this->vista->showView(
                "detalle",
                ['tipo' => 'refugio', 'errores' => ["Error al eliminar"]]
            );
        }
    }
}
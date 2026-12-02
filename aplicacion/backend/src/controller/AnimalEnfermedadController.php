<?php
namespace controller;

use core\Request;
use core\Response;
use model\AnimalEnfermedadModel;
use model\EnfermedadModel;
use model\AnimalModel;
use model\RefugioModel;
use model\EstadosAnimalModel;
use model\vo\AnimalEnfermedadVo;

class AnimalEnfermedadController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    public function show_animal(int $idAnimal)
    {
        try {

            $registros =
                AnimalEnfermedadModel::getEnfermedadesByAnimal(
                    $idAnimal
                );

            Response::json(
                array_map(
                    fn($r) => $r->toArray(),
                    $registros
                ),
                200
            );

        } catch (\Throwable $th) {

            error_log(
                "AnimalEnfermedadController->show_animal() "
                . $th->getMessage()
            );

            Response::serverError();
        }
    }

    public function index(int $idAnimal)
    {
        try {

            $animal = AnimalModel::getById($idAnimal);

            if ($_SESSION['usuario']['tipo'] !== 1 && $_SESSION['usuario']['id_refugio'] !== $animal->getIdRefugio()) {
                $this->vista->showView(
                    'detalle',
                    [
                        'tipo' => 'animal',
                        'animal' => $animal,
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'enfermedades' => EnfermedadModel::getFilter(),
                        'enfermedades_animal' => AnimalEnfermedadModel::getEnfermedadesByAnimal($animal->getIdAnimal()),
                        'errores' => [
                            'No tienes permitido ver las enfermedades de este animal'
                        ]
                    ]
                );
                return;
            }

            $registros =
                AnimalEnfermedadModel::getEnfermedadesByAnimal(
                    $idAnimal
                );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' => $registros,
                    'animal' => $animal
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "AnimalEnfermedadController->index() "
                . $th->getMessage()
            );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' => [],
                    'animal' => $animal,
                    'errores' => [
                        $th->getMessage()
                    ]
                ]
            );
        }
    }

    public function store(int $idAnimal)
    {
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        try {

            $errores = [];

            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                return;
            }

            $animal = AnimalModel::getById($idAnimal);

            if (!$animal) {

                $errores[] = 'Animal no encontrado';

            } else {

                $tipo = (int) ($_SESSION['usuario']['tipo'] ?? 0);
                $idRefugioSesion = (int) ($_SESSION['usuario']['id_refugio'] ?? 0);

                $puedeGestionar = (
                    $tipo === 1 ||
                    (
                        $tipo === 3 &&
                        $idRefugioSesion === (int) $animal->getIdRefugio()
                    )
                );

                if (!$puedeGestionar) {
                    $errores[] = 'No tienes permiso para gestionar las enfermedades de este animal';
                }
            }

            $id_enfermedad = trim($_POST['id_enfermedad'] ?? '');
            $estado = trim($_POST['estado'] ?? '');
            $observaciones = trim($_POST['observaciones'] ?? '');

            if (
                $id_enfermedad === '' ||
                !is_numeric($id_enfermedad)
            ) {
                $errores[] = 'Enfermedad inválida';
            }

            if ($estado === '') {
                $errores[] = 'Estado obligatorio';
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
                        'tipo' => 'enfermedades_animal',
                        'errores' => $errores,
                        'enfermedades' => EnfermedadModel::getFilter(),
                        'id_animal' => $idAnimal
                    ]
                );

                return;
            }

            $vo = new AnimalEnfermedadVo(
                $idAnimal,
                (int) $id_enfermedad,
                date('Y-m-d'),
                $estado,
                $observaciones
            );

            if (!AnimalEnfermedadModel::add($vo)) {

                if ($esAjax) {

                    http_response_code(500);
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'error' => 'No se pudo añadir la enfermedad'
                    ], JSON_UNESCAPED_UNICODE);

                    return;
                }

                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'enfermedades_animal',
                        'errores' => [
                            'No se pudo añadir la enfermedad'
                        ],
                        'enfermedades' => EnfermedadModel::getFilter(),
                        'id_animal' => $idAnimal
                    ]
                );

                return;
            }

            if ($esAjax) {

                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => true,
                    'message' => 'Enfermedad añadida correctamente'
                ], JSON_UNESCAPED_UNICODE);

                return;
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' =>
                        AnimalEnfermedadModel::getEnfermedadesByAnimal(
                            $idAnimal
                        ),
                    'animal' => $animal,
                    'success' => 'Enfermedad añadida correctamente'
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                'AnimalEnfermedadController->store() '
                . $th->getMessage()
            );

            if ($esAjax) {

                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => false,
                    'error' => 'Error al añadir la enfermedad'
                ], JSON_UNESCAPED_UNICODE);

                return;
            }

            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' => EnfermedadModel::getFilter(),
                    'id_animal' => $idAnimal,
                    'errores' => [
                        'Error al añadir la enfermedad'
                    ]
                ]
            );
        }
    }

    public function add(int $id_animal)
    {
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        try {

            if ($id_animal <= 0) {

                if ($esAjax) {

                    http_response_code(422);
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'error' => 'Animal inválido'
                    ], JSON_UNESCAPED_UNICODE);

                    return;
                }

                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'enfermedades_animal',
                        'errores' => ['Animal inválido'],
                        'enfermedades' => []
                    ]
                );

                return;
            }

            $animal = AnimalModel::getById($id_animal);

            if (!$animal) {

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
                    'formulario',
                    [
                        'tipo' => 'enfermedades_animal',
                        'errores' => ['Animal no encontrado'],
                        'enfermedades' => [],
                        'id_animal' => $id_animal
                    ]
                );

                return;
            }

            $tipo = (int) ($_SESSION['usuario']['tipo'] ?? 0);
            $idRefugioSesion = (int) ($_SESSION['usuario']['id_refugio'] ?? 0);

            $puedeGestionar = (
                $tipo === 1 ||
                (
                    $tipo === 3 &&
                    $idRefugioSesion === (int) $animal->getIdRefugio()
                )
            );

            if (!$puedeGestionar) {

                if ($esAjax) {

                    http_response_code(403);
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'error' => 'No tienes permiso para gestionar las enfermedades de este animal'
                    ], JSON_UNESCAPED_UNICODE);

                    return;
                }

                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'enfermedades_animal',
                        'errores' => [
                            'No tienes permiso para gestionar las enfermedades de este animal'
                        ],
                        'enfermedades' => [],
                        'id_animal' => $id_animal
                    ]
                );

                return;
            }

            $enfermedadesAnimal =
                AnimalEnfermedadModel::getEnfermedadesByAnimal(
                    $id_animal
                );

            $idsEnfermedadesAnimal = array_map(
                fn($ae) => $ae->getIdEnfermedad(),
                $enfermedadesAnimal
            );

            $todasEnfermedades = EnfermedadModel::getFilter();

            $enfermedadesDisponibles = array_filter(
                $todasEnfermedades,
                fn($enfermedad) =>
                    !in_array(
                        $enfermedad->getIdEnfermedad(),
                        $idsEnfermedadesAnimal
                    )
            );

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                $errores = [];

                $id_enfermedad = trim(
                    $_POST['id_enfermedad'] ?? ''
                );

                $fecha_diagnostico = trim(
                    $_POST['fecha_diagnostico'] ?? ''
                );

                $estado = trim(
                    $_POST['estado'] ?? ''
                );

                $observaciones = trim(
                    $_POST['observaciones'] ?? ''
                );

                if (
                    $id_enfermedad === '' ||
                    !is_numeric($id_enfermedad)
                ) {
                    $errores[] = 'Enfermedad inválida';
                }

                if ($estado === '') {
                    $errores[] = 'Estado vacío';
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
                            'tipo' => 'enfermedades_animal',
                            'errores' => $errores,
                            'enfermedades' => $enfermedadesDisponibles,
                            'id_animal' => $id_animal
                        ]
                    );

                    return;
                }

                $animalEnfermedad = new AnimalEnfermedadVo(
                    $id_animal,
                    (int) $id_enfermedad,
                    $fecha_diagnostico !== ''
                    ? $fecha_diagnostico
                    : date('Y-m-d'),
                    $estado,
                    $observaciones
                );

                if (!AnimalEnfermedadModel::add($animalEnfermedad)) {

                    if ($esAjax) {

                        http_response_code(500);
                        header('Content-Type: application/json; charset=utf-8');

                        echo json_encode([
                            'success' => false,
                            'error' => 'No se pudo añadir la enfermedad'
                        ], JSON_UNESCAPED_UNICODE);

                        return;
                    }

                    $this->vista->showView(
                        'formulario',
                        [
                            'tipo' => 'enfermedades_animal',
                            'errores' => [
                                'No se pudo añadir la enfermedad'
                            ],
                            'enfermedades' => $enfermedadesDisponibles,
                            'id_animal' => $id_animal
                        ]
                    );

                    return;
                }

                if ($esAjax) {

                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => true,
                        'message' => 'Enfermedad añadida correctamente'
                    ], JSON_UNESCAPED_UNICODE);

                    return;
                }

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'enfermedades_animal',
                        'enfermedades' =>
                            AnimalEnfermedadModel::getEnfermedadesByAnimal(
                                $id_animal
                            ),
                        'animal' => $animal,
                        'success' => 'Enfermedad añadida correctamente'
                    ]
                );

                return;
            }

            // GET: mostrar el formulario.
            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' => $enfermedadesDisponibles,
                    'id_animal' => $id_animal
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                'AnimalEnfermedadController->add() '
                . $th->getMessage()
            );

            if ($esAjax) {

                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => false,
                    'error' => 'Error al añadir la enfermedad'
                ], JSON_UNESCAPED_UNICODE);

                return;
            }

            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' => EnfermedadModel::getFilter(),
                    'id_animal' => $id_animal,
                    'errores' => [
                        'Error al intentar acceder al formulario'
                    ]
                ]
            );
        }
    }

    public function destroy(
        int $idAnimal,
        int $idEnfermedad
    ) {
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        try {

            $animal = AnimalModel::getById($idAnimal);

            if (!$animal) {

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
                        'tipo' => 'enfermedades_animal',
                        'enfermedades' => [],
                        'errores' => ['Animal no encontrado']
                    ]
                );

                return;
            }

            $tipo = (int) ($_SESSION['usuario']['tipo'] ?? 0);
            $idRefugioSesion = (int) ($_SESSION['usuario']['id_refugio'] ?? 0);

            $puedeGestionar = (
                $tipo === 1 ||
                (
                    $tipo === 3 &&
                    $idRefugioSesion === (int) $animal->getIdRefugio()
                )
            );

            if (!$puedeGestionar) {

                if ($esAjax) {

                    http_response_code(403);
                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => false,
                        'error' => 'No tienes permiso para gestionar las enfermedades de este animal'
                    ], JSON_UNESCAPED_UNICODE);

                    return;
                }

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'enfermedades_animal',
                        'enfermedades' =>
                            AnimalEnfermedadModel::getEnfermedadesByAnimal(
                                $idAnimal
                            ),
                        'animal' => $animal,
                        'errores' => [
                            'No tienes permiso para gestionar las enfermedades de este animal'
                        ]
                    ]
                );

                return;
            }

            if (
                AnimalEnfermedadModel::delete(
                    $idAnimal,
                    $idEnfermedad
                )
            ) {

                if ($esAjax) {

                    header('Content-Type: application/json; charset=utf-8');

                    echo json_encode([
                        'success' => true,
                        'message' => 'Enfermedad eliminada correctamente'
                    ], JSON_UNESCAPED_UNICODE);

                    return;
                }

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'enfermedades_animal',
                        'enfermedades' =>
                            AnimalEnfermedadModel::getEnfermedadesByAnimal(
                                $idAnimal
                            ),
                        'animal' => $animal,
                        'success' => 'Enfermedad eliminada correctamente'
                    ]
                );

                return;
            }

            if ($esAjax) {

                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => false,
                    'error' => 'No se pudo eliminar la enfermedad'
                ], JSON_UNESCAPED_UNICODE);

                return;
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' =>
                        AnimalEnfermedadModel::getEnfermedadesByAnimal(
                            $idAnimal
                        ),
                    'animal' => $animal,
                    'errores' => [
                        'No se pudo eliminar la enfermedad'
                    ]
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                'AnimalEnfermedadController->destroy() '
                . $th->getMessage()
            );

            if ($esAjax) {

                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');

                echo json_encode([
                    'success' => false,
                    'error' => 'Error al eliminar enfermedad de animal'
                ], JSON_UNESCAPED_UNICODE);

                return;
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' =>
                        AnimalEnfermedadModel::getEnfermedadesByAnimal(
                            $idAnimal
                        ),
                    'animal' => $animal ?? null,
                    'errores' => [
                        'Error al eliminar enfermedad de animal'
                    ]
                ]
            );
        }
    }
}
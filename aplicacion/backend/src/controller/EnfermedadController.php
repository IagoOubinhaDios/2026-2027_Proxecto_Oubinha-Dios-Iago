<?php

namespace controller;

use core\Request;
use model\EnfermedadModel;
use model\vo\EnfermedadVo;

class EnfermedadController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    /**
     * Envía una respuesta JSON y termina la ejecución.
     */
    private function responderJson(array $datos, int $codigo = 200): void
    {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $datos,
            JSON_UNESCAPED_UNICODE
        );

        exit;
    }

    /**
     * Listado y filtrado de enfermedades.
     */
    public function index()
    {
        try {

            $filters = [
                'nombre' => $_GET['nombre'] ?? null,
                'tratamiento' => $_GET['tratamiento'] ?? null,
                'contagiosa' => $_GET['contagiosa'] ?? null
            ];

            $enfermedades = EnfermedadModel::getFilter($filters);

            if ($enfermedades === null) {
                $enfermedades = [];
            }

            // Respuesta AJAX
            if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {

                $resultado = [];

                foreach ($enfermedades as $enfermedad) {

                    $resultado[] = [
                        'id_enfermedad' => $enfermedad->getIdEnfermedad(),
                        'nombre' => $enfermedad->getNombre(),
                        'descripcion' => $enfermedad->getDescripcion(),
                        'tratamiento' => $enfermedad->getTratamiento(),
                        'contagiosa' => $enfermedad->isContagiosa()
                    ];
                }

                $this->responderJson($resultado);
            }

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'enfermedad',
                    'enfermedades' => $enfermedades
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "EnfermedadController->index(): "
                . $th->getMessage()
            );

            if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
                $this->responderJson([
                    'error' => 'Error al cargar las enfermedades'
                ], 500);
            }

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'enfermedad',
                    'enfermedades' => [],
                    'errores' => [
                        'Error al cargar enfermedades'
                    ]
                ]
            );
        }
    }

    /**
     * Mostrar formulario de creación.
     */
    public function addEnfermedad()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->store();
            return;
        }

        $this->vista->showView(
            "formulario",
            [
                'tipo' => 'enfermedad'
            ]
        );
    }

    /**
     * Crear enfermedad.
     */
    public function store()
    {
        $errores = [];

        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $tratamiento = trim($_POST['tratamiento'] ?? '');

        $contagiosa = isset($_POST['contagiosa'])
            ? (string) $_POST['contagiosa']
            : null;

        if ($nombre === '') {
            $errores[] = 'Nombre obligatorio';
        }

        if ($contagiosa !== '0' && $contagiosa !== '1') {
            $errores[] = 'Valor de contagiosidad inválido';
        }

        // Errores de validación
        if (!empty($errores)) {

            if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                $this->responderJson([
                    'success' => false,
                    'errors' => $errores
                ], 422);
            }

            $this->vista->showView(
                "formulario",
                [
                    'tipo' => 'enfermedad',
                    'errores' => $errores
                ]
            );

            return;
        }

        $enfermedad = new EnfermedadVo(
            null,
            $nombre,
            $descripcion,
            $tratamiento,
            (int) $contagiosa
        );

        try {

            $resultado = EnfermedadModel::add($enfermedad);

            if (!$resultado) {

                if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'No se pudo añadir la enfermedad'
                    ], 500);
                }

                $this->vista->showView(
                    "formulario",
                    [
                        'tipo' => 'enfermedad',
                        'errores' => [
                            'No se pudo añadir la enfermedad'
                        ]
                    ]
                );

                return;
            }

            if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {

                $_SESSION['flash_success'] = 'Enfermedad añadida correctamente';

                $this->responderJson([
                    'success' => true,
                    'redirect' => '/enfermedades'
                ]);
            }

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'enfermedad',
                    'enfermedades' => EnfermedadModel::getFilter()
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "EnfermedadController->store(): "
                . $th->getMessage()
            );

            if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Error al crear la enfermedad'
                ], 500);
            }

            $this->vista->showView(
                "formulario",
                [
                    'tipo' => 'enfermedad',
                    'errores' => [
                        'Error al crear la enfermedad'
                    ]
                ]
            );
        }
    }

    /**
     * Mostrar detalle de una enfermedad.
     */
    public function show(int $id)
    {
        try {

            $enfermedad = EnfermedadModel::getById($id);

            if (!$enfermedad) {

                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'enfermedad',
                        'enfermedades' => EnfermedadModel::getFilter(),
                        'errores' => [
                            'Enfermedad no encontrada'
                        ]
                    ]
                );

                return;
            }

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'enfermedad',
                    'enfermedad' => $enfermedad
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "EnfermedadController->show(): "
                . $th->getMessage()
            );

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'enfermedad',
                    'enfermedades' => EnfermedadModel::getFilter(),
                    'errores' => [
                        'Error al mostrar enfermedad'
                    ]
                ]
            );
        }
    }

    /**
     * Modificar enfermedad.
     */
    public function update(int $id)
    {
        $enfermedad = null;

        try {

            $enfermedad = EnfermedadModel::getById($id);

            if (!$enfermedad) {

                if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'Enfermedad no encontrada'
                    ], 404);
                }

                return;
            }

            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $tratamiento = trim($_POST['tratamiento'] ?? '');

            $contagiosa = isset($_POST['contagiosa'])
                ? (string) $_POST['contagiosa']
                : null;

            $errores = [];

            if ($nombre === '') {
                $errores[] = 'Nombre obligatorio';
            }

            if ($contagiosa !== '0' && $contagiosa !== '1') {
                $errores[] = 'Valor de contagiosidad inválido';
            }

            if (!empty($errores)) {

                if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                    $this->responderJson([
                        'success' => false,
                        'errors' => $errores
                    ], 422);
                }

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'enfermedad',
                        'enfermedad' => $enfermedad,
                        'errores' => $errores
                    ]
                );

                return;
            }

            $enfermedad->setNombre($nombre);
            $enfermedad->setDescripcion($descripcion);
            $enfermedad->setTratamiento($tratamiento);
            $enfermedad->setContagiosa((int) $contagiosa);

            if (!EnfermedadModel::update($enfermedad)) {

                if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'No se pudo modificar la enfermedad'
                    ], 500);
                }

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'enfermedad',
                        'enfermedad' => $enfermedad,
                        'errores' => [
                            'No se pudo modificar la enfermedad'
                        ]
                    ]
                );

                return;
            }

            $enfermedadActualizada = EnfermedadModel::getById($id);

            if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {

                $this->responderJson([
                    'success' => true,
                    'nombre' => $enfermedadActualizada->getNombre(),
                    'descripcion' => $enfermedadActualizada->getDescripcion(),
                    'tratamiento' => $enfermedadActualizada->getTratamiento(),
                    'contagiosa' => (int) $enfermedadActualizada->isContagiosa()
                ]);
            }

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'enfermedad',
                    'enfermedad' => $enfermedadActualizada,
                    'success' => 'Enfermedad modificada correctamente'
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "EnfermedadController->update(): "
                . $th->getMessage()
            );

            if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Error al modificar la enfermedad'
                ], 500);
            }

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'enfermedad',
                    'enfermedad' => $enfermedad,
                    'errores' => [
                        'Error al modificar enfermedad'
                    ]
                ]
            );
        }
    }

    /**
     * Eliminar enfermedad.
     */
    public function destroy(int $id)
    {
        try {

            $enfermedad = EnfermedadModel::getById($id);

            if (!$enfermedad) {

                if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'Enfermedad no encontrada'
                    ], 404);
                }

                return;
            }

            if (!EnfermedadModel::delete($id)) {

                if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'No se pudo eliminar la enfermedad'
                    ], 500);
                }

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'enfermedad',
                        'enfermedad' => $enfermedad,
                        'errores' => [
                            'No se pudo eliminar la enfermedad'
                        ]
                    ]
                );

                return;
            }

            if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {

                $_SESSION['flash_success'] = 'Enfermedad eliminada correctamente';

                $this->responderJson([
                    'success' => true,
                    'redirect' => '/enfermedades'
                ]);
            }

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'enfermedad',
                    'enfermedades' => EnfermedadModel::getFilter()
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "EnfermedadController->destroy(): "
                . $th->getMessage()
            );

            if (isset($_GET['ajax']) && $_GET['ajax'] === '1') {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Error al eliminar la enfermedad'
                ], 500);
            }

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'enfermedad',
                    'enfermedad' => EnfermedadModel::getById($id),
                    'errores' => [
                        'Error al eliminar la enfermedad'
                    ]
                ]
            );
        }
    }
}

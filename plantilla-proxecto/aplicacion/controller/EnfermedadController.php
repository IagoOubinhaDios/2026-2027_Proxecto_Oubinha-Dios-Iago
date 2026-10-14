<?php
namespace controller;

use core\Request;
use core\Response;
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

    public function index()
    {
        try {

            $filters = [
                'nombre' => $_GET['nombre'] ?? null,
                'tratamiento' => $_GET['tratamiento'] ?? null,
                'contagiosa' => $_GET['contagiosa'] ?? null
            ];

            $enfermedades =
                EnfermedadModel::getFilter($filters);

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'enfermedades',
                    'enfermedades' => $enfermedades
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "EnfermedadController->index() "
                . $th->getMessage()
            );

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'enfermedades',
                    'enfermedades' => [],
                    'errores' => [
                        'Error al cargar enfermedades'
                    ]
                ]
            );
        }
    }

    public function addEnfermedad()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $tratamiento = trim($_POST['tratamiento'] ?? '');
            $contagiosa = isset($_POST['contagiosa']) ? (int) $_POST['contagiosa'] : null;

            if ($nombre === '') {
                $errores[] = 'Nombre vacío';
            }

            if ($contagiosa === null || ($contagiosa !== 0 && $contagiosa !== 1)) {
                $errores[] = 'Valor de contagiosidad inválido';
            }

            if (!empty($errores)) {
                $this->vista->showView("formulario", [
                    'tipo' => 'enfermedad',
                    'errores' => $errores
                ]);
                return;
            }

            $enfermedad = new EnfermedadVo(
                null,
                $nombre,
                $descripcion,
                $tratamiento,
                $contagiosa
            );

            if (!EnfermedadModel::add($enfermedad)) {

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
            } else {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'enfermedades',
                        'enfermedades' =>
                            EnfermedadModel::getFilter(),
                        'success' =>
                            'Enfermedad añadida correctamente'
                    ]
                );
            }

        } else {
            $this->vista->showView("formulario", ['tipo' => 'enfermedad']);
        }
    }

    public function store()
    {
        $errores = [];

        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $tratamiento = trim($_POST['tratamiento'] ?? '');
        $contagiosa = isset($_POST['contagiosa'])
            ? (int) $_POST['contagiosa']
            : null;

        if ($nombre === '') {
            $errores[] = 'Nombre obligatorio';
        }

        if ($contagiosa !== 0 && $contagiosa !== 1) {
            $errores[] = 'Contagiosa inválida';
        }

        if (!empty($errores)) {
            $this->vista->showView("formulario", [
                'tipo' => 'enfermedad',
                'errores' => $errores
            ]);

            return;
        }

        $enfermedad = new EnfermedadVo(
            null,
            $nombre,
            $descripcion,
            $tratamiento,
            $contagiosa
        );

        if (!EnfermedadModel::add($enfermedad)) {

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

        $this->vista->showView(
            "listado",
            [
                'tipo' => 'enfermedades',
                'enfermedades' =>
                    EnfermedadModel::getFilter(),
                'success' =>
                    'Enfermedad añadida correctamente'
            ]
        );
    }

    public function show(int $id)
    {
        try {

            $enfermedad =
                EnfermedadModel::getById($id);

            if (!$enfermedad) {

                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'enfermedades',
                        'enfermedades' =>
                            EnfermedadModel::getFilter(),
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
                "EnfermedadController->show() "
                . $th->getMessage()
            );

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'enfermedades',
                    'enfermedades' =>
                        EnfermedadModel::getFilter(),
                    'errores' => [
                        'Error al mostrar enfermedad'
                    ]
                ]
            );
        }
    }

    public function update(int $id)
    {
        try {

            $enfermedad = EnfermedadModel::getById($id);

            $data = $_POST;

            $nombre = trim($data['nombre'] ?? '');
            $descripcion = trim($data['descripcion'] ?? '');
            $tratamiento = trim($data['tratamiento'] ?? '');
            $contagiosa = (int) ($data['contagiosa'] ?? 0);

            $enfermedad->setNombre($nombre);
            $enfermedad->setDescripcion($descripcion);
            $enfermedad->setTratamiento($tratamiento);
            $enfermedad->setContagiosa($contagiosa);

            if (!EnfermedadModel::update($enfermedad)) {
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

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'enfermedad',
                    'enfermedad' =>
                        EnfermedadModel::getById($id),
                    'success' =>
                        'Enfermedad modificada correctamente'
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "EnfermedadController->update() "
                . $th->getMessage()
            );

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

    public function destroy(int $id)
    {
        try {

            if (!EnfermedadModel::delete($id)) {

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'enfermedad',
                        'enfermedad' =>
                            EnfermedadModel::getById($id),
                        'errores' => [
                            'No se pudo eliminar la enfermedad'
                        ]
                    ]
                );

                return;
            }

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'enfermedades',
                    'enfermedades' =>
                        EnfermedadModel::getFilter(),
                    'success' =>
                        'Enfermedad eliminada correctamente'
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "EnfermedadController->destroy() "
                . $th->getMessage()
            );

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'enfermedad',
                    'enfermedad' =>
                        EnfermedadModel::getById($id),
                    'errores' => [
                        'Error al eliminar enfermedad'
                    ]
                ]
            );
        }
    }
}
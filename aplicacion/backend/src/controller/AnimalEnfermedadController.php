<?php

namespace controller;

use core\Response;
use model\AnimalEnfermedadModel;
use model\EnfermedadModel;
use model\AnimalModel;
use model\RefugioModel;
use model\EstadosAnimalModel;
use model\vo\AnimalEnfermedadVo;

class AnimalEnfermedadController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index(int $idAnimal)
    {
        try {
            $animal = AnimalModel::getById($idAnimal);

            if (!$animal) {
                $this->redirigirConError(
                    'Animal no encontrado',
                    '/animales'
                );
            }

            if (!$this->puedeGestionarEnfermedades($animal)) {
                $this->redirigirConError(
                    'No tienes permitido ver las enfermedades de este animal',
                    '/animales/' . $idAnimal
                );
            }

            $registros =
                AnimalEnfermedadModel::getEnfermedadesByAnimal($idAnimal);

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
                'AnimalEnfermedadController->index(): '
                . $th->getMessage()
            );

            $this->redirigirConError(
                'Error al cargar las enfermedades del animal',
                '/animales/' . $idAnimal
            );
        }
    }

    public function show(int $id_animal, int $id_enfermedad)
    {
        try {
            $animal = AnimalModel::getById($id_animal);

            if (!$animal) {
                $this->redirigirConError(
                    'Animal no encontrado',
                    '/animales'
                );
            }

            if (!$this->puedeGestionarEnfermedades($animal)) {
                $this->redirigirConError(
                    'No tienes permiso para modificar las enfermedades de este animal',
                    '/animales/' . $id_animal . '/enfermedades'
                );
            }

            $enfermedadAnimal = AnimalEnfermedadModel::getById(
                $id_animal,
                $id_enfermedad
            );

            if (!$enfermedadAnimal) {
                $this->redirigirConError(
                    'La enfermedad no existe o no está asociada a este animal',
                    '/animales/' . $id_animal . '/enfermedades'
                );
            }

            $enfermedad = EnfermedadModel::getById($id_enfermedad);

            if (!$enfermedad) {
                $this->redirigirConError(
                    'No se ha encontrado la enfermedad',
                    '/animales/' . $id_animal . '/enfermedades'
                );
            }

            $enfermedadesDisponibles = $this->obtenerEnfermedadesDisponibles($id_animal);

            // Añadimos la enfermedad que ya tiene asociada este registro.
            $enfermedadesDisponibles[] = $enfermedad;

            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'enfermedades_animal',
                    'animal' => $animal,
                    'enfermedad_animal' => $enfermedadAnimal,
                    'enfermedad' => $enfermedad,
                    'enfermedades' => $enfermedadesDisponibles
                ]
            );

        } catch (\Throwable $th) {
            error_log(
                'AnimalEnfermedadController->show(): '
                . $th->getMessage()
            );

            $this->redirigirConError(
                'Error al cargar la enfermedad del animal',
                '/animales/' . $id_animal . '/enfermedades'
            );
        }
    }

    public function add(int $id_animal)
    {
        try {
            if ($id_animal <= 0) {
                $this->redirigirConError(
                    'Animal inválido',
                    '/animales'
                );
            }

            $animal = AnimalModel::getById($id_animal);

            if (!$animal) {
                $this->redirigirConError(
                    'Animal no encontrado',
                    '/animales'
                );
            }

            if (!$this->puedeGestionarEnfermedades($animal)) {
                $this->redirigirConError(
                    'No tienes permiso para gestionar las enfermedades de este animal',
                    '/animales/' . $id_animal
                );
            }

            $enfermedadesDisponibles =
                $this->obtenerEnfermedadesDisponibles($id_animal);

            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'enfermedades_animal',
                    'enfermedades' => $enfermedadesDisponibles,
                    'id_animal' => $id_animal,
                    'animal' => $animal
                ]
            );

        } catch (\Throwable $th) {
            error_log(
                'AnimalEnfermedadController->add(): '
                . $th->getMessage()
            );

            $this->redirigirConError(
                'Error al intentar acceder al formulario',
                '/animales/' . $id_animal . '/enfermedades'
            );
        }
    }

    public function store(int $idAnimal)
    {
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        try {
            $animal = AnimalModel::getById($idAnimal);

            if (!$animal) {
                $this->responderError(
                    'Animal no encontrado',
                    404,
                    $esAjax,
                    '/animales'
                );
            }

            if (!$this->puedeGestionarEnfermedades($animal)) {
                $this->responderError(
                    'No tienes permiso para gestionar las enfermedades de este animal',
                    403,
                    $esAjax,
                    '/animales/' . $idAnimal
                );
            }

            $errores = [];

            $idEnfermedad = filter_var(
                trim($_POST['id_enfermedad'] ?? ''),
                FILTER_VALIDATE_INT
            );

            $estado = trim($_POST['estado'] ?? '');
            $observaciones = trim($_POST['observaciones'] ?? '');

            $enfermedadesDisponibles =
                $this->obtenerEnfermedadesDisponibles($idAnimal);

            if (
                $idEnfermedad === false ||
                $idEnfermedad <= 0
            ) {
                $errores[] = 'Enfermedad inválida';
            } else {
                $idsDisponibles = array_map(
                    fn($enfermedad) =>
                        (int) $enfermedad->getIdEnfermedad(),
                    $enfermedadesDisponibles
                );

                if (!in_array($idEnfermedad, $idsDisponibles, true)) {
                    $errores[] =
                        'La enfermedad no existe o ya está asociada a este animal';
                }
            }

            if ($estado === '') {
                $errores[] = 'Estado obligatorio';
            }

            if (!empty($errores)) {
                if ($esAjax) {
                    Response::json([
                        'success' => false,
                        'errors' => $errores
                    ], 422);
                }

                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'enfermedades_animal',
                        'errores' => $errores,
                        'enfermedades' => $enfermedadesDisponibles,
                        'id_animal' => $idAnimal,
                        'animal' => $animal
                    ]
                );

                return;
            }

            $vo = new AnimalEnfermedadVo(
                $idAnimal,
                $idEnfermedad,
                date('Y-m-d'),
                $estado,
                $observaciones !== '' ? $observaciones : null
            );

            if (!AnimalEnfermedadModel::add($vo)) {
                if ($esAjax) {
                    Response::json([
                        'success' => false,
                        'error' => 'No se pudo añadir la enfermedad'
                    ], 500);
                }

                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'enfermedades_animal',
                        'errores' => [
                            'No se pudo añadir la enfermedad'
                        ],
                        'enfermedades' =>
                            $this->obtenerEnfermedadesDisponibles($idAnimal),
                        'id_animal' => $idAnimal,
                        'animal' => $animal
                    ]
                );

                return;
            }

            $mensaje = 'Enfermedad añadida correctamente';

            if ($esAjax) {
                Response::json([
                    'success' => true,
                    'message' => $mensaje,
                    'redirect' => '/animales/' . $idAnimal . '/enfermedades'
                ]);
            }

            $_SESSION['flash_success'] = $mensaje;

            header(
                'Location: /animales/' . $idAnimal . '/enfermedades'
            );
            exit;

        } catch (\Throwable $th) {
            error_log(
                'AnimalEnfermedadController->store(): '
                . $th->getMessage()
            );

            if ($esAjax) {
                Response::json([
                    'success' => false,
                    'error' => 'Error al añadir la enfermedad'
                ], 500);
            }

            $this->redirigirConError(
                'Error al añadir la enfermedad',
                '/animales/' . $idAnimal . '/enfermedades'
            );
        }
    }


    public function update(int $id_animal, int $id_enfermedad)
    {
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        try {
            $animal = AnimalModel::getById($id_animal);

            if (!$animal) {
                $this->responderError(
                    'Animal no encontrado',
                    404,
                    $esAjax,
                    '/animales'
                );
            }

            if (!$this->puedeGestionarEnfermedades($animal)) {
                $this->responderError(
                    'No tienes permiso para modificar las enfermedades de este animal',
                    403,
                    $esAjax,
                    '/animales/' . $id_animal . '/enfermedades'
                );
            }

            // Recuperamos la asociación original.
            $enfermedadAnimal = AnimalEnfermedadModel::getById(
                $id_animal,
                $id_enfermedad
            );

            if (!$enfermedadAnimal) {
                $this->responderError(
                    'La enfermedad no existe o no está asociada a este animal',
                    404,
                    $esAjax,
                    '/animales/' . $id_animal . '/enfermedades'
                );
            }

            // Recuperamos la enfermedad original.
            $enfermedadOriginal = EnfermedadModel::getById(
                $id_enfermedad
            );

            if (!$enfermedadOriginal) {
                $this->responderError(
                    'No se ha encontrado la enfermedad',
                    404,
                    $esAjax,
                    '/animales/' . $id_animal . '/enfermedades'
                );
            }

            // Recogemos los datos enviados.
            $idEnfermedadNueva = filter_var(
                trim($_POST['id_enfermedad'] ?? ''),
                FILTER_VALIDATE_INT
            );

            $estado = trim($_POST['estado'] ?? '');
            $observaciones = trim($_POST['observaciones'] ?? '');

            $errores = [];

            // Validamos el identificador de la nueva enfermedad.
            if (
                $idEnfermedadNueva === false ||
                $idEnfermedadNueva <= 0
            ) {
                $errores[] = 'Enfermedad inválida';
            } else {
                // Comprobamos que exista.
                $enfermedadNueva = EnfermedadModel::getById(
                    $idEnfermedadNueva
                );

                if (!$enfermedadNueva) {
                    $errores[] = 'La enfermedad seleccionada no existe';
                } else {
                    // Enfermedades que todavía no tiene el animal.
                    $enfermedadesDisponibles =
                        $this->obtenerEnfermedadesDisponibles($id_animal);

                    $idsDisponibles = array_map(
                        fn($enfermedad) =>
                            (int) $enfermedad->getIdEnfermedad(),
                        $enfermedadesDisponibles
                    );

                    // También permitimos conservar la enfermedad original.
                    $idsDisponibles[] = $id_enfermedad;

                    if (
                        !in_array(
                            (int) $idEnfermedadNueva,
                            $idsDisponibles,
                            true
                        )
                    ) {
                        $errores[] =
                            'La enfermedad seleccionada ya está asociada a este animal';
                    }
                }
            }

            if ($estado === '') {
                $errores[] = 'El estado es obligatorio';
            }

            // Si hay errores, volvemos a mostrar el formulario.
            if (!empty($errores)) {
                if ($esAjax) {
                    Response::json([
                        'success' => false,
                        'errors' => $errores
                    ], 422);
                }

                $enfermedadesDisponibles =
                    $this->obtenerEnfermedadesDisponibles($id_animal);

                // Añadimos la enfermedad original para mantenerla seleccionable.
                $enfermedadesDisponibles[] = $enfermedadOriginal;

                $this->vista->showView(
                    'detalle',
                    [
                        'tipo' => 'enfermedades_animal',
                        'animal' => $animal,
                        'enfermedad_animal' => $enfermedadAnimal,
                        'enfermedad' => $enfermedadOriginal,
                        'enfermedades' => $enfermedadesDisponibles,
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'errores' => $errores
                    ]
                );

                return;
            }

            // Actualizamos el objeto con los nuevos valores.
            $enfermedadAnimal
                ->setIdEnfermedad((int) $idEnfermedadNueva)
                ->setEstado($estado)
                ->setObservaciones(
                    $observaciones !== '' ? $observaciones : null
                );

            // Actualizamos usando los identificadores originales.
            $actualizado = AnimalEnfermedadModel::update(
                $enfermedadAnimal,
                $id_animal,
                $id_enfermedad
            );

            if (!$actualizado) {
                $this->responderError(
                    'No se pudo actualizar la enfermedad del animal',
                    500,
                    $esAjax,
                    '/animales/' . $id_animal . '/enfermedades/' . $id_enfermedad
                );
            }

            $mensaje =
                'Enfermedad del animal actualizada correctamente';

            if ($esAjax) {
                Response::json([
                    'success' => true,
                    'message' => $mensaje,
                    'id_enfermedad' => (int) $idEnfermedadNueva
                ]);
            }

            $_SESSION['flash_success'] = $mensaje;

            header(
                'Location: /animales/' . $id_animal . '/enfermedades'
            );
            exit;

        } catch (\Throwable $th) {
            error_log(
                'AnimalEnfermedadController->update(): '
                . $th->getMessage()
            );

            if ($esAjax) {
                Response::json([
                    'success' => false,
                    'error' => 'Error al actualizar la enfermedad del animal'
                ], 500);
            }

            $this->redirigirConError(
                'Error al actualizar la enfermedad del animal',
                '/animales/' . $id_animal . '/enfermedades'
            );
        }
    }


    public function destroy(int $idAnimal, int $idEnfermedad)
    {
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        try {
            $animal = AnimalModel::getById($idAnimal);

            if (!$animal) {
                $this->responderError(
                    'Animal no encontrado',
                    404,
                    $esAjax,
                    '/animales'
                );
            }

            if (!$this->puedeGestionarEnfermedades($animal)) {
                $this->responderError(
                    'No tienes permiso para gestionar las enfermedades de este animal',
                    403,
                    $esAjax,
                    '/animales/' . $idAnimal
                );
            }

            $enfermedadAnimal = AnimalEnfermedadModel::getById(
                $idAnimal,
                $idEnfermedad
            );

            if (!$enfermedadAnimal) {
                $this->responderError(
                    'La enfermedad no existe o no está asociada a este animal',
                    404,
                    $esAjax,
                    '/animales/' . $idAnimal . '/enfermedades'
                );
            }

            if (!AnimalEnfermedadModel::delete($idAnimal, $idEnfermedad)) {
                $this->responderError(
                    'No se pudo eliminar la enfermedad',
                    500,
                    $esAjax,
                    '/animales/' . $idAnimal . '/enfermedades'
                );
            }

            $mensaje = 'Enfermedad eliminada correctamente';

            if ($esAjax) {
                Response::json([
                    'success' => true,
                    'message' => $mensaje
                ]);
            }

            $_SESSION['flash_success'] = $mensaje;

            header(
                'Location: /animales/' . $idAnimal . '/enfermedades'
            );
            exit;

        } catch (\Throwable $th) {
            error_log(
                'AnimalEnfermedadController->destroy(): '
                . $th->getMessage()
            );

            if ($esAjax) {
                Response::json([
                    'success' => false,
                    'error' => 'Error al eliminar la enfermedad del animal'
                ], 500);
            }

            $this->redirigirConError(
                'Error al eliminar la enfermedad del animal',
                '/animales/' . $idAnimal . '/enfermedades'
            );
        }
    }

    private function puedeGestionarEnfermedades($animal): bool
    {
        $tipo = (int) ($_SESSION['usuario']['tipo'] ?? 0);
        $idRefugioSesion = (int) ($_SESSION['usuario']['id_refugio'] ?? 0);

        return (
            $tipo === 1 ||
            (
                $tipo === 3 &&
                $idRefugioSesion === (int) $animal->getIdRefugio()
            )
        );
    }

    private function obtenerEnfermedadesDisponibles(int $idAnimal): array
    {
        $enfermedadesAnimal =
            AnimalEnfermedadModel::getEnfermedadesByAnimal($idAnimal);

        $idsEnfermedadesAnimal = array_map(
            fn($enfermedad) =>
                (int) $enfermedad->getIdEnfermedad(),
            $enfermedadesAnimal
        );

        $todasLasEnfermedades = EnfermedadModel::getFilter();

        return array_values(
            array_filter(
                $todasLasEnfermedades,
                fn($enfermedad) =>
                    !in_array(
                        (int) $enfermedad->getIdEnfermedad(),
                        $idsEnfermedadesAnimal,
                        true
                    )
            )
        );
    }

    private function redirigirConError(
        string $mensaje,
        string $url
    ): void {
        $_SESSION['flash_error'] = $mensaje;
        header('Location: ' . $url);
        exit;
    }

    private function responderError(
        string $mensaje,
        int $codigo,
        bool $esAjax,
        string $url
    ): void {
        if ($esAjax) {
            Response::json([
                'success' => false,
                'error' => $mensaje,
                'redirect' => $url
            ], $codigo);
        }

        $this->redirigirConError($mensaje, $url);
    }
}

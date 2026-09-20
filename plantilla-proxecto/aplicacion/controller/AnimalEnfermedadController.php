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
                    'animal',
                    [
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
                'lista_enfermedades_animal',
                [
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
                'lista_enfermedades_animal',
                [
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
        try {

            $errores = [];

            $id_enfermedad =
                trim($_POST['id_enfermedad'] ?? '');

            $estado =
                trim($_POST['estado'] ?? '');

            $observaciones =
                trim($_POST['observaciones'] ?? '');

            if (
                $id_enfermedad === '' ||
                !is_numeric($id_enfermedad)
            ) {

                $errores[] =
                    'Enfermedad inválida';
            }

            if ($estado === '') {

                $errores[] =
                    'Estado obligatorio';
            }

            if (!empty($errores)) {

                $this->vista->showView(
                    'formulario_add_animal_enfermedad',
                    [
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

                $this->vista->showView(
                    'formulario_add_animal_enfermedad',
                    [
                        'errores' => [
                            'No se pudo añadir la enfermedad'
                        ],
                        'enfermedades' => EnfermedadModel::getFilter(),
                        'id_animal' => $idAnimal
                    ]
                );

                return;
            }

            $animal = AnimalModel::getById($idAnimal);
            // $enfermedades_animal = AnimalEnfermedadModel::getEnfermedadesByAnimal($idAnimal);

            // if (!empty($enfermedades_animal) && $animal->getIdEstado() === 1) {
            //     $animal->setIdEstado(2);
            //     AnimalModel::update($animal);
            // } else if (empty($enfermedades_animal) && $animal->getIdEstado() === 2) {
            //     $animal->setIdEstado(1);
            //     AnimalModel::update($animal);
            // }

            $this->vista->showView(
                'lista_enfermedades_animal',
                [
                    'enfermedades' =>
                        AnimalEnfermedadModel::getEnfermedadesByAnimal(
                            $idAnimal
                        ),
                    'animal' => $animal,
                    'success' =>
                        'Enfermedad añadida correctamente'
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "AnimalEnfermedadController->store() "
                . $th->getMessage()
            );

            $this->vista->showView(
                'formulario_add_animal_enfermedad',
                [
                    'enfermedades' => EnfermedadModel::getFilter(),
                    'id_animal' => $idAnimal,
                    'errores' => [
                        $th->getMessage()
                    ]
                ]
            );
        }
    }

    public function add(int $id_animal)
    {
        try {

            $errores = [];

            if ($id_animal <= 0) {

                $this->vista->showView(
                    "formulario_add_animal_enfermedad",
                    [
                        'errores' => [
                            'Animal inválido'
                        ],
                        'enfermedades' => []
                    ]
                );

                return;
            }

            $enfermedadesAnimal =
                AnimalEnfermedadModel::getEnfermedadesByAnimal(
                    $id_animal
                );

            $idsEnfermedadesAnimal =
                array_map(
                    fn($ae) =>
                    $ae->getIdEnfermedad(),
                    $enfermedadesAnimal
                );

            $todasEnfermedades =
                EnfermedadModel::getFilter();

            $enfermedadesDisponibles =
                array_filter(
                    $todasEnfermedades,
                    fn($enfermedad) =>
                    !in_array(
                        $enfermedad->getIdEnfermedad(),
                        $idsEnfermedadesAnimal
                    )
                );

            if (
                $_SERVER['REQUEST_METHOD']
                === 'POST'
            ) {

                $id_enfermedad =
                    trim(
                        $_POST['id_enfermedad']
                        ?? ''
                    );

                $fecha_diagnostico =
                    trim(
                        $_POST['fecha_diagnostico']
                        ?? ''
                    );

                $estado =
                    trim(
                        $_POST['estado']
                        ?? ''
                    );

                $observaciones =
                    trim(
                        $_POST['observaciones']
                        ?? ''
                    );

                if (
                    $id_enfermedad === '' ||
                    !is_numeric($id_enfermedad)
                ) {

                    $errores[] =
                        'Enfermedad inválida';
                }

                if ($estado === '') {

                    $errores[] =
                        'Estado vacío';
                }

                if (!empty($errores)) {

                    $this->vista->showView(
                        "formulario_add_animal_enfermedad",
                        [
                            'errores' => $errores,
                            'enfermedades' =>
                                $enfermedadesDisponibles,
                            'id_animal' =>
                                $id_animal
                        ]
                    );

                    return;
                }

                $animalEnfermedad =
                    new AnimalEnfermedadVo(

                        $id_animal,

                        (int) $id_enfermedad,

                        $fecha_diagnostico !== ''
                        ? $fecha_diagnostico
                        : date('Y-m-d'),

                        $estado,

                        $observaciones
                    );

                if (
                    !AnimalEnfermedadModel::add(
                        $animalEnfermedad
                    )
                ) {

                    $this->vista->showView(
                        "formulario_add_animal_enfermedad",
                        [
                            'errores' => [
                                'No se pudo añadir la enfermedad'
                            ],
                            'enfermedades' =>
                                $enfermedadesDisponibles,
                            'id_animal' =>
                                $id_animal
                        ]
                    );

                    return;
                }

                $animal = AnimalModel::getById($id_animal);

                $this->vista->showView(
                    "lista_enfermedades_animal",
                    [
                        'enfermedades' =>
                            AnimalEnfermedadModel::getEnfermedadesByAnimal($id_animal),
                        'animal' =>
                            $animal,
                        'success' =>
                            'Enfermedad añadida correctamente'
                    ]
                );

            } else {

                $this->vista->showView(
                    "formulario_add_animal_enfermedad",
                    [
                        'enfermedades' =>
                            $enfermedadesDisponibles,
                        'id_animal' =>
                            $id_animal
                    ]
                );
            }

        } catch (\Throwable $th) {

            error_log(
                "AnimalEnfermedadController->add() "
                . $th->getMessage()
            );

            $this->vista->showView(
                "formulario_add_animal_enfermedad",
                [
                    'enfermedades' =>
                        EnfermedadModel::getFilter(),
                    'id_animal' =>
                        $id_animal,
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
        try {

            if (
                AnimalEnfermedadModel::delete(
                    $idAnimal,
                    $idEnfermedad
                )
            ) {

                $animal = AnimalModel::getById($idAnimal);
                // $enfermedades_animal = AnimalEnfermedadModel::getEnfermedadesByAnimal($idAnimal);

                // if (!empty($enfermedades_animal) && $animal->getIdEstado() === 1) {
                //     $animal->setIdEstado(2);
                //     AnimalModel::update($animal);
                // } else if (empty($enfermedades_animal) && $animal->getIdEstado() === 2) {
                //     $animal->setIdEstado(1);
                //     AnimalModel::update($animal);
                // }

                $this->vista->showView(
                    "lista_enfermedades_animal",
                    [
                        'enfermedades' =>
                            AnimalEnfermedadModel::getEnfermedadesByAnimal(
                                $idAnimal
                            ),
                        'animal' =>
                            $animal,
                        'success' =>
                            'Enfermedad eliminada correctamente'
                    ]
                );

                return;
            }

            $animal = AnimalModel::getById($idAnimal);

            $this->vista->showView(
                "lista_enfermedades_animal",
                [
                    'enfermedades' =>
                        AnimalEnfermedadModel::getEnfermedadesByAnimal(
                            $idAnimal
                        ),
                    'animal' =>
                        $animal,
                    'errores' => [
                        'No se pudo eliminar la enfermedad'
                    ]
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "AnimalEnfermedadController->destroy() "
                . $th->getMessage()
            );

            $animal = AnimalModel::getById($idAnimal);

            $this->vista->showView(
                "lista_enfermedades_animal",
                [
                    'enfermedades' =>
                        AnimalEnfermedadModel::getEnfermedadesByAnimal(
                            $idAnimal
                        ),
                    'animal' =>
                        $animal,
                    'errores' => [
                        'Error al eliminar enfermedad de animal'
                    ]
                ]
            );
        }
    }
}
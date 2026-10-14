<?php

namespace controller;

use core\Request;
use core\Response;
use model\AdopcionModel;
use model\AnimalModel;
use model\EstadosAnimalModel;
use model\EstadosAdopcionModel;
use model\RefugioModel;
use model\UsuarioModel;
use model\vo\AdopcionVo;

class AdopcionController extends Controller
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
                'id_usuario' => $_GET['id_usuario'] ?? null,
                'id_animal' => $_GET['id_animal'] ?? null,
                'id_refugio' => $_GET['id_refugio'] ?? null,
                'id_estado' => $_GET['id_estado'] ?? null
            ];

            $adopciones = AdopcionModel::getFilter($filters);

            if ($adopciones !== null) {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'adopciones',
                        'adopciones' => $adopciones,
                        'estados' => EstadosAdopcionModel::get(),
                    ]
                );
            } else {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'adopciones',
                        'adopciones' => [],
                        'estados' => EstadosAdopcionModel::get(),
                        'errores' => [
                            'No se pudieron cargar las solicitudes de adopción'
                        ]
                    ]
                );
            }

        } catch (\Throwable $th) {
            error_log("AdopcionController->index() " . $th->getMessage());

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'adopciones',
                    'adopciones' => [],
                    'estados' => EstadosAdopcionModel::get(),
                    'errores' => [
                        'Error al mostrar las solicitudes de adopción'
                    ]
                ]
            );
        }
    }

    public function listarAdopcionesAnimal(int $idAnimal)
    {
        try {
            $animal = AnimalModel::getById($idAnimal);

            if ($_SESSION['usuario']['tipo'] !== 1 && $_SESSION['usuario']['id_refugio'] !== $animal->getIdRefugio()) {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'animales',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'errores' => [
                            'No tienes permitido ver las solicitudes de adopción del animal solicitado'
                        ]
                    ]
                );
                return;
            }

            $adopciones = AdopcionModel::getByIdAnimal($idAnimal);

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'adopciones',
                    'adopciones' => $adopciones
                ]
            );

        } catch (\Throwable $th) {
            error_log("AdopcionController->listarAdopcionesAnimal() " . $th->getMessage());

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'adopciones',
                    'adopciones' => [],
                    'errores' => [
                        'Error al cargar las solicitudes de adopción del animal'
                    ]
                ]
            );
        }
    }

    public function listarAdopcionesRefugio(int $idRefugio)
    {
        try {
            if ($_SESSION['usuario']['tipo'] !== 1 && $_SESSION['usuario']['id_refugio'] !== $idRefugio) {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'animales',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'errores' => [
                            'No tienes permitido ver las solicitudes de adopción del refugio solicitado'
                        ]
                    ]
                );
                return;
            }

            $adopciones = AdopcionModel::getByIdRefugio($idRefugio);

            $this->vista->showView(
                "listado",
                ['tipo' => 'adopciones', 'adopciones' => $adopciones]
            );

        } catch (\Throwable $th) {
            error_log("AdopcionController->listarAdopcionesRefugio() " . $th->getMessage());

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'adopciones',
                    'adopciones' => [],
                    'errores' => [
                        'Error al cargar las solicitudes de adopción del refugio'
                    ]
                ]
            );
        }
    }

    public function show(int $id)
    {
        try {
            $adopcion = AdopcionModel::getById($id);

            if ($adopcion === null) {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'adopciones',
                        'adopciones' => AdopcionModel::getFilter(),
                        'errores' => [
                            'Solicitud de adopción no encontrada'
                        ]
                    ]
                );
                return;
            }

            $animal = AnimalModel::getById($adopcion->getIdAnimal());
            
            $refugio = RefugioModel::getById($animal->getIdRefugio());
            $usuario = UsuarioModel::getById($adopcion->getIdUsuario());
            $estado = EstadosAdopcionModel::getById($adopcion->getIdEstado());

            $this->vista->showView("detalle", [
                'tipo' => 'adopcion',
                'adopcion' => $adopcion,
                'animal' => $animal,
                'refugio' => $refugio,
                'usuario' => $usuario,
                'estado' => $estado
            ]);

        } catch (\Throwable $th) {
            error_log("AdopcionController->show() " . $th->getMessage());

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'adopciones',
                    'adopciones' => AdopcionModel::getFilter(),
                    'errores' => [
                        'Error al mostrar la solicitud de adopción'
                    ]
                ]
            );
        }
    }

    public function create(int $idAnimal)
    {
        try {
            $animal = AnimalModel::getById($idAnimal);

            if (!$animal) {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'animales',
                        'animales' => AnimalModel::getFilter(),
                        'errores' => [
                            'Animal no válido'
                        ]
                    ]
                );
                return;
            }

            $this->vista->showView(
                "formulario",
                ['tipo' => 'adopcion', 'animal' => $animal]
            );

        } catch (\Throwable $th) {
            error_log("AdopcionController->create() " . $th->getMessage());

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'animales',
                    'animales' => AnimalModel::getFilter(),
                    'errores' => [
                        'Error al cargar el formulario de adopción'
                    ]
                ]
            );
        }
    }

    public function store()
    {
        try {
            $id_usuario = $_SESSION['usuario']['id'];
            $animal = AnimalModel::getById((int) $_POST['id_animal']);

            $adopcion = new AdopcionVo(
                null,
                1,
                trim($_POST['mensaje']),
                trim($_POST['nombre']),
                trim($_POST['apellidos']),
                trim($_POST['email']),
                trim($_POST['telefono']),
                trim($_POST['direccion']),
                trim($_POST['codigo_postal']),
                $_POST['fecha'],
                $id_usuario,
                (int) $_POST['id_animal']
            );

            $resultado = AdopcionModel::add($adopcion);

            if (!$resultado) {
                $this->vista->showView(
                    "formulario",
                    [
                        'tipo' => 'adopcion',
                        'animal' => $animal,
                        'errores' => [
                            'No se pudo registrar la solicitud de adopción'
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
                    'success' => 'Solicitud de adopción enviada correctamente'
                ]
            );

        } catch (\Throwable $th) {
            error_log("AdopcionController->store() " . $th->getMessage());

            $this->vista->showView(
                "formulario",
                [
                    'tipo' => 'adopcion',
                    'animal' => $animal ?? null,
                    'errores' => [
                        'Error al registrar la solicitud de adopción'
                    ]
                ]
            );
        }
    }

    public function update(int $id, int $id_estado)
    {
        try {
            $adopcion = AdopcionModel::getById($id);

            if (!$adopcion) {
                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'adopcion',
                        'errores' => [
                            'La adopción no existe'
                        ]
                    ]
                );
                return;
            }

            $ok = AdopcionModel::updateEstado($id, $id_estado);

            if (!$ok) {
                $this->vista->showView(
                    "adopcion",
                    [
                        'adopcion' => $adopcion,
                        'errores' => [
                            'No se pudo actualizar la adopción'
                        ]
                    ]
                );
                return;
            }

            if ($id_estado == 2) {
                AnimalModel::updateEstado($adopcion->getIdAnimal(), 3);
            }

            if ($id_estado == 4) {
                AnimalModel::updateEstado($adopcion->getIdAnimal(), 1);
            }

            $mensaje = match ($id_estado) {
                2 => 'Solicitud de adopción aceptada correctamente',
                3 => 'Solicitud de adopción denegada correctamente',
                4 => 'Adopción cancelada correctamente',
                default => 'Estado actualizado correctamente'
            };

            $adopcionActualizada = AdopcionModel::getById($id);
            $animal = AnimalModel::getById($adopcionActualizada->getIdAnimal());

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'adopcion',
                    'adopcion' => $adopcionActualizada,
                    'animal' => $animal,
                    'refugio' => RefugioModel::getById($animal->getIdRefugio()),
                    'usuario' => UsuarioModel::getById($adopcionActualizada->getIdUsuario()),
                    'estado' => EstadosAdopcionModel::getById($adopcionActualizada->getIdEstado()),
                    'success' => $mensaje
                ]
            );

        } catch (\Throwable $th) {
            error_log("AdopcionController->update() " . $th->getMessage());

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'adopcion',
                    'errores' => [
                        'Error al actualizar la adopción'
                    ]
                ]
            );
        }
    }

    public function delete(int $id)
    {
        try {
            $adopcion = AdopcionModel::getById($id);

            if (!$adopcion) {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'adopciones',
                        'adopciones' => AdopcionModel::getFilter(),
                        'errores' => [
                            'La adopción no existe'
                        ]
                    ]
                );
                return;
            }

            $animal = AnimalModel::getById($adopcion->getIdAnimal());

            if (!AdopcionModel::delete($id)) {
                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'adopcion',
                        'adopcion' => $adopcion,
                        'errores' => [
                            'No se pudo eliminar la adopción'
                        ]
                    ]
                );
                return;
            } else {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'adopciones',
                        'adopciones' => AdopcionModel::getByIdRefugio($animal->getIdRefugio()),
                        'success' => 'Adopción eliminada correctamente'
                    ]
                );
            }

        } catch (\Throwable $th) {
            error_log("AdopcionController->delete() " . $th->getMessage());

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'adopciones',
                    'adopciones' => AdopcionModel::getFilter(),
                    'errores' => [
                        'Error al eliminar la adopción'
                    ]
                ]
            );
        }
    }
}
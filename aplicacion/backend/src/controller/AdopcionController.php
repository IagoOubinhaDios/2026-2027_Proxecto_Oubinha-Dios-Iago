<?php

namespace controller;

use core\Request;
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
        $esAjax = ($_GET['ajax'] ?? '') === '1';

        try {
            $filters = [
                'id_usuario' => $_GET['id_usuario'] ?? null,
                'id_animal' => $_GET['id_animal'] ?? null,
                'id_refugio' => $_GET['id_refugio'] ?? null,
                'id_estado' => $_GET['id_estado'] ?? null,
                'busqueda' => trim($_GET['busqueda'] ?? '')
            ];

            $adopciones = AdopcionModel::getFilter($filters);

            if ($esAjax) {
                if ($adopciones === null) {
                    http_response_code(500);
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'error' => 'No se pudieron cargar las solicitudes de adopción'
                    ], JSON_UNESCAPED_UNICODE);
                    return;
                }

                header('Content-Type: application/json; charset=utf-8');
                echo json_encode($adopciones, JSON_UNESCAPED_UNICODE);
                return;
            }

            if ($adopciones !== null) {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'adopcion',
                        'adopciones' => $adopciones,
                        'estados' => EstadosAdopcionModel::get()
                    ]
                );
            } else {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'adopcion',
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

            if ($esAjax) {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'error' => 'Error al mostrar las solicitudes de adopción'
                ], JSON_UNESCAPED_UNICODE);
                return;
            }

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'adopcion',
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

            if (
                !$animal ||
                (
                    (int) $_SESSION['usuario']['tipo'] !== 1 &&
                    (int) $_SESSION['usuario']['id_refugio'] !== (int) $animal->getIdRefugio()
                )
            ) {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'animal',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'estadosAdopcion' => EstadosAdopcionModel::get(),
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
                    'tipo' => 'adopcion',
                    'adopciones' => $adopciones ?? [],
                    'estados' => EstadosAdopcionModel::get()
                ]
            );

        } catch (\Throwable $th) {
            error_log("AdopcionController->listarAdopcionesAnimal() " . $th->getMessage());

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'adopcion',
                    'adopciones' => [],
                    'estados' => EstadosAdopcionModel::get(),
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
            if (
                (int) $_SESSION['usuario']['tipo'] !== 1 &&
                (int) $_SESSION['usuario']['id_refugio'] !== $idRefugio
            ) {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'animal',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'estadosAdopcion' => EstadosAdopcionModel::get(),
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
                [
                    'tipo' => 'adopcion',
                    'adopciones' => $adopciones ?? [],
                    'estados' => EstadosAdopcionModel::get()
                ]
            );

        } catch (\Throwable $th) {
            error_log("AdopcionController->listarAdopcionesRefugio() " . $th->getMessage());

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'adopcion',
                    'adopciones' => [],
                    'estados' => EstadosAdopcionModel::get(),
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
                        'tipo' => 'adopcion',
                        'adopciones' => AdopcionModel::getFilter() ?? [],
                        'estados' => EstadosAdopcionModel::get(),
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
                    'tipo' => 'adopcion',
                    'adopciones' => AdopcionModel::getFilter() ?? [],
                    'estados' => EstadosAdopcionModel::get(),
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
                        'tipo' => 'animal',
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
                    'tipo' => 'animal',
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
        $esAjax = ($_POST['ajax'] ?? '') === '1';
        $animal = null;

        try {
            $idAnimal = (int) ($_POST['id_animal'] ?? 0);
            $idUsuario = (int) $_SESSION['usuario']['id'];

            $animal = AnimalModel::getById($idAnimal);

            if (!$animal) {
                $mensaje = 'El animal seleccionado no es válido';

                if ($esAjax) {
                    http_response_code(422);
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'errors' => [$mensaje]
                    ], JSON_UNESCAPED_UNICODE);
                    return;
                }

                $this->vista->showView(
                    "formulario",
                    [
                        'tipo' => 'adopcion',
                        'animal' => null,
                        'errores' => [$mensaje]
                    ]
                );
                return;
            }

            $adopcion = new AdopcionVo(
                null,
                1,
                trim($_POST['mensaje'] ?? ''),
                trim($_POST['nombre'] ?? ''),
                trim($_POST['apellidos'] ?? ''),
                trim($_POST['email'] ?? ''),
                trim($_POST['telefono'] ?? ''),
                trim($_POST['direccion'] ?? ''),
                trim($_POST['codigo_postal'] ?? ''),
                $_POST['fecha'] ?? null,
                $idUsuario,
                $idAnimal
            );

            $resultado = AdopcionModel::add($adopcion);

            if (!$resultado) {
                $mensaje = 'No se pudo registrar la solicitud de adopción';

                if ($esAjax) {
                    http_response_code(500);
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'errors' => [$mensaje]
                    ], JSON_UNESCAPED_UNICODE);
                    return;
                }

                $this->vista->showView(
                    "formulario",
                    [
                        'tipo' => 'adopcion',
                        'animal' => $animal,
                        'errores' => [$mensaje]
                    ]
                );
                return;
            }

            $mensaje = 'Solicitud de adopción enviada correctamente';

            if ($esAjax) {
                $_SESSION['flash_success'] = $mensaje;

                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => true,
                    'message' => $mensaje,
                    'redirect' => '/animales/' . $idAnimal
                ], JSON_UNESCAPED_UNICODE);
                return;
            }

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'animal',
                    'animal' => $animal
                ]
            );

        } catch (\Throwable $th) {
            error_log("AdopcionController->store() " . $th->getMessage());

            $mensaje = 'Error al registrar la solicitud de adopción';

            if ($esAjax) {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'errors' => [$mensaje]
                ], JSON_UNESCAPED_UNICODE);
                return;
            }

            $this->vista->showView(
                "formulario",
                [
                    'tipo' => 'adopcion',
                    'animal' => $animal,
                    'errores' => [$mensaje]
                ]
            );
        }
    }

    public function update(int $id, int $id_estado)
    {
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        try {
            $adopcion = AdopcionModel::getById($id);

            if (!$adopcion) {
                $mensaje = 'La adopción no existe';

                if ($esAjax) {
                    http_response_code(404);
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'error' => $mensaje
                    ], JSON_UNESCAPED_UNICODE);
                    return;
                }

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'adopcion',
                        'errores' => [$mensaje]
                    ]
                );
                return;
            }

            $ok = AdopcionModel::updateEstado($id, $id_estado);

            if (!$ok) {
                $mensaje = 'No se pudo actualizar la adopción';

                if ($esAjax) {
                    http_response_code(500);
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'error' => $mensaje
                    ], JSON_UNESCAPED_UNICODE);
                    return;
                }

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'adopcion',
                        'adopcion' => $adopcion,
                        'errores' => [$mensaje]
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
            $estado = EstadosAdopcionModel::getById($adopcionActualizada->getIdEstado());

            if ($esAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => true,
                    'message' => $mensaje,
                    'id_estado' => $adopcionActualizada->getIdEstado(),
                    'estado_nombre' => $estado->getNombre()
                ], JSON_UNESCAPED_UNICODE);
                return;
            }

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'adopcion',
                    'adopcion' => $adopcionActualizada,
                    'animal' => $animal,
                    'refugio' => RefugioModel::getById($animal->getIdRefugio()),
                    'usuario' => UsuarioModel::getById($adopcionActualizada->getIdUsuario()),
                    'estado' => $estado,
                    'success' => $mensaje
                ]
            );

        } catch (\Throwable $th) {
            error_log("AdopcionController->update() " . $th->getMessage());

            $mensaje = 'Error al actualizar la adopción';

            if ($esAjax) {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'error' => $mensaje
                ], JSON_UNESCAPED_UNICODE);
                return;
            }

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'adopcion',
                    'errores' => [$mensaje]
                ]
            );
        }
    }

    public function delete(int $id)
    {
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        try {
            $adopcion = AdopcionModel::getById($id);

            if (!$adopcion) {
                $mensaje = 'La adopción no existe';

                if ($esAjax) {
                    http_response_code(404);
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'error' => $mensaje
                    ], JSON_UNESCAPED_UNICODE);
                    return;
                }

                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'adopcion',
                        'adopciones' => AdopcionModel::getFilter() ?? [],
                        'estados' => EstadosAdopcionModel::get(),
                        'errores' => [$mensaje]
                    ]
                );
                return;
            }

            $animal = AnimalModel::getById($adopcion->getIdAnimal());

            if (!AdopcionModel::delete($id)) {
                $mensaje = 'No se pudo eliminar la adopción';

                if ($esAjax) {
                    http_response_code(500);
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'error' => $mensaje
                    ], JSON_UNESCAPED_UNICODE);
                    return;
                }

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'adopcion',
                        'adopcion' => $adopcion,
                        'errores' => [$mensaje]
                    ]
                );
                return;
            }

            $mensaje = 'Adopción eliminada correctamente';
            $redirect = '/refugios/' . $animal->getIdRefugio() . '/adopciones';

            if ($esAjax) {
                $_SESSION['flash_success'] = $mensaje;

                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => true,
                    'message' => $mensaje,
                    'redirect' => $redirect
                ], JSON_UNESCAPED_UNICODE);
                return;
            }

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'adopcion',
                    'adopciones' => AdopcionModel::getByIdRefugio($animal->getIdRefugio()) ?? [],
                    'estados' => EstadosAdopcionModel::get()
                ]
            );

        } catch (\Throwable $th) {
            error_log("AdopcionController->delete() " . $th->getMessage());

            $mensaje = 'Error al eliminar la adopción';

            if ($esAjax) {
                http_response_code(500);
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => false,
                    'error' => $mensaje
                ], JSON_UNESCAPED_UNICODE);
                return;
            }

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'adopcion',
                    'adopciones' => AdopcionModel::getFilter() ?? [],
                    'estados' => EstadosAdopcionModel::get(),
                    'errores' => [$mensaje]
                ]
            );
        }
    }
}

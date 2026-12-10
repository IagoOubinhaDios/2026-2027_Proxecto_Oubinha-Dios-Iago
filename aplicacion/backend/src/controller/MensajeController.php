<?php

namespace controller;

use core\Request;
use core\Response;
use model\MensajeModel;
use model\UsuarioModel;
use model\AnimalModel;
use model\RefugioModel;
use model\EstadosAnimalModel;
use model\vo\MensajeVo;
use Exception;

class MensajeController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();

        $this->request = new Request();
    }

    /*
    |--------------------------------------------------------------------------
    | LISTADO
    |--------------------------------------------------------------------------
    */

    public function index(int $id_usuario)
    {
        try {
            $registros = MensajeModel::getByUsuarioRecibe($id_usuario);

            if (
                (int) $_SESSION['usuario']['tipo'] !== 1 &&
                (int) $_SESSION['usuario']['id'] !== $id_usuario
            ) {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'animal',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'errores' => [
                            'No tienes permitido ver los mensajes de otros usuarios'
                        ]
                    ]
                );

                return;
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'mensaje',
                    'mensajes' => $registros
                ]
            );

        } catch (\Throwable $th) {
            error_log(
                "MensajeController->index() " . $th->getMessage()
            );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'mensaje',
                    'mensajes' => [],
                    'errores' => [
                        'Error al cargar mensajes'
                    ]
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(int $id)
    {
        try {
            $mensaje = MensajeModel::get($id);

            if (!$mensaje) {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'mensaje',
                        'mensajes' => MensajeModel::getByUsuarioRecibe(
                            $_SESSION['usuario']['id']
                        ),
                        'errores' => [
                            'Mensaje no encontrado'
                        ]
                    ]
                );

                return;
            }

            // Usuario que manda
            $usuarioManda = UsuarioModel::get(
                $mensaje->getIdUsuarioManda()
            );

            // Usuario que recibe
            $usuarioRecibe = UsuarioModel::get(
                $mensaje->getIdUsuarioRecibe()
            );

            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'mensaje',
                    'mensaje' => $mensaje,
                    'usuario_manda' => $usuarioManda,
                    'usuario_recibe' => $usuarioRecibe
                ]
            );

        } catch (\Throwable $th) {
            error_log(
                "MensajeController->show() " . $th->getMessage()
            );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'mensaje',
                    'mensajes' => MensajeModel::getByUsuarioRecibe(
                        $_SESSION['usuario']['id']
                    ),
                    'errores' => [
                        'Error al mostrar mensaje'
                    ]
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | STORE API
    |--------------------------------------------------------------------------
    */

    public function store()
    {
        try {
            $this->request->validate([
                'contenido' => 'required|string',
                'id_usuario_recibe' => 'required|numeric'
            ]);

            if (!isset($_SESSION['usuario'])) {
                Response::json(
                    [
                        'success' => false,
                        'error' => 'No has iniciado sesión'
                    ],
                    401
                );
            }

            $data = $this->request->body();

            $idUsuarioManda = (int) $_SESSION['usuario']['id_usuario'];
            $idUsuarioRecibe = (int) $data['id_usuario_recibe'];

            // Validación
            if ($idUsuarioManda === $idUsuarioRecibe) {
                Response::json(
                    [
                        'success' => false,
                        'error' => 'No puedes enviarte mensajes a ti mismo'
                    ],
                    400
                );
            }

            $mensaje = new MensajeVo(
                null,
                $data['contenido'],
                date('Y-m-d H:i:s'),
                $idUsuarioManda,
                $idUsuarioRecibe
            );

            $mensaje = MensajeModel::add($mensaje);

            if (!$mensaje) {
                throw new Exception("Error al enviar mensaje");
            }

            Response::json(
                $mensaje->toArray(),
                201
            );

        } catch (\Throwable $th) {
            error_log(
                "MensajeController->store() " . $th->getMessage()
            );

            Response::json(
                [
                    'success' => false,
                    'error' => 'Error al enviar el mensaje'
                ],
                500
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULARIO + ADD
    |--------------------------------------------------------------------------
    */

    public function add(int $id_usuario)
    {
        $errores = [];

        $idUsuarioManda = (int) $_SESSION['usuario']['id'];
        $usuarioRecibe = UsuarioModel::get($id_usuario);

        if (!$usuarioRecibe) {
            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'animal',
                    'animales' => AnimalModel::getFilter(),
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get(),
                    'errores' => [
                        'Usuario no encontrado'
                    ]
                ]
            );

            return;
        }

        // Validación
        if ($idUsuarioManda === (int) $id_usuario) {
            $errores[] = 'No puedes enviarte mensajes a ti mismo';

            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'mensaje',
                    'usuario_recibe' => $usuarioRecibe,
                    'errores' => $errores
                ]
            );

            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $contenido = trim($_POST['contenido'] ?? '');

            if ($contenido === '') {
                $errores[] = 'Contenido vacío';
            }

            if (!empty($errores)) {
                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'mensaje',
                        'usuario_recibe' => $usuarioRecibe,
                        'errores' => $errores
                    ]
                );

                return;
            }

            $mensaje = new MensajeVo(
                null,
                $contenido,
                date('Y-m-d H:i:s'),
                $idUsuarioManda,
                $id_usuario
            );

            if (!MensajeModel::add($mensaje)) {
                $this->vista->showView(
                    'formulario',
                    [
                        'tipo' => 'mensaje',
                        'usuario_recibe' => $usuarioRecibe,
                        'errores' => [
                            'No se pudo enviar el mensaje'
                        ]
                    ]
                );

                return;

            } else {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'animal',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'success' => 'Mensaje enviado correctamente'
                    ]
                );
            }

        } else {
            $this->vista->showView(
                'formulario',
                [
                    'tipo' => 'mensaje',
                    'usuario_recibe' => $usuarioRecibe
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(int $id)
    {
        $mensaje = null;

        try {
            $mensaje = MensajeModel::get($id);

            if (!$mensaje) {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'mensaje',
                        'mensajes' => MensajeModel::getByUsuarioRecibe(
                            $_SESSION['usuario']['id']
                        ),
                        'errores' => [
                            'Mensaje no encontrado'
                        ]
                    ]
                );

                return;
            }

            if (!MensajeModel::delete($id)) {
                $this->vista->showView(
                    'detalle',
                    [
                        'tipo' => 'mensaje',
                        'mensaje' => $mensaje,
                        'usuario_manda' => UsuarioModel::get(
                            $mensaje->getIdUsuarioManda()
                        ),
                        'usuario_recibe' => UsuarioModel::get(
                            $mensaje->getIdUsuarioRecibe()
                        ),
                        'errores' => [
                            'No se pudo eliminar el mensaje'
                        ]
                    ]
                );

                return;

            } else {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'mensaje',
                        'mensajes' => MensajeModel::getByUsuarioRecibe(
                            $_SESSION['usuario']['id']
                        ),
                        'success' => 'Mensaje eliminado correctamente'
                    ]
                );
            }

        } catch (\Throwable $th) {
            error_log(
                "MensajeController->destroy() " . $th->getMessage()
            );

            $datos = [
                'tipo' => 'mensaje',
                'errores' => [
                    'Error al eliminar el mensaje'
                ]
            ];

            if ($mensaje !== null) {
                $datos['mensaje'] = $mensaje;

                $datos['usuario_manda'] = UsuarioModel::get(
                    $mensaje->getIdUsuarioManda()
                );

                $datos['usuario_recibe'] = UsuarioModel::get(
                    $mensaje->getIdUsuarioRecibe()
                );
            }

            $this->vista->showView(
                'detalle',
                $datos
            );
        }
    }
}

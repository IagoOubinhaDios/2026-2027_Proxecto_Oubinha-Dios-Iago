<?php

namespace controller;

use core\Request;
use core\Response;
use model\UsuarioModel;
use model\RefugioModel;
use model\vo\UsuarioVo;

class UsuarioController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    public function index(): void
    {
        $tipoSesion = (int) ($_SESSION['usuario']['tipo'] ?? 0);

        if ($tipoSesion !== 1) {
            $_SESSION['flash_error'] = 'No tienes permitido ver los usuarios';
            header('Location: /animales');
            exit;
        }

        $filters = [
            'nombre' => $_GET['nombre'] ?? '',
            'apellidos' => $_GET['apellidos'] ?? '',
            'email' => $_GET['email'] ?? '',
            'telefono' => $_GET['telefono'] ?? '',
            'localizacion' => $_GET['localizacion'] ?? '',
            'id_tipo' => $_GET['id_tipo'] ?? '',
            'estado' => $_GET['estado'] ?? ''
        ];

        $usuarios = UsuarioModel::getFilter($filters);

        // Petición AJAX
        if (($_GET['ajax'] ?? '') === '1') {

            if ($usuarios === null) {
                Response::json([
                    'error' => 'No se pudieron obtener los usuarios'
                ], 500);
            }

            $datos = [];

            foreach ($usuarios as $usuario) {
                $datos[] = [
                    'id_usuario' => $usuario->getIdUsuario(),
                    'nombre_usuario' => $usuario->getNombreUsuario(),
                    'nombre' => $usuario->getNombre(),
                    'apellidos' => $usuario->getApellidos(),
                    'email' => $usuario->getEmail(),
                    'fotografia' => $usuario->getFotografia()
                ];
            }

            Response::json($datos);
        }

        // Navegación normal
        $this->vista->showView(
            'listado',
            [
                'tipo' => 'usuario',
                'usuarios' => $usuarios ?? [],
                'error' => $usuarios === null
                    ? 'No se pudieron obtener los usuarios'
                    : null
            ]
        );
    }

    public function show(int $id_usuario): void
    {
        try {
            $idSesion = (int) ($_SESSION['usuario']['id'] ?? 0);
            $tipoSesion = (int) ($_SESSION['usuario']['tipo'] ?? 0);

            // Comprobar si el usuario existe
            $usuario = UsuarioModel::get($id_usuario);

            if (!$usuario) {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'usuario',
                        'usuarios' => UsuarioModel::getFilter(),
                        'errores' => [
                            'Usuario no encontrado'
                        ]
                    ]
                );

                return;
            }

            // Solo el administrador o el propio usuario pueden consultar el detalle
            if ($tipoSesion !== 1 && $idSesion !== $id_usuario) {
                header('Location: /animales');
                exit;
            }

            // Mostrar el detalle
            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'usuario',
                    'usuario' => $usuario
                ]
            );

        } catch (\Throwable $th) {
            error_log('UsuarioController->show() ' . $th->getMessage());

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'usuario',
                    'usuarios' => UsuarioModel::getFilter(),
                    'errores' => [
                        'Error al buscar usuario'
                    ]
                ]
            );
        }
    }

    public function add()
    {
        $refugios = RefugioModel::getRefugiosSinCuenta();

        $this->vista->showView(
            'formulario',
            [
                'tipo' => 'usuario',
                'refugios' => $refugios
            ]
        );
    }

    public function store(): void
    {
        $esAjax = ($_POST['ajax'] ?? '') === '1';
        $errores = [];

        try {
            $nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
            $nombre = trim($_POST['nombre'] ?? '');
            $apellidos = trim($_POST['apellidos'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $contrasena = trim($_POST['contrasena'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $localizacion = trim($_POST['ubicacion'] ?? '');
            $id_tipo = (int) ($_POST['id_tipo'] ?? 0);

            $id_refugio = empty($_POST['id_refugio'])
                ? null
                : (int) $_POST['id_refugio'];

            if ($nombre_usuario === '') {
                $errores[] = 'Nombre de usuario vacío';
            }

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'Email inválido';
            }

            if ($contrasena === '') {
                $errores[] = 'Contraseña vacía';
            }

            if ($id_tipo <= 0) {
                $errores[] = 'Tipo de usuario inválido';
            }

            if (!empty($errores)) {
                if ($esAjax) {
                    Response::json([
                        'success' => false,
                        'errors' => $errores
                    ], 422);
                }

                $this->vista->showView('formulario', [
                    'tipo' => 'usuario',
                    'errores' => $errores,
                    'refugios' => RefugioModel::getRefugiosSinCuenta()
                ]);

                return;
            }

            // Guardar fotografía, si se ha seleccionado una
            $fotografia = null;

            if (
                isset($_FILES['fotografia']) &&
                $_FILES['fotografia']['error'] === UPLOAD_ERR_OK
            ) {
                $nombreTmp = $_FILES['fotografia']['tmp_name'];

                $nombreArchivo = time() . '_' .
                    basename($_FILES['fotografia']['name']);

                $directorio = dirname(__DIR__, 2) . '/uploads/usuarios/';

                if (!is_dir($directorio)) {
                    mkdir($directorio, 0755, true);
                }

                $rutaDestino = $directorio . $nombreArchivo;

                if (move_uploaded_file($nombreTmp, $rutaDestino)) {
                    $fotografia = $nombreArchivo;
                }
            }

            $usuario = new UsuarioVo(
                null,
                $nombre_usuario,
                $nombre,
                $apellidos,
                $email,
                $contrasena,
                $telefono,
                $localizacion,
                $id_tipo,
                'Activo',
                $fotografia,
                date('Y-m-d H:i:s'),
                false,
                $id_refugio
            );

            if (!UsuarioModel::add($usuario)) {
                if ($esAjax) {
                    Response::json([
                        'success' => false,
                        'error' => 'No se pudo crear el usuario'
                    ], 500);
                }

                $this->vista->showView('formulario', [
                    'tipo' => 'usuario',
                    'refugios' => RefugioModel::getRefugiosSinCuenta(),
                    'errores' => ['No se pudo crear el usuario']
                ]);

                return;
            }

            $_SESSION['flash_success'] = 'Usuario creado correctamente';

            if ($esAjax) {
                Response::json([
                    'success' => true,
                    'redirect' => '/login'
                ]);
            }

            // Envío tradicional
            $this->vista->showView('login');

        } catch (\Throwable $th) {
            error_log('UsuarioController->store() ' . $th->getMessage());

            if ($esAjax) {
                Response::json([
                    'success' => false,
                    'error' => 'Error al crear el usuario'
                ], 500);
            }

            $this->vista->showView('formulario', [
                'tipo' => 'usuario',
                'refugios' => RefugioModel::getRefugiosSinCuenta(),
                'errores' => ['Error al crear el usuario']
            ]);
        }
    }

    public function update(int $id_usuario)
    {
        $usuarioActual = null;
        $esAjax = ($_POST['ajax'] ?? '') === '1';

        try {
            $usuarioActual = UsuarioModel::get($id_usuario);

            if (!$usuarioActual) {
                if ($esAjax) {
                    Response::json([
                        'success' => false,
                        'error' => 'Usuario no encontrado'
                    ], 404);
                }

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'usuario',
                        'usuarios' => UsuarioModel::getFilter(),
                        'errores' => [
                            'Usuario no encontrado'
                        ]
                    ]
                );

                return;
            }

            // Conservar la fotografía actual si no se selecciona otra
            $fotografia = $usuarioActual->getFotografia();

            if (
                isset($_FILES['fotografia']) &&
                $_FILES['fotografia']['error'] === UPLOAD_ERR_OK
            ) {
                $nombreTmp = $_FILES['fotografia']['tmp_name'];

                $nombreArchivo =
                    time() . '_' .
                    basename($_FILES['fotografia']['name']);

                $directorio =
                    dirname(__DIR__, 2) . '/uploads/usuarios/';

                if (!is_dir($directorio)) {
                    mkdir($directorio, 0755, true);
                }

                $rutaDestino = $directorio . $nombreArchivo;

                if (move_uploaded_file($nombreTmp, $rutaDestino)) {
                    $fotografia = $nombreArchivo;
                }
            }

            $esAdmin = $_SESSION['usuario']['tipo'] == 1;

            $usuario = new UsuarioVo(
                $id_usuario,
                trim($_POST['nombre_usuario'] ?? ''),
                trim($_POST['nombre'] ?? ''),
                trim($_POST['apellidos'] ?? ''),
                trim($_POST['email'] ?? ''),
                $usuarioActual->getContrasena(),
                trim($_POST['telefono'] ?? ''),
                trim($_POST['localizacion'] ?? ''),
                $usuarioActual->getIdTipo(),

                $esAdmin
                    ? trim($_POST['estado'] ?? 'activo')
                    : $usuarioActual->getEstado(),

                $fotografia,

                $usuarioActual->getFechaRegistro(),

                $esAdmin
                    ? (bool) ($_POST['premium'] ?? 0)
                    : $usuarioActual->getPremium(),

                $usuarioActual->getIdRefugio()
            );

            // Actualizar usuario en la base de datos
            if (!UsuarioModel::update($usuario)) {
                if ($esAjax) {
                    Response::json([
                        'success' => false,
                        'error' => 'No se pudo actualizar el usuario'
                    ], 500);
                }

                $this->vista->showView(
                    'detalle',
                    [
                        'tipo' => 'usuario',
                        'usuario' => $usuarioActual,
                        'errores' => [
                            'No se pudo actualizar el usuario'
                        ]
                    ]
                );

                return;
            }

            // Actualizar los datos de sesión si se modifica el usuario conectado
            if ($_SESSION['usuario']['id'] == $id_usuario) {
                $_SESSION['usuario']['nombre_usuario'] =
                    $usuario->getNombreUsuario();

                $_SESSION['usuario']['email'] =
                    $usuario->getEmail();

                $_SESSION['usuario']['fotografia'] =
                    $usuario->getFotografia();

                $_SESSION['usuario']['tipo'] =
                    $usuario->getIdTipo();

                $_SESSION['usuario']['premium'] =
                    $usuario->getPremium();
            }

            // Respuesta AJAX
            if ($esAjax) {
                Response::json([
                    'success' => true,
                    'message' => 'Usuario actualizado correctamente',
                    'nombre_usuario' => $usuario->getNombreUsuario(),
                    'fotografia' => $usuario->getFotografia()
                ]);
            }

            // Respuesta normal
            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'usuario',
                    'usuario' => UsuarioModel::get($id_usuario)
                ]
            );

        } catch (\Throwable $th) {
            error_log('UsuarioController->update() ' . $th->getMessage());

            if ($esAjax) {
                Response::json([
                    'success' => false,
                    'error' => 'Error al actualizar el usuario'
                ], 500);
            }

            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'usuario',
                    'usuario' => $usuarioActual,
                    'errores' => [
                        'Error al actualizar el usuario'
                    ]
                ]
            );
        }
    }

    public function destroy(int $id_usuario): void
    {
        $esAjax = ($_GET['ajax'] ?? '') === '1';

        try {
            $idSesion = (int) ($_SESSION['usuario']['id'] ?? 0);
            $tipoSesion = (int) ($_SESSION['usuario']['tipo'] ?? 0);

            // Solo el administrador o el propio usuario pueden eliminar la cuenta
            if ($tipoSesion !== 1 && $idSesion !== $id_usuario) {
                if ($esAjax) {
                    Response::json([
                        'success' => false,
                        'error' => 'No tienes permiso para eliminar este usuario'
                    ], 403);
                }

                $this->vista->showView('detalle', [
                    'tipo' => 'usuario',
                    'usuario' => UsuarioModel::get($id_usuario),
                    'errores' => ['No tienes permiso para eliminar este usuario']
                ]);

                return;
            }

            $esPropiaCuenta = $idSesion === $id_usuario;

            if (!UsuarioModel::delete($id_usuario)) {
                if ($esAjax) {
                    Response::json([
                        'success' => false,
                        'error' => 'No se pudo eliminar el usuario'
                    ], 500);
                }

                $this->vista->showView('detalle', [
                    'tipo' => 'usuario',
                    'usuario' => UsuarioModel::get($id_usuario),
                    'errores' => ['No se pudo eliminar el usuario']
                ]);

                return;
            }

            // El usuario ha eliminado su propia cuenta
            if ($esPropiaCuenta) {
                $_SESSION = [];

                if (ini_get('session.use_cookies')) {
                    $params = session_get_cookie_params();

                    setcookie(
                        session_name(),
                        '',
                        time() - 42000,
                        $params['path'],
                        $params['domain'],
                        $params['secure'],
                        $params['httponly']
                    );
                }

                session_destroy();

                // Abrir una nueva sesión para conservar el mensaje tras la redirección
                session_start();

                $_SESSION['flash_success'] = 'Usuario eliminado correctamente';

                $redirect = '/login';

            } else {
                $_SESSION['flash_success'] = 'Usuario eliminado correctamente';

                $redirect = '/usuarios';
            }

            if ($esAjax) {
                Response::json([
                    'success' => true,
                    'redirect' => $redirect
                ]);
            }

            // Navegación tradicional
            header('Location: ' . $redirect);
            exit;

        } catch (\Throwable $th) {
            error_log('UsuarioController->destroy() ' . $th->getMessage());

            if ($esAjax) {
                Response::json([
                    'success' => false,
                    'error' => 'Error al eliminar el usuario'
                ], 500);
            }

            $this->vista->showView('detalle', [
                'tipo' => 'usuario',
                'usuario' => UsuarioModel::get($id_usuario),
                'errores' => ['Error al eliminar el usuario']
            ]);
        }
    }
}
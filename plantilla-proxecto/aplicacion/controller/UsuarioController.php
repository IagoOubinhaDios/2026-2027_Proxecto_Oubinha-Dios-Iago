<?php
namespace controller;
use core\Request;
use core\Response;
use model\UsuarioModel;
use model\RefugioModel;
use model\vo\UsuarioVo;
use Exception;
class UsuarioController extends Controller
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
                'nombre' => $_GET['nombre'] ?? null,
                'apellidos' => $_GET['apellidos'] ?? null,
                'email' => $_GET['email'] ?? null,
                'telefono' => $_GET['telefono'] ?? null,
                'localizacion' => $_GET['localizacion'] ?? null,
                'id_tipo' => $_GET['id_tipo'] ?? null,
                'estado' => $_GET['estado'] ?? null,
                'fecha_registro' => $_GET['fecha_registro'] ?? null
            ];
            $usuarios = UsuarioModel::getFilter($filters);
            if ($usuarios !== null) {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'usuarios',
                        'usuarios' => $usuarios
                    ]
                );
            } else {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'usuarios',
                        'usuarios' => [],
                        'errores' => [
                            'No se pudieron cargar los usuarios'
                        ]
                    ]
                );
            }
        } catch (\Throwable $th) {
            error_log("UsuarioController->index() " . $th->getMessage());
            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'usuarios',
                    'usuarios' => [],
                    'errores' => [
                        'Error al cargar los usuarios'
                    ]
                ]
            );
        }
    }

    public function show(int $id_usuario)
    {
        try {
            $usuario = UsuarioModel::get($id_usuario);
            if (!$usuario) {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'usuarios',
                        'usuarios' => UsuarioModel::getFilter(),
                        'errores' => [
                            'Usuario no encontrado'
                        ]
                    ]
                );
                return;
            }
            $this->vista->showView("detalle", [ 'tipo' => 'usuario', 'usuario' => $usuario]);
        } catch (\Throwable $th) {
            error_log("UsuarioController->show() " . $th->getMessage());
            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'usuarios',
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
            "formulario",
            [
                'tipo' => 'usuario',
                "refugios" => $refugios
            ]
        );
    }

    public function store()
    {
        $errores = [];
        $nombre_usuario = trim($_POST['nombre_usuario'] ?? '');
        $nombre = trim($_POST['nombre'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $contrasena = trim($_POST['contrasena'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $localizacion = trim($_POST['ubicacion'] ?? '');
        $id_tipo = (int) ($_POST['id_tipo'] ?? 0);
        $fotografia = null;
        $id_refugio = empty($_POST['id_refugio']) ? null : (int) $_POST['id_refugio'];
        if ($nombre_usuario === '') {
            $errores[] = "Nombre usuario vacío";
        }
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = "Email inválido";
        }
        if ($contrasena === '') {
            $errores[] = "Contraseña vacía";
        }
        if ($id_tipo <= 0) {
            $errores[] = "Tipo usuario inválido";
        }
        if (isset($_FILES['fotografia']) && $_FILES['fotografia']['error'] === UPLOAD_ERR_OK) {
            $nombreTmp = $_FILES['fotografia']['tmp_name'];
            $nombreArchivo = time() . "_" . basename($_FILES['fotografia']['name']);
            $rutaDestino = __DIR__ . "/../uploads/usuarios/" . $nombreArchivo;
            if (move_uploaded_file($nombreTmp, $rutaDestino)) {
                $fotografia = "usuarios/" . $nombreArchivo;
            }
        }
        if (!empty($errores)) {
            $refugios = RefugioModel::getRefugiosSinCuenta();
            $this->vista->showView("formulario", ['tipo' => 'usuario', "errores" => $errores, "refugios" => $refugios]);
            return;
        }
        $usuario = new UsuarioVo(null, $nombre_usuario, $nombre, $apellidos, $email, $contrasena, $telefono, $localizacion, $id_tipo, 'Activo', $fotografia, date('Y-m-d H:i:s'), false, $id_refugio);
        if (!UsuarioModel::add($usuario)) {
            $this->vista->showView(
                "formulario",
                [
                    'tipo' => 'usuario',
                    'refugios' => RefugioModel::getRefugiosSinCuenta(),
                    'errores' => [
                        'No se pudo crear el usuario'
                    ]
                ]
            );
        } else {
            $this->vista->showView(
                "login",
                [
                    'success' => 'Usuario creado correctamente'
                ]
            );
        }

    }

    public function update(int $id_usuario)
    {
        try {

            $usuarioActual = UsuarioModel::get($id_usuario);
            if (!$usuarioActual) {
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'usuarios',
                        'usuarios' => UsuarioModel::getFilter(),
                        'errores' => [
                            'Usuario no encontrado'
                        ]
                    ]
                );
                return;
            }

            $fotografia = $usuarioActual->getFotografia();
            if (isset($_FILES['fotografia']) && $_FILES['fotografia']['error'] === UPLOAD_ERR_OK) {
                $nombreTmp = $_FILES['fotografia']['tmp_name'];
                $nombreArchivo = time() . "_" . basename($_FILES['fotografia']['name']);
                $rutaDestino = __DIR__ . "/../uploads/usuarios/" . $nombreArchivo;
                if (move_uploaded_file($nombreTmp, $rutaDestino)) {
                    $fotografia = "usuarios/" . $nombreArchivo;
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

            if (!UsuarioModel::update($usuario)) {
                $this->vista->showView(
                    "detalle",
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
            if ($_SESSION['usuario']['id'] == $id_usuario) {
                $_SESSION['usuario']['nombre_usuario'] = $usuario->getNombreUsuario();
                $_SESSION['usuario']['email'] = $usuario->getEmail();
                $_SESSION['usuario']['fotografia'] = $usuario->getFotografia();
                $_SESSION['usuario']['tipo'] == $usuario->getIdTipo();
                $_SESSION['usuario']['premium'] == $usuario->getPremium();
            }
            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'usuario',
                    'usuario' => UsuarioModel::get($id_usuario),
                    'success' => 'Usuario actualizado correctamente'
                ]
            );
        } catch (\Throwable $th) {
            error_log("UsuarioController->update() " . $th->getMessage());
            $this->vista->showView(
                "detalle",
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
    public function destroy(int $id_usuario)
    {
        try {
            if (!UsuarioModel::delete($id_usuario)) {
                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'usuario',
                        'usuario' => UsuarioModel::getById($id_usuario),
                        'errores' => [
                            'No se pudo borrar el usuario'
                        ]
                    ]
                );
            } else {
                if ($_SESSION['usuario']['id'] == $id_usuario) {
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

                    $this->vista->showView(
                        "login",
                        [
                            'success' => 'Usuario eliminado correctamente'
                        ]
                    );
                    return;
                }
                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'usuarios',
                        'usuarios' => UsuarioModel::getFilter(),
                        'success' => 'Usuario eliminado correctamente'
                    ]
                );

            }
        } catch (\Throwable $th) {
            error_log("UsuarioController->destroy() " . $th->getMessage());
            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'usuario',
                    'usuario' => UsuarioModel::getById($id_usuario),
                    'errores' => [
                        'Error al eliminar el usuario'
                    ]
                ]
            );
        }
    }
}

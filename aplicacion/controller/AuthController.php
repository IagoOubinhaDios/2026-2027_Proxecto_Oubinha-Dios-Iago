<?php
namespace controller;

use view\View;
use core\Request;
use core\Response;
use model\UsuarioModel;
use model\AnimalModel;
use model\RefugioModel;
use model\EstadosAnimalModel;
use model\vo\UsuarioVo;
use Exception;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;

class AuthController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    public function showLogin()
    {

        $this->crearUsuariosPorDefecto();

        if (isset($_SESSION['usuario'])) {

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'animales',
                    'animales' => AnimalModel::getFilter(),
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get()
                ]
            );

            return;
        }

        $this->vista->showView("login");
    }

    private function crearUsuariosPorDefecto(): void
    {
        $tipos = [
            1 => [
                'nombre_usuario' => 'admin',
                'nombre' => 'Administrador',
                'apellidos' => 'Sistema',
                'email' => 'admin@gmail.com',
                'telefono' => '600000000',
                'localizacion' => 'Rua Chasan, 9'
            ],
            2 => [
                'nombre_usuario' => 'ioubina',
                'nombre' => 'Iago',
                'apellidos' => 'Oubinha Dios',
                'email' => 'usuario@gmail.com',
                'telefono' => '644037250',
                'localizacion' => 'Rua Chasan, 19'
            ],
            3 => [
                'nombre_usuario' => 'pfelices',
                'email' => 'refugio@gmail.com',
                'telefono' => '698227713',
                'localizacion' => 'Calle San Andrés, 17',
                'id_refugio' => 1
            ]
        ];

        foreach ($tipos as $idTipo => $datos) {

            $usuarios = UsuarioModel::getFilter([
                'id_tipo' => $idTipo
            ]);

            if (!empty($usuarios)) {
                continue;
            }

            $usuario = new UsuarioVo(
                null,
                $datos['nombre_usuario'],
                $datos['nombre'] ?? '',
                $datos['apellidos'] ?? '',
                $datos['email'] ?? '',
                'abc',
                $datos['telefono'],
                $datos['localizacion'] ?? '',
                $idTipo,
                'Activo',
                null,
                date('Y-m-d H:i:s'),
                false,
                $datos['id_refugio'] ?? null
            );

            UsuarioModel::add($usuario);
        }
    }

    public function login()
    {

        $user = UsuarioModel::getByNombreUsuarioPassword(
            trim($_POST['nombre_usuario'] ?? ''),
            trim($_POST['contrasena'] ?? '')
        );

        if ($user === null) {

            $this->vista->showView(
                "login",
                [
                    'errores' => [
                        'Usuario o contraseña incorrectos'
                    ]
                ]
            );

            return;
        }

        $token = self::createJwt($user, 3600);

        $_SESSION['usuario'] = [
            'id' => $user->getIdUsuario(),
            'nombre_usuario' => $user->getNombreUsuario(),
            'email' => $user->getEmail(),
            'tipo' => $user->getIdTipo(),
            'id_refugio' => $user->getIdRefugio(),
            'premium' => $user->getPremium(),
            'fotografia' => $user->getFotografia(),
            'token' => $token
        ];

        setcookie(
            "token",
            $token,
            time() + 3600,
            "/",
            "",
            false,
            true
        );

        if ($user->getIdTipo() == 3) {

            $animales = AnimalModel::getFilter([
                'id_refugio' => $user->getIdRefugio()
            ]);

        } else {

            $animales = AnimalModel::getFilter();
        }

        $refugios = RefugioModel::getFilter();
        $estados = EstadosAnimalModel::get();

        $this->vista->showView(
            "listado",
            [
                'tipo' => 'animales',
                'animales' => $animales,
                'refugios' => $refugios,
                'estados' => $estados
            ]
        );
    }


    public function logout()
    {
        $_SESSION = [];

        if (ini_get("session.use_cookies")) {

            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        session_destroy();

        setcookie(
            "token",
            "",
            time() - 3600,
            "/"
        );

        $this->vista->showView(
            "login",
            [
                'success' => 'Sesión cerrada correctamente'
            ]
        );

        exit;
    }

    // public function validateToken()
    // {
    //     $token = $this->request->getHeader('Authorization');

    //     if (!isset($token)) {
    //         Response::json(["messaje" => "Usuario no autenticado."], 401);
    //         return;
    //     }

    //     $token = str_replace('Bearer ', '', $token);

    //     try {
    //         $payload = JWT::decode($token, new Key($this->secretKey, 'HS256'));
    //         Response::json(["messaje" => "Usuario con id $payload->sub e email $payload->email. Autenticado!!"], 200);
    //     } catch (Exception $th) {
    //         Response::json(["messaje" => "Usuario no autenticado."], 401);
    //     }
    // }

    private function createJwt(UsuarioVo $vo, $expireSeconds)
    {
        $payload = [
            "sub" => $vo->getIdUsuario(),
            "nombre" => $vo->getNombreUsuario(),
            "email" => $vo->getEmail(),
            "tipo" => $vo->getIdTipo(),
            "iat" => time(),
            "exp" => time() + $expireSeconds
        ];

        return JWT::encode(
            $payload,
            $_ENV['JWT_SECRET_KEY'],
            $_ENV['JWT_ALGO']
        );
    }
}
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

    public function showLanding()
    {
        if (isset($_SESSION['usuario'])) {
            header('Location: /animales');
            exit;
        }

        $animales = AnimalModel::getFilter([
            'id_estado' => 1
        ]);

        $animales = array_slice($animales ?? [], 0, 4);

        $this->vista->showView("landing", [
            'animales' => $animales
        ]);
    }

    public function showLogin()
    {
        if (isset($_SESSION['usuario'])) {

            $this->vista->showView(
                "listado",
                [
                    'tipo' => 'animal',
                    'animales' => AnimalModel::getFilter(),
                    'refugios' => RefugioModel::getFilter(),
                    'estados' => EstadosAnimalModel::get()
                ]
            );

            return;
        }

        $this->vista->showView("login");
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
                'tipo' => 'animal',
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

        header('Location: /');
        exit;
    }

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
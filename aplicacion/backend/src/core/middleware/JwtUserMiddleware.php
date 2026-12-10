<?php

namespace core\middleware;

use core\Request;
use core\Response;
use model\UsuarioModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Throwable;

class JwtUserMiddleware implements Middleware
{
    public function handle(Request $request)
    {
        $usuarioSesion = $_SESSION['usuario'] ?? null;

        // Si no existe un usuario autenticado, es un invitado.
        if (!$usuarioSesion) {
            $this->denegarAcceso($request);
        }

        $token = $usuarioSesion['token'] ?? null;

        // Si existe un usuario, pero no tiene token, la sesión es inválida.
        if (!$token) {
            $this->cerrarSesion($request);
        }

        try {

            $payload = JWT::decode(
                $token,
                new Key(
                    $_ENV['JWT_SECRET_KEY'],
                    $_ENV['JWT_ALGO']
                )
            );

            $usuario = UsuarioModel::get((int) $payload->sub);

            if (!$usuario) {
                $this->cerrarSesion($request);
            }

            $request->usuario = $usuario;

        } catch (Throwable $e) {

            $this->cerrarSesion($request);

        }
    }

    /**
     * Deniega el acceso a los invitados en rutas protegidas.
     */
    private function denegarAcceso(Request $request): void
    {
        $mensaje = 'No tienes permitido acceder a esta sección.';

        $esAjax =
            ($_GET['ajax'] ?? $_POST['ajax'] ?? '') === '1';

        if ($esAjax) {

            http_response_code(403);
            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'success' => false,
                'error' => $mensaje,
                'redirect' => '/animales'
            ]);

            exit;
        }

        $_SESSION['flash_error'] = $mensaje;

        header('Location: /animales');
        exit;
    }

    /**
     * Cierra la sesión cuando el JWT ha caducado o es inválido.
     */
    private function cerrarSesion(Request $request): void
    {
        $_SESSION = [];

        setcookie(
            'token',
            '',
            time() - 3600,
            '/',
            '',
            false,
            true
        );

        $esAjax =
            ($_GET['ajax'] ?? $_POST['ajax'] ?? '') === '1';

        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        // Eliminar también la cookie de la sesión PHP anterior.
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

        // Crear una sesión nueva para conservar el mensaje.
        session_start();
        session_regenerate_id(true);

        $_SESSION['flash_error'] =
            'Tu sesión ha caducado. Inicia sesión de nuevo.';

        if ($esAjax) {
            Response::json([
                'success' => false,
                'error' => 'Tu sesión ha caducado. Inicia sesión de nuevo.',
                'redirect' => '/login'
            ], 401);
        }

        header('Location: /login');
        exit;
    }
}
<?php

namespace core\middleware;

use core\Request;
use core\Response;
use model\UsuarioModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Throwable;

class JwtUserInvitadoMiddleware implements Middleware
{
    public function handle(Request $request)
    {
        $usuarioSesion = $_SESSION['usuario'] ?? null;

        // Si no hay usuario autenticado, permitir acceso como invitado.
        if (!$usuarioSesion) {
            return;
        }

        $token = $usuarioSesion['token'] ?? null;

        // Si existe un usuario, pero no tiene JWT, cerrar sesión.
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
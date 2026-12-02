<?php

namespace core\middleware;

use core\Request;
use model\UsuarioModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Throwable;

class JwtUserMiddleware implements Middleware
{
    public function handle(Request $request)
    {
        $token = $_SESSION['usuario']['token'] ?? null;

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
        // Eliminar los datos de la sesión antigua.
        $_SESSION = [];

        // Eliminar la cookie del JWT.
        setcookie(
            'token',
            '',
            time() - 3600,
            '/',
            '',
            false,
            true
        );

        // Destruir la sesión antigua.
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        // Comprobar si la petición es AJAX.
        $esAjax =
            ($_GET['ajax'] ?? $_POST['ajax'] ?? '') === '1';

        if ($esAjax) {

            http_response_code(401);
            header('Content-Type: application/json; charset=utf-8');

            echo json_encode([
                'success' => false,
                'error' => 'Tu sesión ha caducado. Inicia sesión de nuevo.',
                'redirect' => '/login'
            ]);

            exit;
        }

        // Crear una nueva sesión.
        session_start();

        // Generar un nuevo identificador de sesión.
        session_regenerate_id(true);

        // Guardar el mensaje para mostrarlo en el login.
        $_SESSION['flash_error'] =
            'Tu sesión ha caducado. Inicia sesión de nuevo.';

        // Volver al login.
        header('Location: /login');
        exit;
    }
}
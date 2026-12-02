<?php

namespace core\middleware;

use core\Request;
use model\UsuarioModel;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class JwtUserMiddleware implements Middleware
{
    public function handle(Request $request)
    {
        $token =
            $_SESSION['usuario']['token']
            ?? null;

        if (!$token) {

            header("Location: /login");

            exit;
        }

        try {

            $payload = JWT::decode(
                $token,
                new Key(
                    $_ENV['JWT_SECRET_KEY'],
                    $_ENV['JWT_ALGO']
                )
            );

            $request->usuario =
                UsuarioModel::get(
                    (int) $payload->sub
                );

        } catch (Exception $e) {

            die($e->getMessage());
        }
    }
}
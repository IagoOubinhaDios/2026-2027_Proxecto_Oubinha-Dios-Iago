<?php
namespace core;

class Router
{

    private $routes = [];

    public function get(string $uri, array $handler, array $middlewares = [])
    {
        $this->routes[] = ['method' => 'GET', 'uri' => $uri, 'handler' => $handler, 'middlewares' => $middlewares];
    }

    public function post(string $uri, array $handler, array $middlewares = [])
    {
        $this->routes[] = ['method' => 'POST', 'uri' => $uri, 'handler' => $handler, 'middlewares' => $middlewares];
    }

    public function put(string $uri, array $handler, array $middlewares = [])
    {
        $this->routes[] = ['method' => 'PUT', 'uri' => $uri, 'handler' => $handler, 'middlewares' => $middlewares];
    }

    public function patch(string $uri, array $handler, array $middlewares = [])
    {
        $this->routes[] = ['method' => 'PATCH', 'uri' => $uri, 'handler' => $handler, 'middlewares' => $middlewares];
    }

    public function delete(string $uri, array $handler, array $middlewares = [])
    {
        $this->routes[] = ['method' => 'DELETE', 'uri' => $uri, 'handler' => $handler, 'middlewares' => $middlewares];

    }

    public function dispatch(Request $request)
    {
        // Recorro todos los endpoints declarados
        foreach ($this->routes as $route) {
            if ($route['method'] == $request->method()) {
                $patern = '#^' . preg_replace('#\{[\w]+\}#', '([\w :]+)', $route['uri']) . '$#';

                // Compruebo si la uri encaja
                if (preg_match($patern, $request->uri(), $matches)) {
                    unset($matches[0]);

                    //Procesamos la pila de middlewares
                    foreach($route['middlewares'] as $middleware){
                        (new $middleware())->handle($request);
                    }

                    // Llamar al método del controlador adecuado
                    $controller = new $route['handler'][0]($request);
                    call_user_func_array([$controller, $route['handler'][1]], $matches);
                    return;
                }
            }

        }
        http_response_code(404);
        header('Location: /');
    }
}
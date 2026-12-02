<?php

namespace controller;

use core\Request;
use core\Response;
use model\FavoritoModel;
use model\AnimalModel;
use model\EstadosAnimalModel;
use model\RefugioModel;
use model\vo\FavoritoVo;

class FavoritoController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    // =========================
    // AUXILIARES AJAX
    // =========================

    private function esAjax(): bool
    {
        return (
            ($_GET['ajax'] ?? '') === '1' ||
            ($_POST['ajax'] ?? '') === '1'
        );
    }

    private function responderJson(array $datos, int $codigo = 200): void
    {
        http_response_code($codigo);
        header('Content-Type: application/json; charset=utf-8');

        echo json_encode(
            $datos,
            JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE
        );

        exit;
    }

    /**
     * Convierte los animales favoritos a datos JSON.
     */
    private function datosFavoritos(array $animales): array
    {
        $resultado = [];

        foreach ($animales as $animal) {
            $resultado[] = [
                'id_animal' => $animal->getIdAnimal(),
                'nombre' => $animal->getNombre(),
                'fotografia' => $animal->getFotografia(),
                'especie' => $animal->getEspecie(),
                'raza' => $animal->getRaza(),
                'edad' => $animal->getEdad(),
                'sexo' => $animal->getSexo()
            ];
        }

        return $resultado;
    }

    /**
     * Comprueba si el usuario actual puede consultar los favoritos
     * de otro usuario.
     */
    private function puedeVerFavoritos(int $idUsuario): bool
    {
        if (!isset($_SESSION['usuario'])) {
            return false;
        }

        $tipoUsuario = (int) ($_SESSION['usuario']['tipo'] ?? 0);
        $idSesion = (int) ($_SESSION['usuario']['id'] ?? 0);

        return $tipoUsuario === 1 || $idSesion === $idUsuario;
    }

    // =========================
    // API
    // =========================

    public function index_usuario(int $idUsuario)
    {
        try {

            if (!$this->puedeVerFavoritos($idUsuario)) {

                if ($this->esAjax()) {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'No tienes permiso para consultar estos favoritos'
                    ], 403);
                }

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'animal',
                        'animales' => AnimalModel::getFilter(),
                        'refugios' => RefugioModel::getFilter(),
                        'estados' => EstadosAnimalModel::get(),
                        'errores' => [
                            'No tienes permitido ver los animales favoritos del usuario solicitado'
                        ]
                    ]
                );

                return;
            }

            $favoritos = FavoritoModel::getByUsuarioId($idUsuario);

            if ($this->esAjax()) {
                $this->responderJson(
                    $this->datosFavoritos($favoritos)
                );
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'favorito',
                    'animales' => $favoritos
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                'FavoritoController->index_usuario(): '
                . $th->getMessage()
            );

            if ($this->esAjax()) {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Error al cargar favoritos'
                ], 500);
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'favorito',
                    'animales' => [],
                    'errores' => [
                        'Error al cargar favoritos'
                    ]
                ]
            );
        }
    }

    public function store(int $idUsuario)
    {
        try {

            if (!$this->puedeVerFavoritos($idUsuario)) {
                Response::json(
                    ['error' => 'No tienes permiso para modificar estos favoritos'],
                    403
                );
                return;
            }

            $this->request->validate([
                'id_animal' => 'required|numeric'
            ]);

            $data = $this->request->body();

            $idAnimal = (int) ($data['id_animal'] ?? 0);

            if ($idAnimal <= 0 || !AnimalModel::getById($idAnimal)) {
                Response::json(
                    ['error' => 'Animal no encontrado'],
                    404
                );
                return;
            }

            if (FavoritoModel::existe($idUsuario, $idAnimal)) {
                Response::json(
                    ['error' => 'El animal ya está en favoritos'],
                    409
                );
                return;
            }

            $data['id_usuario'] = $idUsuario;
            $data['id_animal'] = $idAnimal;
            $data['fecha'] = date('Y-m-d H:i:s');

            $vo = FavoritoVo::fromArray($data);

            $favorito = FavoritoModel::add($vo);

            if ($favorito) {

                Response::json(
                    $favorito->toArray(),
                    201
                );

            } else {

                Response::json(
                    ['error' => 'No se pudo añadir a favoritos'],
                    400
                );
            }

        } catch (\Throwable $th) {

            error_log(
                'FavoritoController->store(): '
                . $th->getMessage()
            );

            Response::serverError();
        }
    }

    // =========================
    // LISTADO DE FAVORITOS
    // =========================

    public function index()
    {
        try {

            if (!isset($_SESSION['usuario'])) {

                if ($this->esAjax()) {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'Debes iniciar sesión'
                    ], 401);
                }

                header('Location: /login');
                exit;
            }

            $idUsuario = (int) $_SESSION['usuario']['id'];

            $registros = FavoritoModel::getByUsuarioId($idUsuario);

            if ($this->esAjax()) {
                $this->responderJson(
                    $this->datosFavoritos($registros)
                );
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'favorito',
                    'animales' => $registros
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                'FavoritoController->index(): '
                . $th->getMessage()
            );

            if ($this->esAjax()) {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Error al mostrar favoritos'
                ], 500);
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'favorito',
                    'animales' => [],
                    'errores' => [
                        'Error al mostrar favoritos'
                    ]
                ]
            );
        }
    }

    // =========================
    // AÑADIR FAVORITO
    // =========================

    public function addFavorito(int $idAnimal)
    {
        try {

            if (!isset($_SESSION['usuario'])) {

                if ($this->esAjax()) {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'Debes iniciar sesión'
                    ], 401);
                }

                header('Location: /login');
                exit;
            }

            $idUsuario = (int) $_SESSION['usuario']['id'];

            $animal = AnimalModel::getById($idAnimal);

            if (!$animal) {

                if ($this->esAjax()) {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'Animal no encontrado'
                    ], 404);
                }

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'animal',
                        'animales' => AnimalModel::getFilter(),
                        'errores' => ['Animal no encontrado']
                    ]
                );

                return;
            }

            // Comprobar si ya está añadido
            if (FavoritoModel::existe($idUsuario, $idAnimal)) {

                if ($this->esAjax()) {
                    $this->responderJson([
                        'success' => true,
                        'already_exists' => true,
                        'message' => 'El animal ya está en favoritos'
                    ]);
                }

                $this->vista->showView(
                    'detalle',
                    [
                        'tipo' => 'animal',
                        'animal' => $animal,
                        'success' => 'El animal ya está en favoritos'
                    ]
                );

                return;
            }

            $favorito = new FavoritoVo(
                null,
                $idUsuario,
                $idAnimal,
                date('Y-m-d H:i:s')
            );

            if (!FavoritoModel::add($favorito)) {

                if ($this->esAjax()) {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'No se pudo añadir a favoritos'
                    ], 500);
                }

                $this->vista->showView(
                    'detalle',
                    [
                        'tipo' => 'animal',
                        'animal' => $animal,
                        'errores' => [
                            'No se pudo añadir a favoritos'
                        ]
                    ]
                );

                return;
            }

            if ($this->esAjax()) {
                $this->responderJson([
                    'success' => true,
                    'already_exists' => false,
                    'message' => 'Añadido a favoritos correctamente'
                ], 201);
            }

            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'animal',
                    'animal' => $animal,
                    'success' => 'Añadido a favoritos correctamente'
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                'FavoritoController->addFavorito(): '
                . $th->getMessage()
            );

            if ($this->esAjax()) {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Error al añadir a favoritos'
                ], 500);
            }

            $this->vista->showView(
                'detalle',
                [
                    'tipo' => 'animal',
                    'animal' => AnimalModel::getById($idAnimal),
                    'errores' => ['Error al añadir a favoritos']
                ]
            );
        }
    }

    // =========================
    // ELIMINAR FAVORITO
    // =========================

    public function deleteFavorito(int $idAnimal)
    {
        try {

            if (!isset($_SESSION['usuario'])) {

                if ($this->esAjax()) {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'Debes iniciar sesión'
                    ], 401);
                }

                header('Location: /login');
                exit;
            }

            $idUsuario = (int) $_SESSION['usuario']['id'];

            if (!FavoritoModel::existe($idUsuario, $idAnimal)) {

                if ($this->esAjax()) {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'Este animal no está en tus favoritos'
                    ], 404);
                }

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'favorito',
                        'animales' => FavoritoModel::getByUsuarioId($idUsuario),
                        'errores' => [
                            'El animal no está en tus favoritos'
                        ]
                    ]
                );

                return;
            }

            if (!FavoritoModel::delete($idUsuario, $idAnimal)) {

                if ($this->esAjax()) {
                    $this->responderJson([
                        'success' => false,
                        'error' => 'No se pudo eliminar de favoritos'
                    ], 500);
                }

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'favorito',
                        'animales' => FavoritoModel::getByUsuarioId($idUsuario),
                        'errores' => [
                            'No se pudo eliminar de favoritos'
                        ]
                    ]
                );

                return;
            }

            if ($this->esAjax()) {
                $this->responderJson([
                    'success' => true,
                    'message' => 'Favorito eliminado correctamente',
                    'id_animal' => $idAnimal
                ]);
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'favorito',
                    'animales' => FavoritoModel::getByUsuarioId($idUsuario),
                    'success' => 'Favorito eliminado correctamente'
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                'FavoritoController->deleteFavorito(): '
                . $th->getMessage()
            );

            if ($this->esAjax()) {
                $this->responderJson([
                    'success' => false,
                    'error' => 'Error al eliminar de favoritos'
                ], 500);
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'favorito',
                    'animales' => FavoritoModel::getByUsuarioId(
                        (int) ($_SESSION['usuario']['id'] ?? 0)
                    ),
                    'errores' => ['Error al eliminar de favoritos']
                ]
            );
        }
    }
}

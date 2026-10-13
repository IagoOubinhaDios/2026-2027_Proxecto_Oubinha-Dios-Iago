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
    // API
    // =========================

    public function index_usuario(int $idUsuario)
    {
        try {

            if ($_SESSION['usuario']['tipo'] !== 1 && $_SESSION['usuario']['id'] !== $idUsuario) {
                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'animales',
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

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'favoritos',
                    'animales' => $favoritos
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "FavoritoController->index_usuario() " .
                $th->getMessage()
            );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'favoritos',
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

            $this->request->validate([
                'id_animal' => 'required|numeric'
            ]);

            $data = $this->request->body();

            $data['id_usuario'] = $idUsuario;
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
                "FavoritoController->store() " .
                $th->getMessage()
            );

            Response::serverError();
        }
    }

    public function index()
    {
        try {

            if (!isset($_SESSION['usuario'])) {

                header("Location: /login");
                exit;
            }

            $idUsuario = $_SESSION['usuario']['id'];

            $registros =
                FavoritoModel::getByUsuarioId(
                    $idUsuario
                );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'favoritos',
                    'animales' => $registros
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "FavoritoController->index() " .
                $th->getMessage()
            );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'favoritos',
                    'animales' => [],
                    'errores' => [
                        'Error al mostrar favoritos'
                    ]
                ]
            );
        }
    }

    public function addFavorito(int $idAnimal)
    {
        try {

            if (!isset($_SESSION['usuario'])) {

                header("Location: /login");
                exit;
            }

            $idUsuario = $_SESSION['usuario']['id'];

            $animal =
                AnimalModel::getById($idAnimal);

            if (!$animal) {

                $this->vista->showView(
                    "listado",
                    [
                        'tipo' => 'animales',
                        'animales' =>
                            AnimalModel::getFilter(),
                        'errores' => [
                            'Animal no encontrado'
                        ]
                    ]
                );

                return;
            }

            if (
                FavoritoModel::existe(
                    $idUsuario,
                    $idAnimal
                )
            ) {

                $this->vista->showView(
                    "detalle",
                    [
                        'tipo' => 'animal',
                        'animal' => $animal,
                        'success' => 
                            'El animal ya está en favoritos'
                        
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

                $this->vista->showView(
                    "detalle",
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

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'animal',
                    'animal' => $animal,
                    'success' => 'Añadido a favoritos correctamente'
                    
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "FavoritoController->addFavorito() " .
                $th->getMessage()
            );

            $this->vista->showView(
                "detalle",
                [
                    'tipo' => 'animal',
                    'animal' =>
                        AnimalModel::getById($idAnimal),
                    'errores' => [
                        $th->getMessage()
                    ]
                ]
            );
        }
    }

    public function deleteFavorito(int $idAnimal)
    {
        try {

            if (!isset($_SESSION['usuario'])) {

                header("Location: /login");
                exit;
            }

            $idUsuario =
                $_SESSION['usuario']['id'];

            if (
                !FavoritoModel::delete(
                    $idUsuario,
                    $idAnimal
                )
            ) {

                $this->vista->showView(
                    'listado',
                    [
                        'tipo' => 'favoritos',
                        'animales' =>
                            FavoritoModel::getByUsuarioId(
                                $idUsuario
                            ),
                        'errores' => [
                            'No se pudo eliminar de favoritos'
                        ]
                    ]
                );

                return;
            }

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'favoritos',
                    'animales' =>
                        FavoritoModel::getByUsuarioId(
                            $idUsuario
                        ),
                    'success' => 'Favorito eliminado correctamente'
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "FavoritoController->deleteFavorito() " .
                $th->getMessage()
            );

            $this->vista->showView(
                'listado',
                [
                    'tipo' => 'favoritos',
                    'animales' =>
                        FavoritoModel::getByUsuarioId(
                            $_SESSION['usuario']['id']
                        ),
                    'errores' => [
                        $th->getMessage()
                    ]
                ]
            );
        }
    }
}
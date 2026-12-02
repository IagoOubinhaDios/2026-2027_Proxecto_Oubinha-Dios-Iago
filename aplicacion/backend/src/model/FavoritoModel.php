<?php

namespace model;

use model\vo\FavoritoVo;
use model\vo\AnimalVo;
use PDO;
use PDOException;

class FavoritoModel extends Model
{

    /**
     * Obtiene todos los favoritos de un usuario específico.
     */
    public static function getByUsuarioId(int $idUsuario): array
    {
        $sql = 'SELECT A.*
            FROM FAVORITOS F
            INNER JOIN ANIMALES A ON F.id_animal = A.id_animal
            WHERE F.id_usuario = :id_u
            ORDER BY F.fecha DESC';

        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(
                ':id_u',
                $idUsuario,
                PDO::PARAM_INT
            );

            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = AnimalVo::fromArray($row);
            }

        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;

        }
        return $results;
    }

    // Comprueba si un animal ya está marcado como favorito por el usuario
    public static function existe(int $id_usuario, int $id_animal): bool
    {
        $sql = 'SELECT COUNT(*) 
            FROM FAVORITOS 
            WHERE id_usuario = :id_usuario
            AND id_animal = :id_animal';

        $db = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':id_usuario',
                $id_usuario,
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':id_animal',
                $id_animal,
                PDO::PARAM_INT
            );

            $stmt->execute();

            return $stmt->fetchColumn() > 0;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            return false;

        } finally {

            $db = null;

        }
    }

    /**
     * Añade un animal a favoritos de un usuario.
     * * @param FavoritoVo $fav Objeto con id_usuario e id_animal
     * @return FavoritoVo|null El objeto insertado o null si falla
     */
    public static function add(FavoritoVo $favorito): ?FavoritoVo
    {
        $sql = 'INSERT INTO FAVORITOS
                (id_usuario, id_animal, fecha)
                VALUES
                (:id_usuario, :id_animal, :fecha)';

        $db = null;
        $result = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':id_usuario',
                $favorito->getIdUsuario(),
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':id_animal',
                $favorito->getIdAnimal(),
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':fecha',
                $favorito->getFecha(),
                PDO::PARAM_STR
            );

            $stmt->execute();

            $favorito->setIdFavorito(
                (int) $db->lastInsertId()
            );

            $result = $favorito;

        } catch (PDOException $e) {

            error_log($e->getMessage());

            $result = null;

        } finally {

            $db = null;
        }

        return $result;
    }

    public static function delete(int $id_usuario, int $id_animal): bool
    {
        $sql = 'DELETE FROM FAVORITOS WHERE id_usuario = :id_u AND id_animal = :id_a';
        $db = null;
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_u', $id_usuario, PDO::PARAM_INT);
            $stmt->bindValue(':id_a', $id_animal, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        } finally {
            $db = null;
        }
    }
}
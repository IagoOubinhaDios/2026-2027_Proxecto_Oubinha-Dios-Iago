<?php

namespace model;

use model\vo\ComentarioVo;
use PDO;
use PDOException;

class ComentarioModel extends Model
{
    public static function getByAnimal(int $idAnimal): array
    {
        $sql = 'SELECT * FROM COMENTARIOS WHERE id_animal = :id ORDER BY fecha DESC';
        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $idAnimal, PDO::PARAM_INT);
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = ComentarioVo::fromArray($row);
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }
        return $results;
    }

    public static function getById(int $id): ?ComentarioVo
    {
        $sql = "SELECT *
        FROM COMENTARIOS
        WHERE id_comentario = :id";

        $db = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':id',
                $id,
                PDO::PARAM_INT
            );

            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                return null;
            }

            return ComentarioVo::fromArray($row);

        } catch (PDOException $e) {

            error_log(
                "ComentarioModel::getById -> " .
                $e->getMessage()
            );

            return null;

        } finally {

            $db = null;
        }
    }

    public static function update(
        ComentarioVo $comentario
    ): bool {

        $sql =
            "UPDATE COMENTARIOS
        SET contenido = :contenido,
            puntuacion = :puntuacion
        WHERE id_comentario = :id";

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':contenido',
                $comentario->getContenido(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':puntuacion',
                $comentario->getPuntuacion(),
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':id',
                $comentario->getIdComentario(),
                PDO::PARAM_INT
            );

            return $stmt->execute();

        } catch (PDOException $e) {

            error_log(
                "ComentarioModel::update -> " .
                $e->getMessage()
            );

            return false;
        }
    }

    public static function add(ComentarioVo $comentario): ?ComentarioVo
    {
        $sql = 'INSERT INTO COMENTARIOS (contenido, puntuacion, fecha, id_usuario, id_animal) 
                VALUES (:cont, :punt, NOW(), :id_u, :id_a)';
        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':cont', $comentario->getContenido(), PDO::PARAM_STR);
            $stmt->bindValue(':punt', $comentario->getPuntuacion(), PDO::PARAM_INT);
            $stmt->bindValue(':id_u', $comentario->getIdUsuario(), PDO::PARAM_INT);
            $stmt->bindValue(':id_a', $comentario->getIdAnimal(), PDO::PARAM_INT);

            $stmt->execute();
            $comentario->setIdComentario((int) $db->lastInsertId());
            return $comentario;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }

    public static function delete(int $id): bool
    {
        $sql = 'DELETE FROM COMENTARIOS
            WHERE id_comentario = :id_comentario';

        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_comentario', $id, PDO::PARAM_INT);
            $result = $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $result = false;
        } finally {
            $db = null;
        }

        return $result;
    }
}
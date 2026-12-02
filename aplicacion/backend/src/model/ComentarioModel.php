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

    public static function getFilter(
        int $idAnimal,
        array $filters = []
    ): array {
        $sql = 'SELECT c.*
            FROM COMENTARIOS c
            WHERE c.id_animal = :id_animal';

        $params = [
            ':id_animal' => $idAnimal
        ];

        if (!empty($filters['usuario'])) {
            $sql .= ' AND EXISTS (
                    SELECT 1
                    FROM USUARIOS u
                    WHERE u.id_usuario = c.id_usuario
                    AND u.nombre_usuario LIKE :usuario
                  )';

            $params[':usuario'] = '%' . $filters['usuario'] . '%';
        }

        if (!empty($filters['contenido'])) {
            $sql .= ' AND c.contenido LIKE :contenido';
            $params[':contenido'] = '%' . $filters['contenido'] . '%';
        }

        if (
            isset($filters['puntuacion']) &&
            $filters['puntuacion'] !== ''
        ) {
            $sql .= ' AND c.puntuacion = :puntuacion';
            $params[':puntuacion'] = (int) $filters['puntuacion'];
        }

        $orden = match ($filters['orden'] ?? '') {
            'puntuacion_desc' => 'c.puntuacion IS NULL ASC, c.puntuacion DESC',
            'puntuacion_asc' => 'c.puntuacion IS NULL ASC, c.puntuacion ASC',
            default => 'c.fecha DESC'
        };

        $sql .= ' ORDER BY ' . $orden . ', c.fecha DESC';

        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);

            foreach ($params as $key => $value) {
                $tipo = $key === ':id_animal' || $key === ':puntuacion'
                    ? PDO::PARAM_INT
                    : PDO::PARAM_STR;

                $stmt->bindValue($key, $value, $tipo);
            }

            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = ComentarioVo::fromArray($row);
            }

            return $results;

        } catch (PDOException $e) {
            error_log(
                'ComentarioModel::getFilter() -> ' . $e->getMessage()
            );

            return [];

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
<?php

namespace model;

use model\vo\AdopcionVo;
use PDO;
use PDOException;

class AdopcionModel extends Model
{
    public static function getById(int $id): ?AdopcionVo
    {
        $sql = "SELECT A.*, AN.id_refugio 
                FROM ADOPCIONES A
                INNER JOIN ANIMALES AN ON A.id_animal = AN.id_animal
                WHERE A.id_adopcion = :id_adopcion";
        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_adopcion', $id, PDO::PARAM_INT);
            $stmt->execute();
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data) {
                return AdopcionVo::fromArray($data);
            }
            return null;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }

    public static function getByIdRefugio(int $idRefugio): ?array
    {
        $sql = "SELECT A.*, AN.id_refugio, AN.nombre AS animal_nombre, AN.especie, AN.raza, AN.edad, AN.sexo, AN.fotografia,
                       EA.nombre AS estado_nombre
                FROM ADOPCIONES A
                INNER JOIN ANIMALES AN ON A.id_animal = AN.id_animal
                INNER JOIN ESTADOS_ADOPCION EA ON A.id_estado = EA.id_estado
                WHERE AN.id_refugio = :id_refugio
                ORDER BY A.fecha DESC";

        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_refugio', $idRefugio, PDO::PARAM_INT);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }

    public static function getByIdAnimal(int $idAnimal): ?array
    {
        $sql = "SELECT AD.*, A.id_refugio, A.nombre AS animal_nombre, A.especie, A.raza, A.sexo, A.edad, A.fotografia,
                       EA.nombre AS estado_nombre
                FROM ADOPCIONES AD
                INNER JOIN ANIMALES A ON AD.id_animal = A.id_animal
                INNER JOIN ESTADOS_ADOPCION EA ON AD.id_estado = EA.id_estado
                WHERE AD.id_animal = :id_animal
                ORDER BY AD.fecha DESC";

        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_animal', $idAnimal, PDO::PARAM_INT);
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = $row;
            }

            return $results;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }


    public static function getFilter(array $filters = []): ?array
    {
        $sql = "SELECT AD.*, A.id_refugio, A.nombre AS animal_nombre,
                   A.especie, A.raza, A.sexo, A.edad, A.fotografia,
                   EA.nombre AS estado_nombre
            FROM ADOPCIONES AD
            INNER JOIN ANIMALES A ON AD.id_animal = A.id_animal
            INNER JOIN ESTADOS_ADOPCION EA ON AD.id_estado = EA.id_estado
            WHERE 1=1";

        $params = [];

        if (!empty($filters['id_usuario'])) {
            $sql .= " AND AD.id_usuario = :id_usuario";
            $params[':id_usuario'] = $filters['id_usuario'];
        }

        if (!empty($filters['id_animal'])) {
            $sql .= " AND AD.id_animal = :id_animal";
            $params[':id_animal'] = $filters['id_animal'];
        }

        if (!empty($filters['id_refugio'])) {
            $sql .= " AND A.id_refugio = :id_refugio";
            $params[':id_refugio'] = $filters['id_refugio'];
        }

        if (!empty($filters['id_estado'])) {
            $sql .= " AND AD.id_estado = :id_estado";
            $params[':id_estado'] = $filters['id_estado'];
        }

        if (!empty($filters['busqueda'])) {
            $sql .= " AND (
                    A.nombre LIKE :busqueda_animal
                    OR CONCAT(AD.nombre, ' ', AD.apellidos) LIKE :busqueda_solicitante
                    OR AD.nombre LIKE :busqueda_nombre
                    OR AD.apellidos LIKE :busqueda_apellidos
                  )";

            $busqueda = '%' . trim($filters['busqueda']) . '%';

            $params[':busqueda_animal'] = $busqueda;
            $params[':busqueda_solicitante'] = $busqueda;
            $params[':busqueda_nombre'] = $busqueda;
            $params[':busqueda_apellidos'] = $busqueda;
        }

        $sql .= " ORDER BY AD.fecha DESC";

        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);

            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }

            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("AdopcionModel::getFilter() " . $e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }


    public static function add(AdopcionVo $adopcion): ?AdopcionVo
    {
        $sql = "INSERT INTO ADOPCIONES
                (id_estado, mensaje, nombre, apellidos, email, telefono, direccion, codigo_postal, fecha, id_usuario, id_animal)
                VALUES
                (1, :mensaje, :nombre, :apellidos, :email, :telefono, :direccion, :codigo_postal, :fecha, :id_usuario, :id_animal)";

        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);

            $stmt->bindValue(':mensaje', $adopcion->getMensaje(), PDO::PARAM_STR);
            $stmt->bindValue(':nombre', $adopcion->getNombre(), PDO::PARAM_STR);
            $stmt->bindValue(':apellidos', $adopcion->getApellidos(), PDO::PARAM_STR);
            $stmt->bindValue(':email', $adopcion->getEmail(), PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $adopcion->getTelefono(), PDO::PARAM_STR);
            $stmt->bindValue(':direccion', $adopcion->getDireccion(), PDO::PARAM_STR);
            $stmt->bindValue(':codigo_postal', $adopcion->getCodigoPostal(), PDO::PARAM_STR);
            $stmt->bindValue(':fecha', $adopcion->getFecha(), PDO::PARAM_STR);
            $stmt->bindValue(':id_usuario', $adopcion->getIdUsuario(), PDO::PARAM_INT);
            $stmt->bindValue(':id_animal', $adopcion->getIdAnimal(), PDO::PARAM_INT);

            $stmt->execute();
            $adopcion->setIdAdopcion((int) $db->lastInsertId());

            return $adopcion;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }

    public static function updateEstado(int $id_adopcion, int $id_estado): bool
    {
        $sql = "UPDATE ADOPCIONES
                SET id_estado = :id_estado
                WHERE id_adopcion = :id_adopcion";
        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_estado', $id_estado, PDO::PARAM_INT);
            $stmt->bindValue(':id_adopcion', $id_adopcion, PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("AdopcionModel::updateEstado() " . $e->getMessage());
            return false;
        } finally {
            $db = null;
        }
    }

    public static function delete(int $id): bool
    {
        $sql = "DELETE FROM ADOPCIONES WHERE id_adopcion = :id_adopcion";
        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_adopcion', $id, PDO::PARAM_INT);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        } finally {
            $db = null;
        }
    }
}
<?php

namespace model;

use model\vo\RefugioVo;
use PDO;
use PDOException;

class RefugioModel extends Model
{
    public static function getById(int $id): ?RefugioVo
    {
        $sql = 'SELECT * FROM REFUGIOS WHERE id_refugio = :id';
        $db = null;
        $result = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data !== false) {
                $result = RefugioVo::fromArray($data);
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }
        return $result;
    }

    public static function get(int $id): ?array
    {
        $sql = "SELECT R.*, COUNT(A.id_animal) AS total_animales
        FROM REFUGIOS R
        LEFT JOIN ANIMALES A ON R.id_refugio = A.id_refugio
        WHERE R.id_refugio = :id
        GROUP BY R.id_refugio";

        try {

            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row)
                return null;

            return [
                'refugio' => RefugioVo::fromArray($row),
                'total_animales' => (int) $row['total_animales']
            ];

        } catch (PDOException $e) {

            error_log($e->getMessage());
            return null;
        }
    }

    public static function getFilter(array $filters = []): ?array
    {
        $sql = "SELECT * FROM REFUGIOS WHERE 1=1";

        $params = [];

        // Filtro por id
        if (!empty($filters['id_refugio'])) {
            $sql .= " AND id_refugio = :id_refugio";
            $params[':id_refugio'] = $filters['id_refugio'];
        }

        // Filtro por nombre
        if (!empty($filters['nombre'])) {
            $sql .= " AND nombre LIKE :nombre";
            $params[':nombre'] = "%" . $filters['nombre'] . "%";
        }

        // Filtro por ciudad
        if (!empty($filters['ciudad'])) {
            $sql .= " AND ciudad LIKE :ciudad";
            $params[':ciudad'] = "%" . $filters['ciudad'] . "%";
        }

        // Filtro por provincia
        if (!empty($filters['provincia'])) {
            $sql .= " AND provincia LIKE :provincia";
            $params[':provincia'] = "%" . $filters['provincia'] . "%";
        }

        // Filtro por comunidad
        if (!empty($filters['comunidad'])) {
            $sql .= " AND comunidad LIKE :comunidad";
            $params[':comunidad'] = "%" . $filters['comunidad'] . "%";
        }

        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = RefugioVo::fromArray($row);
            }

            return $results;
        } catch (PDOException $e) {
            error_log("RefugioModel::getFilter() -> " . $e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }

    // Obtiene los refugios que aún no tienen cuenta creada
    public static function getRefugiosSinCuenta()
    {
        $db = self::getConnection();

        $sql = "SELECT r.*
        FROM REFUGIOS r
        LEFT JOIN USUARIOS u
            ON r.id_refugio = u.id_refugio
        WHERE u.id_refugio IS NULL";

        $stmt = $db->prepare($sql);
        $stmt->execute();

        $refugios = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

            $refugios[] = new RefugioVo(
                $row['id_refugio'],
                $row['nombre'],
                $row['direccion'] ?? null,
                $row['telefono'] ?? null,
                $row['email'] ?? null
            );
        }

        return $refugios;
    }

    public static function update(RefugioVo $refugio): bool
    {
        $sql = 'UPDATE REFUGIOS 
                SET nombre = :nombre, descripcion = :descripcion, email = :email, 
                    telefono = :telefono, direccion = :direccion, ciudad = :ciudad,
                    provincia = :provincia, comunidad = :comunidad, fotografia = :fotografia
                WHERE id_refugio = :id';
        $db = null;
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);

            $stmt->bindValue(':nombre', $refugio->getNombre(), PDO::PARAM_STR);
            $stmt->bindValue(':descripcion', $refugio->getDescripcion(), PDO::PARAM_STR);
            $stmt->bindValue(':email', $refugio->getEmail(), PDO::PARAM_STR);
            $stmt->bindValue(':telefono', $refugio->getTelefono(), PDO::PARAM_STR);
            $stmt->bindValue(':direccion', $refugio->getDireccion(), PDO::PARAM_STR);
            $stmt->bindValue(':ciudad', $refugio->getCiudad(), PDO::PARAM_STR);
            $stmt->bindValue(':provincia', $refugio->getProvincia(), PDO::PARAM_STR);
            $stmt->bindValue(':comunidad', $refugio->getComunidad(), PDO::PARAM_STR);
            $stmt->bindValue(':fotografia', $refugio->getFotografia(), PDO::PARAM_STR);
            $stmt->bindValue(':id', $refugio->getIdRefugio(), PDO::PARAM_INT);

            return $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        } finally {
            $db = null;
        }
    }

    /**
     * Registra un nuevo refugio en la base de datos según la estructura de la tabla.
     * * @param RefugioVo $refugio Objeto con los datos del nuevo refugio
     * @return RefugioVo|null El objeto insertado con su ID asignado o null si falla
     */
    public static function add(RefugioVo $refugio): ?RefugioVo {
        $sql = 'INSERT INTO REFUGIOS
        (
            nombre,
            descripcion,
            email,
            telefono,
            direccion,
            ciudad,
            provincia,
            comunidad,
            fotografia,
            fecha_alta
        )
        VALUES
        (
            :nombre,
            :descripcion,
            :email,
            :telefono,
            :direccion,
            :ciudad,
            :provincia,
            :comunidad,
            :fotografia,
            NOW()
        )';

        $db = null;

        $result = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':nombre',
                $refugio->getNombre(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':descripcion',
                $refugio->getDescripcion(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':email',
                $refugio->getEmail(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':telefono',
                $refugio->getTelefono(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':direccion',
                $refugio->getDireccion(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':ciudad',
                $refugio->getCiudad(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':provincia',
                $refugio->getProvincia(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':comunidad',
                $refugio->getComunidad(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':fotografia',
                $refugio->getFotografia(),
                PDO::PARAM_STR
            );

            if ($stmt->execute()) {

                $refugio->setIdRefugio(
                    (int) $db->lastInsertId()
                );

                $result = $refugio;
            }

        } catch (PDOException $e) {

            error_log(
                "RefugioModel::add -> " .
                $e->getMessage()
            );

        } finally {

            $db = null;
        }

        return $result;
    }

    public static function delete(int $id): bool
    {
        $sql = 'DELETE FROM REFUGIOS
            WHERE id_refugio = :id_refugio';

        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_refugio', $id, PDO::PARAM_INT);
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
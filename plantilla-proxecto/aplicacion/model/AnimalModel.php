<?php

namespace model;

use model\vo\AnimalVo;
use PDO;
use PDOException;

class AnimalModel extends Model
{
    public static function get(): ?AnimalVo
    {
        $sql = 'SELECT * FROM ANIMALES WHERE id_animal = :id';
        $db = null;
        $result = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->execute();

            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data !== false) {
                $result = AnimalVo::fromArray($data);
            }
        } catch (PDOException $e) {
            error_log("AnimalModel::get -> " . $e->getMessage());
        } finally {
            $db = null;
        }

        return $result;
    }

    /**
     * Obtiene todos los animales asociados a un refugio específico.
     * * @param int $idRefugio Identificador del refugio
     * @return array Lista de objetos AnimalVo
     */
    public static function getByRefugioId(int $idRefugio): array
    {
        $sql = 'SELECT * FROM ANIMALES WHERE id_refugio = :id_r';
        $db = null;
        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_r', $idRefugio, PDO::PARAM_INT);
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = AnimalVo::fromArray($row);
            }
        } catch (PDOException $e) {
            error_log("AnimalModel::getByRefugioId -> " . $e->getMessage());
        } finally {
            $db = null;
        }

        return $results;
    }

    // Ordenado para que salgan primero los animales de un refugio con el plan premium
    public static function getFilter(array $filters = []): ?array
    {
        $sql = "SELECT A.* FROM ANIMALES A
            LEFT JOIN REFUGIOS R
            ON A.id_refugio = R.id_refugio
            LEFT JOIN USUARIOS U
            ON R.id_refugio = U.id_refugio
            WHERE 1=1";

        $params = [];

        // Filtro por id
        if (!empty($filters['id_animal'])) {
            $sql .= " AND A.id_animal = :id_animal";
            $params[':id_animal'] = $filters['id_animal'];
        }

        // Filtro por nombre
        if (!empty($filters['nombre'])) {
            $sql .= " AND A.nombre LIKE :nombre";
            $params[':nombre'] = "%" . $filters['nombre'] . "%";
        }

        // Filtro por raza
        if (!empty($filters['raza'])) {
            $sql .= " AND A.raza LIKE :raza";
            $params[':raza'] = "%" . $filters['raza'] . "%";
        }

        // Filtro por especie
        if (!empty($filters['especie'])) {
            $sql .= " AND A.especie LIKE :especie";
            $params[':especie'] = "%" . $filters['especie'] . "%";
        }

        // Filtro por sexo
        if (!empty($filters['sexo'])) {
            $sql .= " AND A.sexo = :sexo";
            $params[':sexo'] = $filters['sexo'];
        }

        // Filtro por estado
        if (!empty($filters['id_estado'])) {
            $sql .= " AND A.id_estado = :id_estado";
            $params[':id_estado'] = $filters['id_estado'];
        }

        // Filtro por refugio
        if (!empty($filters['id_refugio'])) {
            $sql .= " AND A.id_refugio = :id_refugio";
            $params[':id_refugio'] = $filters['id_refugio'];
        }

        // Edad mínima
        // Edad mínima
        if (($filters['edad_min'] ?? '') !== '') {
            $sql .= " AND A.edad >= :edad_min";
            $params[':edad_min'] = $filters['edad_min'];
        }

        // Edad máxima
        if (($filters['edad_max'] ?? '') !== '') {
            $sql .= " AND A.edad <= :edad_max";
            $params[':edad_max'] = $filters['edad_max'];
        }

        // Peso mínimo
        if (($filters['peso_min'] ?? '') !== '') {
            $sql .= " AND A.peso >= :peso_min";
            $params[':peso_min'] = $filters['peso_min'];
        }

        // Peso máximo
        if (($filters['peso_max'] ?? '') !== '') {
            $sql .= " AND A.peso <= :peso_max";
            $params[':peso_max'] = $filters['peso_max'];
        }

        // Tamaño mínimo
        if (($filters['tamano_min'] ?? '') !== '') {
            $sql .= " AND A.tamano >= :tamano_min";
            $params[':tamano_min'] = $filters['tamano_min'];
        }

        // Tamaño máximo
        if (($filters['tamano_max'] ?? '') !== '') {
            $sql .= " AND A.tamano <= :tamano_max";
            $params[':tamano_max'] = $filters['tamano_max'];
        }

        // Orden premium primero
        $sql .= "
        GROUP BY A.id_animal
        ORDER BY U.premium DESC
    ";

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
                $results[] = AnimalVo::fromArray($row);
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());
            return null;

        } finally {

            $db = null;
        }

        return $results;
    }

    public static function getById(int $id): ?AnimalVo
    {
        $sql = "SELECT A.*, R.nombre AS nombre_refugio, EA.nombre AS nombre_estado
        FROM ANIMALES A
        INNER JOIN ESTADOS_ANIMAL EA
        ON A.id_estado = EA.id_estado
        INNER JOIN REFUGIOS R 
        ON A.id_refugio = R.id_refugio
        WHERE A.id_animal = :id";

        try {

            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row)
                return null;

            // return [
            //     'animal' => AnimalVo::fromArray($row),
            //     'nombre_refugio' => $row['nombre_refugio']
            // ];

            return AnimalVo::fromArray($row);

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        }
    }

    public static function add(AnimalVo $animal): ?AnimalVo
    {
        $sql = 'INSERT INTO ANIMALES
            (
                nombre,
                especie,
                raza,
                sexo,
                edad,
                tamano,
                peso,
                descripcion,
                id_estado,
                fecha_publicacion,
                fotografia,
                id_refugio
            )
            VALUES
            (
                :nombre,
                :especie,
                :raza,
                :sexo,
                :edad,
                :tamano,
                :peso,
                :descripcion,
                :id_estado,
                NOW(),
                :fotografia,
                :id_refugio
            )';

        $db = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':nombre',
                $animal->getNombre(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':especie',
                $animal->getEspecie(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':raza',
                $animal->getRaza(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':sexo',
                $animal->getSexo(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':edad',
                $animal->getEdad(),
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':tamano',
                $animal->getTamano(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':peso',
                $animal->getPeso(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':descripcion',
                $animal->getDescripcion(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':id_estado',
                $animal->getIdEstado(),
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':fotografia',
                $animal->getFotografia(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':id_refugio',
                $animal->getIdRefugio(),
                PDO::PARAM_INT
            );

            $stmt->execute();

            $animal->setIdAnimal(
                (int) $db->lastInsertId()
            );

            return $animal;

        } catch (PDOException $e) {

            error_log(
                "AnimalModel::add -> " .
                $e->getMessage()
            );

            return null;

        } finally {

            $db = null;
        }
    }

    public static function update(AnimalVo $animal): bool
    {
        $sql = 'UPDATE ANIMALES
            SET nombre = :nombre,
                especie = :especie,
                raza = :raza,
                sexo = :sexo,
                edad = :edad,
                tamano = :tamano,
                peso = :peso,
                descripcion = :descripcion,
                id_estado = :id_estado,
                fecha_publicacion = :fecha_publicacion,
                fotografia = :fotografia,
                id_refugio = :id_refugio
            WHERE id_animal = :id';

        $db = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(':nombre', $animal->getNombre(), PDO::PARAM_STR);
            $stmt->bindValue(':especie', $animal->getEspecie(), PDO::PARAM_STR);
            $stmt->bindValue(':raza', $animal->getRaza(), PDO::PARAM_STR);
            $stmt->bindValue(':sexo', $animal->getSexo(), PDO::PARAM_STR);
            $stmt->bindValue(':edad', $animal->getEdad(), PDO::PARAM_INT);
            $stmt->bindValue(':tamano', $animal->getTamano());
            $stmt->bindValue(':peso', $animal->getPeso());
            $stmt->bindValue(':descripcion', $animal->getDescripcion(), PDO::PARAM_STR);
            $stmt->bindValue(':id_estado', $animal->getIdEstado(), PDO::PARAM_INT);
            $stmt->bindValue(':fecha_publicacion', $animal->getFechaPublicacion(), PDO::PARAM_STR);
            $stmt->bindValue(':fotografia', $animal->getFotografia(), PDO::PARAM_STR);
            $stmt->bindValue(':id_refugio', $animal->getIdRefugio(), PDO::PARAM_INT);
            $stmt->bindValue(':id', $animal->getIdAnimal(), PDO::PARAM_INT);

            return $stmt->execute();

        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;

        } finally {

            $db = null;
        }
    }

    public static function updateEstado(int $id_animal, int $id_estado): bool
    {
        $sql = 'UPDATE ANIMALES SET id_estado = :id_estado WHERE id_animal = :id';
        $db = null;
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_estado', $id_estado, PDO::PARAM_INT);
            $stmt->bindValue(':id', $id_animal, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        } finally {
            $db = null;
        }
    }

    public static function delete(int $id): bool
    {
        $sql = 'DELETE FROM ANIMALES WHERE id_animal = :id';
        $db = null;
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        } finally {
            $db = null;
        }
    }
}
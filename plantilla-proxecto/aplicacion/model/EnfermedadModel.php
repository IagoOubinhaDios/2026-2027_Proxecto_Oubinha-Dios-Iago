<?php

namespace model;

use model\vo\EnfermedadVo;
use PDO;
use PDOException;

class EnfermedadModel extends Model
{
    public static function getById(
        int $idEnfermedad
    ): ?EnfermedadVo {
        $sql = 'SELECT *
            FROM ENFERMEDADES
            WHERE id_enfermedad = :id';

        $db = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':id',
                $idEnfermedad,
                PDO::PARAM_INT
            );

            $stmt->execute();

            $row = $stmt->fetch(
                PDO::FETCH_ASSOC
            );

            if (!$row) {

                return null;
            }

            return EnfermedadVo::fromArray(
                $row
            );

        } catch (PDOException $e) {

            error_log($e->getMessage());

            return null;

        } finally {

            $db = null;
        }
    }

    public static function getFilter(array $filters = []): ?array
    {
        $sql = "SELECT * FROM ENFERMEDADES WHERE 1=1";

        $params = [];

        // Filtro por nombre
        if (!empty($filters['nombre'])) {

            $sql .= " AND nombre LIKE :nombre";

            $params[':nombre'] = "%" . $filters['nombre'] . "%";
        }

        // Filtro por tratamiento
        if (!empty($filters['tratamiento'])) {

            $sql .= " AND tratamiento LIKE :tratamiento";

            $params[':tratamiento'] = "%" . $filters['tratamiento'] . "%";
        }

        // Filtro por contagiosa
        if (isset($filters['contagiosa']) && $filters['contagiosa'] !== '') {

            $sql .= " AND contagiosa = :contagiosa";

            $params[':contagiosa'] = (int) $filters['contagiosa'];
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

                $results[] = EnfermedadVo::fromArray($row);
            }

            return $results;

        } catch (PDOException $e) {

            error_log("EnfermedadModel::getFilter() -> " . $e->getMessage());

            return null;

        } finally {

            $db = null;
        }
    }

    public static function add(EnfermedadVo $enf): ?EnfermedadVo
    {
        $sql = 'INSERT INTO ENFERMEDADES (nombre, descripcion, tratamiento, contagiosa) 
                VALUES (:nom, :desc, :trat, :cont)';
        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':nom', $enf->getNombre(), PDO::PARAM_STR);
            $stmt->bindValue(':desc', $enf->getDescripcion(), PDO::PARAM_STR);
            $stmt->bindValue(':trat', $enf->getTratamiento(), PDO::PARAM_STR);
            $stmt->bindValue(':cont', $enf->isContagiosa(), PDO::PARAM_BOOL);

            $stmt->execute();
            $enf->setIdEnfermedad((int) $db->lastInsertId());
            return $enf;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }

    public static function update(
        EnfermedadVo $enfermedad
    ): bool {
        $sql = 'UPDATE ENFERMEDADES
            SET
                nombre = :nombre,
                descripcion = :descripcion,
                tratamiento = :tratamiento,
                contagiosa = :contagiosa
            WHERE id_enfermedad = :id';

        $db = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':nombre',
                $enfermedad->getNombre(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':descripcion',
                $enfermedad->getDescripcion(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':tratamiento',
                $enfermedad->getTratamiento(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':contagiosa',
                $enfermedad->isContagiosa(),
                PDO::PARAM_BOOL
            );

            $stmt->bindValue(
                ':id',
                $enfermedad->getIdEnfermedad(),
                PDO::PARAM_INT
            );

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
        $sql = 'DELETE FROM ENFERMEDADES
            WHERE id_enfermedad = :id_enfermedad';

        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_enfermedad', $id, PDO::PARAM_INT);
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
<?php

namespace model;

use model\vo\AnimalEnfermedadVo;
use model\vo\EnfermedadVo;
use PDO;
use PDOException;

class AnimalEnfermedadModel extends Model
{

    public static function getById(int $idAnimal, int $idEnfermedad): ?AnimalEnfermedadVo
    {
        $sql = 'SELECT *
            FROM ANIMAL_ENFERMEDAD
            WHERE id_animal = :id_animal
            AND id_enfermedad = :id_enfermedad';

        $db = null;

        try {
            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(':id_animal', $idAnimal, PDO::PARAM_INT);
            $stmt->bindValue(':id_enfermedad', $idEnfermedad, PDO::PARAM_INT);

            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                return null;
            }

            return AnimalEnfermedadVo::fromArray($row);

        } catch (PDOException $e) {
            error_log(
                'AnimalEnfermedadModel::getById -> '
                . $e->getMessage()
            );

            return null;

        } finally {
            $db = null;
        }
    }

    public static function getEnfermedadesByAnimal(int $idAnimal): array
    {
        $sql = '
        SELECT E.*
        FROM ANIMAL_ENFERMEDAD AE
        INNER JOIN ENFERMEDADES E
            ON AE.id_enfermedad = E.id_enfermedad
        WHERE AE.id_animal = :id
    ';

        $db = null;

        $results = [];

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':id',
                $idAnimal,
                PDO::PARAM_INT
            );

            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

                $results[] =
                    EnfermedadVo::fromArray($row);
            }

        } catch (PDOException $e) {

            error_log($e->getMessage());

        } finally {

            $db = null;
        }

        return $results;
    }

    public static function add(AnimalEnfermedadVo $rel): ?AnimalEnfermedadVo
    {
        $sql = 'INSERT INTO ANIMAL_ENFERMEDAD (id_animal, id_enfermedad, fecha_diagnostico, estado, observaciones) 
                VALUES (:id_a, :id_e, :fecha, :est, :obs)';
        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_a', $rel->getIdAnimal(), PDO::PARAM_INT);
            $stmt->bindValue(':id_e', $rel->getIdEnfermedad(), PDO::PARAM_INT);
            $stmt->bindValue(':fecha', $rel->getFechaDiagnostico() ?? date('Y-m-d'), PDO::PARAM_STR);
            $stmt->bindValue(':est', $rel->getEstado(), PDO::PARAM_STR);
            $stmt->bindValue(':obs', $rel->getObservaciones(), PDO::PARAM_STR);

            if ($stmt->execute()) {
                return $rel;
            }
            return null;
        } catch (PDOException $e) {
            error_log("AnimalEnfermedadModel::add -> " . $e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }


    public static function update(AnimalEnfermedadVo $rel, int $idAnimalOriginal, int $idEnfermedadOriginal): ?AnimalEnfermedadVo {
        $sql = 'UPDATE ANIMAL_ENFERMEDAD
            SET id_enfermedad = :id_enfermedad_nuevo,
                estado = :estado,
                observaciones = :observaciones
            WHERE id_animal = :id_animal
            AND id_enfermedad = :id_enfermedad_original';

        $db = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':id_enfermedad_nuevo',
                $rel->getIdEnfermedad(),
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':estado',
                $rel->getEstado(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':observaciones',
                $rel->getObservaciones(),
                $rel->getObservaciones() === null
                ? PDO::PARAM_NULL
                : PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':id_animal',
                $idAnimalOriginal,
                PDO::PARAM_INT
            );

            $stmt->bindValue(
                ':id_enfermedad_original',
                $idEnfermedadOriginal,
                PDO::PARAM_INT
            );

            $stmt->execute();

            return self::getById(
                $idAnimalOriginal,
                $rel->getIdEnfermedad()
            );

        } catch (PDOException $e) {
            error_log(
                'AnimalEnfermedadModel::update -> ' . $e->getMessage()
            );

            return null;
        } finally {
            $db = null;
        }
    }


    public static function delete(int $id_animal, int $id_enfermedad): bool
    {
        $sql = 'DELETE FROM ANIMAL_ENFERMEDAD WHERE id_animal = :id_animal AND id_enfermedad=:id_enfermedad';
        $db = null;
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_animal', $id_animal, PDO::PARAM_INT);
            $stmt->bindValue(':id_enfermedad', $id_enfermedad, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
            return false;
        } finally {
            $db = null;
        }
    }
}
<?php

namespace model;

use model\vo\EstadosAnimalVo;
use PDO;

class EstadosAnimalModel extends Model
{
    public static function get(): array
    {
        $db = self::getConnection();
        $stmt = $db->query("SELECT * FROM ESTADOS_ANIMAL");
        $estados = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $estados[] = EstadosAnimalVo::fromArray($row);
        }
        return $estados;
    }

    public static function getById(int $id): ?EstadosAnimalVo
    {
        $db = self::getConnection();
        $stmt = $db->prepare("SELECT nombre FROM ESTADOS_ANIMAL WHERE id_estado = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return EstadosAnimalVo::fromArray($data);
        }
        return null;
    }
}
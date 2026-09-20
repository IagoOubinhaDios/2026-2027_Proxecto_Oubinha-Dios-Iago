<?php

namespace model;

use model\vo\EstadosAdopcionVo;
use PDO;

class EstadosAdopcionModel extends Model
{
    public static function get(): array
    {
        $db = self::getConnection();
        $stmt = $db->query("SELECT * FROM ESTADOS_ADOPCION");
        $estados = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $estados[] = EstadosAdopcionVo::fromArray($row);
        }
        return $estados;
    }
    public static function getById(int $id): ?EstadosAdopcionVo
    {
        $db = self::getConnection();
        $stmt = $db->prepare("SELECT * FROM ESTADOS_ADOPCION WHERE id_estado = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return EstadosAdopcionVo::fromArray($data);
        }
        return null;
    }
}
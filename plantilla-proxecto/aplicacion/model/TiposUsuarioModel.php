<?php

namespace model;

use model\vo\TiposUsuarioVo;
use PDO;

class TiposUsuarioModel extends Model
{
    public static function get(): array
    {
        $db = self::getConnection();
        $stmt = $db->query("SELECT * FROM TIPOS_USUARIO");
        $tipos = [];
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tipos[] = TiposUsuarioVo::fromArray($row);
        }
        return $tipos;
    }
    public static function getById(int $id): ?TiposUsuarioVo
    {
        $db = self::getConnection();
        $stmt = $db->prepare("SELECT * FROM TIPOS_USUARIO WHERE id_tipo = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return TiposUsuarioVo::fromArray($data);
        }
        return null;
    }
}
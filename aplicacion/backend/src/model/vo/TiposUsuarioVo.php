<?php
namespace model\vo;

class TiposUsuarioVo implements Vo
{
    private ?int $idTipo;
    private ?string $nombre;

    public function __construct(?int $idTipo = null, ?string $nombre = null)
    {
        $this->idTipo = $idTipo;
        $this->nombre = $nombre;
    }

    public function getIdTipo(): ?int
    {
        return $this->idTipo;
    }

    public function setIdTipo(?int $idTipo): void
    {
        $this->idTipo = $idTipo;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }

    public function setNombre(?string $nombre): void
    {
        $this->nombre = $nombre;
    }

    public function toArray(): array
    {
        return [
            'id_tipo' => $this->idTipo,
            'nombre' => $this->nombre
        ];
    }

    public static function fromArray(array $data): TiposUsuarioVo
    {
        return new TiposUsuarioVo(
            isset($data['id_tipo']) ? (int)$data['id_tipo'] : null,
            $data['nombre'] ?? null
        );
    }

    public function updateVoParams(Vo $vo): void
    {
        if (!$vo instanceof TiposUsuarioVo) return;
        $this->idTipo = $vo->idTipo;
        $this->nombre = $vo->nombre;
    }
}
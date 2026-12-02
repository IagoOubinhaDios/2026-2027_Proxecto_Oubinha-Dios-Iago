<?php
namespace model\vo;

class EstadosAnimalVo implements Vo
{
    private ?int $idEstado;
    private ?string $nombre;

    public function __construct(?int $idEstado = null, ?string $nombre = null)
    {
        $this->idEstado = $idEstado;
        $this->nombre = $nombre;
    }

    public function getIdEstado(): ?int
    {
        return $this->idEstado;
    }

    public function setIdEstado(?int $idEstado): void
    {
        $this->idEstado = $idEstado;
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
            'id_estado' => $this->idEstado,
            'nombre' => $this->nombre
        ];
    }

    public static function fromArray(array $data): EstadosAnimalVo
    {
        return new EstadosAnimalVo(
            isset($data['id_estado']) ? (int)$data['id_estado'] : null,
            $data['nombre'] ?? null
        );
    }

    public function updateVoParams(Vo $vo): void
    {
        if (!$vo instanceof EstadosAnimalVo) return;
        $this->idEstado = $vo->idEstado;
        $this->nombre = $vo->nombre;
    }
}
<?php
namespace model\vo;

class EstadosAdopcionVo implements Vo
{
    private ?int $idAnimal;
    private ?string $nombre;

    public function __construct(?int $idAnimal = null, ?string $nombre = null)
    {
        $this->idAnimal = $idAnimal;
        $this->nombre = $nombre;
    }

    public function getIdAnimal(): ?int
    {
        return $this->idAnimal;
    }

    public function setIdAnimal(?int $idAnimal): void
    {
        $this->idAnimal = $idAnimal;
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
            'id_animal' => $this->idAnimal,
            'nombre' => $this->nombre
        ];
    }

    public static function fromArray(array $data): EstadosAdopcionVo
    {
        return new EstadosAdopcionVo(
            isset($data['id_animal']) ? (int)$data['id_animal'] : null,
            $data['nombre'] ?? null
        );
    }

    public function updateVoParams(Vo $vo): void
    {
        if (!$vo instanceof EstadosAdopcionVo) return;
        $this->idAnimal = $vo->idAnimal;
        $this->nombre = $vo->nombre;
    }
}
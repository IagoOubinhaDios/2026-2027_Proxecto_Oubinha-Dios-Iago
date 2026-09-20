<?php
namespace model\vo;

class FavoritoVo implements Vo
{
    private ?int $idFavorito;
    private ?int $idUsuario;
    private ?int $idAnimal;
    private ?string $fecha;

    public function __construct(?int $idFavorito, int $idUsuario, int $idAnimal, string $fecha)
    {
        $this->idFavorito = $idFavorito; $this->idUsuario = $idUsuario;
        $this->idAnimal = $idAnimal; $this->fecha = $fecha;
    }

    public function toArray(): array {
        return ['id_favorito' => $this->idFavorito, 'id_usuario' => $this->idUsuario, 'id_animal' => $this->idAnimal, 'fecha' => $this->fecha];
    }

    public static function fromArray(array $data): FavoritoVo {
        return new FavoritoVo(isset($data['id_favorito']) ? (int)$data['id_favorito'] : null, (int)$data['id_usuario'], (int)$data['id_animal'], $data['fecha']);
    }

    public function updateVoParams(Vo $vo): void {}

    public function getIdFavorito(): ?int { return $this->idFavorito; }
    public function setIdFavorito(?int $id): self { $this->idFavorito = $id; return $this; }
    public function getIdUsuario(): int { return $this->idUsuario; }
    public function setIdUsuario(int $id): self { $this->idUsuario = $id; return $this; }
    public function getIdAnimal(): int { return $this->idAnimal; }
    public function setIdAnimal(int $id): self { $this->idAnimal = $id; return $this; }
    public function getFecha(): string { return $this->fecha; }
    public function setFecha(string $f): self { $this->fecha = $f; return $this; }
}
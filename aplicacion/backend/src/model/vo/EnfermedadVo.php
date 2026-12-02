<?php
namespace model\vo;

class EnfermedadVo implements Vo
{
    private ?int $idEnfermedad;
    private ?string $nombre;
    private ?string $descripcion;
    private ?string $tratamiento;
    private ?bool $contagiosa;

    public function __construct(?int $idEnfermedad = null, ?string $nombre = null, ?string $descripcion = null, ?string $tratamiento = null, ?bool $contagiosa = null)
    {
        $this->idEnfermedad = $idEnfermedad; $this->nombre = $nombre;
        $this->descripcion = $descripcion; $this->tratamiento = $tratamiento; $this->contagiosa = $contagiosa;
    }

    public function toArray(): array {
        return ['id_enfermedad' => $this->idEnfermedad, 'nombre' => $this->nombre, 'descripcion' => $this->descripcion, 'tratamiento' => $this->tratamiento, 'contagiosa' => $this->contagiosa];
    }

    public static function fromArray(array $data): EnfermedadVo {
        return new EnfermedadVo(isset($data['id_enfermedad']) ? (int)$data['id_enfermedad'] : null, $data['nombre'], $data['descripcion'] ?? null, $data['tratamiento'] ?? null, (bool)$data['contagiosa']);
    }

    public function updateVoParams(Vo $vo): void {
        if (!$vo instanceof EnfermedadVo) return;
        $this->nombre = $vo->nombre; $this->descripcion = $vo->descripcion;
        $this->tratamiento = $vo->tratamiento; $this->contagiosa = $vo->contagiosa;
    }

    public function getIdEnfermedad(): ?int { return $this->idEnfermedad; }
    public function setIdEnfermedad(?int $id): self { $this->idEnfermedad = $id; return $this; }
    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $n): self { $this->nombre = $n; return $this; }
    public function getDescripcion(): ?string { return $this->descripcion; }
    public function setDescripcion(?string $d): self { $this->descripcion = $d; return $this; }
    public function getTratamiento(): ?string { return $this->tratamiento; }
    public function setTratamiento(?string $t): self { $this->tratamiento = $t; return $this; }
    public function isContagiosa(): bool { return $this->contagiosa; }
    public function setContagiosa(bool $c): self { $this->contagiosa = $c; return $this; }
}
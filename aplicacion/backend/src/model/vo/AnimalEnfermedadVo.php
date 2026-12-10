<?php
namespace model\vo;

class AnimalEnfermedadVo implements Vo
{
    private ?int $idAnimal;
    private ?int $idEnfermedad;
    private ?string $fechaDiagnostico;
    private ?string $estado;
    private ?string $observaciones;

    public function __construct(?int $idAnimal, ?int $idEnfermedad, ?string $fechaDiagnostico, ?string $estado, ?string $observaciones)
    {
        $this->idAnimal = $idAnimal; $this->idEnfermedad = $idEnfermedad;
        $this->fechaDiagnostico = $fechaDiagnostico; $this->estado = $estado; $this->observaciones = $observaciones;
    }

    public function toArray(): array {
        return ['id_animal' => $this->idAnimal, 'id_enfermedad' => $this->idEnfermedad, 'fecha_diagnostico' => $this->fechaDiagnostico, 'estado' => $this->estado, 'observaciones' => $this->observaciones];
    }

    public static function fromArray(array $data): AnimalEnfermedadVo {
        return new AnimalEnfermedadVo((int)$data['id_animal'], (int)$data['id_enfermedad'], $data['fecha_diagnostico'] ?? null, $data['estado'], $data['observaciones'] ?? null);
    }

    public function updateVoParams(Vo $vo): void {
        if (!$vo instanceof AnimalEnfermedadVo) return;
        $this->estado = $vo->estado; $this->observaciones = $vo->observaciones;
    }

    public function getIdAnimal(): ?int { return $this->idAnimal; }
    public function setIdAnimal(int $id): self { $this->idAnimal = $id; return $this; }
    public function getIdEnfermedad(): ?int { return $this->idEnfermedad; }
    public function setIdEnfermedad(int $id): self { $this->idEnfermedad = $id; return $this; }
    public function getFechaDiagnostico(): ?string { return $this->fechaDiagnostico; }
    public function setFechaDiagnostico(?string $f): self { $this->fechaDiagnostico = $f; return $this; }
    public function getEstado(): ?string { return $this->estado; }
    public function setEstado(string $e): self { $this->estado = $e; return $this; }
    public function getObservaciones(): ?string { return $this->observaciones; }
    public function setObservaciones(?string $o): self { $this->observaciones = $o; return $this; }
}
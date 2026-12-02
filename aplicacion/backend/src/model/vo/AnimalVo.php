<?php
namespace model\vo;

class AnimalVo implements Vo
{
    private ?int $idAnimal;
    private ?string $nombre;
    private ?string $especie;
    private ?string $raza;
    private ?string $sexo;
    private ?int $edad;
    private ?float $tamano;
    private ?float $peso;
    private ?string $descripcion;
    private ?int $id_estado;
    private ?string $fechaPublicacion;
    private ?string $fotografia;
    private ?int $idRefugio;

    public function __construct(
        ?int $idAnimal = null,
        ?string $nombre = null,
        ?string $especie = null,
        ?string $raza = null,
        ?string $sexo = null,
        ?int $edad = null,
        ?float $tamano = null,
        ?float $peso = null,
        ?string $descripcion = null,
        ?int $id_estado = null,
        ?string $fechaPublicacion = null,
        ?string $fotografia = null,
        ?int $idRefugio = null
    ) {
        $this->idAnimal = $idAnimal;
        $this->nombre = $nombre;
        $this->especie = $especie;
        $this->raza = $raza;
        $this->sexo = $sexo;
        $this->edad = $edad;
        $this->tamano = $tamano;
        $this->peso = $peso;
        $this->descripcion = $descripcion;
        $this->id_estado = $id_estado;
        $this->fechaPublicacion = $fechaPublicacion;
        $this->fotografia = $fotografia;
        $this->idRefugio = $idRefugio;
    }

    public function toArray(): array
    {
        return [
            'id_animal' => $this->idAnimal,
            'nombre' => $this->nombre,
            'especie' => $this->especie,
            'raza' => $this->raza,
            'sexo' => $this->sexo,
            'edad' => $this->edad,
            'tamano' => $this->tamano,
            'peso' => $this->peso,
            'descripcion' => $this->descripcion,
            'id_estado' => $this->id_estado,
            'fecha_publicacion' => $this->fechaPublicacion,
            'fotografia' => $this->fotografia,
            'id_refugio' => $this->idRefugio
        ];
    }

    public static function fromArray(array $data): AnimalVo
    {
        return new AnimalVo(
            isset($data['id_animal']) ? (int) $data['id_animal'] : null,
            $data['nombre'],
            $data['especie'],
            $data['raza'],
            $data['sexo'],
            (int) $data['edad'],
            (float) $data['tamano'],
            (float) $data['peso'],
            $data['descripcion'] ?? null,
            (int) $data['id_estado'],
            $data['fecha_publicacion'],
            $data['fotografia'] ?? null,
            (int) $data['id_refugio']
        );
    }

    public function updateVoParams(Vo $vo): void
    {
        if (!$vo instanceof AnimalVo)
            return;
        $this->nombre = $vo->nombre;
        $this->especie = $vo->especie;
        $this->raza = $vo->raza;
        $this->sexo = $vo->sexo;
        $this->edad = $vo->edad;
        $this->tamano = $vo->tamano;
        $this->peso = $vo->peso;
        $this->descripcion = $vo->descripcion;
        $this->id_estado = $vo->id_estado;
        $this->fotografia = $vo->fotografia;
    }

    public function getIdAnimal(): ?int
    {
        return $this->idAnimal;
    }
    public function setIdAnimal(?int $id): self
    {
        $this->idAnimal = $id;
        return $this;
    }
    public function getNombre(): string
    {
        return $this->nombre;
    }
    public function setNombre(string $n): self
    {
        $this->nombre = $n;
        return $this;
    }
    public function getEspecie(): string
    {
        return $this->especie;
    }
    public function setEspecie(string $e): self
    {
        $this->especie = $e;
        return $this;
    }
    public function getRaza(): string
    {
        return $this->raza;
    }
    public function setRaza(string $r): self
    {
        $this->raza = $r;
        return $this;
    }
    public function getSexo(): string
    {
        return $this->sexo;
    }
    public function setSexo(string $s): self
    {
        $this->sexo = $s;
        return $this;
    }
    public function getEdad(): int
    {
        return $this->edad;
    }
    public function setEdad(int $e): self
    {
        $this->edad = $e;
        return $this;
    }
    public function getTamano(): float
    {
        return $this->tamano;
    }

    public function setTamano(float $t): self
    {
        $this->tamano = $t;
        return $this;
    }
    public function getPeso(): float
    {
        return $this->peso;
    }
    public function setPeso(float $p): self
    {
        $this->peso = $p;
        return $this;
    }
    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }
    public function setDescripcion(?string $d): self
    {
        $this->descripcion = $d;
        return $this;
    }
    public function getIdEstado(): int
    {
        return $this->id_estado;
    }
    public function setIdEstado(int $e): self
    {
        $this->id_estado = $e;
        return $this;
    }
    public function getFechaPublicacion(): string
    {
        return $this->fechaPublicacion;
    }
    public function setFechaPublicacion(string $f): self
    {
        $this->fechaPublicacion = $f;
        return $this;
    }
    public function getFotografia(): ?string
    {
        return $this->fotografia;
    }
    public function setFotografia(?string $f): self
    {
        $this->fotografia = $f;
        return $this;
    }
    public function getIdRefugio(): int
    {
        return $this->idRefugio;
    }
    public function setIdRefugio(int $id): self
    {
        $this->idRefugio = $id;
        return $this;
    }
}
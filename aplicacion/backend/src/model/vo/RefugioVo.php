<?php
namespace model\vo;

class RefugioVo implements Vo
{
    private ?int $idRefugio;
    private ?string $nombre;
    private ?string $descripcion;
    private ?string $email;
    private ?string $telefono;
    private ?string $direccion;
    private ?string $ciudad;
    private ?string $provincia;
    private ?string $comunidad;
    private ?string $fechaAlta;
    private ?string $fotografia;

    public function __construct(
        ?int $idRefugio = null,
        ?string $nombre = null,
        ?string $descripcion = null,
        ?string $email = null,
        ?string $telefono = null,
        ?string $direccion = null,
        ?string $ciudad = null,
        ?string $provincia = null,
        ?string $comunidad = null,
        ?string $fechaAlta = null,
        ?string $fotografia = null
    ) {
        $this->idRefugio = $idRefugio;
        $this->nombre = $nombre;
        $this->descripcion = $descripcion;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->direccion = $direccion;
        $this->ciudad = $ciudad;
        $this->provincia = $provincia;
        $this->comunidad = $comunidad;
        $this->fechaAlta = $fechaAlta;
        $this->fotografia = $fotografia;
    }

    public function toArray(): array
    {
        return [
            'id_refugio' => $this->idRefugio,
            'nombre' => $this->nombre,
            'descripcion' => $this->descripcion,
            'email' => $this->email,
            'telefono' => $this->telefono,
            'direccion' => $this->direccion,
            'ciudad' => $this->ciudad,
            'provincia' => $this->provincia,
            'comunidad' => $this->comunidad,
            'fecha_alta' => $this->fechaAlta,
            'fotografia' => $this->fotografia
        ];
    }

    public static function fromArray(array $data): RefugioVo
    {
        return new RefugioVo(
            isset($data['id_refugio']) ? (int) $data['id_refugio'] : null,
            $data['nombre'],
            $data['descripcion'] ?? null,
            $data['email'],
            $data['telefono'] ?? null,
            $data['direccion'],
            $data['ciudad'],
            $data['provincia'],
            $data['comunidad'],
            $data['fecha_alta'],
            $data['fotografia'] ?? null
        );
    }

    public function updateVoParams(Vo $vo): void
    {
        if (!$vo instanceof RefugioVo)
            return;
        $this->nombre = $vo->nombre;
        $this->descripcion = $vo->descripcion;
        $this->email = $vo->email;
        $this->telefono = $vo->telefono;
        $this->direccion = $vo->direccion;
        $this->ciudad = $vo->ciudad;
        $this->provincia = $vo->provincia;
        $this->comunidad = $vo->comunidad;
        $this->fotografia = $vo->fotografia;
    }

    public function getIdRefugio(): ?int
    {
        return $this->idRefugio;
    }
    public function setIdRefugio(?int $id): self
    {
        $this->idRefugio = $id;
        return $this;
    }
    public function getNombre(): string
    {
        return $this->nombre;
    }
    public function setNombre(string $n): self
    {
        $this->nombre = $n ?? '';
        return $this;
    }
    public function getDescripcion(): ?string
    {
        return $this->descripcion;
    }
    public function setDescripcion(?string $d): self
    {
        $this->descripcion = $d ?? '';
        return $this;
    }
    public function getEmail(): string
    {
        return $this->email;
    }
    public function setEmail(string $e): self
    {
        $this->email = $e ?? '';
        return $this;
    }
    public function getTelefono(): ?string
    {
        return $this->telefono;
    }
    public function setTelefono(?string $t): self
    {
        $this->telefono = $t ?? '';
        return $this;
    }
    public function getDireccion(): string
    {
        return $this->direccion;
    }
    public function setDireccion(string $d): self
    {
        $this->direccion = $d ?? '';
        return $this;
    }
    public function getCiudad(): string
    {
        return $this->ciudad;
    }
    public function setCiudad(string $c): self
    {
        $this->ciudad = $c ?? '';
        return $this;
    }
    public function getProvincia(): string
    {
        return $this->provincia;
    }
    public function setProvincia(string $p): self
    {
        $this->provincia = $p ?? '';
        return $this;
    }
    public function getComunidad(): string
    {
        return $this->comunidad;
    }
    public function setComunidad(string $c): self
    {
        $this->comunidad = $c ?? '';
        return $this;
    }
    public function getFechaAlta(): string
    {
        return $this->fechaAlta;
    }
    public function setFechaAlta(string $f): self
    {
        $this->fechaAlta = $f ?? '';
        return $this;
    }

    public function getFotografia(): ?string
    {
        return $this->fotografia;
    }

    public function setFotografia(?string $f): self
    {
        $this->fotografia = $f ?? '';
        return $this;
    }
}
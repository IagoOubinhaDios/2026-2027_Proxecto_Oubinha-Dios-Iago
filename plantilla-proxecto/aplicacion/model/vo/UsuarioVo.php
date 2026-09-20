<?php
namespace model\vo;

class UsuarioVo implements Vo
{
    private ?int $idUsuario;
    private ?string $nombre_usuario;
    private ?string $nombre;
    private ?string $apellidos;
    private ?string $email;
    private ?string $contrasena;
    private ?string $telefono;
    private ?string $localizacion;
    private ?int $idTipo;
    private ?string $estado;
    private ?string $fotografia;
    private ?string $fechaRegistro;
    private ?int $idRefugio;
    private ?bool $premium;

    public function __construct(
        ?int $idUsuario,
        ?string $nombre_usuario,
        string $nombre,
        string $apellidos,
        string $email,
        string $contrasena,
        ?string $telefono,
        ?string $localizacion,
        int $idTipo,
        string $estado,
        ?string $fotografia,
        string $fechaRegistro,
        ?bool $premium,
        ?int $idRefugio = null
    ) {
        $this->idUsuario = $idUsuario;
        $this->nombre_usuario = $nombre_usuario;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->contrasena = $contrasena;
        $this->telefono = $telefono;
        $this->localizacion = $localizacion;
        $this->idTipo = $idTipo;
        $this->estado = $estado;
        $this->fotografia = $fotografia;
        $this->fechaRegistro = $fechaRegistro;
        $this->premium = $premium;
        $this->idRefugio = $idRefugio;
    }

    public function toArray(): array
    {
        return [
            'id_usuario' => $this->idUsuario,
            'nombre_usuario' => $this->nombre_usuario,
            'nombre' => $this->nombre,
            'apellidos' => $this->apellidos,
            'email' => $this->email,
            'contrasena' => $this->contrasena,
            'telefono' => $this->telefono,
            'localizacion' => $this->localizacion,
            'id_tipo' => $this->idTipo,
            'estado' => $this->estado,
            'fotografia' => $this->fotografia,
            'fecha_registro' => $this->fechaRegistro,
            'premium' => $this->premium,
            'id_refugio' => $this->idRefugio
        ];
    }

    public static function fromArray(array $data): UsuarioVo
    {
        return new UsuarioVo(
            isset($data['id_usuario']) ? (int)$data['id_usuario'] : null,
            $data['nombre_usuario'],
            $data['nombre'],
            $data['apellidos'],
            $data['email'],
            $data['contrasena'],
            $data['telefono'] ?? null,
            $data['localizacion'] ?? null,
            (int)$data['id_tipo'] ?? null,
            $data['estado'],
            $data['fotografia'] ?? null,
            $data['fecha_registro'],
            (bool)$data['premium'],
            isset($data['id_refugio']) ? (int)$data['id_refugio'] : null
        );
    }

    public function updateVoParams(Vo $vo): void
    {
        if (!$vo instanceof UsuarioVo) return;
        $this->nombre_usuario = $vo->nombre_usuario;
        $this->nombre = $vo->nombre;
        $this->apellidos = $vo->apellidos;
        $this->email = $vo->email;
        $this->telefono = $vo->telefono;
        $this->localizacion = $vo->localizacion;
        $this->idTipo = $vo->idTipo;
        $this->estado = $vo->estado;
        $this->fotografia = $vo->fotografia;
        $this->premium = $vo->premium;
        $this->idRefugio = $vo->idRefugio;
    }

    // GETTERS Y SETTERS
    public function getIdUsuario(): ?int { return $this->idUsuario; }
    public function setIdUsuario(?int $idUsuario): self { $this->idUsuario = $idUsuario; return $this; }

    public function getNombreUsuario(): ?string { return $this->nombre_usuario; }
    public function setNombreUsuario(?string $nombre_usuario): self { $this->nombre_usuario = $nombre_usuario; return $this; }

    public function getNombre(): string { return $this->nombre; }
    public function setNombre(string $nombre): self { $this->nombre = $nombre; return $this; }

    public function getApellidos(): string { return $this->apellidos; }
    public function setApellidos(string $apellidos): self { $this->apellidos = $apellidos; return $this; }

    public function getEmail(): string { return $this->email; }
    public function setEmail(string $email): self { $this->email = $email; return $this; }

    public function getContrasena(): string { return $this->contrasena; }
    public function setContrasena(string $contrasena): self { $this->contrasena = $contrasena; return $this; }

    public function getTelefono(): ?string { return $this->telefono; }
    public function setTelefono(?string $telefono): self { $this->telefono = $telefono; return $this; }

    public function getLocalizacion(): ?string { return $this->localizacion; }
    public function setLocalizacion(?string $localizacion): self { $this->localizacion = $localizacion; return $this; }

    public function getIdTipo(): ?int { return $this->idTipo; }
    public function setIdTipo(?int $idTipo): self { $this->idTipo = $idTipo; return $this; }

    public function getEstado(): string { return $this->estado; }
    public function setEstado(string $estado): self { $this->estado = $estado; return $this; }

    public function getFotografia(): ?string { return $this->fotografia; }
    public function setFotografia(?string $fotografia): self { $this->fotografia = $fotografia; return $this; }

    public function getFechaRegistro(): string { return $this->fechaRegistro; }
    public function setFechaRegistro(string $fechaRegistro): self { $this->fechaRegistro = $fechaRegistro; return $this; }

    public function getIdRefugio(): ?int { return $this->idRefugio; }
    public function setIdRefugio(?int $idRefugio): self { $this->idRefugio = $idRefugio; return $this; }

    public function getPremium(): ?bool { return $this->premium; }
    public function setPremium(?bool $premium): self { $this->premium = $premium; return $this; }
}
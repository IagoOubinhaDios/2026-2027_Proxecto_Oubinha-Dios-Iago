<?php

namespace model\vo;

class AdopcionVo implements Vo
{
    private ?int $idAdopcion;
    private ?int $idEstado;
    private ?string $mensaje;
    private ?string $nombre;
    private ?string $apellidos;
    private ?string $email;
    private ?string $telefono;
    private ?string $direccion;
    private ?string $codigoPostal;
    private ?string $fecha;
    private ?int $idUsuario;
    private ?int $idAnimal;

    public function __construct(
        ?int $idAdopcion,
        ?int $idEstado,
        ?string $mensaje,
        ?string $nombre,
        ?string $apellidos,
        ?string $email,
        ?string $telefono,
        ?string $direccion,
        ?string $codigoPostal,
        ?string $fecha,
        ?int $idUsuario,
        ?int $idAnimal
    ) {
        $this->idAdopcion = $idAdopcion;
        $this->idEstado = $idEstado;
        $this->mensaje = $mensaje;
        $this->nombre = $nombre;
        $this->apellidos = $apellidos;
        $this->email = $email;
        $this->telefono = $telefono;
        $this->direccion = $direccion;
        $this->codigoPostal = $codigoPostal;
        $this->fecha = $fecha;
        $this->idUsuario = $idUsuario;
        $this->idAnimal = $idAnimal;
    }

    public function toArray(): array
    {
        return [
            'id_adopcion' => $this->idAdopcion,
            'id_estado' => $this->idEstado,
            'mensaje' => $this->mensaje,
            'nombre' => $this->nombre,
            'apellidos' => $this->apellidos,
            'email' => $this->email,
            'telefono' => $this->telefono,
            'direccion' => $this->direccion,
            'codigo_postal' => $this->codigoPostal,
            'fecha' => $this->fecha,
            'id_usuario' => $this->idUsuario,
            'id_animal' => $this->idAnimal
        ];
    }

    public static function fromArray(array $data): AdopcionVo
    {
        return new AdopcionVo(
            isset($data['id_adopcion']) ? (int) $data['id_adopcion'] : null,
            (int) $data['id_estado'],
            $data['mensaje'] ?? null,
            $data['nombre'],
            $data['apellidos'],
            $data['email'],
            $data['telefono'],
            $data['direccion'],
            $data['codigo_postal'],
            $data['fecha'],
            (int) $data['id_usuario'],
            (int) $data['id_animal']
        );
    }

    public function updateVoParams(Vo $vo): void
    {
        if (!$vo instanceof AdopcionVo) {
            return;
        }

        $this->idEstado = $vo->idEstado;
        $this->mensaje = $vo->mensaje;
    }

    public function getIdAdopcion(): ?int
    {
        return $this->idAdopcion;
    }
    public function setIdAdopcion(?int $id): self
    {
        $this->idAdopcion = $id;
        return $this;
    }

    public function getIdEstado(): ?int
    {
        return $this->idEstado;
    }
    public function setIdEstado(?int $id): self
    {
        $this->idEstado = $id;
        return $this;
    }

    public function getMensaje(): ?string
    {
        return $this->mensaje;
    }
    public function setMensaje(?string $m): self
    {
        $this->mensaje = $m;
        return $this;
    }

    public function getNombre(): ?string
    {
        return $this->nombre;
    }
    public function setNombre(?string $n): self
    {
        $this->nombre = $n;
        return $this;
    }

    public function getApellidos(): ?string
    {
        return $this->apellidos;
    }
    public function setApellidos(?string $a): self
    {
        $this->apellidos = $a;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }
    public function setEmail(?string $e): self
    {
        $this->email = $e;
        return $this;
    }

    public function getTelefono(): ?string
    {
        return $this->telefono;
    }
    public function setTelefono(?string $t): self
    {
        $this->telefono = $t;
        return $this;
    }

    public function getDireccion(): ?string
    {
        return $this->direccion;
    }
    public function setDireccion(?string $d): self
    {
        $this->direccion = $d;
        return $this;
    }

    public function getCodigoPostal(): ?string
    {
        return $this->codigoPostal;
    }
    public function setCodigoPostal(?string $c): self
    {
        $this->codigoPostal = $c;
        return $this;
    }

    public function getFecha(): ?string
    {
        return $this->fecha;
    }
    public function setFecha(?string $f): self
    {
        $this->fecha = $f;
        return $this;
    }

    public function getIdUsuario(): ?int
    {
        return $this->idUsuario;
    }
    public function setIdUsuario(?int $id): self
    {
        $this->idUsuario = $id;
        return $this;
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
}
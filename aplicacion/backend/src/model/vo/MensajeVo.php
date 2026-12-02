<?php

namespace model\vo;

class MensajeVo implements Vo
{
    private ?int $idMensaje;
    private ?string $contenido;
    private ?string $fechaEnvio;
    private ?int $idUsuarioManda;
    private ?int $idUsuarioRecibe;

    public function __construct(
        ?int $idMensaje = null,
        ?string $contenido = null,
        ?string $fechaEnvio = null,
        ?int $idUsuarioManda = null,
        ?int $idUsuarioRecibe = null
    ) {
        $this->idMensaje = $idMensaje;
        $this->contenido = $contenido;
        $this->fechaEnvio = $fechaEnvio;
        $this->idUsuarioManda = $idUsuarioManda;
        $this->idUsuarioRecibe = $idUsuarioRecibe;
    }

    public function toArray(): array
    {
        return [
            'id_mensaje' => $this->idMensaje,
            'contenido' => $this->contenido,
            'fecha_envio' => $this->fechaEnvio,
            'id_usuario_manda' => $this->idUsuarioManda,
            'id_usuario_recibe' => $this->idUsuarioRecibe
        ];
    }

    public static function fromArray(array $data): MensajeVo
    {
        return new MensajeVo(
            isset($data['id_mensaje']) ? (int)$data['id_mensaje'] : null,
            $data['contenido'] ?? null,
            $data['fecha_envio'] ?? null,
            isset($data['id_usuario_manda']) ? (int)$data['id_usuario_manda'] : null,
            isset($data['id_usuario_recibe']) ? (int)$data['id_usuario_recibe'] : null
        );
    }

    public function updateVoParams(Vo $vo): void {}

    public function getIdMensaje(): ?int
    {
        return $this->idMensaje;
    }

    public function setIdMensaje(?int $id): self
    {
        $this->idMensaje = $id;
        return $this;
    }

    public function getContenido(): ?string
    {
        return $this->contenido;
    }

    public function setContenido(string $contenido): self
    {
        $this->contenido = $contenido;
        return $this;
    }

    public function getFechaEnvio(): ?string
    {
        return $this->fechaEnvio;
    }

    public function setFechaEnvio(string $fecha): self
    {
        $this->fechaEnvio = $fecha;
        return $this;
    }

    public function getIdUsuarioManda(): ?int
    {
        return $this->idUsuarioManda;
    }

    public function setIdUsuarioManda(int $id): self
    {
        $this->idUsuarioManda = $id;
        return $this;
    }

    public function getIdUsuarioRecibe(): ?int
    {
        return $this->idUsuarioRecibe;
    }

    public function setIdUsuarioRecibe(int $id): self
    {
        $this->idUsuarioRecibe = $id;
        return $this;
    }
}
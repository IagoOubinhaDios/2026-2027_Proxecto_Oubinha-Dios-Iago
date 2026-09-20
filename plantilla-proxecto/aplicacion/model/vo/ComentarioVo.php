<?php
namespace model\vo;

class ComentarioVo implements Vo
{
    private ?int $idComentario;
    private ?string $contenido;
    private ?int $puntuacion;
    private ?string $fecha;
    private ?int $idUsuario;
    private ?int $idAnimal;

    public function __construct(
        ?int $idComentario = null,
        ?string $contenido = null,
        ?int $puntuacion = null,
        ?string $fecha = null,
        ?int $idUsuario = null,
        ?int $idAnimal = null
    ) {
        $this->idComentario = $idComentario;
        $this->contenido = $contenido;
        $this->puntuacion = $puntuacion;
        $this->fecha = $fecha;
        $this->idUsuario = $idUsuario;
        $this->idAnimal = $idAnimal;
    }

    public function toArray(): array
    {
        return ['id_comentario' => $this->idComentario, 'contenido' => $this->contenido, 'puntuacion' => $this->puntuacion, 'fecha' => $this->fecha, 'id_usuario' => $this->idUsuario, 'id_animal' => $this->idAnimal];
    }

    public static function fromArray(array $data): ComentarioVo
    {
        return new ComentarioVo(
            isset($data['id_comentario']) ? (int) $data['id_comentario'] : null, $data['contenido'], 
            $data['puntuacion'] !== null ? (int)$data['puntuacion'] : null,
            $data['fecha'], 
            (int) $data['id_usuario'], 
            (int) $data['id_animal']);
    }

    public function updateVoParams(Vo $vo): void
    {
        if (!$vo instanceof ComentarioVo)
            return;
        $this->contenido = $vo->contenido;
        $this->puntuacion = $vo->puntuacion;
    }

    public function getIdComentario(): ?int
    {
        return $this->idComentario;
    }
    public function setIdComentario(?int $id): self
    {
        $this->idComentario = $id;
        return $this;
    }
    public function getContenido(): string
    {
        return $this->contenido;
    }
    public function setContenido(string $c): self
    {
        $this->contenido = $c;
        return $this;
    }
    public function getPuntuacion()
    {
        return $this->puntuacion;
    }
    public function setPuntuacion(?int $p = null): self
    {
        $this->puntuacion = $p;
        return $this;
    }
    public function getFecha(): string
    {
        return $this->fecha;
    }
    public function setFecha(string $f): self
    {
        $this->fecha = $f;
        return $this;
    }
    public function getIdUsuario(): int
    {
        return $this->idUsuario;
    }
    public function setIdUsuario(int $id): self
    {
        $this->idUsuario = $id;
        return $this;
    }
    public function getIdAnimal(): int
    {
        return $this->idAnimal;
    }
    public function setIdAnimal(int $id): self
    {
        $this->idAnimal = $id;
        return $this;
    }
}
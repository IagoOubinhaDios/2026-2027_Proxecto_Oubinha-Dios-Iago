<?php

namespace model;

use model\vo\UsuarioVo;
use PDO;
use PDOException;

class UsuarioModel extends Model
{
    /**
     * Obtiene un usuario a partir de su ID.
     *
     * @param int $id Identificador del usuario
     * @return UsuarioVo|null Usuario encontrado o null si no existe
     */
    public static function get(int $id): ?UsuarioVo
    {
        $sql = 'SELECT *
                FROM USUARIOS
                WHERE id_usuario = :id';
        $db = null;
        $result = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data !== false) {
                $result = UsuarioVo::fromArray($data);
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }

        return $result;
    }

    public static function getByIdRefugio(
        int $idRefugio
    ): ?UsuarioVo {
        $sql = 'SELECT *
            FROM USUARIOS
            WHERE id_refugio = :id
            LIMIT 1';

        $db = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':id',
                $idRefugio,
                PDO::PARAM_INT
            );

            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) {

                return null;
            }

            return UsuarioVo::fromArray($row);

        } catch (PDOException $e) {

            error_log($e->getMessage());

            return null;

        } finally {

            $db = null;
        }
    }

    /**
     * Inserta un nuevo usuario en la base de datos.
     *
     * La contraseña se almacena hasheada usando password_hash().
     *
     * @param UsuarioVo $usuario Objeto UsuarioVo a insertar
     * @return UsuarioVo|null Usuario insertado con ID asignado o null si falla
     */
    public static function add(UsuarioVo $usuario): ?UsuarioVo
    {
        $sql = 'INSERT INTO USUARIOS
                (nombre_usuario, nombre, apellidos, email, contrasena, telefono, localizacion, id_tipo, estado, fotografia, fecha_registro, premium, id_refugio)
                VALUES
                (:nombre_usuario, :nombre, :apellidos, :email, :contrasena, :telefono, :localizacion, :id_tipo, :estado, :fotografia, NOW(), 0, :id_refugio)';
        $db = null;
        $result = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);

            $stmt->bindValue(':nombre_usuario', $usuario->getNombreUsuario(), PDO::PARAM_STR);
            $stmt->bindValue(':nombre', $usuario->getNombre(), PDO::PARAM_STR);
            $stmt->bindValue(':apellidos', $usuario->getApellidos(), PDO::PARAM_STR);
            $stmt->bindValue(':email', $usuario->getEmail(), PDO::PARAM_STR);
            $stmt->bindValue(
                ':contrasena',
                password_hash($usuario->getContrasena(), PASSWORD_DEFAULT),
                PDO::PARAM_STR
            );
            $stmt->bindValue(':telefono', $usuario->getTelefono(), PDO::PARAM_STR);
            $stmt->bindValue(':localizacion', $usuario->getLocalizacion(), PDO::PARAM_STR);
            $stmt->bindValue(':id_tipo', $usuario->getIdTipo(), PDO::PARAM_INT);
            $stmt->bindValue(':estado', $usuario->getEstado(), PDO::PARAM_STR);
            $stmt->bindValue(':fotografia', $usuario->getFotografia(), PDO::PARAM_STR);
            $stmt->bindValue(
                ':id_refugio',
                $usuario->getIdRefugio(),
                $usuario->getIdRefugio() === null
                ? PDO::PARAM_NULL
                : PDO::PARAM_INT
            );

            $stmt->execute();

            $usuario->setIdUsuario((int) $db->lastInsertId());
            $result = $usuario;
        } catch (PDOException $e) {
            error_log($e->getMessage());
            $result = null;
        } finally {
            $db = null;
        }

        return $result;
    }

    /**
     * Obtiene un usuario por su ID.
     */
    public static function getById(int $id): ?UsuarioVo
    {
        // Reutiliza la lógica de la función get() si ya la tienes, 
        // o implementa esta versión:
        $sql = 'SELECT * FROM USUARIOS WHERE id_usuario = :id';
        $db = null;
        $result = null;
        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data)
                $result = UsuarioVo::fromArray($data);
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }
        return $result;
    }

    /**
     * Obtiene todos los usuarios (o filtrados por estado).
     */
    public static function getFilter(array $filters = []): ?array
    {
        $sql = "SELECT * FROM USUARIOS WHERE 1=1";

        $params = [];

        // Filtro por ID
        if (!empty($filters['id_usuario'])) {

            $sql .= " AND id_usuario = :id_usuario";

            $params[':id_usuario'] = $filters['id_usuario'];
        }

        // Filtro por nombre
        if (!empty($filters['nombre'])) {

            $sql .= " AND nombre LIKE :nombre";

            $params[':nombre'] = "%" . $filters['nombre'] . "%";
        }

        // Filtro por apellidos
        if (!empty($filters['apellidos'])) {

            $sql .= " AND apellidos LIKE :apellidos";

            $params[':apellidos'] = "%" . $filters['apellidos'] . "%";
        }

        // Filtro por email
        if (!empty($filters['email'])) {

            $sql .= " AND email LIKE :email";

            $params[':email'] = "%" . $filters['email'] . "%";
        }

        // Filtro por teléfono
        if (!empty($filters['telefono'])) {

            $sql .= " AND telefono LIKE :telefono";

            $params[':telefono'] = "%" . $filters['telefono'] . "%";
        }

        // Filtro por localización
        if (!empty($filters['localizacion'])) {

            $sql .= " AND localizacion LIKE :localizacion";

            $params[':localizacion'] = "%" . $filters['localizacion'] . "%";
        }

        // Filtro por tipo de usuario
        if (!empty($filters['id_tipo'])) {

            $sql .= " AND id_tipo = :id_tipo";

            $params[':id_tipo'] = $filters['id_tipo'];
        }

        // Filtro por estado
        if (!empty($filters['estado'])) {

            $sql .= " AND estado = :estado";

            $params[':estado'] = $filters['estado'];
        }

        // Filtro por fecha de registro
        if (!empty($filters['fecha_registro'])) {

            $sql .= " AND DATE(fecha_registro) = :fecha_registro";

            $params[':fecha_registro'] = $filters['fecha_registro'];
        }

        $db = null;

        $results = [];

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->execute();

            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $results[] = UsuarioVo::fromArray($row);
            }

            return $results;

        } catch (PDOException $e) {
            error_log("UsuarioModel::getFilter() -> " . $e->getMessage());
            return null;
        } finally {
            $db = null;
        }
    }

    /**
     * Elimina un usuario a partir de su ID.
     *
     * @param int $id Identificador del usuario
     * @return bool True si se elimina correctamente
     */
    public static function delete(int $id): bool
    {
        $sql = 'DELETE FROM USUARIOS WHERE id_usuario = :id';
        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $result = $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }

        return $result;
    }

    /**
     * Actualiza los datos de un usuario existente.
     *
     * @param UsuarioVo $usuario Objeto UsuarioVo con los datos actualizados
     * @return bool True si la actualización se realiza correctamente
     */
    public static function update(UsuarioVo $usuario): bool
    {
        $sql = 'UPDATE USUARIOS
            SET
                nombre_usuario = :nombre_usuario,
                nombre = :nombre,
                apellidos = :apellidos,
                email = :email,
                telefono = :telefono,
                localizacion = :localizacion,
                estado = :estado,
                premium = :premium,
                fotografia = :fotografia
            WHERE id_usuario = :id_usuario';

        $db = null;

        try {

            $db = self::getConnection();

            $stmt = $db->prepare($sql);

            $stmt->bindValue(
                ':nombre_usuario',
                $usuario->getNombreUsuario(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':nombre',
                $usuario->getNombre(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':apellidos',
                $usuario->getApellidos(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':email',
                $usuario->getEmail(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':telefono',
                $usuario->getTelefono(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':localizacion',
                $usuario->getLocalizacion(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':estado',
                $usuario->getEstado(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':premium',
                $usuario->getPremium(),
                PDO::PARAM_BOOL
            );

            $stmt->bindValue(
                ':fotografia',
                $usuario->getFotografia(),
                PDO::PARAM_STR
            );

            $stmt->bindValue(
                ':id_usuario',
                $usuario->getIdUsuario(),
                PDO::PARAM_INT
            );

            return $stmt->execute();

        } catch (PDOException $e) {

            error_log(
                "UsuarioModel->update(): "
                . $e->getMessage()
            );

            return false;

        } finally {

            $db = null;
        }
    }
    // public static function update(UsuarioVo $usuario): bool
    // {
    //     $sql = 'UPDATE USUARIOS
    //             SET nombre = :nombre,
    //                 apellidos = :apellidos,
    //                 email = :email,
    //                 telefono = :telefono,
    //                 localizacion = :localizacion,
    //                 id_tipo = :id_tipo,
    //                 estado = :estado,
    //                 fotografia = :fotografia
    //             WHERE id_usuario = :id';
    //     $db = null;
    //     $result = false;

    //     try {
    //         $db = self::getConnection();
    //         $stmt = $db->prepare($sql);

    //         $stmt->bindValue(':nombre', $usuario->getNombre(), PDO::PARAM_STR);
    //         $stmt->bindValue(':apellidos', $usuario->getApellidos(), PDO::PARAM_STR);
    //         $stmt->bindValue(':email', $usuario->getEmail(), PDO::PARAM_STR);
    //         $stmt->bindValue(':telefono ', $usuario->getTelefono(), PDO::PARAM_INT);
    //         $stmt->bindValue(':localizacion', $usuario->getLocalizacion(), PDO::PARAM_STR);
    //         $stmt->bindValue(':id_tipo', $usuario->getIdTipo(), PDO::PARAM_INT);
    //         $stmt->bindValue(':estado', $usuario->getEstado(), PDO::PARAM_STR);
    //         $stmt->bindValue(':fotografia', $usuario->getFotografia(), PDO::PARAM_STR);
    //         $stmt->bindValue(':id', $usuario->getIdUsuario(), PDO::PARAM_INT);

    //         $result = $stmt->execute();
    //     } catch (PDOException $e) {
    //         error_log($e->getMessage());
    //     } finally {
    //         $db = null;
    //     }

    //     return $result;
    // }

    public static function updateEstado(int $id_usuario, string $estado): bool
    {
        $sql = 'UPDATE USUARIOS SET id_estado = :id_estado WHERE id_usuario = :id_usuario';
        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':id_estado', $estado, PDO::PARAM_INT);
            $stmt->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $result = $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }

        return $result;
    }

    public static function updatePremium(int $id_usuario, bool $premium): bool
    {
        $sql = 'UPDATE USUARIOS SET premium = :premium WHERE id_usuario = :id_usuario';
        $db = null;
        $result = false;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':premium', $premium, PDO::PARAM_BOOL);
            $stmt->bindValue(':id_usuario', $id_usuario, PDO::PARAM_INT);
            $result = $stmt->execute();
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }

        return $result;
    }

    /**
     * Obtiene un usuario a partir de su nombre de usuario y contraseña.
     *
     * La contraseña se valida usando password_verify().
     *
     * @param string $nombre_usuario Nombre de usuario
     * @param string $password Contraseña en texto plano
     * @return UsuarioVo|null Usuario autenticado o null si no coincide
     */
    // public static function getByEmailPassword(string $email, string $password): ?UsuarioVo
    // {
    //     $sql = 'SELECT id, nombre, apellidos, email, contrasena, telefono, localizacion, tipo_usuario, estado
    //             FROM USUARIOS
    //             WHERE email = :email';
    //     $db = null;
    //     $result = null;

    //     try {
    //         $db = self::getConnection();
    //         $stmt = $db->prepare($sql);
    //         $stmt->bindValue(':email', $email, PDO::PARAM_STR);
    //         $stmt->execute();

    //         $data = $stmt->fetch(PDO::FETCH_ASSOC);

    //         if ($data !== false && password_verify($password, $data['password'])) {
    //             $result = UsuarioVo::fromArray($data);
    //         }
    //     } catch (PDOException $e) {
    //         error_log($e->getMessage());
    //     } finally {
    //         $db = null;
    //     }

    //     return $result;
    // }

    public static function getByNombreUsuarioPassword(string $nombre_usuario, string $password): ?UsuarioVo
    {
        $sql = 'SELECT *
            FROM USUARIOS
            WHERE nombre_usuario = :nombre_usuario';

        $db = null;
        $result = null;

        try {
            $db = self::getConnection();
            $stmt = $db->prepare($sql);
            $stmt->bindValue(':nombre_usuario', $nombre_usuario, PDO::PARAM_STR);
            $stmt->execute();
            $data = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($data !== false && password_verify($password, $data['contrasena'])) {
                $result = UsuarioVo::fromArray($data);
            }
        } catch (PDOException $e) {
            error_log($e->getMessage());
        } finally {
            $db = null;
        }
        return $result;
    }
}
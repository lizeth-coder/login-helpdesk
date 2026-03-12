<?php
include "conexion.php";
class Inicio extends conexion{
    public function actualizarPersonales($datos){
        $conexion = Conexion::conectar();
        //se busca al usuario que se va a actualizar por el id
        $idUsuario = $datos['idUsuario'];
        //lo mismo crea la consulta para encontrar al usuario
        $sql = "SELECT id_persona FROM t_usuarios WHERE id_usuario = '$idUsuario'";
        //devuelve una consulta
        $respuesta = mysqli_query($conexion, $sql);
        //la obtiene como arreglo y ubica la primera fila con mysqli_fetch_array y la primera posicion que es 0
        $idPersona = mysqli_fetch_array($respuesta)[0];
        //para actualizar 
        $sql = "UPDATE t_persona
            SET
                paterno = ?,
                materno = ?,
                nombre = ?,
                telefono = ?,
                correo = ?,
                fecha_nacimiento = ?
                WHERE 
                    id_persona = ?";
        $query = $conexion->prepare($sql);
        //igual para el tipo de dato que se va a actualizar
        $query->bind_param("ssssssi", $datos['paterno'],
                                      $datos['materno'],
                                      $datos['nombre'],
                                      $datos['telefono'],
                                      $datos['correo'],
                                      $datos['fecha'],
                                      $idPersona);
        $respuesta = $query->execute();
        $query->close();
        return $respuesta;
        
    }
}

?>
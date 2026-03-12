<?php
//debe traer L parte de la conexion de clases/conexion.php no se pone subrutas porque esta en la misma carpeta
include "conexion.php";
//debe traer la asignacion que esta ubicada en procesos/asignar.php
class Asignacion extends Conexion{
    public function agregarAsignacion($datos){
        //aqui se supone debe traer los datos de la base de datos donde se creo esta tabla con el metodo de conectar 
        $conexion = Conexion :: conectar();
        //para crear una vista para insertar datos
        $sql = "INSERT INTO t_asignacion (id_persona,
        id_equipo,
        marca,
        modelo,
        color,
        descripcion,
        memoria,
        disco_duro,
        procesador)
        /*son para evitar inyecciones*/
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        //prepare es para consultar por parametros que se vaya a ingresar correctamente
        $query = $conexion->prepare($sql);
        //bind es para vincular lo que escribiste arriba los iisssssss son los tipos de datos
        $query->bind_param('iisssssss', $datos['idPersona'],
                                       $datos['idEquipo'],         
                                       $datos['marca'],         
                                       $datos['modelo'],         
                                       $datos['color'],         
                                       $datos['descripcion'],         
                                       $datos['memoria'],         
                                       $datos['discoDuro'],         
                                       $datos['Procesador']);
        //checa parametros y si se ejecuto correctamente
        $respuesta = $query->execute();
        $query->close();
        return $respuesta;
    }
    //similar a lo de arriba 
    public function eliminarAsignacion($idAsignacion){
        $conexion = Conexion :: conectar();
        //se va a borrar nediante la tabla de asignacion con el id de la misma
        $sql = "DELETE FROM t_asignacion WHERE idt_asignacion = ?";
        $query = $conexion->prepare($sql);
        $query->bind_param('i',$idAsignacion);
        $respuesta = $query->execute();
        $query->close();
        return $respuesta;
    }
}
?>
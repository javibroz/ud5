<?php 
namespace database;

use mysqli;         // E necesario xa que non buscaría a clase mysqli dentro do namespace actual. Tamén poderíamos poñer new \mysqli()

class AccesoDatos{

    const SERVIDOR = 'localhost';
    const USUARIO = 'root';
    const PASSWORD = 'root';
    const BD = 'php';

    private static $db = null;
    private $conexion = null;

    private function __construct() {
        $this->conexion = "Conexion Aberta";  // Aquí faríamos o new mysqli. Teríamos o acceso á BD ou a outra fonte de datos
     }

    function __destruct() {
        if($this->conexion)
            // $this->conexion->close(); => Pechariamos 
            $this->conexion=null;   // Liberamos memoria
    }

    public static function obterConexion() {    // Devolvo a conexión por se necesitamos facer unha transacción
        if (self::$db == null) {
            self::$db = new AccesoDatos();
        }
        return self::$db->conexion;
    }

    public static function executarSQL(string $consulta) {
        $result='Conxunto de resultados';  // Executariamos a sentenza SQL
        return $result;
    }


}
  
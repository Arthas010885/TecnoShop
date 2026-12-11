<?php
// ============================================================
//  Pedido.php  -  Clase que representa el pedido de un producto
// ============================================================

class Pedido
{
    // Archivo donde se guardan los pedidos
    const ARCHIVO = __DIR__ . "/datos/pedidos.json";

    // Tipos de pedido permitidos
    const TIPOS = ["Despacho normal", "Despacho express", "Retiro en tienda"];

    // Estados posibles de un pedido (gestión de pedidos)
    const ESTADOS = ["Recibido", "Pagado", "Enviado", "Entregado", "Cancelado"];

    // ----- Propiedades -----
    private string $id;
    private string $descripcion;
    private string $tipo;
    private string $producto;
    private int    $unidades;
    private string $observaciones;
    private string $fecha;
    private string $estado;

    // ----- Constructor -----
    public function __construct(string $descripcion, string $tipo, string $producto,
                                int $unidades, string $observaciones = "")
    {
        $this->id            = "PED-" . strtoupper(substr(uniqid(), -6));
        $this->descripcion   = trim($descripcion);
        $this->tipo          = $tipo;
        $this->producto      = $producto;
        $this->unidades      = $unidades;
        $this->observaciones = trim($observaciones);
        $this->fecha         = date("d-m-Y H:i");
        $this->estado        = "Recibido";
    }

    // ----- Getters -----
    public function getId(): string            { return $this->id; }
    public function getDescripcion(): string   { return $this->descripcion; }
    public function getTipo(): string          { return $this->tipo; }
    public function getProducto(): string      { return $this->producto; }
    public function getUnidades(): int         { return $this->unidades; }
    public function getObservaciones(): string { return $this->observaciones; }
    public function getFecha(): string         { return $this->fecha; }
    public function getEstado(): string        { return $this->estado; }

    // ----- Setters -----
    public function setUnidades(int $unidades): void    { $this->unidades = $unidades; }
    public function setObservaciones(string $obs): void { $this->observaciones = trim($obs); }
    public function setEstado(string $estado): void     { $this->estado = $estado; }

    /**
     * Valida los datos del pedido.
     * Retorna un arreglo con los errores encontrados (vacío si todo está bien).
     */
    public function validar(): array
    {
        $errores = [];
        if (mb_strlen($this->descripcion) < 5) {
            $errores[] = "La descripción debe tener al menos 5 caracteres.";
        }
        if (!in_array($this->tipo, self::TIPOS)) {
            $errores[] = "Debe seleccionar un tipo de pedido válido.";
        }
        if ($this->producto === "") {
            $errores[] = "Debe seleccionar un producto.";
        }
        if ($this->unidades < 1 || $this->unidades > 100) {
            $errores[] = "Las unidades deben estar entre 1 y 100.";
        }
        return $errores;
    }

    /**
     * Convierte el objeto en un arreglo asociativo (para guardarlo en JSON).
     */
    public function toArray(): array
    {
        return [
            "id"            => $this->id,
            "descripcion"   => $this->descripcion,
            "tipo"          => $this->tipo,
            "producto"      => $this->producto,
            "unidades"      => $this->unidades,
            "observaciones" => $this->observaciones,
            "fecha"         => $this->fecha,
            "estado"        => $this->estado,
        ];
    }

    /**
     * Crea un objeto Pedido a partir de un arreglo (al leerlo del JSON).
     */
    public static function desdeArray(array $datos): Pedido
    {
        $pedido = new Pedido($datos["descripcion"], $datos["tipo"], $datos["producto"],
                             $datos["unidades"], $datos["observaciones"]);
        $pedido->id     = $datos["id"];
        $pedido->fecha  = $datos["fecha"];
        $pedido->estado = $datos["estado"];
        return $pedido;
    }

    /**
     * Guarda el pedido en el archivo JSON.
     */
    public function guardar(): void
    {
        $lista = array_map(fn($p) => $p->toArray(), self::obtenerTodos());
        $lista[] = $this->toArray();
        file_put_contents(self::ARCHIVO,
            json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    /**
     * Retorna todos los pedidos guardados como objetos Pedido.
     */
    public static function obtenerTodos(): array
    {
        if (!file_exists(self::ARCHIVO)) {
            return [];
        }
        $datos = json_decode(file_get_contents(self::ARCHIVO), true) ?? [];
        return array_map(fn($d) => self::desdeArray($d), $datos);
    }

    /**
     * BÚSQUEDA PERSONALIZADA
     * Filtra los pedidos según los criterios que entregue el usuario.
     * Ejemplo: Pedido::buscar(["producto" => "Mouse", "tipo" => "Despacho express"])
     * Los criterios vacíos se ignoran. El texto se busca sin importar mayúsculas.
     */
    public static function buscar(array $criterios): array
    {
        $resultado = [];
        foreach (self::obtenerTodos() as $pedido) {
            $datos = $pedido->toArray();
            $coincide = true;

            foreach ($criterios as $campo => $valor) {
                if ($valor === "" || !isset($datos[$campo])) {
                    continue; // criterio vacío o inexistente: se ignora
                }
                if (mb_stripos((string) $datos[$campo], (string) $valor) === false) {
                    $coincide = false;
                    break;
                }
            }

            if ($coincide) {
                $resultado[] = $pedido;
            }
        }
        return $resultado;
    }

    /**
     * Busca un pedido por su código (para el seguimiento del pedido).
     */
    public static function buscarPorId(string $id): ?Pedido
    {
        foreach (self::obtenerTodos() as $pedido) {
            if (strcasecmp($pedido->getId(), trim($id)) === 0) {
                return $pedido;
            }
        }
        return null;
    }

    /**
     * Guarda la lista completa de pedidos (reemplaza el contenido del archivo).
     * LOCK_EX evita que dos escrituras al mismo tiempo dañen el archivo.
     */
    private static function guardarTodos(array $pedidos): void
    {
        $lista = array_map(fn($p) => $p->toArray(), $pedidos);
        file_put_contents(self::ARCHIVO,
            json_encode($lista, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
    }

    /**
     * GESTIÓN DE PEDIDOS
     * Cambia el estado de un pedido según su código.
     * Retorna true si se actualizó, false si el pedido no existe o el estado no es válido.
     */
    public static function actualizarEstado(string $id, string $nuevoEstado): bool
    {
        if (!in_array($nuevoEstado, self::ESTADOS)) {
            return false;
        }
        $pedidos = self::obtenerTodos();
        foreach ($pedidos as $pedido) {
            if (strcasecmp($pedido->getId(), trim($id)) === 0) {
                $pedido->setEstado($nuevoEstado);
                self::guardarTodos($pedidos);
                return true;
            }
        }
        return false;
    }

    /**
     * Muestra un resumen del pedido en texto.
     */
    public function resumen(): string
    {
        return "{$this->id}: {$this->unidades} x {$this->producto} ({$this->tipo}) - Estado: {$this->estado}";
    }
}
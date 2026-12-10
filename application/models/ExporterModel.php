<?php
class ExporterModel extends CI_Model {

    
    function get_clientes($prefs = []){
        $orden = $this->validar_orden_busqueda($prefs['orden_tipo'] ?? null);
        // $limite = !empty($prefs['limite']) ? $prefs['limite'] : 1000;
        
        $this->db->select("cl.cli_codigo as id");
        $this->db->select("DATE_FORMAT(cl.fecha_creacion, '%d/%m/%Y') as fecha_creacion");
        $this->db->select("cl.cli_documento as documento");
        $this->db->select("cl.cli_tipo_documento as tipo_documento");
        $this->db->select("cl.cli_nombres as nombres");
        $this->db->select("cl.cli_paterno as paterno");
        $this->db->select("cl.cli_materno as materno");
        $this->db->select("u.ubi_departamento as departamento");
        $this->db->select("u.ubi_provincia as provincia");
        $this->db->select("u.ubi_distrito as distrito");
        $this->db->select("cl.cli_direccion as direccion");
        $this->db->select("cl.cli_telefono as telefono");
        $this->db->select("cl.cli_email as email");
        $this->db->join("ubigeo u", "u.ubi_codigo = cl.cli_ubigeo");
        if (!empty($prefs['limite'])){
            $this->db->limit($prefs['limite']);
        }
        $this->db->order_by("cl.cli_nombres", $orden);

        if ($prefs && !empty($prefs)) {
            $this->aplicar_filtros_fecha("cl.fecha_creacion", $prefs);
        }
        $res = $this->db->get("cliente cl");
        return $res->result_array();
    }
    function get_prendas($prefs = []){
        $orden = $this->validar_orden_busqueda($prefs['orden_tipo'] ?? null); 
        
        $this->db->select("p.pren_codigo as id");
        $this->db->select("DATE_FORMAT(p.fecha_creacion, '%d/%m/%Y') as fecha_creacion");
        $this->db->select("p.pren_descripcion as descripcion");
        $this->db->select("p.pren_serial as serial");
        $this->db->select("p.pren_marca as marca");
        $this->db->select("p.pren_modelo as modelo");
        $this->db->select("p.pren_quilate as quilate");
        $this->db->select("p.pren_peso as peso");
        $this->db->select("p.pren_placa as placa");
        $this->db->select("p.pren_anio as anio");
        $this->db->select("p.pren_kilometraje as kilometraje");
        $this->db->select("p.pren_color as color");
        $this->db->select("p.pren_observacion as observacion");
        $this->db->select("p.pren_comentario as comentario");
        $this->db->select("p.pren_valoracion as valoracion");
        $this->db->select("p.pren_estado as estado");   
        $this->db->select("cl.cli_documento as cliente_documento");
        $this->db->select("
            CONCAT_WS(
                ' ', cl.cli_nombres, cl.cli_paterno, cl.cli_materno
            ) as cliente_nombre
        ");
        $this->db->select("t.tpren_nombre as tipo_nombre");
        $this->db->select("ct.cat_nombre as categoria_nombre");
        $this->db->join("cliente cl", "cl.cli_codigo = p.pren_cliente");
        $this->db->join("categoria ct", "ct.cat_codigo = p.pren_categoria");
        $this->db->join("tipo_prenda t", "t.tpren_codigo = ct.cat_tipo");
        if (!empty($prefs['limite'])){
            $this->db->limit($prefs['limite']);
        }
        $this->db->order_by("p.pren_descripcion", $orden);

        if ($prefs && !empty($prefs)) {
            $this->aplicar_filtros_fecha("p.fecha_creacion", $prefs);
        }
        $res = $this->db->get("prenda p");
        return $res->result_array();
    }
    function get_creditos($prefs = []){
        $orden = $this->validar_orden_busqueda($prefs['orden_tipo'] ?? null);
        // $limite = !empty($prefs['limite']) ? $prefs['limite'] : 1000;
        
        $this->db->select("c.cred_codigo as id");
        $this->db->select("c.cred_serie as serie");
        $this->db->select("DATE_FORMAT(c.cred_create_at, '%d/%m/%Y') as fecha_creacion");
        $this->db->select("DATE_FORMAT(c.cred_liquidacion, '%d/%m/%Y') as fecha_liquidacion");
        $this->db->select("c.cred_monto as monto_prestado");
        $this->db->select("CONCAT_WS(
            ' ', e.emp_nombres,e.emp_paterno,e.emp_materno
        ) as empleado");
        $this->db->select("CONCAT_WS(
            ' ', cl.cli_nombres,cl.cli_paterno,cl.cli_materno
        ) as cliente");
        $this->db->select("p.pren_descripcion as prenda");
        $this->db->select("ct.cat_nombre as prenda_categoria");
        $this->db->select("
            (CASE 
                WHEN c.cred_estado = 'E'
                    THEN 'Activo' 
                WHEN c.cred_estado = 'R' 
                    THEN 'Recuperado' 
                WHEN c.cred_estado = 'A' 
                    THEN 'Remate'
                WHEN c.cred_estado = 'CC' 
                    THEN 'Congelado'
                ELSE 'Desconocido' 
            END) as estado
        ");
        $this->db->join("empleado e", "e.emp_codigo = c.cred_empleado");
        $this->db->join("cliente cl", "cl.cli_codigo = c.cred_cliente");
        $this->db->join("prenda p", "p.pren_codigo = c.cred_prenda");
        $this->db->join("categoria ct", "ct.cat_codigo = p.pren_categoria");
        if (!empty($prefs['limite'])){
            $this->db->limit($prefs['limite']);
        }
        $this->db->order_by("c.cred_codigo", $orden);

        if ($prefs && !empty($prefs)) {
            $this->aplicar_filtros_fecha("c.cred_create_at", $prefs);
        }
        $res = $this->db->get("credito c");
        return $res->result_array();
    }
    function get_cuotas($prefs = []){
        $orden = $this->validar_orden_busqueda($prefs['orden_tipo'] ?? null);
        $limite = !empty($prefs['limite']) ? $prefs['limite'] : 1000;
        
        $this->db->select("cu.cuo_codigo as id");
        $this->db->select("c.cred_serie as credito");
        $this->db->select("DATE_FORMAT(c.cred_create_at, '%d/%m/%Y') as credito_creacion");
        $this->db->select("ROUND(c.cred_monto,1) as monto_prestado");
        $this->db->select("
            (CASE 
                WHEN c.cred_estado = 'E'
                    THEN 'ACTIVO' 
                WHEN c.cred_estado = 'R' 
                    THEN 'RECUPERADO' 
                WHEN c.cred_estado = 'A' 
                    THEN 'REMATE'
                WHEN c.cred_estado = 'CC' 
                    THEN 'CONGELADO'
                ELSE 'Desconocido' 
            END) as credito_estado
        ");
        $this->db->select("cu.cuo_orden as cuota_orden");
        $this->db->select("ROUND(cu.cuo_monto,1) as cuota_monto");
        $this->db->select("DATE_FORMAT(cu.cuo_vencimiento, '%d/%m/%Y') as cuota_vencimiento");
        $this->db->select("
            (CASE 
                WHEN cu.cuo_estado = 'E'
                    THEN 'ACTIVO' 
                WHEN cu.cuo_estado = 'V' 
                    THEN 'VENCIDO' 
                WHEN cu.cuo_estado = 'P' 
                    THEN 'PAGADO'
                WHEN cu.cuo_estado = 'CC' 
                    THEN 'CONGELADO'
                ELSE 'Desconocido' 
            END) as estado
        ");

        $this->db->join("credito c", "c.cred_codigo = cu.cuo_credito");
        $this->db->join("cliente cl", "cl.cli_codigo = c.cred_cliente");
        $this->db->join("prenda pr", "pr.pren_codigo = c.cred_prenda");
        if (!empty($prefs['limite'])){
            $this->db->limit($prefs['limite']);
        }
        $this->db->order_by("cu.cuo_codigo", $orden);

        if ($prefs && !empty($prefs)) {
            $this->aplicar_filtros_fecha("c.cred_create_at", $prefs);
        }
        $res = $this->db->get("cuota cu");
        return $res->result_array();
    }
    function get_pagos($prefs = []){
        $orden = $this->validar_orden_busqueda($prefs['orden_tipo'] ?? null);
        $limite = !empty($prefs['limite']) ? $prefs['limite'] : 1000;
        
        $this->db->select("p.pag_codigo as id");
        $this->db->select("p.pag_serie as serie");
        $this->db->select("p.pag_concepto as concepto");
        $this->db->select("p.pag_forma_pago as forma_pago");
        $this->db->select("p.pag_comprobante as comprobante");
        $this->db->select("p.pag_total as total");
        $this->db->select("p.pag_descuento as descuento");
        $this->db->select("p.pag_subtotal as subtotal");
        $this->db->select("p.pag_recibido as recibido");
        $this->db->select("p.pag_devuelto as devuelto");
        $this->db->select("
            IF(
                (p.pag_forma_pago = 'DEP' OR p.pag_forma_pago = 'TRAN') AND p.pag_banco > 0,
                (select ban_nombre from banco WHERE ban_codigo = p.pag_banco),
                ''
            ) as banco
        ");
        $this->db->select("DATE_FORMAT(p.pag_fecha, '%d/%m/%Y') as fecha_creacion");
        $this->db->select("c.cred_monto as monto_prestado");
        $this->db->select("CONCAT_WS(
            ' ', cl.cli_nombres,cl.cli_paterno,cl.cli_materno
        ) as cliente");
        $this->db->select("pr.pren_descripcion as prenda");
        $this->db->select("
            (CASE 
                WHEN c.cred_estado = 'E'
                    THEN 'Activo' 
                WHEN c.cred_estado = 'R' 
                    THEN 'Recuperado' 
                WHEN c.cred_estado = 'A' 
                    THEN 'Remate'
                WHEN c.cred_estado = 'CC' 
                    THEN 'Congelado'
                ELSE 'Desconocido' 
            END) as credito_estado
        ");

        $this->db->join("credito c", "c.cred_codigo = p.pag_credito");
        $this->db->join("cliente cl", "cl.cli_codigo = c.cred_cliente");
        $this->db->join("prenda pr", "pr.pren_codigo = c.cred_prenda");
        if (!empty($prefs['limite'])){
            $this->db->limit($prefs['limite']);
        }
        $this->db->order_by("p.pag_codigo", $orden);

        if ($prefs && !empty($prefs)) {
            $this->aplicar_filtros_fecha("p.pag_fecha", $prefs);
        }
        $res = $this->db->get("pago p");
        return $res->result_array();
    }
    function get_pagos_detalle($prefs = []){
        $orden = $this->validar_orden_busqueda($prefs['orden_tipo'] ?? null);
        $limite = !empty($prefs['limite']) ? $prefs['limite'] : 1000;
        
        $this->db->select("pd.pdet_codigo as id");
        $this->db->select("
            (CASE 
                WHEN pd.pdet_tipo = 'CU'
                    THEN 'CUOTA' 
                WHEN pd.pdet_tipo = 'CAP' 
                    THEN 'CAPITAL' 
                WHEN pd.pdet_tipo = 'MO' 
                    THEN 'MORA'
                WHEN pd.pdet_tipo = 'ADEL' 
                    THEN 'ADELANTO'
                WHEN pd.pdet_tipo = 'DEB' 
                    THEN 'DEBITACION'
                ELSE 'Desconocido' 
            END) as tipo
        ");
        $this->db->select("pd.pdet_referencia as referencia");
        // $this->db->select("pd.pdet_id_ref as id_referencia");
        $this->db->select("pd.pdet_monto as monto");
        $this->db->select("p.pag_codigo as pago_id");
        $this->db->select("p.pag_serie as pago_serie");
        $this->db->select("DATE_FORMAT(p.pag_fecha, '%d/%m/%Y') as pago_fecha_creacion");

        $this->db->select("c.cred_serie as credito_serie");
        $this->db->select("c.cred_monto as credito_monto");
        $this->db->select("DATE_FORMAT(c.cred_create_at, '%d/%m/%Y') as credito_fecha_creacion");

        $this->db->join("pago p", "p.pag_codigo = pd.pdet_pago");
        $this->db->join("credito c", "c.cred_codigo = p.pag_credito");
        // $this->db->join("cliente cl", "cl.cli_codigo = c.cred_cliente");
        // $this->db->join("prenda pr", "pr.pren_codigo = c.cred_prenda");
        if (!empty($prefs['limite'])){
            $this->db->limit($prefs['limite']);
        }
        $this->db->order_by("p.pag_codigo", $orden);

        if ($prefs && !empty($prefs)) {
            $this->aplicar_filtros_fecha("p.pag_fecha", $prefs);
        }
        $res = $this->db->get("pago_detalle pd");
        return $res->result_array();
    }
    

    

    // UTILIDAD
    private function aplicar_filtros_fecha_v1($columna_objetivo = "", array $filtros = []): void {
        $CAMPO_FECHA = $columna_objetivo;

        $fecha = $this->normalizar_fecha($filtros['fecha'] ?? null);
        $desde = $this->normalizar_fecha($filtros['fecha_desde'] ?? null);
        $hasta = $this->normalizar_fecha($filtros['fecha_hasta'] ?? null);

        // Año y mes (validados)
        $anio = isset($filtros['anio']) ? (int) $filtros['anio'] : 0;
        $mes  = isset($filtros['mes'])  ? (int) $filtros['mes']  : 0;

        if ($anio < 1900 || $anio > 2100) {
            $anio = 0;
        }
        if ($mes < 1 || $mes > 12) {
            $mes = 0;
        }

        // Fecha fija: se convierte en rango [dia 00:00:00, dia siguiente 00:00:00)
        if ($fecha) {
            $desde = $fecha;
            $hasta = $fecha;
        }

        // Año/mes: solo se aplican si no hay fecha fija ni rango explícito
        elseif (!$desde && !$hasta && $anio) {
            if ($mes) {
                // Mes específico de un año: del día 1 al último día del mes
                $desde = sprintf('%04d-%02d-01', $anio, $mes);
                $hasta = date('Y-m-t', strtotime($desde));
            } else {
                // Año completo
                $desde = sprintf('%04d-01-01', $anio);
                $hasta = sprintf('%04d-12-31', $anio);
            }
        }

        // Protección ante rango invertido
        if ($desde && $hasta && $desde > $hasta) {
            [$desde, $hasta] = [$hasta, $desde];
        }

        if ($desde) {
            $this->db->where($CAMPO_FECHA . ' >=', $desde . ' 00:00:00');
        }

        if ($hasta) {
            // Límite exclusivo del día siguiente: cubre fracciones de segundo
            $siguiente = date('Y-m-d', strtotime($hasta . ' +1 day'));
            $this->db->where($CAMPO_FECHA . ' <', $siguiente . ' 00:00:00');
        }

         // Mes sin año: "ese mes en cualquier año" (no se puede expresar como rango)
        if ($mes && !$anio) {
            $this->db->where("MONTH($CAMPO_FECHA)", $mes);
        }
    }


    private const TIPOS_FECHA = ['fecha', 'rango', 'mes', 'anio'];
    private function aplicar_filtros_fecha(string $columna, array $filtros = []): void
    {
        // if (!in_array($columna, self::COLUMNAS_FECHA, true)) {
        //     throw new InvalidArgumentException("Columna de fecha no permitida: $columna");
        // }

        $tipo = $filtros['filtro'] ?? null;

        if ($tipo === null || $tipo === '') {
            return; // sin filtro de fecha
        }

        if (!in_array($tipo, self::TIPOS_FECHA, true)) {
            throw new InvalidArgumentException("Tipo de filtro de fecha no válido: $tipo");
        }

        $desde = $hasta = null;
        $mes_cualquier_anio = null;

        switch ($tipo) {
            case 'fecha':
                $desde = $hasta = $this->normalizar_fecha($filtros['fecha'] ?? null);
                break;

            case 'rango':
                $desde = $this->normalizar_fecha($filtros['fecha_desde'] ?? null);
                $hasta = $this->normalizar_fecha($filtros['fecha_hasta'] ?? null);
                break;

            case 'mes':
                $am = $this->normalizar_anio_mes($filtros['mes'] ?? null);
                if (!$am) {
                    throw new InvalidArgumentException('Mes invalido.');
                }
                [$anio, $mes] = $am;
                $desde = sprintf('%04d-%02d-01', $anio, $mes);
                $hasta = (new DateTime($desde))->modify("last day of this month")->format('Y-m-d');
                break;

            // case 'mes':
            //     $mes  = $this->normalizar_entero($filtros['mes'] ?? null, 1, 12);
            //     $anio = $this->normalizar_entero($filtros['anio'] ?? null, 1900, 2100);

            //     if ($mes && $anio) {
            //         $desde = sprintf('%04d-%02d-01', $anio, $mes);
            //         $hasta = (new DateTime($desde))->modify('last day of this month')->format('Y-m-d');
            //     } elseif ($mes) {
            //         $mes_cualquier_anio = $mes; // sin año: no es un rango
            //     }
            //     break;


            case 'anio':
                $anio = $this->normalizar_entero($filtros['anio'] ?? null, 1900, 2100);
                if ($anio) {
                    $desde = sprintf('%04d-01-01', $anio);
                    $hasta = sprintf('%04d-12-31', $anio);
                }
                break;
        }

        // Rango invertido
        if ($desde && $hasta && $desde > $hasta) {
            [$desde, $hasta] = [$hasta, $desde];
        }

        if ($desde) {
            $this->db->where("$columna >=", $desde . ' 00:00:00');
        }

        if ($hasta) {
            $siguiente = (new DateTime($hasta))->modify('+1 day')->format('Y-m-d');
            $this->db->where("$columna <", $siguiente . ' 00:00:00');
        }

        if ($mes_cualquier_anio) {
            $this->db->where("MONTH($columna) =", $mes_cualquier_anio);
        }
    }




    /** Devuelve la fecha en formato Y-m-d o null si es vacía/inválida. */
    private function normalizar_fecha(?string $valor): ?string {
        if ($valor === null || $valor === '') {
            return null;
        }
        $dt = DateTime::createFromFormat('Y-m-d', $valor);
        return ($dt && $dt->format('Y-m-d') === $valor) ? $valor : null;
    }
    // private function normalizar_entero($valor, int $min, int $max): int {
    //     $n = filter_var($valor, FILTER_VALIDATE_INT);
    //     return ($n !== false && $n >= $min && $n <= $max) ? $n : 0;
    // }
    function normalizar_entero($valor, int $min, int $max): ?int {
        $valor = is_string($valor) ? trim($valor) : $valor;

        if ($valor === null || $valor === '' || !preg_match('/^\d+$/', (string) $valor)) {
            return null;
        }

        $n = (int) $valor;
        return ($n >= $min && $n <= $max) ? $n : null;
    }
    private function normalizar_anio_mes(?string $valor): ?array {
        if ($valor === null || !preg_match('/^(\d{4})-(\d{2})$/', trim($valor), $m)) {
            return null;
        }

        $anio = (int) $m[1];
        $mes  = (int) $m[2];

        if ($anio < 1900 || $anio > 2100 || $mes < 1 || $mes > 12) {
            return null;
        }

        return [$anio, $mes];
    }
    private function validar_orden_busqueda($value = null){
        $tipos = ['ASC','DESC'];
        if (empty($value) || $value === null) {
            return FALSE;
        }
        $value = trim(mb_strtoupper($value));
        return in_array($value, $tipos) ? $value : 'ASC';
    }
}
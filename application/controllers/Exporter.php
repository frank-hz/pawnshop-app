<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Exporter extends CI_Controller {

    // maximo de registros procesador por tabla para evitar
    // desbordamiento de la memoria del server y navegador
    const MAX_FILAS = 50000;
    const TABLAS = [
        'clientes' => [
            'numericos' => [],
            'filtros' => ['fecha_creacion' => 'fecha'],
            'fx' => 'get_clientes'
        ],
        'prendas' => [
            'numericos' => [],
            'filtros' => ['fecha_creacion' => 'fecha'],
            'fx' => 'get_prendas'
        ],
        'creditos' => [
            'numericos' => ['monto_prestado'],
            'filtros' => ['fecha_creacion' => 'fecha'],
            'fx' => 'get_creditos'
        ],
        'pagos' => [
            'numericos' => ['monto_prestado','subtotal','total'],
            'filtros' => ['fecha_creacion' => 'fecha'],
            'fx' => 'get_pagos' 
        ],
        'pagos_detalle' => [
            'numericos' => ['monto_prestado','subtotal','total'],
            'filtros' => ['fecha_creacion' => 'fecha'],
            'fx' => 'get_pagos_detalle' 
        ],
        'cuotas' => [
            'numericos' => ['monto_prestado','cuota_monto'],
            'filtros' => ['fecha_creacion' => 'fecha'],
            'fx' => 'get_cuotas' 
        ]
    ];

    function __construct(){
        parent::__construct();
        if (!$this->session->userdata('pres_ses_sesion')) {
            redirect(base_url().'Acceso','refresh');
        }
        $this->load->model('ExporterModel');
    }
    

    function index(){
        // $this->load->view('Layout/header');
        $this->load->view('exporter/index', ['tablas' => array_keys(self::TABLAS)]);
        // $this->load->view('Layout/footer');
    }
    
    function test(){
        echo "tester";
    }

    /** GET exportacion/datos?tablas[]=ventas&tablas[]=clientes&fecha_desde=... */
    function data_exportacion(){

        $tablas_permitidas = self::TABLAS;
        $entrada = json_decode($this->input->raw_input_stream,true);
        if (!is_array($entrada)) {
            return $this->responder(400, ['error' => 'JSON invalido.']);
        }
        $tablas = isset($entrada['tablas']) 
            ? $entrada['tablas'] : [];
        $filtros = isset($entrada['filtros']) 
            ? $entrada['filtros'] : [];
        
        if (!is_array($tablas) || $tablas === []) {
            return $this->responder(400, ['error' => 'Se requiere al menos una tabla.']);
        }
        if (!is_array($filtros)) {
            return $this->responder(400, ['error' => 'Filtros invalidos.']);
        }

        $result = [];
        foreach ($tablas as $tb){
            if (!is_string($tb) || !array_key_exists($tb, $tablas_permitidas)) {
                return $this->responder(422, ['error' => 'Tabla no permitida.']);
            }
        }
        $tablas_seleccion = array_values(array_unique( $tablas ));
        $result = [];
        foreach ($tablas_seleccion as $ts) { 
            $config = $tablas_permitidas[$ts];
            $data = $this->ExporterModel->{$config['fx']}($filtros);
            // $result[$ts.'_process'] = $this->formatear_filas($data, $config['numericos']);
            $result[$ts] = $data;
            // $result[$ts."_cantidad"] = count($data);
        }
        // echo json_encode($result);
        echo json_encode([
            'success' => true,
            'status' => 'OK',
            'message' => 'Consulta completada.',
            'result' => $result
        ]);

        // $filtros = 

        // try {
        //     $resultado = [];
        //     foreach ($tablas_elegidas as $tabla) {
        //         $resultado[$tabla] = $this->obtener_datos($tabla);
        //     }
        // } catch (LengthException $e) {
        //     return $this->responder(['error' => $e->getMessage()], 413);
        // }
        // return $this->responder(['tablas' => $resultado]);
    }

    private function formatear_filas(array $filas, array $numericas) {
        foreach ($filas as &$fila) {
            foreach ($numericas as $col) {
                if (isset($fila[$col])) { $fila[$col] += 0; }   // "12.50" -> 12.5
            }
            $fila = array_values($fila);
        }
        return $filas;
    }
    
    private function responder($code, array $body) {
        $this->output
            ->set_status_header($code)
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($body, JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION));
    }

}
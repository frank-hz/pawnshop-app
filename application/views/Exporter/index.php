<!doctype html>
<html lang="es" data-theme="light">
    <head>
        <meta charset="utipo_filtro-8" />
        <title>Exportar datos</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
        <link rel="stylesheet" href="<?= base_url('assets/fonts/Inter/inter.css'); ?>">
        <link rel="stylesheet" href="<?= base_url('assets/css/covenant.css'); ?>">
    </head>
    <body>
        <div class="container" style="padding-top:10px;">
            <div class="card">
                <div class="sec d-flex" style="justify-content: flex-end;border-bottom:none;">
                    <a href="<?= base_url(); ?>" class="btn btn-secondary">Ir al Sistema</a>
                </div>
            </div>
            <div id="section_download" class="reveal" tabindex="-1" style="margin-bottom: 2px;">
                <div class="reveal-inner">
                    <div class="card">
                        <div class="sec download-section">
                            <div>
                                <div class="ds-title">Proceso completado</div>
                                <div id="label_download_resp" class="ds-text">
                                    <span id="files_cnt">00</span> 
                                    archivos en formato <b id="files_fmt">---</b>.
                                </div>
                            </div>
                            <button id="btn_download" class="btn btn-success">
                                Descargar (.zip)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <form class="card" id="form_export" novalidate>
                <div class="card-head">
                    <div class="card-logo">
                        <img src="<?= base_url('assets/images/logo-minify.webp') ?>" width="auto" alt="logo-electrocash">
                        <p>Exportador de Datos</p>
                    </div>
                </div>
                <div class="" style="display: flex; justify-content:center;padding: 5px 0;">
                    <div id="msg"></div>
                </div>
                <!-- Archivo -->
                <div class="sec">
                    <h2>Información del archivo</h2>
                    <div class="row field">
                        <label class="col-md-4 lbl" for="nombre">
                            Nombre del archivo
                        </label>
                        <div class="col-md-8">
                            <div class="input-group">
                                <input
                                    id="nombre"
                                    class="form-control"
                                    style="border-radius: 8px 0 0 8px"
                                    value="exportacion_datos"
                                    autocomplete="off" />
                                <span
                                    class="input-group-text"
                                    id="ext"
                                    style="border: 1px solid var(--border); border-left: 0; border-radius: 0 8px 8px 0"
                                    >.xlsx</span>
                            </div>
                            <small id="log_nombre" class="text-danger">
                                
                            </small>
                        </div>
                    </div>
                    <div class="row field">
                        <label class="col-md-4 lbl" for="limite">
                            Limite
                        </label>
                        <div class="col-md-4">
                            <input
                                id="limite" 
                                type="number" 
                                step="any"
                                class="form-control" 
                                value="0"
                                autocomplete="off" />
                            <small id="log_limite" class="text-danger">
                                
                            </small>
                        </div>
                    </div>
                    <div class="row field">
                        <div class="col-md-4 lbl">Formato</div>
                        <div class="col-md-8">
                            <div class="fmt" role="radiogroup" aria-label="Formato de archivo">
                                <div>
                                    <input type="radio" name="formato" id="f1" value="xlsx" checked />
                                    <label for="f1">
                                        <b>XLSX</b>
                                        <span>Excel</span>
                                    </label>
                                </div>
                                <div>
                                    <input type="radio" name="formato" id="f2" value="csv" />
                                    <label for="f2">
                                        <b>CSV</b>
                                        <span>Texto plano</span>
                                    </label>
                                </div>
                                
                                <!-- <div>
                                    <input type="radio" name="fmt" id="f3" value="json" /><label for="f3"
                                        ><b>JSON</b><span>Estructurado</span></label
                                    >
                                </div> -->
                                <!-- <div>
                                    <input type="radio" name="fmt" id="f4" value="pdf" /><label for="f4"
                                        ><b>PDF</b><span>Documento</span></label
                                    >
                                </div> -->
                            </div>

                            <small id="log_formato" class="text-danger">
                                
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Filtro por fecha -->
                <div class="sec">
                    <h2>Filtro por fecha</h2>
                    <div class="row field">
                        <div class="col-md-4 lbl">Tipo de filtro</div>
                        <div class="col-md-8">
                            <div class="seg" role="radiogroup" aria-label="Tipo de filtro por fecha" style="margin-bottom: 16px;">                                
                                <div style="display: contents">
                                    <input type="radio" name="tipo_filtro" id="t1" value="fecha" checked />
                                    <label for="t1">Fecha específica</label>
                                </div>
                                <div style="display: contents">
                                    <input type="radio" name="tipo_filtro" id="t2" value="rango" />
                                    <label for="t2">Rango de fechas</label>
                                </div>
                                <div style="display: contents">
                                    <input type="radio" name="tipo_filtro" id="t3" value="mes" />
                                    <label for="t3">Mes</label>
                                </div>
                                <div style="display: contents">
                                    <input type="radio" name="tipo_filtro" id="t4" value="anio" />
                                    <label for="t4">Año</label>
                                </div>
                                <div style="display: contents">
                                    <input type="radio" name="tipo_filtro" id="t5" value="semana" data-tipo="filtro_rapido" />
                                    <label for="t5">Ult. Semana</label>
                                </div>
                                <div style="display: contents">
                                    <input type="radio" name="tipo_filtro" id="t6" value="quincena" data-tipo="filtro_rapido" />
                                    <label for="t6">Ult. 15na</label>
                                </div>
                            </div>

                            <div class="filter-body" data-p="fecha">
                                <label class="hint" for="d1" style="margin: 0 0 6px">Fecha</label>
                                <input type="date" id="d1" class="form-control" />
                            </div>
                            <div class="filter-body d-none" data-p="rango">
                                <div class="row">
                                    <div class="col-sm-6" style="margin-bottom: 8px">
                                        <label class="hint" for="d2" style="margin: 0 0 6px">Desde</label>
                                        <input type="date" id="d2" class="form-control" />
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="hint" for="d3" style="margin: 0 0 6px">Hasta</label>
                                        <input type="date" id="d3" class="form-control" />
                                    </div>
                                </div>
                            </div>
                            <div class="filter-body d-none" data-p="mes">
                                <label class="hint" for="d4" style="margin: 0 0 6px">Mes</label>
                                <input type="month" id="d4" class="form-control" />
                            </div>
                            <div class="filter-body d-none" data-p="anio">
                                <label class="hint" for="d5" style="margin: 0 0 6px">Año</label>
                                <select id="d5" class="form-select"></select>
                            </div>
                            <div class="filter-body d-none" data-p="semana">
                                <label class="hint" for="d6" style="margin: 0 0 6px">Fechas aplicadas</label>
                                <div name="label_resp" class="skn-text">
                                    <!-- Del <b>01/12/2026</b> Hasta <b>15/12/2026</b> -->
                                </div>
                            </div>
                            <div class="filter-body d-none" data-p="quincena">
                                <label class="hint" for="d7" style="margin: 0 0 6px">Fechas aplicadas</label>
                                <div name="label_resp" class="skn-text">
                                    <!-- Del <b>01/12/2026</b> Hasta <b>15/12/2026</b> -->
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Tablas -->
                <div class="sec">
                    <h2>Tablas a exportar</h2>
                    <div class="tbl-bar">
                        <small id="tables_counter">0 seleccionadas</small>
                        <button type="button" class="btn btn-sm" id="btn_all">Seleccionar todas</button>
                    </div>
                    <div class="row tables" id="tables_list" style="padding-bottom:8px;">
                        <div class="d-flex justy-center">
                            <div class="d-flex align-i-center">
                                <span class="spinner spinner-"></span>&nbsp;
                                <small class="text-muted">Cargando</small>
                            </div>
                        </div>
                    </div>
                    <small id="log_tablas" class="text-danger"></small>
                </div>
                <div id="progress_bar" class="reveal">
                    <div class="reveal-inner">
                        <div class="progress indet"><i></i></div>
                    </div>
                </div>
                <div class="card-foot">
                    <span class="sum" id="resume">
                        Selecciona al menos una tabla
                    </span>
                    <div class="acts">
                        <button id="btn_reset" type="reset" class="btn">
                            Reset
                        </button>
                        <button type="submit" class="btn btn-primary">Exportar datos</button>
                    </div>
                </div>
            </form>

            
            
        </div>

        <script src="<?= base_url('js_modules/app.js'); ?>"></script>
        <script src="<?= base_url('js_modules/controller/exporter.js'); ?>"></script>
        <script src="<?= base_url() ?>assets/plugins/sheetjs/dist/xlsx.full.min.js"></script>
	    <script src="<?= base_url() ?>assets/plugins/jszip.min.js"></script>
        <script src="<?= base_url('js_modules/exporter/index.js'); ?>"></script>
    </body>
</html>

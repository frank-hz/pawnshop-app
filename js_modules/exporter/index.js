(function(d,w){
    const TABLES = [
        ["creditos", "Creditos", "Cuentas y prestamos"],
        ["prendas", "Prendas", "Articulos en empeño"],
        ["clientes", "Clientes", "Datos de contacto"],
        ["pagos", "Pagos", "Transacciones y facturas"],
        ["pagos_detalle", "Pagos Detalle", "Detalle de pagos"],
    ];
    const FORMATOS = ['xlsx', 'csv'];

    // Midlewares
    const $ = function(sel, ctx) {
        return (ctx || document).querySelector(sel);
    }
    const $$ = function(sel, ctx) {
        return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
    }
    const checkboxs = function(){
        return $$('input[name="tablas"]');
    };
    const LOG_ELEMENTS = {
        'nombre' : $('#log_nombre'),
        'formato': $('#log_formato'),
        'tablas' : $('#log_tablas'),
    }
    let download_data = null;

    d.addEventListener('DOMContentLoaded', evt => {
        init_tables();
        init_select_anios();
    });
    
    

    
    
    



    // EVENTOS
    // Seleccionar todas / Quitar seleccion
    $('#btn_all').onclick = function(){
        if (checkboxs().length === 0) {
            show_message('Tablas no encontradas.');
            return;
        }
        let all_checked = checkboxs().every(function(c){
            return c.checked;
        });
        checkboxs().forEach(function(c){
            c.checked = !all_checked;
        });
        update_ui();
    }

    // al marcar/desmarcar una tabla o cambiar el formato, se refresca la interfaz
    // $$('input[name="tablas"], input[name="formato"]').forEach(function(el){
    //     el.addEventListener('change', evt => {
    //         console.log('sdsd');
    //         update_ui();
    //     });
    // });
    d.addEventListener('change', evt => {
        if (evt.target.matches('input[name="tablas"], input[name="formato"]')) {
            console.log('etl');
            update_ui();
        }
    });

    // CAMBIO DE TIPO DE FILTRO DE FECHA
    // cada tab (fecha, rango, mes, anio) tiene dataset "data-p"
    // Se muestra solo el panel cuyo "data-p" coincida con el radio elegido
    $$('input[name="tipo_filtro"]').forEach(function(radio, indx){
        radio.addEventListener('change', function(){            
            $$('.filter-body').forEach(function(panel,idx){
                panel.classList.toggle("d-none", panel.dataset.p !== radio.value);
                if (radio.dataset.tipo === 'filtro_rapido') {
                    let label_resp = panel.querySelector('[name="label_resp"]');
                    if (!label_resp) {
                        return;
                    }
                    let {desde, hasta} = calcular_fechas_filtro(radio.value);
                    label_resp.innerHTML = `Desde <b>${aDmy(desde)}</b> hasta <b>${aDmy(hasta)}</b>`; 
                }
            });

            
        })
    });

    // reset formulario
    $('#form_export').addEventListener('reset', function(){
        setTimeout(() => {
            $$('.filter-body').forEach(function(panel){
                panel.classList.toggle('d-done', panel.dataset.p !== "fecha");
            });
        }, 0);

        show_message('');
        init_tables();
        update_ui();
    });

    // Envio de formulario
    $('#form_export').addEventListener('submit', async function(evt){
        evt.preventDefault();
        clear_logs();
        show_message('');
        handle_download_section(false);
        handle_progress_bar(true);

        const submitter = evt.submitter;
        const { valido, nombre, tablas, formato } = validate_form();
        if (!valido) {
            show_message(`<div class="toast warn border-warn">Existen datos incompletos o erroneos.</div>`);
            return;
        }

        const payload = {
            filtros: {
                nombre,
                filtro: $('input[name="tipo_filtro"]:checked')?.value,
                fecha:  $('#d1').value,
                fecha_desde:  $('#d2').value,
                fecha_hasta:  $('#d3').value,
                mes:    $('#d4').value,
                anio:   $('#d5').value,
                limite: $('#limite') ? $('#limite').value : 0
            },
            tablas,
        };
        
        
        if (submitter) submitter.disabled = true;
            
        try {
            await process_data(payload, formato, nombre);
        } catch (error) {
            
        } finally {
            setTimeout(() => {
                submitter.disabled = false;
                handle_progress_bar(false);
            }, 500);
        }
    });







    // F U N C T I O N S

    // Valida el formulario completo
    function validate_form() {
        const input_nombre = $('#nombre');
        const nombre  = input_nombre.value.trim();
        const tablas  = get_checked_tables();
        const formato = $('input[name="formato"]:checked')?.value;

        const errors = {};
        if (!nombre)                       errors.nombre  = 'Campo requerido';
        if (!tablas.length)                errors.tablas  = 'Selección requerida.';
        if (!FORMATOS.includes(formato))   errors.formato = 'Formato no válido.';

        input_nombre.classList.toggle('err', 'nombre' in errors);
        Object.entries(errors).forEach(([campo, msg]) => show_log(campo, msg));

        return { valido: !Object.keys(errors).length, nombre, tablas, formato };
    }

    // Cargar tablas seleccionables
    function init_tables(){
        const container = d.getElementById('tables_list');
        if (!container) {
            const log = d.getElementById('log_tables');
            if (log) {
                log.textContent = 'Tabla no encontrada';
            }
            console.log('Tabla no encontrada');
            return;
        }

        container.innerHTML = `
            <div class="d-flex justy-center">
                <div class="d-flex align-i-center">
                    <span class="spinner spinner-"></span>&nbsp;
                    <small class="text-muted">Cargando</small>
                </div>
            </div>
        `;
        if (TABLES.length === 0){
            setTimeout(() => {
                container.innerHTML = `
                <div class="d-flex justy-center">
                    <small class="text-muted">Sin Datos.</small>
                </div>
            `;
            }, 500);
            return;
        }

        container.innerHTML = '';
        TABLES.forEach(function(t, i){
            let c = d.createElement('div');
            c.className = 'col-sm-6';
            c.style.marginBottom = '8px';
            c.innerHTML = `
                <label class="form-check" for="tb_${i}">
                    <input class="form-check-input" type="checkbox" name="tablas" id="tb_${i}" value="${ t[0] }">
                    <span class="form-check-label">
                        ${t[1]}
                    </span>
                </label>
            `;
            if (container) {
                container.appendChild(c);
            }
        });

        let counter = $('#tables_counter');
        if (counter) {
            counter.innerHTML = `0 de ${TABLES.length} seleccionadas`;
        }

    }

    // Cargar los años del selector de años
    function init_select_anios(cantidad = 8){
        let anioActual = new Date().getFullYear();
        let selectAnio = $("#d5");
        
        selectAnio.innerHTML = `
            <option value="">-Elegir-</option>
        `;

        for (let i = 0; i < cantidad; i++) {
            let opcion = d.createElement('option');
            opcion.value = opcion.textContent = anioActual - i;
            selectAnio.appendChild(opcion);
        }
    }

    // Renderizar datos indicativos en la interfaz
    function update_ui(){
        // Tablas marcadas
        let checkeds = checkboxs().filter(function(c){
            return c.checked;
        }).length;

        // Contador de lista de tablas
        $('#tables_counter').textContent = checkeds + " de " + TABLES.length + " seleccionadas";

        // Activar boton de desmarcado total
        $('#btn_all').textContent = checkeds === TABLES.length ? "Quitar seleccion" : "Seleccionar todas";

        // Formato
        let format = $('input[name="formato"]:checked').value;
        $('#ext').textContent = "." + format;

        // Resumen de pie de pagina: "ejemp. 3 tablas - formato CSV"
        $('#resume').textContent = checkeds 
            ? checkeds + (checkeds === 1 ? " tabla" : " tablas") + " . formato " + format.toUpperCase() : "Selecciona al menos una tabla";
        
    }

    // Mostrar mensaje de alerta
    function show_message(message = ''){
        let element = d.getElementById('msg');
        if (!element) {
            console.log('Elemento de mensajes no encontrado.');
            return;
        }
        element.innerHTML = message;
        element.focus({preventScroll: true});
    }

    // Mostrar errores
    function show_log(el, message = ''){
        if (el === 'all' || el === '*') {
            clear_logs();
            return;
        }
        const target = LOG_ELEMENTS[el];
        if (!target) {
            console.warn('Log no encontrado.', el);
            return;
        }

        LOG_ELEMENTS[el].textContent = message;
    }
    function clear_logs(){
        Object.values(LOG_ELEMENTS).forEach(el => {
            if (el) { el.textContent = ''; }
        });
    }

    // Obtener las tablas seleccionadas
    function get_checked_tables() {
        return checkboxs().filter(c => c.checked).map(c => c.value);
    }


    async function process_data(payload, formato, nombre = 'exportacion') {
        try {
            if (!w.exporter_api) throw new Error('exporter_api no disponible');
            const { ok, data, message } = await w.exporter_api.get_data(JSON.stringify(payload));
            if (!ok) {
                show_message(message || 'Ocurrio un error en el servidor.');
                return;
            }

            const grupos = Object.entries(data ?? {}).filter(([, rows]) => rows?.length);
            if (!grupos.length) {
                show_message(`<div class="toast info border-info">Datos no encontrados x.</div>`);
                return;
            }


            const zip = new JSZip();
            let counter = 0;
            for (const [nombre, rows] of grupos) {
                zip.file(`${nombre}.${formato}`, BUILDERS[formato](rows, nombre));
                counter++;
            }

            const blob = await zip.generateAsync({
                type: 'blob',
                compression: 'DEFLATE',
                compressionOptions: { level: 6 },
            });


            handle_download_section(true, {
                blob, 
                filename: `${nombre}.zip`,
                message: `<b>${counter <= 9 ? '0'+counter : counter}</b> archivos en formato <b>${formato}</b>.`
            });
        } catch (error) {
            console.log(error);
            show_message('Ocurrio un error inesperado.');
        }
    }

    
    $('#btn_download')?.addEventListener('click', evt => {
        descargarBLOB();
    });


    const BUILDERS = {
        xlsx: (rows, nombre) => create_xlsx(rows, nombre),
        csv:  (rows) => to_csv(rows),
    };
    // Administra el area de descarga
    // @isActive: define si se muestra/oculta
    // @data: datos BLOB del archivo generado
    function handle_download_section(isActive = false, data = null){
        
        try {
            const section = $('#section_download');
            const button  = $('#btn_download');
            const label   = $('#label_download_resp');

            if (!section || !button) {
                show_message('Ocurrio un error al procesar el archivo.');
                console.log('Ocurrio un error al procesar el archivo.');
                return;
            }
            
            download_data = isActive ? data : null;
            

            section.setAttribute('aria-expanded', isActive);
            section.classList.toggle('is-open', isActive);
            button.disabled = !isActive;
            section.focus({preventScroll: true});

            if (data?.message) {
                if (label) {
                    label.innerHTML = data.message; 
                } 
            }
        } catch (error) {
            console.log(error);
        }

    }
    const progress_bar = $('#progress_bar');
    function handle_progress_bar(isActive = true){
        if (!progress_bar) {
            console.log('progress bar not found.');
            return;
        }
        progress_bar.classList.toggle('is-open', isActive);
        progress_bar.setAttribute('aria-expanded', isActive);
    }
    function create_xlsx(data, nombre) {
        const page = XLSX.utils.json_to_sheet(data);
        const book = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(book, page, nombre);
        return XLSX.write(book, {
            bookType: 'xlsx', type: 'array'
        });

    }
    function to_csv(rows) {
        const cols = Object.keys(rows[0]);
        const esc  = v => `"${String(v ?? '').replaceAll('"', '""')}"`;
        return [
            cols.map(esc).join(','),
            ...rows.map(r => cols.map(c => esc(r[c])).join(',')),
        ].join('\n');
    }
    function descargarBLOB_v1(blob, nombre) {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = nombre;
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);
    }
    function descargarBLOB() {
        const { blob, filename } = download_data;
        if (!blob) {
            show_message('Archivo no encontrado.');
            console.log('Archivo no encontrado.');
            return;
        }

        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = filename;
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);
    }


    // FILTROS RAPIDOS
    // Funciones


    /**
     * Calcula el rango de un filtro rápido.
     * Devuelve { desde: Date, hasta: Date } con horas en 00:00:00 (hora local).
     */
    function calcular_fechas_filtro(opcion, ahora = new Date()) {
        const hoy = new Date(ahora.getFullYear(), ahora.getMonth(), ahora.getDate());
        let desde;

        switch (opcion) {
            case 'hoy':
            desde = new Date(hoy);
            break;

            case 'semana': // últimos 7 días, incluyendo hoy
            desde = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate() - 6);
            break;

            case 'quincena': // 1-15 o 16-fin de mes, hasta hoy
            desde = new Date(hoy.getFullYear(), hoy.getMonth(), hoy.getDate() <= 15 ? 1 : 16);
            break;

            default:
            throw new Error('Filtro rápido no válido: ' + opcion);
        }

        return { desde, hasta: hoy };
    }

    // 'YYYY-MM-DD' en hora local
    function aYmd(fecha) {
        const y = fecha.getFullYear();
        const m = String(fecha.getMonth() + 1).padStart(2, '0');
        const d = String(fecha.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    // 'DD/MM/YYYY' para mostrar al usuario
    function aDmy(fecha) {
        return fecha.toLocaleDateString('es-PE', {
            day: '2-digit', month: '2-digit', year: 'numeric'
        });
    }
    

})(document, window);
(function(d,w){
    const TABLES = [
        ["creditos", "Creditos", "Cuentas y prestamos"],
        ["prendas", "Prendas", "Articulos en empeño"],
        ["clientes", "Clientes", "Datos de contacto"],
        ["pagos", "Pagos", "Transacciones y facturas"],
        ["pagos_detalle", "Pagos Detalle", "Detalle de pagos"],
    ];

    // Midlewares
    const $ = function(sel, ctx) {
        return (ctx || document).querySelector(sel);
    }
    const $$ = function(sel, ctx) {
        return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
    }
    


    d.addEventListener('DOMContentLoaded', evt => {
        init_tables();
        init_select_anios();
    });
    
    

    
    let checkboxs = function(){
        return $$('input[name="tablas"]');
    };
    function show_message(message = ''){
        let element = d.getElementById('msg');
        if (!element) {
            console.log('Elemento de mensajes no encontrado.');
            return;
        }
        element.innerHTML = message;
    }
    function show_log(el, message = ''){
        const elems = {
            'nombre': $('log_nombre'),
            'formato': $('log_formato'),
            'tablas': $('log_tablas'),
        }
        if (!elems[el]) {
            console.log('log no encontrado.', el);
            return;
        }
        
        elems[el].textContent = message;
    }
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

    }
    // Cargar los años del selector de años
    function init_select_anios(cantidad = 8){
        let anioActual = new Date().getFullYear();
        let selectAnio = $("#d5");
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
    $$('input[name="tablas"], input[name="formato"]').forEach(function(el){
        el.addEventListener('change', update_ui);
    });

    // CAMBIO DE TIPO DE FILTRO DE FECHA
    // cada tab (fecha, rango, mes, anio) tiene dataset "data-p"
    // Se muestra solo el panel cuyo "data-p" coincida con el radio elegido
    $$('input[name="tipo_filtro"]').forEach(function(radio){
        radio.addEventListener('change', function(){
            $$('.filter-body').forEach(function(panel){
                panel.classList.toggle("d-none", panel.dataset.p !== radio.value);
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
        update_ui();
        show_message('');
    });

    // Envio de formulario
    $('#form_export').addEventListener('submit', function(evt){
        evt.preventDefault();
        try {
            let input_nombre = $('#nombre');
            let nombre = input_nombre.value.trim();
            let valido = true;

            // valdacion 1: nombre no debe ser vacio
            input_nombre.classList.toggle('err', !nombre);
            if (!nombre) {
                valido = false;
                show_log('nombre', 'Campo requerido');
            }

            // validacion 2: al menos una tabla marcada
            let tables_checkeds = checkboxs().some(function(c){
                return c.checked;
            });
            if (!tables_checkeds) {
                valido = false;
                show_log('tablas', 'Seleccion requerida.')
            }

            // validacion 3: formatos
            let formato = $('input[name="formato"]:checked').value;
            if (!formato || !['xlsx', 'csv'].includes(formato)) {
                valido = false;
                show_log('formato', 'Formato no valido.');
            }
            if (!valido) {
                show_message(`
                    <div class="toast warn border-warn">
                        Existen datos incompletos o erroneos.
                    </div>
                `);
                return;
            }

            
            let filtros = {
                nombre:  nombre,
                filtro:  $('input[name="tipo_filtro"]:checked').value,
                fecha:   $("#d1").value,
                desde:   $("#d2").value,  
                hasta:   $("#d3").value,
                mes:     $("#d4").value,
                anio:    $("#d5").value
            };


            const tablas =  checkboxs().filter(function (c) {
                return c.checked; 
            }).map(function (c) { return c.value; });

            const datos = { filtros, tablas }
            $('#logge').innerHTML = JSON.stringify(datos);
            console.log(datos)
            handle_download_section(true);

            setTimeout(() => {
                handle_download_section(false);
            }, 1200);
            // process_data(JSON.stringify(datos), formato);
        } catch (error) {
            console.log(error)
        }
    });


    document.addEventListener("click", e => {
        const b = e.target.closest("[data-toggle]");
        if (!b) return;
        const t = document.getElementById(b.dataset.toggle);
        b.setAttribute("aria-expanded", t.classList.toggle("is-open"));
    });

    async function process_data(data_req, formato){
        try {
            console.log('process v1', formato)
            if (!w.exporter_api) {
                show_message('Ocurrio un error inesperado.');
                console.log('Ocurrio un error inesperado.');
                return;
            }
            console.log('process v2')
            const {
                ok, data, message
            } = await w.exporter_api.get_data(data_req);
            
            if (!ok) {
                show_message('Ocurrio un error en el servidor.');
                console.log('Ocurrio un error en el servidor.');
                return;
            }
            if (!data || data.length === 0) {
                show_message('Datos no encontrados.');
                console.log('Datos no encontrados.');
                return;
            }


            const zip = new JSZip();
            for (const [nombre_grupo, sub] of Object.entries(data)) {
                // const [nombre, {cols, files}] of Object.entries(sub);
                // console.log(nombre);
                // console.log(cols);
                // console.log(files);
                const nombre   = nombre_grupo;
                const archivo  = `${nombre}.${formato}`;
                const columnas = Object.keys(sub[0]);
                const config = {
                    nombre_grupo, archivo, columnas
                }
                // console.log(Object.keys(sub[0]))
                if (formato === 'xlsx'){
                    const file = create_xlsx(sub, nombre);
                    console.log(file)
                    zip.file(archivo, file, nombre);
                } else {
                    console.log('nada');
                }

                const blob = await zip.generateAsync({
                    type: 'blob',
                    compression: 'DEFLATE',
                    compressionOptions: { leve: 6 }
                });
                
                const btn_download = d.getElementById('btn_download');
                console.log('btx')
                btn_download?.classList.remove('d-none');
                btn_download?.addEventListener('click', evt => {
                    descargarBLOB(blob, 'exportacion.zip');
                });
            }
        } catch (error) {
            console.log(error)
        }
    }


    // 

    // muestra/oculta la seccion de descarga
    function handle_download_section(isActive = false, config = {html: ''}){
        const section = $('#section_download');
        if (!section) {
            show_message('Area de descarga no encontrado.');
            console.log('Area de descarga no encontrado.');
            return;
        }


        section.setAttribute('aria-expanded', isActive);
        section.classList.toggle('is-open', isActive);

        

    }
    function create_xlsx(data, nombre) {
        const page = XLSX.utils.json_to_sheet(data);
        const book = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(book, page, nombre);
        return XLSX.write(book, {
            bookType: 'xlsx', type: 'array'
        });

    }
    function descargarBLOB(blob, nombre) {
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = nombre;
        document.body.appendChild(a);
        a.click();
        a.remove();
        URL.revokeObjectURL(url);
    }

    

})(document, window);
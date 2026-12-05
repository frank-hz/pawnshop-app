(function(d,w){
    var TABLES = [
        ["creditos", "Creditos", "Cuentas y prestamos"],
        ["prendas", "Prendas", "Articulos en empeño"],
        ["clientes", "Clientes", "Datos de contacto"],
        ["pagos", "Pagos", "Transacciones y facturas"],
        ["pagos_detalle", "Pagos Detalle", "Detalle de pagos"],
    ];
    var $ = function(sel, ctx) {
        return (ctx || document).querySelector(sel);
    }
    var $$ = function(sel, ctx) {
        return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
    }
    
    init_tables();    
    // console.log(checkboxes());
    d.addEventListener('DOMContentLoaded', evt => {
        init_tables();
        init_select_anios();
    });
    
    

    
    var checkboxes = function(){
        return $$('input[name="tablas"]');
    };
    function set_message(message = ''){
        let element = d.getElementById('msg');
        if (!element) {
            console.log('Elemento de mensajes no encontrado.');
            return;
        }
        element.innerHTML = message;
    }
    function init_tables(){
        const container = d.getElementById('tables_list');
        if (!container) {
            console.log('');
            const log = d.getElementById('tables_list_message');
            if (log) {
                log.textContent = 'Tabla no encontrada';
            }
            return;
        }
        container.innerHTML = '';
        TABLES.forEach(function(t, i){
            var c = d.createElement('div');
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
        var anioActual = new Date().getFullYear();
        var selectAnio = $("#d5");
        for (var i = 0; i < cantidad; i++) {
            var opcion = d.createElement('option');
            opcion.value = opcion.textContent = anioActual - i;
            selectAnio.appendChild(opcion);
        }
    }
    // Renderizar datos indicativos en la interfaz
    function update_ui(){
        // Tablas marcadas
        var marcadas = checkboxes().filter(function(c){
            return c.checked;
        }).length;

        // Contador de lista de tablas
        $('#cnt').textContent = marcadas + " de " + TABLES.length + " seleccionadas";

        // Activar boton de desmarcado total
        $('#all').textContent = marcadas === TABLES.length ? "Quitar seleccion" : "Seleccionar todas";

        // Formato
        var formato = $('input[name="fmt"]:checked').value;
        $('#ext').textContent = "." + formato;

        // Resumen de pie de pagina: "ejemp. 3 tablas - formato CSV"
        $('#sum').textContent = marcadas 
            ? marcadas + (marcadas === 1 ? " tabla" : " tablas") + " . formato " + formato.toUpperCase() : "Selecciona al menos una tabla";
        
    }
    // Evento: Seleccionar todas / Quitar seleccion
    $('#all').onclick = function(){
        // console.log(checkboxes())
        if (checkboxes().length === 0) {
            set_message('Tablas no encontradas.');
            return;
        }
        var todasMarcadas = checkboxes().every(function(c){
            return c.checked;
        });
        checkboxes().forEach(function(c){
            c.checked = !todasMarcadas;
        });
        update_ui();
    }

    // Evento: al marcar/desmarcar una tabla o cambiar el formato, se refresca la interfaz
    $$('input[name="tablas"], input[name="fmt"]').forEach(function(el){
        el.addEventListener('change', update_ui);
    });

    // CAMBIO DE TIPO DE FILTRO DE FECHA
    // cada tab (fecha, rango, mes, anio) tiene dataset "data-p"
    // Se muestra solo el panel cuyo "data-p" coincida con el radio elegido
    $$('input[name=tf]').forEach(function(radio){
        radio.addEventListener('change', function(){
            $$('.filter-body').forEach(function(panel){
                panel.classList.toggle("d-none", panel.dataset.p !== radio.value);
            });
        })
    });

    // Evento: reset formulario
    $('#form_export').addEventListener('reset', function(){
        setTimeout(() => {
            $$('.filter-body').forEach(function(panel){
                panel.classList.toggle('d-done', panel.dataset.p !== "fecha");
            });
        }, 0);
        update_ui();
        set_message('');
    });

    // EVENTO: Envio de formulario
    $('#form_export').addEventListener('submit', function(evt){
        evt.preventDefault();
        try {
            var input_nombre = $('#nombre');
            var nombre = input_nombre.value.trim();
            var valido = true;

            // valdacion 1: nombre no debe ser vacio
            input_nombre.classList.toggle('err', !nombre);
            if (!nombre) valido = false;

            // validacion 2: al menos una tabla marcada
            var tablas_marcadas = checkboxes().some(function(c){
                return c.checked;
            });
            if (!tablas_marcadas) valido = false;

            if (!valido) {
                set_message(`
                    <div class="toast" style="border-color:#dc2626">'
                        Indica un nombre de archivo y selecciona al menos una tabla. v2
                    </div>
                `);
                return;
            }

            const formato = $('input[name="fmt"]:checked').value;
            var filtros = {
                nombre:  nombre,
                filtro:  $('input[name="tf"]:checked').value,
                fecha:   $("#d1").value,
                desde:   $("#d2").value,  
                hasta:   $("#d3").value,
                mes:     $("#d4").value,
                anio:    $("#d5").value
            };
            const tablas =  checkboxes().filter(function (c) { return c.checked; }).map(function (c) { return c.value; })
            // set_message(JSON.stringify(datos));
            console.log('process v0')
            const datos = { filtros, tablas }
            process_data(JSON.stringify(datos), formato);
        } catch (error) {
            console.log(error)
        }
    });


    async function process_data(data_req, formato){
        try {
            console.log('process v1', formato)
            if (!w.exporter_api) {
                set_message('Ocurrio un error inesperado.');
                console.log('Ocurrio un error inesperado.');
                return;
            }
            console.log('process v2')
            const {
                ok, data, message
            } = await w.exporter_api.get_data(data_req);
            
            if (!ok) {
                set_message('Ocurrio un error en el servidor.');
                console.log('Ocurrio un error en el servidor.');
                return;
            }
            if (!data || data.length === 0) {
                set_message('Datos no encontrados.');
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

    function create_xlsx(data, nombre){
        console.log(data, nombre);
        // return;
        const page = XLSX.utils.json_to_sheet(data);
        const book = XLSX.utils.book_new();
        XLSX.utils.book_append_sheet(book, page, nombre);
        return XLSX.write(book, {
            bookType: 'xlsx', type: 'array'
        });

    }

    const descargarBLOB = (blob, nombre) => {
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
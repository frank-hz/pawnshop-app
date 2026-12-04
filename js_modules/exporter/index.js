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

    });
    
    

    
    var checkboxes = function(){
        return $$('input[name="tablas"]');
    };
    function setMessage(message = ''){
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

    function init_select_anios(cantidad = 8){
        var anioActual = new Date().getFullYear();
        var selectAnio = $("#d5");
        for (var i = 0; i < cantidad; i++) {
            var opcion = d.createElement('option');
            opcion.value = opcion.textContent = anioActual - 1;
            selectAnio.appendChild(opcion);
        }
    }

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
            setMessage('Tablas no encontradas.');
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
        setMessage('');
    });

    // EVENTO: Envio de formulario
    $('#form_export').addEventListener('submit', function(evt){
        evt.preventDefault();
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
            setMessage(`
                <div class="toast" style="border-color:#dc2626">'
                    Indica un nombre de archivo y selecciona al menos una tabla.
                </div>
            `);
            return;
        }

        var datos = {
           nombre:  nombre,
           formato: $('input[name="fmt"]:checked').value,
           filtro:  $('input[name="tf"]:checked').value,   // fecha | rango | mes | anio
           fecha:   $("#d1").value,                         // fecha específica
           desde:   $("#d2").value,  hasta: $("#d3").value, // rango
           mes:     $("#d4").value,                         // formato AAAA-MM
           anio:    $("#d5").value,
           tablas:  checkboxes().filter(function (c) { return c.checked; })
                                .map(function (c) { return c.value; })
        };
        console.log(datos);
    });

    

})(document, window);
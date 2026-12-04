(function(d,w){
    var TABLES = [
        ["creditos", "Creditos", "Cuentas y prestamos"],
        ["pedidos", "Pedidos", "Articulos en empeñ"],
        ["productos", "Productos", "Catálogo e inventario"],
        ["pagos", "Pagos", "Transacciones y facturas"],
        ["clientes", "Clientes", "Datos de contacto"],
        ["logs", "Registros de actividad", "Auditoría del sistema"],
    ];
    var $ = function(sel, ctx) {
        return (ctx || document).querySelector(sel);
    }
    var $$ = function(sel, ctx) {
        return Array.prototype.slice.call((ctx || document).querySelectorAll(sel));
    }

    init_tables();

    d.addEventListener('DOMContentLoaded', evt => {
        // init_tables();

        var checks_tables = $$('input[name="tablas"]');
    });

    
    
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

})(document, window);
"use strict";
(function(d,w){
    let form = d.getElementById('form_export');
    let button_submit = d.getElementById('btn_export');
    const FILTROS = {
        anio: '',
        mes: '',
        fecha: '',
        fecha_desde: '',
        fecha_hasta: '',
        limite: 20
    }
    let data_stash = {}
    const export_config = {
        format: 'xlsx'
    }
    const tablas_disponibles = ['creditos','prendas','clientes','pagos','pagos_detalle','empleados'];


    d.addEventListener('DOMContentLoaded', evt => {
        

    });
    d.addEventListener('click', evt => {
        const target = evt.target;
        
        if (target.matches('button[name=btn_download]')) {
            try {
                let tabla = target.dataset.tabla;
                if (!tabla && tablas_disponibles.includes(tabla)){
                    not.Aviso('', 'Tabla no valida.');
                    console.log('Tabla no valida.');
                    return;
                }

                const fecha = new Date().toISOString().slice(0,10);
                // console.log(tabla)
                const archivo = `${tabla}_${fecha}`;
                const datos = data_stash[tabla];
                if (!datos) {
                    not.Aviso("","Datos no encontrados");
                    console.log('Datos no encontrados');
                    return;
                }
                if (export_config.format === 'xlsx') {
                    // descargarXLSX(archivo, tabla, columnas, filas);
                    const pg = XLSX.utils.json_to_sheet(datos);
                    const book = XLSX.utils.book_new();
                    XLSX.utils.book_append_sheet(book, pg, archivo);
                    XLSX.writeFile(book, archivo + '.xlsx');
                } else {
                    descargarCSV(archivo, columnas, filas);
                }
            } catch (error) {
                console.log(error)
            }

            
        }
    })

    form?.addEventListener('submit', async evt => {
        evt.preventDefault();
        button_submit.disabled = true;
        try {
            const myform = evt.target;
            const tablas_elegidas = Array.from(
                myform.querySelectorAll(`input[name='tablas']:checked`)    
            ).map((checkbox)=>checkbox.value);
            const data_req = {
                filtros: FILTROS,
                tablas: tablas_elegidas
            }
            const {
                ok, data, message
            } = await exporter_api.get_data(JSON.stringify(data_req));
            if (!ok) {
                not.Aviso('', message || 'Error al procesar');
            }

            data_stash = data;
            render_in_table(data);

        } catch (error) {
            console.log(error)
            not.Aviso('', error.message);
        } finally {
            button_submit.disabled = false;
        }
    })
    
    function render_in_table(data) {
        if (!data) {
            console.log('[render_itb] Datos no encontrados');
            return;
        }

        const table = d.getElementById('table_result');
        if (!table) {
            console.log('tabla no encontrada');
            return;
        }
        let html = '';
        Object.entries(data).forEach(([name, list], index) => {
            if (!Array.isArray(list) || list.length === 0) {
                return;
            }
            html += `
                <tr>
                    <td>${index+1}</td>
                    <td>${name}</td>
                    <td>${list.length}</td>
                    <td>
                        <button class="btn btn-sm" name="btn_download" data-tabla="${name}">
                            <i class="fe fe-download"></i>
                            &nbsp;Descargar
                        </button>
                    </td>
                </tr>
            `;
        });
        table.innerHTML = html;
        

    }
    async function create_file(tablas, formato){
        const fecha = new Date().toISOString().slice(0,10);
        for (const [nombre, {columnas, filas}] of Object.entries(tablas)) {
            const archivo = `${nombre}_${fecha}`;
            if (export_config.format === 'xlsx') {
                descargarXLSX(archivo, nombre, columnas, filas);
            } else {
                descargarCSV(archivo, columnas, filas);
            }

            // Evitar bloqueo de descargas seguidas
            await new Promise(r => setTimeout(r, 300));
        }
    }
    

    

    // OLD CODE

    function descargarXLSX(archivo, nombreHoja, columnas, filas) {
        const hoja  = XLSX.utils.aoa_to_sheet([columnas, ...filas]);
        const libro = XLSX.utils.book_new();
        // Excel limita el nombre a 31 caracteres
        XLSX.utils.book_append_sheet(libro, hoja, nombreHoja.slice(0, 31));   
        XLSX.writeFile(libro, archivo + '.xlsx');
    }

    function descargarCSV(archivo, columnas, filas) {
        const hoja = XLSX.utils.aoa_to_sheet([columnas, ...filas.map(f => f.map(protegerFormula))]);
        const csv  = XLSX.utils.sheet_to_csv(hoja, { FS: ';' });   // ';' es lo que Excel en español espera

        // '\uFEFF' (BOM) hace que Excel muestre bien tildes y ñ
        const blob = new Blob(['\uFEFF' + csv], { type: 'text/csv;charset=utf-8;' });
        const enlace = document.createElement('a');
        enlace.href = URL.createObjectURL(blob);
        enlace.download = archivo + '.csv';
        enlace.click();
        URL.revokeObjectURL(enlace.href);
    }

    /* Evita que Excel interprete un texto como fórmula al abrir el CSV */
    function protegerFormula(valor) {
        const esTexto = typeof valor === 'string' && isNaN(Number(valor));
        return esTexto && /^[=+\-@\t\r]/.test(valor) ? "'" + valor : valor;
    }
})(document, window);
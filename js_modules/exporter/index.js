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
        limite: 1000
    } 


    d.addEventListener('DOMContentLoaded', evt => {
        

    });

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

            render_in_table(data);
            // console.log('enviando...')
            // console.log(data);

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
                        <button class="btn btn-sm">
                            <i class="fe fe-download"></i>
                            &nbsp;Descargar
                        </button>
                    </td>
                </tr>
            `;
        });
        table.innerHTML = html;
        

    }
    

    

    // OLD CODE
    /* 2. Un archivo por tabla */
async function generar_archivos(tablas, formato) {
  const fecha = new Date().toISOString().slice(0, 10);

  for (const [nombre, { columnas, filas }] of Object.entries(tablas)) {
    const archivo = `${nombre}_${fecha}`;
    if (formato === 'xlsx') descargarXLSX(archivo, nombre, columnas, filas);
    else descargarCSV(archivo, columnas, filas);

    await new Promise(r => setTimeout(r, 300));   // evita que el navegador bloquee descargas seguidas
  }
}

function descargarXLSX(archivo, nombreHoja, columnas, filas) {
  const hoja  = XLSX.utils.aoa_to_sheet([columnas, ...filas]);
  const libro = XLSX.utils.book_new();
  XLSX.utils.book_append_sheet(libro, hoja, nombreHoja.slice(0, 31));   // Excel limita el nombre a 31 caracteres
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
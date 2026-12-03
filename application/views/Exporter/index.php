<!doctype html>
<html lang="es">
    <head>
        <meta charset="utf-8" />
        <title>Exportar datos</title>
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
        <!-- <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet" /> -->
        <link rel="stylesheet" href="<?= base_url('assets/fonts/Inter/inter.css'); ?>">
        <link rel="stylesheet" href="<?= base_url('assets/css/exporter.css'); ?>">
    </head>
    <body>
        <div class="container">
            <form class="card" id="f" novalidate>
                <div class="card-head">
                    <!-- <h1>Exportar datos</h1>
                    <p>Configura el archivo, el periodo y las tablas que deseas descargar.</p> -->
                    <div class="card-logo">
                        <img src="<?= base_url('assets/images/logo-minify.webp') ?>" width="auto" alt="logo-electrocash">
                        <p>Exportador de Datos</p>
                    </div>
                </div>

                <!-- Archivo -->
                <div class="sec">
                    <h2>Información del archivo</h2>
                    <div class="row field">
                        <label class="col-md-4 lbl" for="nombre">Nombre del archivo</label>
                        <div class="col-md-8">
                            <div class="input-group">
                                <input
                                    id="nombre"
                                    class="form-control"
                                    style="border-radius: 8px 0 0 8px"
                                    value="exportacion_datos"
                                    autocomplete="off"
                                />
                                <span
                                    class="input-group-text"
                                    id="ext"
                                    style="border: 1px solid var(--border); border-left: 0; border-radius: 0 8px 8px 0"
                                    >.csv</span
                                >
                            </div>
                        </div>
                    </div>
                    <div class="row field">
                        <div class="col-md-4 lbl">Formato</div>
                        <div class="col-md-8">
                            <div class="fmt" role="radiogroup" aria-label="Formato de archivo">
                                <div>
                                    <input type="radio" name="fmt" id="f1" value="csv" checked /><label for="f1"
                                        ><b>CSV</b><span>Texto plano</span></label
                                    >
                                </div>
                                <div>
                                    <input type="radio" name="fmt" id="f2" value="xlsx" /><label for="f2"
                                        ><b>XLSX</b><span>Excel</span></label
                                    >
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
                        </div>
                    </div>
                </div>

                <!-- Filtro por fecha -->
                <div class="sec">
                    <h2>Filtro por fecha</h2>
                    <div class="row field">
                        <div class="col-md-4 lbl">Tipo de filtro</div>
                        <div class="col-md-8">
                            <div class="seg" role="radiogroup" aria-label="Tipo de filtro por fecha">
                                <div style="display: contents">
                                    <input type="radio" name="tf" id="t1" value="fecha" checked /><label for="t1"
                                        >Fecha específica</label
                                    >
                                </div>
                                <div style="display: contents">
                                    <input type="radio" name="tf" id="t2" value="rango" /><label for="t2"
                                        >Rango de fechas</label
                                    >
                                </div>
                                <div style="display: contents">
                                    <input type="radio" name="tf" id="t3" value="mes" /><label for="t3">Mes</label>
                                </div>
                                <div style="display: contents">
                                    <input type="radio" name="tf" id="t4" value="anio" /><label for="t4">Año</label>
                                </div>
                            </div>

                            <div class="filter-body" data-p="fecha">
                                <label class="hint" for="d1" style="margin: 0 0 6px">Fecha</label>
                                <input type="date" id="d1" class="form-control" />
                            </div>
                            <div class="filter-body d-none" data-p="rango">
                                <div class="row">
                                    <div class="col-sm-6" style="margin-bottom: 8px">
                                        <label class="hint" for="d2" style="margin: 0 0 6px">Desde</label
                                        ><input type="date" id="d2" class="form-control" />
                                    </div>
                                    <div class="col-sm-6">
                                        <label class="hint" for="d3" style="margin: 0 0 6px">Hasta</label
                                        ><input type="date" id="d3" class="form-control" />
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
                        </div>
                    </div>
                </div>

                <!-- Tablas -->
                <div class="sec">
                    <h2>Tablas a exportar</h2>
                    <div class="tbl-bar">
                        <small id="cnt">0 de 6 seleccionadas</small>
                        <button type="button" class="btn btn-sm" id="all">Seleccionar todas</button>
                    </div>
                    <div class="row tables" id="tables"></div>
                </div>

                <div class="card-foot">
                    <span class="sum" id="sum"></span>
                    <div class="acts">
                        <button type="reset" class="btn">Cancelar</button>
                        <button type="submit" class="btn btn-primary">Exportar datos</button>
                    </div>
                </div>
            </form>
            <div id="msg"></div>
        </div>

        <script>
            (function () {
                var T = [
                    ["usuarios", "Usuarios", "Cuentas y perfiles"],
                    ["pedidos", "Pedidos", "Órdenes de compra"],
                    ["productos", "Productos", "Catálogo e inventario"],
                    ["pagos", "Pagos", "Transacciones y facturas"],
                    ["clientes", "Clientes", "Datos de contacto"],
                    ["logs", "Registros de actividad", "Auditoría del sistema"],
                ];
                var $ = function (s, r) {
                        return (r || document).querySelector(s);
                    },
                    $$ = function (s, r) {
                        return Array.prototype.slice.call((r || document).querySelectorAll(s));
                    };
                var box = $("#tables");
                T.forEach(function (t, i) {
                    var c = document.createElement("div");
                    c.className = "col-sm-6";
                    c.style.marginBottom = "8px";
                    c.innerHTML =
                        '<label class="form-check" for="tb' +
                        i +
                        '"><input class="form-check-input" type="checkbox" name="tablas" id="tb' +
                        i +
                        '" value="' +
                        t[0] +
                        '"><span class="form-check-label"><b>' +
                        t[1] +
                        "</b><small>" +
                        t[2] +
                        "</small></span></label>";
                    box.appendChild(c);
                });
                var y = new Date().getFullYear(),
                    sel = $("#d5");
                for (var i = 0; i < 8; i++) {
                    var o = document.createElement("option");
                    o.value = o.textContent = y - i;
                    sel.appendChild(o);
                }
                var cks = function () {
                    return $$('input[name="tablas"]');
                };
                function upd() {
                    var n = cks().filter(function (c) {
                        return c.checked;
                    }).length;
                    $("#cnt").textContent = n + " de " + T.length + " seleccionadas";
                    $("#all").textContent = n === T.length ? "Quitar selección" : "Seleccionar todas";
                    var f = $('input[name="fmt"]:checked').value.toUpperCase();
                    $("#ext").textContent = "." + f.toLowerCase();
                    $("#sum").textContent = n
                        ? n + (n === 1 ? " tabla" : " tablas") + " · formato " + f
                        : "Selecciona al menos una tabla";
                }
                $("#all").onclick = function () {
                    var all = cks().every(function (c) {
                        return c.checked;
                    });
                    cks().forEach(function (c) {
                        c.checked = !all;
                    });
                    upd();
                };
                $$('input[name="tablas"],input[name="fmt"]').forEach(function (e) {
                    e.addEventListener("change", upd);
                });
                $$('input[name="tf"]').forEach(function (r) {
                    r.addEventListener("change", function () {
                        $$(".filter-body").forEach(function (p) {
                            p.classList.toggle("d-none", p.dataset.p !== r.value);
                        });
                    });
                });
                $("#f").addEventListener("reset", function () {
                    setTimeout(function () {
                        $$(".filter-body").forEach(function (p) {
                            p.classList.toggle("d-none", p.dataset.p !== "fecha");
                        });
                        upd();
                        $("#msg").innerHTML = "";
                    });
                });
                $("#f").addEventListener("submit", function (e) {
                    e.preventDefault();
                    var nm = $("#nombre"),
                        ok = true;
                    nm.classList.toggle("err", !nm.value.trim());
                    if (!nm.value.trim()) ok = false;
                    if (
                        !cks().some(function (c) {
                            return c.checked;
                        })
                    )
                        ok = false;
                    if (!ok) {
                        $("#msg").innerHTML =
                            '<div class="toast" style="border-color:#dc2626">Indica un nombre de archivo y selecciona al menos una tabla.</div>';
                        return;
                    }
                    $("#msg").innerHTML =
                        '<div class="toast">Exportación lista: <b>' +
                        nm.value.trim().replace(/[<>&]/g, "") +
                        $("#ext").textContent +
                        "</b> (demostración).</div>";
                });
                upd();
            })();
        </script>
    </body>
</html>

<!-- <link rel="stylesheet" href="<?= base_url() ?>css/ui.css?v=1"> -->
<style>
    /* =====================================================================
   ui.css · componentes aislados
   Reglas anti-choque:
   1. Todas las clases llevan prefijo "ui-"      (no existe .btn, .card, .modal…)
   2. Todas las variables llevan prefijo "--ui-" y viven solo dentro de .ui
   3. Sin selectores globales (html, body, *, label, input…)
   4. Modo oscuro SOLO manual: <div class="ui" data-theme="dark">
   Uso: envuelve la pantalla en <div class="ui"> … </div>
   Personaliza desde fuera, por ejemplo:  .ui{ --ui-primary:#0a7; --ui-font:Poppins }
   ===================================================================== */

/* ---------- Tokens y base (alcance: .ui) ---------- */
.ui {
    --ui-surface: #fff;
    --ui-text: #0f172a;
    --ui-muted: #64748b;
    --ui-border: #e2e8f0;
    --ui-field: #fff;
    --ui-soft: #f1f5f9;
    --ui-sel: #eff4ff;
    --ui-primary: #1d5ff5;
    --ui-primary-t: #fff;
    --ui-danger: #dc2626;
    --ui-r: 8px;
    font-family: var(--ui-font, inherit); /* hereda la fuente de la app por defecto */
    font-size: 14px;
    line-height: 1.45;
    color: var(--ui-text);
}
.ui[data-theme="dark"] {
    --ui-surface: #111a2e;
    --ui-text: #e8edf6;
    --ui-muted: #94a3b8;
    --ui-border: #24304a;
    --ui-field: #0d1527;
    --ui-soft: #18233b;
    --ui-sel: #16264a;
    --ui-primary: #3b7bff;
    color-scheme: dark;
}
.ui :where(*, *::before, *::after) {
    box-sizing: border-box;
}

/* ---------- Layout ---------- */
.ui-container { max-width: 1100px; margin: 0 auto; padding: 16px; }
.ui-card { background: var(--ui-surface); border: 1px solid var(--ui-border); border-radius: 12px; box-shadow: 0 1px 3px rgba(15, 23, 42, 0.06); }
.ui-card-head { display: flex; align-items: center; gap: 8px; padding: 16px 24px; border-bottom: 1px solid var(--ui-border); }
.ui-card-body { padding: 20px 24px; }
.ui-card-foot { display: flex; justify-content: flex-end; gap: 8px; padding: 16px 24px; border-top: 1px solid var(--ui-border); }
.ui-title { display: flex; align-items: center; gap: 8px; margin: 0; font-size: 15px; font-weight: 600; }
.ui-title i { color: var(--ui-primary); }
.ui-layout { display: grid; gap: 24px; }
.ui-grid { display: grid; grid-template-columns: repeat(12, 1fr); gap: 14px 16px; }
.ui-grid > * { grid-column: 1 / -1; }
@media (min-width: 992px) { .ui-layout { grid-template-columns: 200px 1fr; } }
@media (min-width: 768px) {
    .ui-span-4 { grid-column: span 4; }
    .ui-span-8 { grid-column: span 8; }
}
@media (max-width: 575.98px) {
    .ui-card-head, .ui-card-body, .ui-card-foot { padding-left: 16px; padding-right: 16px; }
}

/* ---------- Botones ---------- */
.ui-btn {
    display: inline-flex; align-items: center; justify-content: center; gap: 8px;
    height: 36px; margin: 0; padding: 0 16px;
    font-family: inherit; font-size: 13px; font-weight: 500; line-height: 1;
    color: var(--ui-text); background: var(--ui-surface);
    border: 1px solid var(--ui-border); border-radius: var(--ui-r);
    cursor: pointer; text-decoration: none; white-space: nowrap; transition: 0.15s;
}
.ui-btn:hover { background: var(--ui-soft); }
.ui-btn:focus-visible { outline: 2px solid var(--ui-primary); outline-offset: 2px; }
.ui-btn:disabled { opacity: 0.5; cursor: not-allowed; }
.ui-btn-primary { color: var(--ui-primary-t); background: var(--ui-primary); border-color: var(--ui-primary); }
.ui-btn-primary:hover { background: var(--ui-primary); filter: brightness(1.1); }
.ui-btn-ghost { background: transparent; border-color: transparent; color: var(--ui-muted); }
.ui-btn-ghost:hover { background: var(--ui-soft); color: var(--ui-text); }
.ui-btn-sm { height: 30px; padding: 0 10px; font-size: 12px; }
.ui-btn-icon { width: 36px; padding: 0; }
.ui-btn-icon.ui-btn-sm { width: 30px; }
.ui-btn-block { width: 100%; }
.ui-btn.is-loading { position: relative; color: transparent; pointer-events: none; }
.ui-btn.is-loading::after {
    content: ""; position: absolute; width: 14px; height: 14px;
    border: 2px solid var(--ui-muted); border-top-color: transparent; border-radius: 50%;
    animation: ui-spin 0.7s linear infinite;
}
.ui-btn-primary.is-loading::after { border-color: #fff; border-top-color: transparent; }
@keyframes ui-spin { to { transform: rotate(360deg); } }

/* ---------- Formulario ---------- */
.ui-field { min-width: 0; }
.ui-label { display: block; margin: 0 0 6px; font-size: 13px; font-weight: 500; }
.ui-req::after { content: " *"; color: var(--ui-danger); }
.ui-input {
    display: block; width: 100%; height: 36px; padding: 0 12px;
    font: inherit; color: var(--ui-text); background: var(--ui-field);
    border: 1px solid var(--ui-border); border-radius: var(--ui-r);
    box-shadow: 0 1px 2px rgba(15, 23, 42, 0.05); outline: 0; transition: 0.15s;
}
.ui-input::placeholder { color: var(--ui-muted); }
.ui-input:focus { border-color: var(--ui-primary); box-shadow: 0 0 0 3px color-mix(in srgb, var(--ui-primary) 22%, transparent); }
.ui-input[readonly] { background: var(--ui-soft); }
.ui-upper { text-transform: uppercase; }
.ui-group { display: flex; }
.ui-group > .ui-input { flex: 1; min-width: 0; border-radius: var(--ui-r) 0 0 var(--ui-r); }
.ui-group > .ui-btn { margin-left: -1px; border-radius: 0 var(--ui-r) var(--ui-r) 0; }

/* Mensajes de error: tu JS escribe texto en .ui-feedback y el campo se marca solo */
.ui-feedback { display: block; margin-top: 6px; font-size: 12px; color: var(--ui-danger); }
.ui-feedback:empty { display: none; }
.ui-field:has(.ui-feedback:not(:empty)) .ui-input,
.ui-input.is-invalid { border-color: var(--ui-danger); }

/* Radios en tarjeta */
.ui-checks { display: flex; flex-wrap: wrap; gap: 8px; }
.ui-check {
    display: flex; align-items: center; gap: 8px; height: 36px; margin: 0; padding: 0 12px;
    font-size: 13px; font-weight: 500; background: var(--ui-field);
    border: 1px solid var(--ui-border); border-radius: var(--ui-r); cursor: pointer; transition: 0.15s;
}
.ui-check:hover { background: var(--ui-soft); }
.ui-check:has(input:checked) { border-color: var(--ui-primary); background: var(--ui-sel); }
.ui-check input {
    appearance: none; flex: none; display: grid; place-items: center;
    width: 16px; height: 16px; margin: 0; cursor: pointer;
    background: var(--ui-field); border: 1.5px solid var(--ui-muted); border-radius: 50%;
}
.ui-check input:checked { background: var(--ui-primary); border-color: var(--ui-primary); }
.ui-check input:checked::after { content: ""; width: 6px; height: 6px; border-radius: 50%; background: #fff; }
.ui-check input:focus-visible { outline: 2px solid var(--ui-primary); outline-offset: 2px; }

/* Foto de perfil */
.ui-photo { position: relative; display: flex; flex-direction: column; align-items: center; gap: 12px; }
.ui-photo-img { width: 100%; max-width: 160px; aspect-ratio: 1; object-fit: cover; background: var(--ui-soft); border: 1px solid var(--ui-border); border-radius: 12px; }
.ui-sr { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
.ui-sr:focus-visible + .ui-btn { outline: 2px solid var(--ui-primary); outline-offset: 2px; }

/* ---------- Tabla ---------- */
.ui-table-wrap { max-height: 50vh; margin-top: 12px; overflow: auto; border: 1px solid var(--ui-border); border-radius: var(--ui-r); }
.ui-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.ui-table th { position: sticky; top: 0; padding: 10px 14px; text-align: left; font-size: 12px; font-weight: 600; white-space: nowrap; color: var(--ui-muted); background: var(--ui-soft); border-bottom: 1px solid var(--ui-border); }
.ui-table td { padding: 10px 14px; border-bottom: 1px solid var(--ui-border); }
.ui-table tbody tr:last-child td { border-bottom: 0; }
.ui-table tbody tr:hover { background: var(--ui-soft); }
.ui-acts { width: 1%; white-space: nowrap; text-align: right; }
.ui-empty { text-align: center; color: var(--ui-muted); }

/* ---------- Modal (<dialog>) ---------- */
.ui-modal {
    width: min(720px, calc(100vw - 32px)); max-height: calc(100dvh - 32px); padding: 0;
    color: var(--ui-text); background: var(--ui-surface);
    border: 1px solid var(--ui-border); border-radius: 12px; box-shadow: 0 20px 50px rgba(15, 23, 42, 0.3);
}
.ui-modal[open] { display: flex; flex-direction: column; animation: ui-pop 0.18s; }
.ui-modal::backdrop { background: rgba(15, 23, 42, 0.5); }
.ui-modal-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 14px 20px; border-bottom: 1px solid var(--ui-border); }
.ui-modal-body { flex: 1; min-height: 0; padding: 16px 20px; overflow: auto; }
.ui-modal-foot { display: flex; justify-content: flex-end; gap: 8px; padding: 12px 20px; border-top: 1px solid var(--ui-border); }
@keyframes ui-pop { from { opacity: 0; transform: translateY(8px) scale(0.98); } }

@media (prefers-reduced-motion: reduce) {
    .ui, .ui * { animation: none !important; transition: none !important; }
}
</style>

<div class="ui ui-container">

    <form id="_form" class="ui-card" autocomplete="off" autocorrect="off">
        <header class="ui-card-head">
            <h2 class="ui-title"><i class="fe fe-folder-plus"></i> Nuevo cliente</h2>
        </header>

        <div class="ui-card-body ui-layout">
            <!-- Foto -->
            <div class="ui-photo">
                <img id="imagePrev" class="ui-photo-img" src="<?= base_url() ?>uploads/default/sin_imagen.jpg" alt="Sin imagen">
                <input id="foto" class="ui-sr" type="file" name="foto" accept="image/png, image/jpeg">
                <label class="ui-btn ui-btn-block" for="foto">Cargar <i class="fe fe-camera"></i></label>
            </div>

            <!-- Datos -->
            <div class="ui-grid">
                <div class="ui-field ui-span-4">
                    <label class="ui-label ui-req" for="f_nombre">Nombres</label>
                    <input id="f_nombre" class="ui-input ui-upper" name="nombre" maxlength="50" required>
                    <span id="feed_nombre" class="ui-feedback" aria-live="polite"></span>
                </div>
                <div class="ui-field ui-span-4">
                    <label class="ui-label ui-req" for="f_paterno">Ape. paterno</label>
                    <input id="f_paterno" class="ui-input ui-upper" name="paterno" maxlength="50" required>
                    <span id="feed_paterno" class="ui-feedback" aria-live="polite"></span>
                </div>
                <div class="ui-field ui-span-4">
                    <label class="ui-label ui-req" for="f_materno">Ape. materno</label>
                    <input id="f_materno" class="ui-input ui-upper" name="materno" maxlength="50" required>
                    <span id="feed_materno" class="ui-feedback" aria-live="polite"></span>
                </div>

                <div class="ui-field ui-span-4">
                    <label class="ui-label ui-req" for="f_documento">Documento</label>
                    <input id="f_documento" class="ui-input" name="documento" inputmode="numeric" pattern="[0-9]{8,20}" maxlength="20" required>
                    <span id="feed_documento" class="ui-feedback" aria-live="polite"></span>
                </div>
                <div class="ui-field ui-span-8">
                    <span id="l_tdoc" class="ui-label">Tipo de documento</span>
                    <!-- Lo llena tu JS. Plantilla de cada opción al final de este archivo -->
                    <div id="tdoc_container" class="ui-checks" role="radiogroup" aria-labelledby="l_tdoc"></div>
                    <span id="feed_tipodoc" class="ui-feedback" aria-live="polite"></span>
                </div>

                <div class="ui-field ui-span-4">
                    <label class="ui-label" for="f_ciudad">Distrito</label>
                    <div class="ui-group">
                        <input id="f_ciudad" class="ui-input ui-upper" name="ciudad" readonly>
                        <button id="btn_md_ciudad" class="ui-btn" type="button" data-ui-open="md_ciudad">
                            <i class="fe fe-search"></i> Buscar
                        </button>
                    </div>
                    <input type="hidden" name="ubigeo">
                    <span id="feed_ubigeo" class="ui-feedback" aria-live="polite"></span>
                </div>
                <div class="ui-field ui-span-8">
                    <label class="ui-label ui-req" for="f_direccion">Dirección</label>
                    <input id="f_direccion" class="ui-input ui-upper" name="direccion" required>
                    <span id="feed_direccion" class="ui-feedback" aria-live="polite"></span>
                </div>

                <div class="ui-field ui-span-4">
                    <label class="ui-label" for="f_telefono">Teléfono</label>
                    <input id="f_telefono" class="ui-input" name="telefono" type="tel" maxlength="50">
                    <span id="feed_telefono" class="ui-feedback" aria-live="polite"></span>
                </div>
                <div class="ui-field ui-span-8">
                    <label class="ui-label" for="f_email">Email</label>
                    <input id="f_email" class="ui-input" name="email" type="email" maxlength="50">
                    <span id="feed_email" class="ui-feedback" aria-live="polite"></span>
                </div>
            </div>
        </div>

        <footer class="ui-card-foot">
            <button id="btnSubmit" class="ui-btn ui-btn-primary" type="submit">
                Registrar cliente <i class="fe fe-save"></i>
            </button>
        </footer>
    </form>

    <!-- Modal: selector de ciudad -->
    <dialog id="md_ciudad" class="ui-modal" aria-labelledby="md_ciudad_t">
        <header class="ui-modal-head">
            <h3 id="md_ciudad_t" class="ui-title"><i class="fe fe-map-pin"></i> Seleccionar ciudad</h3>
            <button type="button" class="ui-btn ui-btn-ghost ui-btn-icon ui-btn-sm" data-ui-close aria-label="Cerrar">
                <i class="fe fe-x"></i>
            </button>
        </header>
        <div class="ui-modal-body">
            <label class="ui-label" for="input_ciudad_buscar">Buscar</label>
            <input id="input_ciudad_buscar" class="ui-input" type="search" placeholder="Departamento o ciudad…" autofocus>
            <div class="ui-table-wrap">
                <table class="ui-table">
                    <thead>
                        <tr><th>Departamento</th><th>Ciudad</th><th></th></tr>
                    </thead>
                    <tbody id="tdata__ciudad">
                        <tr><td colspan="3" class="ui-empty">Datos no cargados.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <footer class="ui-modal-foot">
            <button type="button" class="ui-btn" data-ui-close>Salir <i class="fe fe-corner-right-down"></i></button>
        </footer>
    </dialog>

</div>

<script src="<?= base_url() ?>js/ui.js?v=1"></script>
<script src="<?= base_url() ?>js_modules/cliente/cliente.registro.js?v=4"></script>

<?php /* ---------------------------------------------------------------
  PLANTILLAS PARA TU cliente.registro.js (markup que debe generar)

  Opción de tipo de documento (dentro de #tdoc_container):
    <label class="ui-check"><input type="radio" name="tipodoc" value="1"> DNI</label>

  Fila de ciudad (dentro de #tdata__ciudad):
    <tr>
      <td>${departamento}</td><td>${ciudad}</td>
      <td class="ui-acts"><button type="button" class="ui-btn ui-btn-sm">Elegir</button></td>
    </tr>

  Fila vacía:
    <tr><td colspan="3" class="ui-empty">Sin resultados.</td></tr>

  Botón en carga al enviar:
    btn.classList.add('is-loading');   // y quitarlo al terminar
--------------------------------------------------------------- */ ?>
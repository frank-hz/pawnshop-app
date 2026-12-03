
<div class="container">
  <div class="card">
    <div class="card-header">
      <div class="card-title">Exporter</div>
    </div>
    <div class="card-body">
      <form id="form_export" class="row">
        <div class="col-md-12">
          <div class="form-group">
            <label for="" class="form-label py-0">Tablas:</label>
            <p class="py-0 my-0"><small>Las tablas seleccionadas se exportaran</small></p>
            <div class="d-flex align-center" style="gap: 2px 6px;">
              <?php foreach ($tablas as $t): ?>
                <label for="chck_<?= $t ?>" class="checkz">
                  <input id="chck_<?= $t ?>" type="checkbox" name="tablas" value="<?= html_escape($t) ?>">
                  <span class="iconz"></span>
                  <span class="textz"><?= $t ?></span>
                </label>
              <?php endforeach; ?>
            </div>

          </div>
        </div>

        <div class="col-md-4">
          <div class="form-group">
            <label for="" class="form-label">Formato</label>
            <label>
              <select name="formato" class="form-control">
                <option value="xlsx">Excel (.xlsx)</option>
                <option value="csv">CSV</option>
              </select>
            </label>
          </div>
        </div>

        <div class="col-md-4 d-flex" style="gap: 2px 4px;">
          <div class="form-group">
            <label class="form-label">Desde</label>
            <input type="date" name="fecha_desde" class="form-control">
          </div>
          <div class="form-group">
            <label class="form-label">Hasta</label>
            <input type="date" name="fecha_hasta" class="form-control">
          </div>
        </div>
        <!-- <div class="col-md-12">
          <label><input type="checkbox" name="sin_duplicados" value="1"> Evitar filas duplicadas</label>
        </div> -->
        <div class="col-md-12">
          <button type="submit" id="btn_export" class="btn btn-primary">
            Procesar
          </button>
        </div>
        <p id="mensaje"></p>
      </form>

    </div>
    <div class="card-table">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>#</th>
            <th>Descripcion</th>
            <th>Cant. Registros</th>
            <th>Opcion</th>
          </tr>
        </thead>
        <tbody id="table_result">
          <!-- <tr>
            <td>01</td>
            <td>Creditos</td>
            <td>1543 reg.</td>
            <td>
              <button class="btn btn-sm">
                <i class="fe fe-download"></i> Descargar
              </button>
            </td>
          </tr> -->
          <tr>
            <td colspan="4" class="text-center">Sin datos.</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>




<script src="<?= base_url() ?>assets/plugins/sheetjs/dist/xlsx.full.min.js"></script>
<script src="<?= base_url() ?>js_modules/controller/exporter.js"></script>
<script src="<?= base_url('js_modules/exporter/index.js?v=2132131')?>"></script>

<!-- <?php
    if (!empty($tablas)) {
        print_r($tablas);
    }
?> -->
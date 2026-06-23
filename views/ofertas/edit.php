<?php $title = 'Editar Oferta'; ob_start(); ?>

<div id="app">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">
      Editar Oferta
      <span v-if="form.consecutivo" class="badge bg-secondary ms-2">{{ form.consecutivo }}</span>
    </h4>
    <a href="/ofertas" class="btn btn-outline-secondary btn-sm">← Volver</a>
  </div>

  <div v-if="cargando" class="text-center py-5">
    <div class="spinner-border text-primary"></div>
    <p class="mt-2 text-muted">Cargando oferta...</p>
  </div>

  <div v-if="exito" class="alert alert-success">
    Oferta actualizada correctamente. <a href="/ofertas" class="alert-link">Ver listado</a>
  </div>

  <div v-if="errorGeneral" class="alert alert-danger">{{ errorGeneral }}</div>

  <form v-if="!cargando && !exito" @submit.prevent="guardar" novalidate>

    <!-- SECCIÓN 1 — Información Básica -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-primary text-white fw-semibold">
        Sección 1 — Información Básica
      </div>
      <div class="card-body">
        <div class="row g-3">

          <div class="col-12">
            <label class="form-label fw-semibold">Objeto <span class="text-danger">*</span></label>
            <input v-model="form.objeto"
                   @input="form.objeto = form.objeto.slice(0,150)"
                   type="text" class="form-control"
                   :class="{ 'is-invalid': errores.objeto }">
            <div class="d-flex justify-content-between mt-1">
              <div class="invalid-feedback d-block">{{ errores.objeto }}</div>
              <small class="text-muted ms-auto">{{ form.objeto.length }}/150</small>
            </div>
          </div>

          <div class="col-12">
            <label class="form-label fw-semibold">Descripción / Alcance <span class="text-danger">*</span></label>
            <textarea v-model="form.descripcion"
                      @input="form.descripcion = form.descripcion.slice(0,400)"
                      class="form-control" rows="4"
                      :class="{ 'is-invalid': errores.descripcion }"></textarea>
            <div class="d-flex justify-content-between mt-1">
              <div class="invalid-feedback d-block">{{ errores.descripcion }}</div>
              <small class="text-muted ms-auto">{{ form.descripcion.length }}/400</small>
            </div>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold">Moneda <span class="text-danger">*</span></label>
            <select v-model="form.moneda" class="form-select"
                    :class="{ 'is-invalid': errores.moneda }">
              <option value="">Seleccionar...</option>
              <option value="COP">COP</option>
              <option value="USD">USD</option>
              <option value="EUR">EUR</option>
            </select>
            <div class="invalid-feedback">{{ errores.moneda }}</div>
          </div>

          <div class="col-md-4">
            <label class="form-label fw-semibold">Presupuesto <span class="text-danger">*</span></label>
            <input v-model="form.presupuesto"
                   @keypress="soloNumeros"
                   type="number" min="0.01" step="0.01"
                   class="form-control"
                   :class="{ 'is-invalid': errores.presupuesto }">
            <div class="invalid-feedback">{{ errores.presupuesto }}</div>
          </div>

            <div class="col-md-4">
              <label class="form-label fw-semibold">Actividad <span class="text-danger">*</span></label>
              <input v-model="busquedaActividad" @input="buscarActividad"
                     type="text" class="form-control mb-1"
                     :class="{ 'is-invalid': errores.actividad_id }"
                     placeholder="Buscar actividad...">
              <select v-model="form.actividad_id" class="form-select"
                      :class="{ 'is-invalid': errores.actividad_id }"
                      :disabled="actividades.length === 0">
                <option value="">{{ actividades.length ? 'Seleccionar...' : 'Escribe para buscar...' }}</option>
                <option v-for="a in actividades" :key="a.id" :value="a.id">
                  {{ a.producto }} — {{ a.clase }}
                </option>
              </select>
              <div class="invalid-feedback">{{ errores.actividad_id }}</div>
            </div>

        </div>
      </div>
    </div>

    <!-- SECCIÓN 2 — Cronograma -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-primary text-white fw-semibold">
        Sección 2 — Cronograma
      </div>
      <div class="card-body">
        <div class="row g-3">

          <div class="col-md-3">
            <label class="form-label fw-semibold">Fecha de inicio <span class="text-danger">*</span></label>
            <input v-model="form.fecha_inicio" type="date" class="form-control"
                   :class="{ 'is-invalid': errores.fecha_inicio }">
            <div class="invalid-feedback">{{ errores.fecha_inicio }}</div>
          </div>

          <div class="col-md-3">
            <label class="form-label fw-semibold">Hora de inicio <span class="text-danger">*</span></label>
            <input v-model="form.hora_inicio" type="time" class="form-control"
                   :class="{ 'is-invalid': errores.hora_inicio }">
            <div class="invalid-feedback">{{ errores.hora_inicio }}</div>
          </div>

          <div class="col-md-3">
            <label class="form-label fw-semibold">Fecha de cierre <span class="text-danger">*</span></label>
            <input v-model="form.fecha_cierre" type="date" class="form-control"
                   :class="{ 'is-invalid': errores.fecha_cierre }"
                   :min="form.fecha_inicio">
            <div class="invalid-feedback">{{ errores.fecha_cierre }}</div>
          </div>

          <div class="col-md-3">
            <label class="form-label fw-semibold">Hora de cierre <span class="text-danger">*</span></label>
            <input v-model="form.hora_cierre" type="time" class="form-control"
                   :class="{ 'is-invalid': errores.hora_cierre }">
            <div class="invalid-feedback">{{ errores.hora_cierre }}</div>
          </div>

        </div>
      </div>
    </div>

    <!-- SECCIÓN 3 — Documentos -->
    <div class="card shadow-sm mb-4">
      <div class="card-header bg-primary text-white fw-semibold d-flex justify-content-between align-items-center">
        <span>Sección 3 — Documentos</span>
        <button type="button" class="btn btn-light btn-sm" @click="abrirModal">
          + Agregar documento
        </button>
      </div>
      <div class="card-body">

        <div v-if="errores.documentos && documentos.length === 0" class="alert alert-warning py-2">
          {{ errores.documentos }}
        </div>

        <p v-if="documentos.length === 0" class="text-muted text-center py-3 mb-0">
          No hay documentos. Debe agregar al menos uno.
        </p>

        <div v-else class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>Título</th>
                <th>Descripción</th>
                <th>Archivo</th>
                <th class="text-center">Quitar</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="(doc, i) in documentos" :key="i">
                <td>{{ doc.titulo }}</td>
                <td>{{ doc.descripcion }}</td>
                <td>
                  <span v-if="doc.archivo" class="text-success">✔ {{ doc.nombre }}</span>
                  <a v-else-if="doc.ruta" :href="'/' + doc.ruta" target="_blank" class="text-primary">
                    {{ doc.nombre }}
                  </a>
                </td>
                <td class="text-center">
                  <button type="button" class="btn btn-outline-danger btn-sm"
                          @click="quitarDocumento(i)">✕</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

      </div>
    </div>

    <div class="d-flex justify-content-end">
      <button type="submit" class="btn btn-primary px-5"
              :disabled="!formularioValido || guardando">
        <span v-if="guardando" class="spinner-border spinner-border-sm me-2"></span>
        {{ guardando ? 'Guardando...' : 'Guardar Cambios' }}
      </button>
    </div>

  </form>

  <!-- Modal agregar documento -->
  <div class="modal fade" id="modalDoc" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Agregar Documento</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label fw-semibold">Título <span class="text-danger">*</span></label>
            <input v-model="nuevoDoc.titulo" type="text" class="form-control"
                   :class="{ 'is-invalid': modalErrores.titulo }" maxlength="100">
            <div class="invalid-feedback">{{ modalErrores.titulo }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Descripción <span class="text-danger">*</span></label>
            <input v-model="nuevoDoc.descripcion" type="text" class="form-control"
                   :class="{ 'is-invalid': modalErrores.descripcion }" maxlength="200">
            <div class="invalid-feedback">{{ modalErrores.descripcion }}</div>
          </div>
          <div class="mb-3">
            <label class="form-label fw-semibold">Archivo (PDF o ZIP) <span class="text-danger">*</span></label>
            <input type="file" class="form-control" accept=".pdf,.zip"
                   :class="{ 'is-invalid': modalErrores.archivo }"
                   @change="seleccionarArchivo">
            <div class="invalid-feedback">{{ modalErrores.archivo }}</div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="button" class="btn btn-primary" @click="agregarDocumento">Agregar</button>
        </div>
      </div>
    </div>
  </div>

</div>

<script>
new Vue({
  el: '#app',
  data: {
    ofertaId:     new URLSearchParams(location.search).get('id'),
    form: {
      consecutivo:  '',
      objeto:       '',
      descripcion:  '',
      moneda:       '',
      presupuesto:  '',
      actividad_id: '',
      fecha_inicio: '',
      hora_inicio:  '',
      fecha_cierre: '',
      hora_cierre:  '',
      busquedaActividad: '',
      debounceActividad: null
    },
    documentos:   [],
    nuevoDoc:     { titulo: '', descripcion: '', archivo: null, nombre: '' },
    modalErrores: {},
    errores:      {},
    actividades:  [],
    cargando:     true,
    guardando:    false,
    exito:        false,
    errorGeneral: '',
    modalBS:      null
  },
  computed: {
    formularioValido() {
      const f = this.form;
      return f.objeto.trim() && f.descripcion.trim() && f.moneda &&
             f.presupuesto > 0 && f.actividad_id &&
             f.fecha_inicio && f.hora_inicio && f.fecha_cierre && f.hora_cierre;
    }
  },
  mounted() {
    Promise.all([this.cargarOferta(), this.cargarActividades()])
      .finally(() => { this.cargando = false; });
    this.modalBS = new bootstrap.Modal(document.getElementById('modalDoc'));
  },
  methods: {
    cargarOferta() {
      return axios.get('/api/ofertas/show', { params: { id: this.ofertaId } })
        .then(res => {
          const o = res.data;
          Object.assign(this.form, {
            consecutivo:  o.consecutivo,
            objeto:       o.objeto,
            descripcion:  o.descripcion,
            moneda:       o.moneda,
            presupuesto:  o.presupuesto,
            actividad_id: o.actividad_id,
            fecha_inicio: o.fecha_inicio,
            hora_inicio:  o.hora_inicio  ? o.hora_inicio.slice(0,5)  : '',
            fecha_cierre: o.fecha_cierre,
            hora_cierre:  o.hora_cierre  ? o.hora_cierre.slice(0,5)  : ''
          });
          this.documentos = (o.documentos || []).map(d => ({
            titulo:      d.titulo,
            descripcion: d.descripcion,
            archivo:     null,
            nombre:      d.archivo.split('/').pop(),
            ruta:        d.archivo
          }));
        })
        .catch(() => { this.errorGeneral = 'No se pudo cargar la oferta.'; });
    },
    cargarActividades() {
      return axios.get('/api/actividades')
        .then(res => { this.actividades = res.data; });
    },
    buscarActividad() {
      clearTimeout(this.debounceActividad);
      this.debounceActividad = setTimeout(() => {
        axios.get('/api/actividades', { params: { q: this.busquedaActividad } })
          .then(res => { this.actividades = res.data; });
      }, 400);
    },
    soloNumeros(e) {
      if (!['0','1','2','3','4','5','6','7','8','9','.'].includes(e.key)) e.preventDefault();
    },
    abrirModal() {
      this.nuevoDoc     = { titulo: '', descripcion: '', archivo: null, nombre: '' };
      this.modalErrores = {};
      this.modalBS.show();
    },
    seleccionarArchivo(e) {
      const file = e.target.files[0];
      if (!file) return;
      const ext = file.name.split('.').pop().toLowerCase();
      if (!['pdf','zip'].includes(ext)) {
        this.modalErrores.archivo = 'Solo se permiten archivos PDF o ZIP.';
        e.target.value = '';
        return;
      }
      this.nuevoDoc.archivo = file;
      this.nuevoDoc.nombre  = file.name;
      this.modalErrores.archivo = '';
    },
    agregarDocumento() {
      const e = {};
      if (!this.nuevoDoc.titulo.trim())      e.titulo      = 'El título es requerido.';
      if (!this.nuevoDoc.descripcion.trim()) e.descripcion = 'La descripción es requerida.';
      if (!this.nuevoDoc.archivo)            e.archivo     = 'Seleccione un archivo PDF o ZIP.';
      this.modalErrores = e;
      if (Object.keys(e).length) return;
      this.documentos.push({ ...this.nuevoDoc });
      this.$delete(this.errores, 'documentos');
      this.modalBS.hide();
    },
    quitarDocumento(i) {
      this.documentos.splice(i, 1);
    },
    validarLocal() {
      const e = {};
      const f = this.form;
      if (!f.objeto.trim())               e.objeto       = 'Requerido.';
      else if (f.objeto.length > 150)     e.objeto       = 'Máximo 150 caracteres.';
      if (!f.descripcion.trim())          e.descripcion  = 'Requerida.';
      else if (f.descripcion.length>400)  e.descripcion  = 'Máximo 400 caracteres.';
      if (!f.moneda)                      e.moneda       = 'Seleccione una moneda.';
      if (!f.presupuesto || f.presupuesto <= 0) e.presupuesto = 'Mayor a 0.';
      if (!f.actividad_id)                e.actividad_id = 'Requerida.';
      if (!f.fecha_inicio)                e.fecha_inicio = 'Requerida.';
      if (!f.hora_inicio)                 e.hora_inicio  = 'Requerida.';
      if (!f.fecha_cierre)                e.fecha_cierre = 'Requerida.';
      if (!f.hora_cierre)                 e.hora_cierre  = 'Requerida.';
      if (!e.fecha_inicio && !e.fecha_cierre) {
        const inicio = new Date(f.fecha_inicio + 'T' + f.hora_inicio);
        const cierre = new Date(f.fecha_cierre + 'T' + f.hora_cierre);
        if (inicio >= cierre) e.fecha_cierre = 'Debe ser posterior a fecha/hora de inicio.';
      }
      if (this.documentos.length < 1)
        e.documentos = 'Debe adjuntar al menos 1 documento.';
      this.errores = e;
      return Object.keys(e).length === 0;
    },
    guardar() {
      this.errorGeneral = '';
      if (!this.validarLocal()) return;
      this.guardando = true;

      const fd = new FormData();
      fd.append('id', this.ofertaId);
      Object.entries(this.form).forEach(([k, v]) => fd.append(k, v));

      // Documentos nuevos — clave simplificada
      const docsNuevos = this.documentos.filter(d => d.archivo);
      docsNuevos.forEach((doc, i) => {
        fd.append('archivos[' + i + ']',          doc.archivo, doc.nombre);
        fd.append('doc_titulo[' + i + ']',        doc.titulo);
        fd.append('doc_descripcion[' + i + ']',   doc.descripcion);
      });

      axios.post('/api/ofertas/update', fd)
        .then(() => { this.exito = true; })
        .catch(err => {
          if (err.response && err.response.data.errors) {
            this.errores = err.response.data.errors;
          } else {
            this.errorGeneral = 'Error al guardar. Intente de nuevo.';
          }
        })
        .finally(() => { this.guardando = false; });
    }
  }
});
</script>

<?php $content = ob_get_clean(); require __DIR__ . '/../layout.php'; ?>
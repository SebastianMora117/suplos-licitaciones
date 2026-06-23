<?php $title = 'Nueva Oferta'; ob_start(); ?>

<div id="app">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Nueva Oferta</h4>
    <a href="/ofertas" class="btn btn-outline-secondary btn-sm">← Volver</a>
  </div>

  <div v-if="exito" class="alert alert-success">
    Oferta creada con consecutivo <strong>{{ consecutivoGenerado }}</strong>.
    <a href="/ofertas" class="alert-link ms-2">Ver listado</a>
  </div>

  <div v-if="errorGeneral" class="alert alert-danger">{{ errorGeneral }}</div>

  <form v-if="!exito" @submit.prevent="guardar" novalidate>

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
                   :class="{ 'is-invalid': errores.objeto }"
                   placeholder="Objeto de la licitación">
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
                      :class="{ 'is-invalid': errores.descripcion }"
                      placeholder="Descripción detallada..."></textarea>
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
                   :class="{ 'is-invalid': errores.presupuesto }"
                   placeholder="0.00">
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

    <div class="d-flex justify-content-end">
      <button type="submit" class="btn btn-primary px-5"
              :disabled="!formularioValido || guardando">
        <span v-if="guardando" class="spinner-border spinner-border-sm me-2"></span>
        {{ guardando ? 'Guardando...' : 'Guardar Oferta' }}
      </button>
    </div>

  </form>
</div>

<script>
new Vue({
  el: '#app',
  data: {
    form: {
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
    errores:             {},
    actividades:         [],
    guardando:           false,
    exito:               false,
    consecutivoGenerado: '',
    errorGeneral:        ''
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
    this.cargarActividades();
  },
  methods: {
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
    validarLocal() {
      const e = {};
      const f = this.form;
      if (!f.objeto.trim())               e.objeto       = 'El objeto es requerido.';
      else if (f.objeto.length > 150)     e.objeto       = 'Máximo 150 caracteres.';
      if (!f.descripcion.trim())          e.descripcion  = 'La descripción es requerida.';
      else if (f.descripcion.length > 400) e.descripcion = 'Máximo 400 caracteres.';
      if (!f.moneda)                      e.moneda       = 'Seleccione una moneda.';
      if (!f.presupuesto || f.presupuesto <= 0) e.presupuesto = 'Ingrese un presupuesto mayor a 0.';
      if (!f.actividad_id)                e.actividad_id = 'Seleccione una actividad.';
      if (!f.fecha_inicio)                e.fecha_inicio = 'Requerida.';
      if (!f.hora_inicio)                 e.hora_inicio  = 'Requerida.';
      if (!f.fecha_cierre)                e.fecha_cierre = 'Requerida.';
      if (!f.hora_cierre)                 e.hora_cierre  = 'Requerida.';
      if (!e.fecha_inicio && !e.fecha_cierre) {
        const inicio = new Date(f.fecha_inicio + 'T' + f.hora_inicio);
        const cierre = new Date(f.fecha_cierre + 'T' + f.hora_cierre);
        if (inicio >= cierre)
          e.fecha_cierre = 'Debe ser posterior a fecha/hora de inicio.';
      }
      this.errores = e;
      return Object.keys(e).length === 0;
    },
    guardar() {
      this.errorGeneral = '';
      if (!this.validarLocal()) return;
      this.guardando = true;
      axios.post('/api/ofertas/store', this.form)
        .then(res => {
          this.exito               = true;
          this.consecutivoGenerado = res.data.consecutivo;
        })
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
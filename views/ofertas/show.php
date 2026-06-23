<?php $title = 'Detalle de Oferta'; ob_start(); ?>

<div id="app">

  <div v-if="cargando" class="text-center py-5">
    <div class="spinner-border text-primary"></div>
    <p class="mt-2 text-muted">Cargando...</p>
  </div>

  <div v-if="errorGeneral" class="alert alert-danger">{{ errorGeneral }}</div>

  <div v-if="!cargando && oferta">

    <!-- Encabezado -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h4 class="fw-bold mb-0">
          Detalle de Oferta
          <span class="badge bg-secondary ms-2">{{ oferta.consecutivo }}</span>
          <span :class="estadoClase(oferta.estado)" class="ms-2">{{ oferta.estado }}</span>
        </h4>
      </div>
      <div class="d-flex gap-2">
        <a href="/ofertas" class="btn btn-outline-secondary btn-sm">← Volver</a>
        <a :href="'/ofertas/edit?id=' + oferta.id" class="btn btn-primary btn-sm">✏ Editar</a>
      </div>
    </div>

    <!-- Pestañas -->
    <ul class="nav nav-tabs mb-0">
      <li class="nav-item">
        <button class="nav-link" :class="{ active: tab === 'info' }"
                @click="tab = 'info'">Información Básica</button>
      </li>
      <li class="nav-item">
        <button class="nav-link" :class="{ active: tab === 'cronograma' }"
                @click="tab = 'cronograma'">Cronograma</button>
      </li>
      <li class="nav-item">
        <button class="nav-link" :class="{ active: tab === 'documentos' }"
                @click="tab = 'documentos'">
          Documentos
          <span class="badge bg-primary ms-1">{{ (oferta.documentos || []).length }}</span>
        </button>
      </li>
    </ul>

    <div class="card shadow-sm border-top-0 rounded-0 rounded-bottom mb-4">
      <div class="card-body">

        <!-- Tab: Información Básica -->
        <div v-show="tab === 'info'">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="text-muted small">Objeto</label>
              <p class="fw-semibold mb-0">{{ oferta.objeto }}</p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small">Moneda</label>
              <p class="fw-semibold mb-0">{{ oferta.moneda }}</p>
            </div>
            <div class="col-12">
              <label class="text-muted small">Descripción / Alcance</label>
              <p class="mb-0">{{ oferta.descripcion }}</p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small">Presupuesto</label>
              <p class="fw-semibold mb-0">{{ formatPresupuesto(oferta.presupuesto, oferta.moneda) }}</p>
            </div>
            <div class="col-md-6">
              <label class="text-muted small">Actividad</label>
              <p class="fw-semibold mb-0">
                {{ oferta.actividad ? oferta.actividad.producto : 'N/A' }}
              </p>
            </div>
          </div>
        </div>

        <!-- Tab: Cronograma -->
        <div v-show="tab === 'cronograma'">
          <div class="row g-3">
            <div class="col-md-6">
              <div class="card border-0 bg-light p-3">
                <label class="text-muted small mb-1">Fecha y hora de inicio</label>
                <p class="fw-bold fs-5 mb-0 text-success">
                  {{ formatFecha(oferta.fecha_inicio) }} — {{ oferta.hora_inicio }}
                </p>
              </div>
            </div>
            <div class="col-md-6">
              <div class="card border-0 bg-light p-3">
                <label class="text-muted small mb-1">Fecha y hora de cierre</label>
                <p class="fw-bold fs-5 mb-0 text-danger">
                  {{ formatFecha(oferta.fecha_cierre) }} — {{ oferta.hora_cierre }}
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- Tab: Documentos -->
        <div v-show="tab === 'documentos'">
          <p v-if="!oferta.documentos || oferta.documentos.length === 0"
             class="text-muted text-center py-4">
            Sin documentos adjuntos.
          </p>
          <div v-else class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Título</th>
                  <th>Descripción</th>
                  <th>Archivo</th>
                  <th>Fecha</th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="doc in oferta.documentos" :key="doc.id">
                  <td class="fw-semibold">{{ doc.titulo }}</td>
                  <td>{{ doc.descripcion }}</td>
                  <td>
                    <a :href="'/' + doc.archivo" target="_blank"
                       class="btn btn-outline-primary btn-sm">⬇ Descargar</a>
                  </td>
                  <td class="text-muted small">{{ formatFechaHora(doc.creado_en) }}</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

      </div>
    </div>

  </div>
</div>

<script>
new Vue({
  el: '#app',
  data: {
    oferta:       null,
    tab:          'info',
    cargando:     true,
    errorGeneral: ''
  },
  mounted() {
    const id = new URLSearchParams(location.search).get('id');
    axios.get('/api/ofertas/show', { params: { id } })
      .then(res  => { this.oferta = res.data; })
      .catch(()  => { this.errorGeneral = 'No se pudo cargar la oferta.'; })
      .finally(() => { this.cargando = false; });
  },
  methods: {
    formatFecha(f) {
      if (!f) return '—';
      const [y, m, d] = f.split('-');
      return `${d}/${m}/${y}`;
    },
    formatFechaHora(dt) {
      if (!dt) return '—';
      return dt.replace('T', ' ').slice(0, 16);
    },
    formatPresupuesto(v, moneda) {
      if (!v) return '—';
      return new Intl.NumberFormat('es-CO', {
        style: 'currency', currency: moneda || 'COP', minimumFractionDigits: 2
      }).format(v);
    },
    estadoClase(estado) {
      const m = {
        activo:   'badge bg-success',
        inactivo: 'badge bg-secondary',
        cerrado:  'badge bg-danger'
      };
      return m[estado] || 'badge bg-light text-dark';
    }
  }
});
</script>

<?php $content = ob_get_clean(); require __DIR__ . '/../layout.php'; ?>
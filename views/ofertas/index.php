<?php $title = 'Listado de Ofertas'; ob_start(); ?>

<div id="app">

  <div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0 fw-bold">Licitaciones registradas</h4>
    <a href="/ofertas/create" class="btn btn-primary btn-sm">+ Nueva Oferta</a>
  </div>

  <!-- Filtros -->
  <div class="card shadow-sm mb-4">
    <div class="card-body">
      <div class="row g-2">
        <div class="col-md-4">
          <input v-model="filtros.consecutivo" @input="buscar"
                 type="text" class="form-control form-control-sm"
                 placeholder="Consecutivo (ej: O-0001-25)">
        </div>
        <div class="col-md-4">
          <input v-model="filtros.objeto" @input="buscar"
                 type="text" class="form-control form-control-sm"
                 placeholder="Objeto">
        </div>
        <div class="col-md-4">
          <input v-model="filtros.descripcion" @input="buscar"
                 type="text" class="form-control form-control-sm"
                 placeholder="Descripción">
        </div>
      </div>
    </div>
  </div>

  <!-- Tabla -->
  <div class="card shadow-sm">
    <div class="card-body p-0">

      <div v-if="cargando" class="text-center py-5">
        <div class="spinner-border text-primary" role="status"></div>
        <p class="mt-2 text-muted">Cargando ofertas...</p>
      </div>

      <div v-else-if="ofertas.length === 0" class="text-center py-5 text-muted">
        <p class="mb-0">No se encontraron ofertas.</p>
      </div>

      <div v-else>
        <div class="table-responsive">
          <table class="table table-hover mb-0 align-middle">
            <thead class="table-dark">
              <tr>
                <th>Consecutivo</th>
                <th>Objeto</th>
                <th>Descripción</th>
                <th>Fecha inicio</th>
                <th>Fecha cierre</th>
                <th>Estado</th>
                <th class="text-center">Acciones</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="o in ofertas" :key="o.id">
                <td><span class="badge bg-secondary">{{ o.consecutivo }}</span></td>
                <td>{{ o.objeto }}</td>
                <td class="text-truncate" style="max-width:200px" :title="o.descripcion">
                  {{ o.descripcion }}
                </td>
                <td>{{ formatFecha(o.fecha_inicio) }}</td>
                <td>{{ formatFecha(o.fecha_cierre) }}</td>
                <td><span :class="estadoClase(o.estado)">{{ o.estado }}</span></td>
                <td class="text-center">
                  <a :href="'/ofertas/show?id=' + o.id"
                     class="btn btn-outline-primary btn-sm">Ver</a>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Paginación + exportar -->
        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-top">
          <small class="text-muted">
            Mostrando {{ desde }} – {{ hasta }} de {{ total }} ofertas
          </small>

          <nav>
            <ul class="pagination pagination-sm mb-0">
              <li class="page-item" :class="{ disabled: paginaActual === 1 }">
                <button class="page-link" @click="irPagina(paginaActual - 1)">‹</button>
              </li>
              <li v-for="p in totalPaginas" :key="p"
                  class="page-item" :class="{ active: p === paginaActual }">
                <button class="page-link" @click="irPagina(p)">{{ p }}</button>
              </li>
              <li class="page-item" :class="{ disabled: paginaActual === totalPaginas }">
                <button class="page-link" @click="irPagina(paginaActual + 1)">›</button>
              </li>
            </ul>
          </nav>

          <button @click="exportar" class="btn btn-success btn-sm">
            ⬇ Exportar Excel
          </button>
        </div>

      </div>
    </div>
  </div>

  <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>

</div>

<script>
new Vue({
  el: '#app',
  data: {
    ofertas:      [],
    cargando:     true,
    error:        '',
    total:        0,
    paginaActual: 1,
    porPagina:    10,
    filtros: {
      consecutivo: '',
      objeto:      '',
      descripcion: ''
    },
    debounceTimer: null
  },
  computed: {
    totalPaginas() { return Math.ceil(this.total / this.porPagina) || 1; },
    desde()        { return this.total === 0 ? 0 : (this.paginaActual - 1) * this.porPagina + 1; },
    hasta()        { return Math.min(this.paginaActual * this.porPagina, this.total); }
  },
  mounted() {
    this.cargarOfertas();
  },
  methods: {
    cargarOfertas() {
      this.cargando = true;
      this.error    = '';
      axios.get('/api/ofertas', { params: { page: this.paginaActual, ...this.filtros } })
        .then(res => {
          this.ofertas = res.data.data;
          this.total   = res.data.total;
        })
        .catch(() => { this.error = 'Error al cargar las ofertas.'; })
        .finally(() => { this.cargando = false; });
    },
    buscar() {
      clearTimeout(this.debounceTimer);
      this.debounceTimer = setTimeout(() => {
        this.paginaActual = 1;
        this.cargarOfertas();
      }, 400);
    },
    irPagina(p) {
      if (p < 1 || p > this.totalPaginas) return;
      this.paginaActual = p;
      this.cargarOfertas();
    },
    exportar() {
      const params = new URLSearchParams(this.filtros).toString();
      window.location.href = '/api/ofertas/export?' + params;
    },
    formatFecha(f) {
      if (!f) return '—';
      const [y, m, d] = f.split('-');
      return `${d}/${m}/${y}`;
    },
    estadoClase(estado) {
      const mapa = {
        activo:   'badge bg-success',
        inactivo: 'badge bg-secondary',
        cerrado:  'badge bg-danger',
        borrador: 'badge bg-warning text-dark',
      };
      return mapa[estado] || 'badge bg-light text-dark';
    }
  }
});
</script>

<?php $content = ob_get_clean(); require __DIR__ . '/../layout.php'; ?>
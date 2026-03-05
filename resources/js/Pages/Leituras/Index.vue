<template>
  <AppLayout>
    <div class="page-header">
      <div>
        <h1 class="page-title">Leituras</h1>
        <p class="page-subtitle">Histórico de leituras do hidrômetro</p>
      </div>
      <button class="btn btn-primary" @click="openCreate">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nova Leitura
      </button>
    </div>

    <div class="page-body">
      <div class="table-wrapper">
        <!-- Filter Bar -->
        <div class="filter-bar">
          <label>Filtros:</label>
          <select v-model="filters.mes_ref" class="form-select" style="width:auto; min-width:160px;" @change="applyFilters">
            <option value="">Todos os meses</option>
            <option v-for="m in meses" :key="m" :value="m">{{ m }}</option>
          </select>
          <input v-model="filters.data_ini" type="date" class="form-input" style="width:auto;" @change="applyFilters" />
          <span style="color: var(--text-muted); font-size: 13px;">até</span>
          <input v-model="filters.data_fim" type="date" class="form-input" style="width:auto;" @change="applyFilters" />
          <button class="btn btn-secondary btn-sm" @click="clearFilters">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            Limpar
          </button>
        </div>

        <!-- Table -->
        <table>
          <thead>
            <tr>
              <th>Data</th>
              <th>Leitura (m³)</th>
              <th>Consumo (m³)</th>
              <th>Mês Ref.</th>
              <th>Status</th>
              <th style="text-align:right;">Ações</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="l in leituras.data" :key="l.id">
              <td>{{ formatDate(l.data) }}</td>
              <td style="font-weight:600;">{{ l.leitura }}</td>
              <td>{{ l.consumo ?? '—' }}</td>
              <td>{{ l.mes_ref ?? '—' }}</td>
              <td>
                <span v-if="l.status" class="badge" :class="statusBadgeClass(l.status)">
                  {{ statusIcon(l.status) }} {{ l.status }}
                </span>
                <span v-else class="badge badge-default">—</span>
              </td>
              <td style="text-align:right;">
                <div style="display:flex; gap:6px; justify-content:flex-end;">
                  <button class="btn btn-secondary btn-sm" @click="openEdit(l)" title="Editar">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                  </button>
                  <button class="btn btn-danger btn-sm" @click="confirmDelete(l)" title="Excluir">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                  </button>
                </div>
              </td>
            </tr>
            <tr v-if="!leituras.data.length">
              <td colspan="6">
                <div class="empty-state">
                  <div class="empty-icon">💧</div>
                  <h3>Nenhuma leitura encontrada</h3>
                  <p>Adicione sua primeira leitura do hidrômetro</p>
                </div>
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Pagination -->
        <div v-if="leituras.last_page > 1" class="pagination">
          <button class="page-link" :disabled="!leituras.prev_page_url" @click="goToPage(leituras.current_page - 1)">‹</button>
          <template v-for="p in leituras.last_page" :key="p">
            <button class="page-link" :class="{ active: p === leituras.current_page }" @click="goToPage(p)">{{ p }}</button>
          </template>
          <button class="page-link" :disabled="!leituras.next_page_url" @click="goToPage(leituras.current_page + 1)">›</button>
        </div>
      </div>
    </div>

    <!-- Modal: Create / Edit -->
    <div v-if="showModal" class="modal-overlay" @click.self="closeModal">
      <div class="modal">
        <div class="modal-header">
          <span class="modal-title">{{ editMode ? 'Editar Leitura' : 'Nova Leitura' }}</span>
          <button class="modal-close" @click="closeModal">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
        <form @submit.prevent="submitForm">
          <div class="modal-body">
            <div class="form-group">
              <label class="form-label" for="data">Data *</label>
              <input id="data" v-model="form.reading_date" type="date" class="form-input" required />
              <span v-if="form.errors.reading_date" class="form-error">{{ form.errors.reading_date }}</span>
            </div>
            <div class="form-group">
              <label class="form-label" for="leitura">Leitura (m³) *</label>
              <input id="leitura" v-model="form.leitura" type="number" step="0.001" min="0" class="form-input"
                placeholder="Ex: 1234.567" required />
              <span v-if="form.errors.leitura" class="form-error">{{ form.errors.leitura }}</span>
            </div>
            <div class="form-group">
              <label class="form-label" for="mes_ref">Mês de Referência <span style="color:var(--text-dim)">(opcional)</span></label>
              <select id="mes_ref" v-model="form.mes_ref" class="form-select">
                <option value="">— Selecione —</option>
                <option v-for="m in meses" :key="m" :value="m">{{ m }}</option>
              </select>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" @click="closeModal">Cancelar</button>
            <button type="submit" class="btn btn-primary" :disabled="form.processing">
              {{ form.processing ? 'Salvando...' : (editMode ? 'Salvar' : 'Cadastrar') }}
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Delete Confirm Modal -->
    <div v-if="deleteTarget" class="modal-overlay" @click.self="deleteTarget = null">
      <div class="modal" style="max-width:380px;">
        <div class="modal-header">
          <span class="modal-title">Confirmar Exclusão</span>
          <button class="modal-close" @click="deleteTarget = null">
            <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
          </button>
        </div>
        <div class="modal-body">
          <p style="color:var(--text-muted); font-size:14px;">
            Tem certeza que deseja excluir a leitura de <strong style="color:var(--text);">{{ formatDate(deleteTarget?.data) }}</strong>?
          </p>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" @click="deleteTarget = null">Cancelar</button>
          <button class="btn btn-danger" @click="deleteLeitura">Excluir</button>
        </div>
      </div>
    </div>

  </AppLayout>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { Link, router, useForm } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'

const props = defineProps({
  leituras: Object,
  filters: Object,
  meses: Array,
})

// Filters
const filters = reactive({
  mes_ref: props.filters?.mes_ref ?? '',
  data_ini: props.filters?.data_ini ?? '',
  data_fim: props.filters?.data_fim ?? '',
})

function applyFilters() {
  router.get(route('leituras.index'), {
    mes_ref: filters.mes_ref || null,
    data_ini: filters.data_ini || null,
    data_fim: filters.data_fim || null,
  }, { preserveState: true, replace: true })
}

function clearFilters() {
  filters.mes_ref = ''
  filters.data_ini = ''
  filters.data_fim = ''
  applyFilters()
}

function goToPage(page) {
  router.get(route('leituras.index'), { ...filters, page }, { preserveState: true })
}

// Modal state
const showModal = ref(false)
const editMode = ref(false)
const editId = ref(null)
const deleteTarget = ref(null)

const form = useForm({ reading_date: '', leitura: '', mes_ref: '' })

function openCreate() {
  editMode.value = false
  editId.value = null
  form.reset()
  form.reading_date = new Date().toISOString().split('T')[0]
  showModal.value = true
}

function openEdit(l) {
  editMode.value = true
  editId.value = l.id
  form.reading_date = l.data
  form.leitura = l.leitura
  form.mes_ref = l.mes_ref ?? ''
  showModal.value = true
}

function closeModal() {
  showModal.value = false
  form.clearErrors()
}

function submitForm() {
  if (editMode.value) {
    form.put(route('leituras.update', editId.value), {
      onSuccess: () => closeModal(),
    })
  } else {
    form.post(route('leituras.store'), {
      onSuccess: () => closeModal(),
    })
  }
}

function confirmDelete(l) {
  deleteTarget.value = l
}

function deleteLeitura() {
  router.delete(route('leituras.destroy', deleteTarget.value.id), {
    onSuccess: () => { deleteTarget.value = null },
  })
}

// Helpers
function formatDate(dateStr) {
  if (!dateStr) return '—'
  const datePart = dateStr.toString().substring(0, 10) // handles both YYYY-MM-DD and ISO timestamps
  const [y, m, d] = datePart.split('-')
  return `${d}/${m}/${y}`
}

function statusBadgeClass(status) {
  if (status === 'Muito Alto') return 'badge-muitoalto'
  if (status === 'Alto') return 'badge-alto'
  if (status === 'Normal') return 'badge-normal'
  return 'badge-default'
}

function statusIcon(status) {
  if (status === 'Muito Alto') return '🔴'
  if (status === 'Alto') return '🟡'
  if (status === 'Normal') return '🟢'
  return ''
}
</script>

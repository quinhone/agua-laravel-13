<template>
  <AppLayout>
    <div class="page-header">
      <div>
        <h1 class="page-title">Relatório</h1>
        <p class="page-subtitle">Gere relatórios em PDF do consumo de água</p>
      </div>
    </div>

    <div class="page-body">
      <div class="glass-card" style="max-width: 560px;">
        <h3 style="font-size:16px; font-weight:600; color:var(--text); margin-bottom:20px;">
          📋 Filtros do Relatório
        </h3>

        <form @submit.prevent="gerarPdf" style="display:flex; flex-direction:column; gap:18px;">
          <div class="form-group">
            <label class="form-label">Mês de Referência</label>
            <select v-model="filtros.mes_ref" class="form-select">
              <option value="">Todos os meses</option>
              <option v-for="m in meses" :key="m" :value="m">{{ m }}</option>
            </select>
          </div>

          <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;">
            <div class="form-group">
              <label class="form-label">Data inicial</label>
              <input v-model="filtros.data_ini" type="date" class="form-input" />
            </div>
            <div class="form-group">
              <label class="form-label">Data final</label>
              <input v-model="filtros.data_fim" type="date" class="form-input" />
            </div>
          </div>

          <div style="display:flex; gap:10px; margin-top:4px;">
            <button type="submit" class="btn btn-primary">
              <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
              Gerar PDF
            </button>
            <button type="button" class="btn btn-secondary" @click="limpar">Limpar</button>
          </div>
        </form>
      </div>

      <div class="glass-card" style="max-width:560px; margin-top:20px; background: rgba(0,180,216,0.05); border-color: rgba(0,180,216,0.2);">
        <h4 style="font-size:14px; font-weight:600; color:var(--accent); margin-bottom:8px;">ℹ️ Sobre o relatório</h4>
        <p style="font-size:13px; color:var(--text-muted); line-height:1.7;">
          O PDF gerado inclui todas as leituras do período selecionado, com data, leitura em m³, consumo calculado, mês de referência e status (Normal, Alto, Muito Alto). Sem filtros, todas as suas leituras são incluídas.
        </p>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { reactive } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'

defineProps({ meses: Array, filters: Object })

const filtros = reactive({ mes_ref: '', data_ini: '', data_fim: '' })

function gerarPdf() {
  const params = new URLSearchParams()
  if (filtros.mes_ref) params.append('mes_ref', filtros.mes_ref)
  if (filtros.data_ini) params.append('data_ini', filtros.data_ini)
  if (filtros.data_fim) params.append('data_fim', filtros.data_fim)
  const url = route('relatorio.pdf') + (params.toString() ? '?' + params.toString() : '')
  window.open(url, '_blank')
}

function limpar() {
  filtros.mes_ref = ''
  filtros.data_ini = ''
  filtros.data_fim = ''
}
</script>

<template>
  <AppLayout>
    <div class="page-header">
      <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Visão geral do consumo de água</p>
      </div>
      <Link :href="route('leituras.index')" class="btn btn-primary">
        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nova Leitura
      </Link>
    </div>

    <div class="page-body">
      <!-- Stats -->
      <div class="stat-grid">
        <div class="stat-card">
          <div class="stat-icon">💧</div>
          <div class="stat-label">Último Consumo</div>
          <div class="stat-value">{{ stats.consumoHoje }} <span class="stat-unit">m³</span></div>
          <span class="badge" :class="statusBadgeClass(stats.statusUltimo)">{{ stats.statusUltimo }}</span>
        </div>

        <div class="stat-card">
          <div class="stat-icon">📈</div>
          <div class="stat-label">Média Diária (mês)</div>
          <div class="stat-value">{{ stats.mediaDiaria }} <span class="stat-unit">m³</span></div>
        </div>

        <div class="stat-card">
          <div class="stat-icon">🗓️</div>
          <div class="stat-label">Total do Mês</div>
          <div class="stat-value">{{ stats.totalMes }} <span class="stat-unit">m³</span></div>
        </div>
      </div>

      <!-- Chart -->
      <div class="chart-container">
        <div class="chart-title">📊 Consumo – Últimos 30 dias</div>
        <div style="position: relative; height: 300px;">
          <canvas ref="chartRef"></canvas>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import AppLayout from '@/Layouts/AppLayout.vue'
import { Chart, registerables } from 'chart.js'

Chart.register(...registerables)

const props = defineProps({
  stats: Object,
  chartData: Array,
})

const chartRef = ref(null)

function statusBadgeClass(status) {
  if (status === 'Muito Alto') return 'badge badge-muitoalto'
  if (status === 'Alto') return 'badge badge-alto'
  if (status === 'Normal') return 'badge badge-normal'
  return 'badge badge-default'
}

onMounted(() => {
  if (!chartRef.value || !props.chartData?.length) return

  new Chart(chartRef.value, {
    type: 'bar',
    data: {
      labels: props.chartData.map(d => d.label),
      datasets: [{
        label: 'Consumo (m³)',
        data: props.chartData.map(d => d.consumo),
        backgroundColor: (ctx) => {
          const v = ctx.raw
          if (v > 1.5) return 'rgba(239,68,68,0.7)'
          if (v > 0.8) return 'rgba(245,158,11,0.7)'
          return 'rgba(0,180,216,0.7)'
        },
        borderColor: (ctx) => {
          const v = ctx.raw
          if (v > 1.5) return 'rgba(239,68,68,1)'
          if (v > 0.8) return 'rgba(245,158,11,1)'
          return 'rgba(0,180,216,1)'
        },
        borderWidth: 1,
        borderRadius: 6,
        borderSkipped: false,
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          backgroundColor: '#1a2540',
          titleColor: '#94a3b8',
          bodyColor: '#e2e8f0',
          borderColor: 'rgba(255,255,255,0.07)',
          borderWidth: 1,
          callbacks: {
            label: ctx => ` ${ctx.raw} m³`,
          }
        }
      },
      scales: {
        x: {
          grid: { color: 'rgba(255,255,255,0.04)' },
          ticks: { color: '#64748b', font: { size: 11 } },
        },
        y: {
          grid: { color: 'rgba(255,255,255,0.04)' },
          ticks: { color: '#64748b', font: { size: 11 }, callback: v => `${v} m³` },
          beginAtZero: true,
        }
      }
    }
  })
})
</script>

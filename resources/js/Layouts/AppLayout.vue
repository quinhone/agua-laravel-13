<template>
  <div class="app-layout">
    <!-- Mobile Toggle -->
    <button class="mobile-toggle" @click="sidebarOpen = true" aria-label="Menu">
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>

    <!-- Sidebar Backdrop -->
    <div class="sidebar-backdrop" :class="{ show: sidebarOpen }" @click="sidebarOpen = false"></div>

    <!-- Sidebar -->
    <aside class="sidebar" :class="{ open: sidebarOpen }">
      <Link :href="route('dashboard')" class="sidebar-logo">
        <div class="logo-icon">💧</div>
        <div class="logo-text">Agua<span>Track</span></div>
      </Link>

      <nav class="sidebar-nav">
        <Link :href="route('dashboard')" class="nav-item" :class="{ active: $page.url === '/dashboard' }" @click="sidebarOpen = false">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
          Dashboard
        </Link>

        <Link :href="route('leituras.index')" class="nav-item" :class="{ active: $page.url.startsWith('/leituras') }" @click="sidebarOpen = false">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/></svg>
          Leituras
        </Link>

        <Link :href="route('relatorio.index')" class="nav-item" :class="{ active: $page.url.startsWith('/relatorio') }" @click="sidebarOpen = false">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          Relatório
        </Link>
      </nav>

      <div class="sidebar-user">
        <div class="user-avatar">{{ userInitials }}</div>
        <div class="user-info">
          <div class="user-name">{{ $page.props.auth.user?.name }}</div>
          <div class="user-email">{{ $page.props.auth.user?.email }}</div>
        </div>
        <button class="logout-btn" @click="logout" title="Sair">
          <svg fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
        </button>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
      <!-- Flash Messages -->
      <div v-if="$page.props.flash?.success" class="alert alert-success" style="margin: 20px 32px 0;">
        ✅ {{ $page.props.flash.success }}
      </div>
      <div v-if="$page.props.flash?.error" class="alert alert-error" style="margin: 20px 32px 0;">
        ❌ {{ $page.props.flash.error }}
      </div>
      <slot />
    </main>
  </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'

const sidebarOpen = ref(false)
const page = usePage()

const userInitials = computed(() => {
  const name = page.props.auth?.user?.name || ''
  return name.split(' ').slice(0,2).map(n => n[0]).join('').toUpperCase()
})

function logout() {
  router.post(route('logout'))
}
</script>

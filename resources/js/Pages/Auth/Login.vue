<template>
  <div class="auth-layout">
    <div class="auth-card">
      <div class="auth-logo">
        <div class="logo-icon">💧</div>
        <div class="logo-text">Agua<span>Track</span></div>
      </div>

      <h2 class="auth-title">Bem-vindo de volta</h2>
      <p class="auth-subtitle">Entre na sua conta para acessar o sistema</p>

      <div v-if="status" class="alert alert-success">{{ status }}</div>

      <form class="auth-form" @submit.prevent="submit">
        <div class="form-group">
          <label class="form-label" for="email">E-mail</label>
          <input id="email" v-model="form.email" type="email" class="form-input"
            placeholder="seu@email.com" autocomplete="username" required autofocus />
          <span v-if="form.errors.email" class="form-error">{{ form.errors.email }}</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="password">Senha</label>
          <input id="password" v-model="form.password" type="password" class="form-input"
            placeholder="••••••••" autocomplete="current-password" required />
          <span v-if="form.errors.password" class="form-error">{{ form.errors.password }}</span>
        </div>

        <button type="submit" class="btn btn-primary" :disabled="form.processing" style="width:100%; justify-content:center;">
          <svg v-if="form.processing" style="animation:spin 1s linear infinite; width:16px; height:16px;" viewBox="0 0 24 24" fill="none" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 12a8 8 0 018-8v4"/></svg>
          {{ form.processing ? 'Entrando...' : 'Entrar' }}
        </button>
      </form>

      <div class="auth-footer">
        Não tem conta? <Link :href="route('register')">Cadastre-se</Link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'

defineProps({ status: String })

const form = useForm({
  email: '',
  password: '',
  remember: false,
})

function submit() {
  form.post(route('login'), {
    onFinish: () => form.reset('password'),
  })
}
</script>

<style scoped>
@keyframes spin { to { transform: rotate(360deg); } }
</style>

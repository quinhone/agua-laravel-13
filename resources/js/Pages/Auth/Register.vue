<template>
  <div class="auth-layout">
    <div class="auth-card">
      <div class="auth-logo">
        <div class="logo-icon">💧</div>
        <div class="logo-text">Agua<span>Track</span></div>
      </div>

      <h2 class="auth-title">Criar conta</h2>
      <p class="auth-subtitle">Preencha os dados para se cadastrar</p>

      <form class="auth-form" @submit.prevent="submit">
        <div class="form-group">
          <label class="form-label" for="name">Nome</label>
          <input id="name" v-model="form.name" type="text" class="form-input"
            placeholder="Seu nome completo" required autofocus autocomplete="name" />
          <span v-if="form.errors.name" class="form-error">{{ form.errors.name }}</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="email">E-mail</label>
          <input id="email" v-model="form.email" type="email" class="form-input"
            placeholder="seu@email.com" required autocomplete="username" />
          <span v-if="form.errors.email" class="form-error">{{ form.errors.email }}</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="password">Senha</label>
          <input id="password" v-model="form.password" type="password" class="form-input"
            placeholder="Mínimo 8 caracteres" required autocomplete="new-password" />
          <span v-if="form.errors.password" class="form-error">{{ form.errors.password }}</span>
        </div>

        <div class="form-group">
          <label class="form-label" for="password_confirmation">Confirmar Senha</label>
          <input id="password_confirmation" v-model="form.password_confirmation" type="password"
            class="form-input" placeholder="Repita a senha" required autocomplete="new-password" />
        </div>

        <button type="submit" class="btn btn-primary" :disabled="form.processing" style="width:100%; justify-content:center;">
          {{ form.processing ? 'Cadastrando...' : 'Criar Conta' }}
        </button>
      </form>

      <div class="auth-footer">
        Já tem conta? <Link :href="route('login')">Entrar</Link>
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link, useForm } from '@inertiajs/vue3'

const form = useForm({
  name: '',
  email: '',
  password: '',
  password_confirmation: '',
})

function submit() {
  form.post(route('register'), {
    onFinish: () => form.reset('password', 'password_confirmation'),
  })
}
</script>

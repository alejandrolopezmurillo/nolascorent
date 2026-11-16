@php
    $assistantNumber = preg_replace('/\D+/', '', (string) config('services.kapso.assistant_number'));
@endphp

{{--
    Floating assistant: asks for the portal access code and opens the WhatsApp bot with it,
    so the bot answers with the tenant's leases and pending payments.
--}}
<div x-data="whatsAppAssistant('{{ $assistantNumber }}')" x-init="init()" class="nr-assistant" x-cloak>
    <div class="nr-assistant-bubble" x-show="showGreeting && ! open" x-transition.opacity>
        <button type="button" class="nr-assistant-bubble-close" @click="showGreeting = false" :aria-label="isEs() ? 'Cerrar' : 'Close'">&times;</button>
        <button type="button" class="nr-assistant-bubble-text" @click="openPanel()">
            <strong x-text="isEs() ? '¡Hola! Soy tu asistente' : 'Hi! I\'m your assistant'">¡Hola! Soy tu asistente</strong>
            <span x-text="isEs() ? 'Consulta tu contrato y pagos por WhatsApp' : 'Check your lease and payments on WhatsApp'">Consulta tu contrato y pagos por WhatsApp</span>
        </button>
    </div>

    <div class="nr-assistant-panel" x-show="open" x-transition role="dialog" aria-modal="false" :aria-label="isEs() ? 'Asistente' : 'Assistant'" @keydown.escape.window="open = false">
        <div class="nr-assistant-head">
            <div class="nr-assistant-avatar is-small">@include('components.partials.assistant-mascot')</div>
            <div class="flex-1 min-w-0">
                <div class="nr-assistant-title" x-text="isEs() ? 'Asistente Nolascorent' : 'Nolascorent Assistant'">Asistente Nolascorent</div>
                <div class="nr-assistant-status"><span></span><span x-text="isEs() ? 'En línea por WhatsApp' : 'Online on WhatsApp'">En línea por WhatsApp</span></div>
            </div>
            <button type="button" class="nr-assistant-close" @click="open = false" :aria-label="isEs() ? 'Cerrar' : 'Close'">&times;</button>
        </div>

        <div class="nr-assistant-body">
            <div class="nr-assistant-msg">
                <span x-text="isEs() ? '¡Hola! Soy tu asistente. Escribe tu código de acceso al portal y te llevo a WhatsApp para mostrarte tus contratos y pagos pendientes.' : 'Hi! I\'m your assistant. Enter your portal access code and I\'ll take you to WhatsApp to show your leases and pending payments.'">¡Hola! Soy tu asistente.</span>
            </div>

            <form @submit.prevent="send()" class="nr-assistant-form">
                <label for="nr-assistant-code" class="nr-assistant-label" x-text="isEs() ? 'Código de acceso al portal' : 'Portal access code'">Código de acceso al portal</label>
                <input id="nr-assistant-code" x-ref="code" x-model="code" type="text" autocomplete="off" autocapitalize="characters" maxlength="64"
                       class="nr-assistant-input" :placeholder="isEs() ? 'Ej. ELENA-7K42' : 'e.g. ELENA-7K42'" @input="error = ''">
                <p class="nr-assistant-error" x-show="error" x-text="error"></p>
                <button type="submit" class="nr-assistant-send">
                    <svg viewBox="0 0 32 32" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M16 3a13 13 0 0 0-11.2 19.6L3 29l6.6-1.7A13 13 0 1 0 16 3Zm0 23.6c-2 0-4-.6-5.7-1.6l-.4-.2-3.9 1 1-3.8-.3-.4A10.6 10.6 0 1 1 16 26.6Zm5.8-7.9c-.3-.2-1.9-.9-2.2-1-.3-.1-.5-.2-.7.2l-1 1.2c-.2.2-.4.2-.7.1a8.7 8.7 0 0 1-4.3-3.8c-.3-.6.3-.5.9-1.7.1-.2 0-.4 0-.6l-1-2.4c-.3-.6-.5-.5-.7-.5h-.6a1.2 1.2 0 0 0-.9.4 3.6 3.6 0 0 0-1.1 2.7 6.3 6.3 0 0 0 1.3 3.3 14.4 14.4 0 0 0 5.5 4.9c2 .9 2.8 1 3.9.8a3.3 3.3 0 0 0 2.1-1.5 2.7 2.7 0 0 0 .2-1.5c-.1-.2-.3-.3-.6-.4Z"/></svg>
                    <span x-text="isEs() ? 'Continuar en WhatsApp' : 'Continue on WhatsApp'">Continuar en WhatsApp</span>
                </button>
            </form>

            <button type="button" class="nr-assistant-link" @click="sendGreeting()" x-text="isEs() ? '¿No tienes tu código? Escríbenos por WhatsApp' : 'No code? Message us on WhatsApp'">¿No tienes tu código? Escríbenos por WhatsApp</button>
        </div>
    </div>

    <button type="button" class="nr-assistant-launcher" @click="open ? open = false : openPanel()" :aria-expanded="open.toString()" :aria-label="isEs() ? 'Abrir asistente' : 'Open assistant'">
        <span class="nr-assistant-avatar">@include('components.partials.assistant-mascot')</span>
    </button>
</div>

<style>
    [x-cloak] { display: none !important; }
    .nr-assistant { position: fixed; right: 20px; bottom: 20px; z-index: 45; display: flex; flex-direction: column; align-items: flex-end; gap: 10px; font-family: inherit; }
    .nr-assistant-launcher { width: 64px; height: 64px; border-radius: 999px; border: 0; padding: 0; background: linear-gradient(135deg, #4f46e5, #7c3aed); box-shadow: 0 12px 28px rgba(79, 70, 229, 0.35); cursor: pointer; transition: transform .2s ease; animation: nr-assistant-float 3.2s ease-in-out infinite; }
    .nr-assistant-launcher:hover { transform: scale(1.06); }
    .nr-assistant-launcher:focus-visible, .nr-assistant button:focus-visible, .nr-assistant-input:focus-visible { outline: 3px solid #a5b4fc; outline-offset: 2px; }
    .nr-assistant-avatar { display: block; width: 100%; height: 100%; }
    .nr-assistant-avatar.is-small { width: 40px; height: 40px; flex-shrink: 0; border-radius: 999px; background: linear-gradient(135deg, #4f46e5, #7c3aed); }
    .nr-assistant-avatar svg { width: 100%; height: 100%; display: block; }
    .nr-assistant-bubble { position: relative; max-width: 240px; background: #fff; border: 1px solid #e2e8f0; border-radius: 16px 16px 4px 16px; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.12); }
    .nr-assistant-bubble-text { display: flex; flex-direction: column; gap: 2px; text-align: left; background: none; border: 0; padding: 12px 30px 12px 14px; cursor: pointer; color: #0f172a; font-size: 0.85rem; line-height: 1.35; }
    .nr-assistant-bubble-text span { color: #64748b; font-size: 0.78rem; }
    .nr-assistant-bubble-close, .nr-assistant-close { position: absolute; top: 4px; right: 6px; border: 0; background: none; color: #94a3b8; font-size: 1.2rem; line-height: 1; cursor: pointer; padding: 4px; }
    .nr-assistant-panel { width: min(340px, calc(100vw - 32px)); background: #fff; border: 1px solid #e2e8f0; border-radius: 18px; box-shadow: 0 20px 50px rgba(15, 23, 42, 0.2); overflow: hidden; }
    .nr-assistant-head { position: relative; display: flex; align-items: center; gap: 10px; padding: 14px 40px 14px 14px; background: #0f172a; color: #fff; }
    .nr-assistant-head .nr-assistant-close { top: 50%; transform: translateY(-50%); right: 10px; color: #cbd5e1; }
    .nr-assistant-title { font-weight: 700; font-size: 0.92rem; }
    .nr-assistant-status { display: flex; align-items: center; gap: 6px; font-size: 0.74rem; color: #cbd5e1; }
    .nr-assistant-status span:first-child { width: 8px; height: 8px; border-radius: 999px; background: #22c55e; }
    .nr-assistant-body { padding: 14px; display: flex; flex-direction: column; gap: 12px; background: #f8fafc; }
    .nr-assistant-msg { background: #fff; border: 1px solid #e2e8f0; border-radius: 4px 14px 14px 14px; padding: 10px 12px; font-size: 0.85rem; color: #334155; line-height: 1.45; }
    .nr-assistant-form { display: flex; flex-direction: column; gap: 6px; }
    .nr-assistant-label { font-size: 0.76rem; font-weight: 600; color: #475569; }
    .nr-assistant-input { width: 100%; border: 1px solid #cbd5e1; border-radius: 10px; padding: 10px 12px; font-size: 0.95rem; letter-spacing: 0.04em; background: #fff; color: #0f172a; }
    .nr-assistant-input:focus { border-color: #6366f1; outline: none; box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2); }
    .nr-assistant-error { margin: 0; font-size: 0.76rem; color: #dc2626; }
    .nr-assistant-send { margin-top: 4px; display: inline-flex; align-items: center; justify-content: center; gap: 8px; border: 0; border-radius: 10px; padding: 10px 14px; background: #16a34a; color: #fff; font-weight: 700; font-size: 0.88rem; cursor: pointer; }
    .nr-assistant-send:hover { background: #15803d; }
    .nr-assistant-link { border: 0; background: none; color: #4f46e5; font-size: 0.78rem; font-weight: 600; cursor: pointer; padding: 0; text-align: center; }
    @keyframes nr-assistant-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-5px); } }
    @media (prefers-reduced-motion: reduce) { .nr-assistant-launcher { animation: none; } }
    @media (max-width: 1023.98px) { .nr-assistant { right: 14px; bottom: calc(76px + env(safe-area-inset-bottom, 0px)); } .nr-assistant-launcher { width: 56px; height: 56px; } }
</style>

<script>
    function whatsAppAssistant(number) {
        return {
            open: false,
            showGreeting: false,
            code: '',
            error: '',
            init() {
                setTimeout(() => { this.showGreeting = true; }, 1200);
            },
            isEs() {
                const lang = typeof this.lang === 'string' ? this.lang : (localStorage.getItem('nolascorent_lang') || 'es');
                return lang !== 'en';
            },
            openPanel() {
                this.open = true;
                this.showGreeting = false;
                this.$nextTick(() => this.$refs.code && this.$refs.code.focus());
            },
            send() {
                const code = this.code.replace(/\s+/g, '');
                if (code === '') {
                    this.error = this.isEs() ? 'Escribe tu código de acceso al portal.' : 'Enter your portal access code.';
                    return;
                }
                this.openWhatsApp(code);
            },
            sendGreeting() {
                this.openWhatsApp(this.isEs() ? 'Hola' : 'Hello');
            },
            openWhatsApp(text) {
                window.open('https://wa.me/' + number + '?text=' + encodeURIComponent(text), '_blank', 'noopener');
            },
        };
    }
</script>

<div x-data="{ toasts: [] }"
     x-init="
       $el.addEventListener('show-toast', e => {
         toasts.push({ id: Date.now(), message: e.detail.message, type: e.detail.type });
         setTimeout(() => toasts.shift(), 3500);
       });
     "
     class="fixed top-5 right-5 space-y-2 z-50">
  <template x-for="toast in toasts" :key="toast.id">
    <div :class="{
      'toast-success': toast.type==='success',
      'toast-error': toast.type==='error',
      'toast-info': toast.type==='info'
    }" class="toast" x-text="toast.message"></div>
  </template>
</div>

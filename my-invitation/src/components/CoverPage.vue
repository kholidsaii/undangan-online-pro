<script setup>
// Menerima data dari Invitation.vue (Parent)
defineProps({
  inviteData: Object,
  guestName: String,
  isOpened: Boolean
})

// Mendaftarkan aksi ke Parent (saat tombol ditekan)
defineEmits(['open-invite'])
</script>

<template>
  <Transition name="slide-up">
    <section v-if="!isOpened" class="absolute inset-0 z-50 flex flex-col items-center justify-center bg-[#fdfbf7] p-8 text-center">
      <div class="bg-white w-full max-w-[320px] rounded-t-full border-[1px] border-gray-300 shadow-xl p-10 pt-20 pb-16 relative">
        <p class="text-[10px] tracking-[0.4em] text-gray-400 uppercase mb-6">The Wedding Of</p>
        <h1 class="font-serif text-4xl text-gray-800 mb-6 leading-tight">
          {{ inviteData.groomNick }} <br> <span class="font-wedding text-4xl text-amber-600">&</span> <br> {{ inviteData.brideNick }}
        </h1>
        <div class="w-12 h-[1px] bg-gray-300 mx-auto mb-10"></div>
        <p class="text-[11px] text-gray-400 italic mb-3">Kepada Yth. Bapak/Ibu/Saudara/i</p>
        <div class="font-bold text-gray-800 text-sm mb-10 px-4 py-2 bg-gray-50 rounded-lg inline-block shadow-inner border border-gray-100">
          {{ guestName }}
        </div>
        <button @click="$emit('open-invite')" class="w-full bg-[#333] text-white py-3 rounded-full text-[10px] font-bold tracking-[0.2em] uppercase hover:bg-black transition-all">
          Buka Undangan
        </button>
      </div>
    </section>
  </Transition>
</template>
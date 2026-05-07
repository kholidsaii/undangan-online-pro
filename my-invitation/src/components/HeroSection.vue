<script setup>
defineProps({
  inviteData: Object,
  timeLeft: Object
})
</script>

<template>
  <header class="h-screen relative flex flex-col items-center justify-center text-center text-white overflow-hidden">
    <div class="absolute inset-0 z-0">
      <img :src="inviteData.coverPhoto" class="w-full h-full object-cover brightness-[0.4]">
    </div>
    
    <div class="relative z-10 w-full px-6 flex flex-col items-center mt-20">
      <p class="text-[10px] tracking-[0.3em] uppercase mb-4 opacity-80">The Wedding Of</p>
      <h1 class="font-serif text-5xl tracking-widest mb-8">{{ inviteData.groomNick }} & {{ inviteData.brideNick }}</h1>
      <p class="text-[9px] tracking-[0.4em] uppercase mb-10 opacity-80">Save The Date | {{ inviteData.dateFormatted }}</p>
      
      <div class="flex justify-center gap-6 text-center">
        <div>
          <span class="block text-2xl font-light">{{ timeLeft.days }}</span>
          <span class="text-[9px] font-bold opacity-60 mt-1 block">Hari</span>
        </div>
        <div>
          <span class="block text-2xl font-light">{{ timeLeft.hours }}</span>
          <span class="text-[9px] font-bold opacity-60 mt-1 block">Jam</span>
        </div>
        <div>
          <span class="block text-2xl font-light">{{ timeLeft.minutes }}</span>
          <span class="text-[9px] font-bold opacity-60 mt-1 block">Menit</span>
        </div>
        <div>
          <span class="block text-2xl font-light">{{ timeLeft.seconds }}</span>
          <span class="text-[9px] font-bold opacity-60 mt-1 block">Detik</span>
        </div>
      </div>
    </div>
  </header>
</template>
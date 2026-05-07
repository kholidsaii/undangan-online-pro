<script setup>
defineProps({
  inviteData: Object
})
</script>

<template>
  <footer class="relative text-center text-white py-24">
    <div class="absolute inset-0 z-0">
      <img :src="inviteData.coverPhoto" class="w-full h-full object-cover brightness-[0.35]">
    </div>
    <div class="relative z-10 px-8">
      <h2 class="font-wedding text-5xl mb-6">Terima kasih</h2>
      <p class="text-xs opacity-80 leading-relaxed mb-10">Merupakan suatu kebahagiaan dan kehormatan bagi kami, apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan do'a restu kepada kami.</p>
      <p class="text-[9px] tracking-widest uppercase mb-2 opacity-60 font-bold">Kami yang berbahagia</p>
      <h3 class="font-serif text-3xl">{{ inviteData.groomNick }} & {{ inviteData.brideNick }}</h3>
    </div>
  </footer>
</template>
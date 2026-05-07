<script setup>
defineProps({
  inviteData: Object
})
</script>

<template>
  <div>
    <section class="relative py-20 text-center text-white">
      <div class="absolute inset-0 z-0">
         <img :src="inviteData.coverPhoto" class="w-full h-full object-cover brightness-[0.3]">
      </div>
      <div class="relative z-10 px-8">
        <h2 class="font-serif text-3xl mb-4">Live Streaming</h2>
        <p class="text-xs opacity-80 leading-relaxed mb-6">Kami mengundang Bapak/Ibu/Saudara/i untuk menyaksikan pernikahan kami secara virtual yang disiarkan langsung melalui media sosial di bawah ini.</p>
        <p class="text-xs font-bold mb-1">{{ inviteData.streaming.date }}</p>
        <p class="text-xs mb-8">Pukul : {{ inviteData.streaming.time }}</p>
        <a :href="inviteData.streaming.link" target="_blank" class="inline-block bg-white/20 backdrop-blur border border-white/40 text-white text-[10px] px-6 py-3 rounded-full font-bold uppercase tracking-widest hover:bg-white hover:text-black transition-all">
          Klik Disini &rarr;
        </a>
      </div>
    </section>

    <section class="bg-white py-20 px-8 text-center">
      <h2 class="font-serif text-3xl italic mb-12 text-gray-800">Our Love Story</h2>
      <div class="space-y-10">
        <div v-for="(story, idx) in inviteData.loveStory" :key="idx">
          <h3 class="text-sm font-bold text-gray-800 mb-3">{{ story.title }}</h3>
          <p class="text-xs text-gray-500 leading-relaxed">{{ story.text }}</p>
        </div>
      </div>
    </section>

    <section class="bg-[#f8f8f8] py-20 px-6">
      <div class="text-right mb-8">
         <h2 class="font-serif text-4xl text-gray-800">Gallery</h2>
         <p class="font-wedding text-3xl text-gray-500 -mt-2">Our Moment</p>
      </div>
      <div class="grid grid-cols-2 gap-3">
        <img v-for="(img, idx) in inviteData.gallery" :key="idx" :src="img" class="w-full h-56 object-cover rounded-xl shadow-sm">
      </div>
    </section>
  </div>
</template>
<script setup>
defineProps({
  inviteData: Object
})
</script>

<template>
  <section class="py-16 px-6 -mt-10 relative z-20">
    <div class="bg-white rounded-2xl shadow-[0_10px_40px_rgba(0,0,0,0.08)] flex flex-col overflow-hidden">
      <img :src="inviteData.coverPhoto" class="h-52 w-full object-cover rounded-tl-[4rem]">
      <div class="flex">
        <div class="flex-1 p-6">
          <div class="flex items-center gap-4 mb-4">
            <span class="text-6xl font-serif text-gray-700">{{ inviteData.reception.dateLarge }}</span>
            <div class="flex flex-col text-[11px] font-bold text-gray-500 uppercase tracking-widest leading-relaxed">
              <span>{{ inviteData.reception.day }}</span>
              <span>{{ inviteData.reception.month }}</span>
              <span>{{ inviteData.reception.year }}</span>
            </div>
          </div>
          <div class="h-[1px] w-full bg-gray-200 mb-4"></div>
          <p class="text-[10px] text-gray-500 mb-6 font-bold"><i class="far fa-clock mr-1"></i> {{ inviteData.reception.time }}</p>
          <p class="text-[11px] font-bold text-gray-700">Lokasi Acara</p>
          <p class="text-[10px] text-gray-500 mb-4 mt-1">{{ inviteData.reception.location }}</p>
          <a :href="inviteData.reception.mapLink" target="_blank" class="inline-block bg-gray-500 text-white text-[9px] px-5 py-2 rounded-full font-bold uppercase tracking-widest">
            Google Maps
          </a>
        </div>
        <div class="w-16 bg-[#4f504e] text-white flex items-center justify-center">
          <span class="font-serif text-2xl tracking-widest -rotate-90 whitespace-nowrap">Resepsi</span>
        </div>
      </div>
    </div>
  </section>
</template>
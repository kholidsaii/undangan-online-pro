<script setup>
</script>

<template>
  <section class="bg-white py-20 px-6">
    <h2 class="font-sans text-sm font-bold text-center text-gray-700 mb-6">1 Comment</h2>
    
    <div class="flex gap-4 mb-6">
      <div class="flex-1 bg-green-100 text-green-700 py-4 rounded-xl text-center border border-green-200">
        <span class="block text-2xl font-black mb-1">1</span>
        <span class="text-[10px] uppercase tracking-wider font-bold">Hadir</span>
      </div>
      <div class="flex-1 bg-red-100 text-red-700 py-4 rounded-xl text-center border border-red-200">
        <span class="block text-2xl font-black mb-1">0</span>
        <span class="text-[10px] uppercase tracking-wider font-bold">Tidak Hadir</span>
      </div>
    </div>

    <form class="space-y-4 mb-10" @submit.prevent>
      <input type="text" placeholder="Nama" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-xs outline-none focus:border-gray-400">
      <textarea placeholder="Ucapan" rows="3" class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-xs outline-none focus:border-gray-400"></textarea>
      <select class="w-full bg-gray-50 border border-gray-200 rounded-lg p-3 text-xs outline-none text-gray-500">
        <option>Konfirmasi Kehadiran</option>
        <option>Hadir</option>
        <option>Tidak Hadir</option>
      </select>
      <button class="w-full bg-gradient-to-b from-gray-600 to-gray-800 text-white py-3 rounded-lg text-xs font-bold uppercase tracking-widest shadow-md">Kirim</button>
    </form>

    <div class="border-t pt-6">
      <div class="mb-4">
        <div class="flex items-center gap-2 mb-1">
          <span class="font-bold text-xs text-gray-800">Alifia</span>
          <i class="fas fa-check-circle text-green-500 text-[10px]"></i>
        </div>
        <p class="text-xs text-gray-600 mb-1">Happy Wedding Habib & Adiba ✨</p>
        <p class="text-[9px] text-gray-400">1 menit lalu &nbsp; <span class="font-bold cursor-pointer">Reply</span></p>
      </div>
    </div>
  </section>
</template>
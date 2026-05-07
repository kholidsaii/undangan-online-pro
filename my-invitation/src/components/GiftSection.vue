<script setup>
defineProps({
  inviteData: Object
})

const copyText = (text) => {
  navigator.clipboard.writeText(text)
  alert('Berhasil disalin!')
}
</script>

<template>
  <section class="bg-gray-200 py-20 px-6 bg-gradient-to-b from-[#f8f8f8] to-[#e6e6e6]">
    <h2 class="font-serif text-3xl text-center text-gray-800 mb-4">Wedding Gift</h2>
    <p class="text-xs text-gray-500 text-center mb-10 leading-relaxed px-4">Bagi Bapak/Ibu/Saudara/i yang ingin mengirimkan hadiah pernikahan dapat melalui virtual account atau e-wallet di bawah ini:</p>
    
    <div class="space-y-4">
      <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative">
        <img src="https://upload.wikimedia.org/wikipedia/commons/5/5c/Bank_Central_Asia.svg" class="h-6 absolute top-6 right-6 opacity-80" alt="BCA">
        <i class="fas fa-microchip text-3xl text-yellow-500 mb-6 opacity-60"></i>
        <p class="font-mono text-xl tracking-widest text-gray-700 mb-1">{{ inviteData.gifts.bca }}</p>
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ inviteData.gifts.bcaName }}</p>
        <button @click="copyText(inviteData.gifts.bca)" class="absolute bottom-6 right-6 bg-gray-100 text-gray-600 text-[10px] px-3 py-1.5 rounded uppercase font-bold flex items-center gap-1 hover:bg-gray-200">
          <i class="fas fa-copy"></i> Copy
        </button>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 relative">
        <h4 class="absolute top-6 right-6 font-black text-blue-500 italic text-lg tracking-tighter">DANA</h4>
        <i class="fas fa-microchip text-3xl text-yellow-500 mb-6 opacity-60"></i>
        <p class="font-mono text-xl tracking-widest text-gray-700 mb-1">{{ inviteData.gifts.dana }}</p>
        <p class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">{{ inviteData.gifts.danaName }}</p>
        <button @click="copyText(inviteData.gifts.dana)" class="absolute bottom-6 right-6 bg-gray-100 text-gray-600 text-[10px] px-3 py-1.5 rounded uppercase font-bold flex items-center gap-1 hover:bg-gray-200">
          <i class="fas fa-copy"></i> Copy
        </button>
      </div>

      <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 text-center">
        <i class="fas fa-gift text-2xl text-gray-400 mb-3"></i>
        <h4 class="font-bold text-sm text-gray-700 mb-3">Kirim Hadiah</h4>
        <p class="text-xs text-gray-500 leading-relaxed">Nama Penerima : {{ inviteData.gifts.receiver }}<br>No. HP : {{ inviteData.gifts.phone }}<br>Alamat : {{ inviteData.gifts.address }}</p>
      </div>
    </div>
  </section>
</template>
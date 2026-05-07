<script setup>
import { ref, watch } from 'vue'

const defaultData = {
  groomNick: 'HABIB', brideNick: 'ADIBA',
  groomFull: 'Habib Yulianto', brideFull: 'Adiba Putri',
  dateFormatted: '26 . 04 . 2026', dateTarget: '2026-04-26',
  coverPhoto: 'https://images.unsplash.com/photo-1606800052052-a08af7148866?auto=format&fit=crop&q=80',
  gallery: [
    'https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&fit=crop&q=80',
    'https://images.unsplash.com/photo-1519225421980-715cb0215aed?auto=format&fit=crop&q=80',
    'https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&q=80',
    'https://images.unsplash.com/photo-1511895426328-dc8714191300?auto=format&fit=crop&q=80'
  ],
  reception: { dateLarge: '21', day: 'Minggu', month: 'April', year: '2026', time: '10.00 WIB - Selesai', location: 'Kediaman Mempelai Wanita', mapLink: '#' },
  streaming: { date: 'Minggu, 26 April 2026', time: '10.00 WIB', link: '#' },
  loveStory: [
    { title: 'Awal Bertemu', text: 'Tidak ada yang spesial dalam cerita kami. Tapi kami sangat spesial untuk satu sama lain...' },
    { title: 'Lamaran', text: 'Berawal dari teman kuliah yang bersama-sama memperjuangkan S1 Teknik Sipil...' },
    { title: 'Menikah', text: 'Kami bisa melakukan acara resepsi yang insyAllah diadakan pada Minggu, 26 April 2026.' }
  ],
  gifts: { bca: '1234567890', bcaName: 'HABIB', dana: '081234567890', danaName: 'HABIB', address: 'Kec. Wates, Kab. Kediri', receiver: 'Habib Yulianto', phone: '081234567890' },
  musicUrl: 'https://www.bensound.com/bensound-music/bensound-love.mp3'
}

const inviteData = ref(JSON.parse(localStorage.getItem('wedding_data')) || defaultData)

// Menyimpan ke LocalStorage otomatis saat diketik
watch(inviteData, (val) => localStorage.setItem('wedding_data', JSON.stringify(val)), { deep: true })

const targetGuest = ref('')
const generatedLink = ref('')
const generateLink = () => {
  generatedLink.value = `${window.location.origin}/?to=${encodeURIComponent(targetGuest.value)}`
}
</script>

<template>
  <div class="min-h-screen bg-gray-50 p-8 font-sans pb-20">
    <div class="max-w-3xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">
      
      <div class="bg-gray-900 text-white p-6 flex justify-between items-center">
        <h1 class="text-2xl font-bold"><i class="fas fa-sliders-h mr-2"></i> Setup Undangan</h1>
        <a href="/" target="_blank" class="bg-white/20 px-4 py-2 rounded text-sm hover:bg-white/30 transition">Lihat Undangan <i class="fas fa-external-link-alt ml-1"></i></a>
      </div>

      <div class="p-8 space-y-10">
        <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
          <label class="text-sm font-bold text-blue-900 block mb-2">Buat Link Spesial untuk Tamu</label>
          <div class="flex gap-2">
            <input v-model="targetGuest" placeholder="Misal: Alifia" class="flex-1 p-3 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-300">
            <button @click="generateLink" class="bg-blue-600 text-white px-6 rounded-lg font-bold hover:bg-blue-700">Buat Link</button>
          </div>
          <div v-if="generatedLink" class="mt-4 bg-white p-3 rounded border text-sm text-gray-700 break-all font-mono">
            {{ generatedLink }}
          </div>
        </div>

        <section class="space-y-4">
          <h2 class="text-sm font-black text-gray-400 uppercase tracking-widest border-b pb-2">Informasi Utama</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="text-xs font-bold text-gray-500">Mempelai Pria</label><input v-model="inviteData.groomNick" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div><label class="text-xs font-bold text-gray-500">Mempelai Wanita</label><input v-model="inviteData.brideNick" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div><label class="text-xs font-bold text-gray-500">Tanggal Teks (26 . 04 . 2026)</label><input v-model="inviteData.dateFormatted" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div><label class="text-xs font-bold text-gray-500">Target Countdown (YYYY-MM-DD)</label><input v-model="inviteData.dateTarget" type="date" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div class="col-span-2"><label class="text-xs font-bold text-gray-500">Link Foto Utama & Background</label><input v-model="inviteData.coverPhoto" class="w-full p-3 border rounded-lg bg-gray-50 text-xs"></div>
          </div>
        </section>

        <section class="space-y-4">
          <h2 class="text-sm font-black text-gray-400 uppercase tracking-widest border-b pb-2">Kartu Resepsi</h2>
          <div class="grid grid-cols-4 gap-4">
            <div class="col-span-1"><label class="text-xs font-bold text-gray-500">Angka Hari</label><input v-model="inviteData.reception.dateLarge" class="w-full p-3 border rounded-lg bg-gray-50 text-center font-bold"></div>
            <div class="col-span-1"><label class="text-xs font-bold text-gray-500">Hari</label><input v-model="inviteData.reception.day" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div class="col-span-1"><label class="text-xs font-bold text-gray-500">Bulan</label><input v-model="inviteData.reception.month" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div class="col-span-1"><label class="text-xs font-bold text-gray-500">Tahun</label><input v-model="inviteData.reception.year" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div class="col-span-2"><label class="text-xs font-bold text-gray-500">Waktu</label><input v-model="inviteData.reception.time" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div class="col-span-2"><label class="text-xs font-bold text-gray-500">Lokasi Singkat</label><input v-model="inviteData.reception.location" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div class="col-span-4"><label class="text-xs font-bold text-gray-500">Link Google Maps</label><input v-model="inviteData.reception.mapLink" class="w-full p-3 border rounded-lg bg-gray-50"></div>
          </div>
        </section>

        <section class="space-y-4">
          <h2 class="text-sm font-black text-gray-400 uppercase tracking-widest border-b pb-2">Wedding Gift (Rekening / Dompet)</h2>
          <div class="grid grid-cols-2 gap-4">
            <div><label class="text-xs font-bold text-gray-500">BCA - Nomor Rekening</label><input v-model="inviteData.gifts.bca" class="w-full p-3 border rounded-lg bg-gray-50 font-mono"></div>
            <div><label class="text-xs font-bold text-gray-500">BCA - Nama Pemilik</label><input v-model="inviteData.gifts.bcaName" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div><label class="text-xs font-bold text-gray-500">DANA - Nomor HP</label><input v-model="inviteData.gifts.dana" class="w-full p-3 border rounded-lg bg-gray-50 font-mono"></div>
            <div><label class="text-xs font-bold text-gray-500">DANA - Nama Pemilik</label><input v-model="inviteData.gifts.danaName" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div class="col-span-2"><label class="text-xs font-bold text-gray-500">Alamat Kirim Kado</label><textarea v-model="inviteData.gifts.address" rows="2" class="w-full p-3 border rounded-lg bg-gray-50"></textarea></div>
          </div>
        </section>

      </div>
    </div>
  </div>
</template>
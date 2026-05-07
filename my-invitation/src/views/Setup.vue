<script setup>
import { ref, watch } from 'vue'

const defaultData = {
  groomNick: 'HABIB', brideNick: 'ADIBA',
  groomFull: 'Habib Yulianto', brideFull: 'Adiba Putri Syahila',
  groomParent: 'Putra dari Pasangan Bapak Putra & Ibu Putri', brideParent: 'Putri dari Pasangan Bapak Putra & Ibu Putri',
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
    { title: 'Awal Bertemu', text: 'Tidak ada yang spesial dalam cerita kami. Tapi kami sangat spesial untuk satu sama lain.' },
    { title: 'Lamaran', text: 'Berawal dari teman kuliah yang bersama-sama memperjuangkan S1 Teknik Sipil...' },
    { title: 'Menikah', text: 'Kami bisa melakukan acara resepsi yang insyAllah diadakan pada Minggu, 26 April 2026.' }
  ],
  gifts: { bca: '1234567890', bcaName: 'HABIB', dana: '081234567890', danaName: 'HABIB', address: 'Kec. Wates, Kab. Kediri', receiver: 'Habib Yulianto', phone: '081234567890' },
  musicUrl: 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3'
}

// Ambil data dari localStorage sementara (nanti bisa diubah fetch dari GET /api/settings)
const inviteData = ref(JSON.parse(localStorage.getItem('wedding_data')) || defaultData)

// Menyimpan ke LocalStorage otomatis saat diketik sebagai backup
watch(inviteData, (val) => localStorage.setItem('wedding_data', JSON.stringify(val)), { deep: true })

const targetGuest = ref('')
const generatedLink = ref('')
const generateLink = () => {
  generatedLink.value = `${window.location.origin}/?to=${encodeURIComponent(targetGuest.value)}`
}

// === FUNGSI UPLOAD MUSIK KE LARAVEL ===
const isUploading = ref(false)
const uploadMusic = async (event) => {
  const file = event.target.files[0]
  if (!file) return

  // Validasi tipe file
  if (file.type !== 'audio/mpeg' && !file.name.endsWith('.mp3')) {
    alert('Hanya file MP3 yang diperbolehkan!')
    return
  }

  isUploading.value = true
  const formData = new FormData()
  formData.append('music', file)

  try {
    const res = await fetch('http://127.0.0.1:8000/api/upload-music', {
      method: 'POST',
      body: formData
    })
    
    if (res.ok) {
      const data = await res.json()
      inviteData.value.musicUrl = data.url // Update URL dengan link dari backend Laravel
      alert('Musik berhasil diunggah ke server!')
    } else {
      alert('Gagal mengunggah musik. Cek backend Anda.')
    }
  } catch (error) {
    alert('Terjadi kesalahan koneksi ke server Laravel.')
    console.error(error)
  } finally {
    isUploading.value = false
  }
}

// === FUNGSI SIMPAN PENGATURAN KE LARAVEL (Opsional/Persiapan) ===
const isSaving = ref(false)
// src/views/Setup.vue
const saveSettingsToAPI = async () => {
  isSaving.value = true
  try {
    const res = await fetch('http://127.0.0.1:8000/api/settings', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(inviteData.value)
    })
    if (res.ok) alert('Pengaturan berhasil disimpan permanen di database!');
  } catch (error) {
    alert('Gagal terhubung ke server.');
  } finally {
    isSaving.value = false
  }
}
const uploadImage = async (event, target) => {
  const file = event.target.files[0];
  if (!file) return;

  const formData = new FormData();
  formData.append('image', file);

  try {
    const res = await fetch('http://127.0.0.1:8000/api/upload-image', {
      method: 'POST',
      body: formData
    });
    const data = await res.json();
    
    if (target === 'cover') {
      inviteData.value.coverPhoto = data.url;
    } else {
      inviteData.value.gallery[target] = data.url;
    }
    alert('Gambar berhasil diunggah!');
  } catch (error) {
    alert('Gagal mengunggah gambar.');
  }
};
</script>

<template>
  <div class="min-h-screen bg-gray-50 p-8 font-sans pb-32">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden">
      
      <div class="bg-gray-900 text-white p-6 flex justify-between items-center sticky top-0 z-50">
        <h1 class="text-2xl font-bold"><i class="fas fa-sliders-h mr-2"></i> Setup Undangan Wekita</h1>
        <div class="flex gap-3">
          <a href="/" target="_blank" class="bg-white/20 px-4 py-2 rounded-lg text-sm font-bold hover:bg-white/30 transition shadow">
            Lihat Undangan <i class="fas fa-external-link-alt ml-1"></i>
          </a>
          <button @click="saveSettingsToAPI" :disabled="isSaving" class="bg-amber-500 text-gray-900 px-6 py-2 rounded-lg text-sm font-black hover:bg-amber-400 transition shadow disabled:opacity-50">
            <i class="fas fa-save mr-1"></i> {{ isSaving ? 'Menyimpan...' : 'Simpan ke Server' }}
          </button>
        </div>
      </div>

      <div class="p-8 space-y-12">
        
        <div class="bg-blue-50 p-6 rounded-xl border border-blue-100">
          <label class="text-sm font-bold text-blue-900 block mb-2">Buat Link Spesial untuk Tamu</label>
          <div class="flex gap-2">
            <input v-model="targetGuest" placeholder="Misal: Keluarga Bapak Budi" class="flex-1 p-3 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-blue-300">
            <button @click="generateLink" class="bg-blue-600 text-white px-6 rounded-lg font-bold hover:bg-blue-700">Buat Link</button>
          </div>
          <div v-if="generatedLink" class="mt-4 bg-white p-3 rounded border text-sm text-gray-700 break-all font-mono">
            {{ generatedLink }}
          </div>
        </div>

        <section class="space-y-4">
          <h2 class="text-sm font-black text-gray-400 uppercase tracking-widest border-b pb-2">Lagu Latar (Backsound MP3)</h2>
          <div class="bg-gray-50 p-6 rounded-xl border space-y-4">
            <div>
              <label class="text-xs font-bold text-gray-500 block mb-2">1. Pilih File MP3 dari Komputer (Otomatis Upload):</label>
              <input type="file" accept=".mp3" @change="uploadMusic" class="w-full text-xs file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-bold file:bg-blue-100 file:text-blue-700 hover:file:bg-blue-200 cursor-pointer disabled:opacity-50" :disabled="isUploading">
              <p v-if="isUploading" class="text-xs text-amber-600 mt-2 font-bold animate-pulse"><i class="fas fa-spinner fa-spin mr-1"></i> Sedang mengunggah musik ke server...</p>
            </div>
            
            <div class="pt-4 border-t border-gray-200">
              <label class="text-xs font-bold text-gray-500 block mb-2">2. URL MP3 Saat Ini:</label>
              <input v-model="inviteData.musicUrl" class="w-full p-3 border rounded-lg bg-white text-xs" placeholder="https://...">
              <audio v-if="inviteData.musicUrl" :src="inviteData.musicUrl" controls class="w-full h-10 mt-3"></audio>
            </div>
          </div>
        </section>

        <section class="space-y-4">
          <h2 class="text-sm font-black text-gray-400 uppercase tracking-widest border-b pb-2">Foto Background & Cover Utama</h2>
          <div class="flex items-center gap-4 bg-gray-50 p-4 rounded-xl border">
             <div class="flex-1">
               <label class="text-xs font-bold text-gray-500 block mb-2">Masukkan URL Foto Background:</label>
               <input v-model="inviteData.coverPhoto" class="w-full p-3 border rounded-lg bg-white text-xs" placeholder="https://...">
             </div>
             <div class="w-24 h-32 shrink-0 bg-gray-200 rounded-lg overflow-hidden border shadow-sm">
                <img :src="inviteData.coverPhoto" class="w-full h-full object-cover">
             </div>
          </div>
        </section>

        <section class="space-y-4">
          <h2 class="text-sm font-black text-gray-400 uppercase tracking-widest border-b pb-2">Informasi Mempelai</h2>
          <div class="grid grid-cols-2 gap-6">
            <div class="space-y-3 bg-gray-50 p-4 rounded-xl border">
              <h3 class="font-bold text-sm text-gray-700">Mempelai Pria</h3>
              <div><label class="text-xs font-bold text-gray-500">Nama Panggilan</label><input v-model="inviteData.groomNick" class="w-full p-3 border rounded-lg bg-white"></div>
              <div><label class="text-xs font-bold text-gray-500">Nama Lengkap</label><input v-model="inviteData.groomFull" class="w-full p-3 border rounded-lg bg-white"></div>
              <div><label class="text-xs font-bold text-gray-500">Nama Orang Tua</label><textarea v-model="inviteData.groomParent" rows="2" class="w-full p-3 border rounded-lg bg-white"></textarea></div>
            </div>
            <div class="space-y-3 bg-gray-50 p-4 rounded-xl border">
              <h3 class="font-bold text-sm text-gray-700">Mempelai Wanita</h3>
              <div><label class="text-xs font-bold text-gray-500">Nama Panggilan</label><input v-model="inviteData.brideNick" class="w-full p-3 border rounded-lg bg-white"></div>
              <div><label class="text-xs font-bold text-gray-500">Nama Lengkap</label><input v-model="inviteData.brideFull" class="w-full p-3 border rounded-lg bg-white"></div>
              <div><label class="text-xs font-bold text-gray-500">Nama Orang Tua</label><textarea v-model="inviteData.brideParent" rows="2" class="w-full p-3 border rounded-lg bg-white"></textarea></div>
            </div>
          </div>
        </section>

        <section class="space-y-4">
          <h2 class="text-sm font-black text-gray-400 uppercase tracking-widest border-b pb-2">Jadwal & Kartu Resepsi</h2>
          <div class="grid grid-cols-4 gap-4 bg-gray-50 p-4 rounded-xl border">
            <div class="col-span-2"><label class="text-xs font-bold text-gray-500">Tanggal Utama (Teks Header)</label><input v-model="inviteData.dateFormatted" class="w-full p-3 border rounded-lg bg-white"></div>
            <div class="col-span-2"><label class="text-xs font-bold text-gray-500">Target Countdown (YYYY-MM-DD)</label><input v-model="inviteData.dateTarget" type="date" class="w-full p-3 border rounded-lg bg-white"></div>
            <div class="col-span-4 border-t mt-2 pt-4 mb-2"><span class="text-xs font-bold text-gray-400">DETAIL KARTU RESEPSI</span></div>
            <div class="col-span-1"><label class="text-xs font-bold text-gray-500">Angka Tgl</label><input v-model="inviteData.reception.dateLarge" class="w-full p-3 border rounded-lg bg-white text-center font-bold text-xl"></div>
            <div class="col-span-1"><label class="text-xs font-bold text-gray-500">Hari</label><input v-model="inviteData.reception.day" class="w-full p-3 border rounded-lg bg-white"></div>
            <div class="col-span-1"><label class="text-xs font-bold text-gray-500">Bulan</label><input v-model="inviteData.reception.month" class="w-full p-3 border rounded-lg bg-white"></div>
            <div class="col-span-1"><label class="text-xs font-bold text-gray-500">Tahun</label><input v-model="inviteData.reception.year" class="w-full p-3 border rounded-lg bg-white"></div>
            <div class="col-span-2"><label class="text-xs font-bold text-gray-500">Jam Acara</label><input v-model="inviteData.reception.time" class="w-full p-3 border rounded-lg bg-white"></div>
            <div class="col-span-2"><label class="text-xs font-bold text-gray-500">Lokasi Singkat</label><input v-model="inviteData.reception.location" class="w-full p-3 border rounded-lg bg-white"></div>
            <div class="col-span-4"><label class="text-xs font-bold text-gray-500">Link Google Maps</label><input v-model="inviteData.reception.mapLink" class="w-full p-3 border rounded-lg bg-white"></div>
          </div>
        </section>

        <section class="space-y-4">
          <h2 class="text-sm font-black text-gray-400 uppercase tracking-widest border-b pb-2">Live Streaming</h2>
          <div class="grid grid-cols-3 gap-4">
            <div><label class="text-xs font-bold text-gray-500">Tanggal Tayang</label><input v-model="inviteData.streaming.date" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div><label class="text-xs font-bold text-gray-500">Jam Tayang</label><input v-model="inviteData.streaming.time" class="w-full p-3 border rounded-lg bg-gray-50"></div>
            <div><label class="text-xs font-bold text-gray-500">Link Sosmed (IG/YouTube)</label><input v-model="inviteData.streaming.link" class="w-full p-3 border rounded-lg bg-gray-50"></div>
          </div>
        </section>

        <section class="space-y-4">
          <h2 class="text-sm font-black text-gray-400 uppercase tracking-widest border-b pb-2">Our Love Story</h2>
          <div class="grid grid-cols-1 gap-4">
            <div v-for="(story, idx) in inviteData.loveStory" :key="idx" class="bg-gray-50 p-4 rounded-xl border flex gap-4 items-start">
               <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center font-bold text-gray-400 shadow-sm">{{ idx + 1 }}</div>
               <div class="flex-1 space-y-2">
                 <input v-model="story.title" class="w-full p-2 border rounded font-bold text-sm bg-white" placeholder="Judul Cerita">
                 <textarea v-model="story.text" rows="2" class="w-full p-2 border rounded text-xs bg-white" placeholder="Isi cerita..."></textarea>
               </div>
            </div>
          </div>
        </section>

        <section class="space-y-4">
    <h2 class="text-sm font-black text-gray-400 uppercase tracking-widest border-b pb-2">Galeri Foto (Upload)</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div v-for="(img, idx) in inviteData.gallery" :key="idx" class="bg-gray-50 p-4 rounded-xl border">
        <div class="flex gap-4 items-center">
          <img :src="img" class="w-16 h-16 object-cover rounded-lg border">
          <div class="flex-1">
            <input type="file" @change="(e) => uploadImage(e, idx)" class="text-[10px] mb-2">
            <input v-model="inviteData.gallery[idx]" class="w-full p-2 border rounded bg-white text-[10px]" placeholder="Atau paste URL...">
          </div>
        </div>
      </div>
    </div>
  </section>

        <section class="space-y-4">
          <h2 class="text-sm font-black text-gray-400 uppercase tracking-widest border-b pb-2">Wedding Gift (Rekening & Alamat)</h2>
          <div class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-xl border">
            <div><label class="text-xs font-bold text-gray-500">BCA - Nomor Rekening</label><input v-model="inviteData.gifts.bca" class="w-full p-3 border rounded-lg bg-white font-mono"></div>
            <div><label class="text-xs font-bold text-gray-500">BCA - Nama Pemilik</label><input v-model="inviteData.gifts.bcaName" class="w-full p-3 border rounded-lg bg-white"></div>
            <div><label class="text-xs font-bold text-gray-500">DANA - Nomor HP</label><input v-model="inviteData.gifts.dana" class="w-full p-3 border rounded-lg bg-white font-mono"></div>
            <div><label class="text-xs font-bold text-gray-500">DANA - Nama Pemilik</label><input v-model="inviteData.gifts.danaName" class="w-full p-3 border rounded-lg bg-white"></div>
            <div class="col-span-2 border-t pt-4 mt-2"><label class="text-xs font-bold text-gray-500">Alamat Kirim Kado (Nama, No HP, Detail Alamat)</label><textarea v-model="inviteData.gifts.address" rows="3" class="w-full p-3 border rounded-lg bg-white"></textarea></div>
          </div>
        </section>

      </div>
    </div>
  </div>
</template>
<script setup>
import { ref, onMounted, onUnmounted } from 'vue'

// --- 1. IMPORT SEMUA KOMPONEN ---
import CoverPage from '../components/CoverPage.vue'
import HeroSection from '../components/HeroSection.vue'
import ReceptionCard from '../components/ReceptionCard.vue'
import StoryGallery from '../components/StoryGallery.vue'
import GiftSection from '../components/GiftSection.vue'
import CommentRSVP from '../components/CommentRSVP.vue'
import FooterSection from '../components/FooterSection.vue'

// --- 2. SETUP STATE & DATA ---
const isOpened = ref(false)
const guestName = ref('Nama Tamu')
const isAudioPlaying = ref(false)
const audioPlayer = ref(null)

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
  musicUrl: 'https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3'
}

// Inisialisasi awal dengan data lokal/default agar tidak putih kosong saat loading
const inviteData = ref({ ...defaultData, ...JSON.parse(localStorage.getItem('wedding_data') || '{}') })

// --- 3. COUNTDOWN & AUDIO LOGIC ---
const timeLeft = ref({ days: 0, hours: 0, minutes: 0, seconds: 0 })
let timer = null

const calculateCountdown = () => {
  const target = new Date(`${inviteData.value.dateTarget}T08:00:00`).getTime()
  const diff = target - new Date().getTime()
  if (diff > 0) {
    timeLeft.value = {
      days: Math.floor(diff / (1000 * 60 * 60 * 24)),
      hours: Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)),
      minutes: Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60)),
      seconds: Math.floor((diff % (1000 * 60)) / 1000)
    }
  }
}

const openInvitation = async () => {
  isOpened.value = true
  if (audioPlayer.value) {
    try { 
      isAudioPlaying.value = true
      await audioPlayer.value.play() 
    } catch (error) { 
      console.warn("Autoplay audio diblokir browser atau file rusak.")
      isAudioPlaying.value = false 
    }
  }
}

const toggleAudio = () => {
  if (audioPlayer.value) {
    if (isAudioPlaying.value) { 
      audioPlayer.value.pause()
      isAudioPlaying.value = false 
    } else { 
      audioPlayer.value.play().then(() => { 
        isAudioPlaying.value = true 
      }) 
    }
  }
}

// --- 4. LIFECYCLE HOOKS ---
onMounted(async () => {
  // Ambil data dari API Laravel
  try {
    const res = await fetch('http://127.0.0.1:8000/api/settings')
    if (res.ok) {
        const data = await res.json()
        if (data) {
            inviteData.value = data
        }
    }
  } catch (e) {
    console.error("Gagal memuat data dari server, menggunakan local storage/default.")
  }

  // Handle nama tamu dari URL
  const params = new URLSearchParams(window.location.search)
  if (params.get('to')) guestName.value = params.get('to')
  
  // Jalankan perhitungan mundur
  calculateCountdown()
  timer = setInterval(calculateCountdown, 1000)
})

onUnmounted(() => {
  if (timer) clearInterval(timer)
})
</script>

<template>
  <div class="min-h-screen bg-[#111] flex justify-center items-center font-sans">
    <audio ref="audioPlayer" :src="inviteData.musicUrl" loop></audio>

    <main class="w-full max-w-[430px] h-screen bg-[#f8f8f8] relative overflow-y-auto overflow-x-hidden shadow-2xl scroll-smooth no-scrollbar sm:h-[95vh] sm:rounded-[40px] sm:border-[8px] sm:border-gray-800">
      
      <CoverPage 
        :isOpened="isOpened" 
        :inviteData="inviteData" 
        :guestName="guestName" 
        @open-invite="openInvitation" 
      />

      <div v-if="isOpened" class="bg-[#f4f4f4] pb-24 relative animate-fade-in">
        
        <button @click="toggleAudio" class="fixed right-4 bottom-28 z-40 w-10 h-10 bg-black/60 backdrop-blur-sm rounded-full text-white flex items-center justify-center shadow-lg border border-white/20">
          <i :class="['fas fa-compact-disc text-xl', isAudioPlaying ? 'animate-spin-slow' : '']"></i>
        </button>

        <HeroSection :inviteData="inviteData" :timeLeft="timeLeft" />
        <ReceptionCard :inviteData="inviteData" />
        <StoryGallery :inviteData="inviteData" />
        <GiftSection :inviteData="inviteData" />
        <CommentRSVP />
        <FooterSection :inviteData="inviteData" />

        <div class="fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-gray-200 p-4 flex justify-center items-center rounded-t-3xl max-w-[430px] mx-auto shadow-[0_-5px_20px_rgba(0,0,0,0.05)]">
           <button class="bg-gray-100 px-6 py-2 rounded-full text-xs font-bold text-gray-700 flex items-center gap-2 hover:bg-gray-200">
             Wekita.id
           </button>
        </div>

      </div>
    </main>
  </div>
</template>

<style>
/* Style global CSS */
@import url('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css');
@import url('https://fonts.googleapis.com/css2?family=Great+Vibes&family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Montserrat:wght@300;400;600;700&display=swap');

body { margin: 0; background: #111; }
.font-wedding { font-family: 'Great Vibes', cursive; }
.font-serif { font-family: 'Playfair Display', serif; }
.font-sans { font-family: 'Montserrat', sans-serif; }

/* Animasi Buka Undangan Bergeser ke Atas */
.slide-up-leave-active { 
  transition: all 1.2s cubic-bezier(0.77, 0, 0.175, 1); 
}
.slide-up-leave-to { 
  transform: translateY(-100%); 
  opacity: 0; 
}

/* Animasi Fade In untuk Konten Utama */
.animate-fade-in { 
  animation: fadeIn 1.5s ease-in-out; 
}
@keyframes fadeIn { 
  from { opacity: 0; } 
  to { opacity: 1; } 
}

/* Animasi Putar Piringan Musik */
@keyframes spin-slow { 
  from { transform: rotate(0deg); } 
  to { transform: rotate(360deg); } 
}
.animate-spin-slow { 
  animation: spin-slow 5s linear infinite; 
}

/* Sembunyikan Scrollbar */
.no-scrollbar::-webkit-scrollbar { display: none; }
.no-scrollbar { 
  -ms-overflow-style: none; 
  scrollbar-width: none; 
}
</style>
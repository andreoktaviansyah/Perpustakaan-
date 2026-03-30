<div id="notificationPopup" class="hidden fixed top-20 right-8 z-50 w-[420px] bg-white rounded-3xl shadow-2xl border-2 border-primary/20 overflow-hidden transform transition-all duration-300 scale-95 opacity-0">
    <!-- Header dengan Gradient Hijau -->
    <div class="bg-gradient-to-br from-primary via-primary to-primaryDark px-6 py-5 relative overflow-hidden">
        <!-- Decorative circles -->
        <div class="absolute top-0 right-0 w-24 h-24 bg-white/10 rounded-full -mr-12 -mt-12"></div>
        <div class="absolute bottom-0 left-0 w-16 h-16 bg-white/10 rounded-full -ml-8 -mb-8"></div>
        
        <div class="flex items-center justify-between relative z-10">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-lg">
                    <i class="ri-notification-badge-line text-white text-2xl animate-pulse"></i>
                </div>
                <div>
                    <h3 class="text-white font-bold text-xl drop-shadow-sm">Peminjaman Baru!</h3>
                    <p class="text-white/90 text-sm font-medium" id="notificationCount">0 pengajuan baru</p>
                </div>
            </div>
            <button onclick="closeNotification()" class="w-8 h-8 flex items-center justify-center bg-white/10 hover:bg-white/20 rounded-lg transition-all duration-200 group">
                <i class="ri-close-line text-white text-xl group-hover:rotate-90 transition-transform duration-200"></i>
            </button>
        </div>
    </div>

    <!-- Content -->
    <div id="notificationContent" class="p-6 max-h-[400px] overflow-y-auto bg-gradient-to-b from-gray-50/50 to-white">
        <!-- Content will be inserted here -->
    </div>

    <!-- Footer Button -->
    <div class="px-6 py-4 bg-gradient-to-r from-gray-50 to-gray-100/50 border-t border-gray-200">
        <button onclick="closeNotification();location.reload()" class="block w-full text-center py-3 bg-gradient-to-r from-primary to-primaryDark text-white rounded-xl hover:shadow-lg hover:scale-[1.02] transition-all duration-200 font-semibold">
            <i class="ri-refresh-line mr-2"></i>Refresh Halaman
        </button>
    </div>
</div>

<script>
function checkNewPeminjaman() {
    // Jangan check jika ada flash message yang sedang ditampilkan
    if (document.querySelector('meta[name="has-flash-message"]')) {
        console.log('⏸️ Skipping notification check - flash message active');
        return;
    }
    
    fetch('{{ route("admin.peminjaman.check-new") }}')
        .then(response => response.json())
        .then(data => {
            console.log('✅ Check result:', data);
            if (data.has_new) {
                console.log('🔔 New peminjaman detected! Showing notification...');
                showNotification(data);
            }
        })
        .catch(error => console.error('❌ Error checking peminjaman:', error));
}

function showNotification(data) {
    console.log('📢 showNotification called with data:', data);
    
    const popup = document.getElementById('notificationPopup');
    const content = document.getElementById('notificationContent');
    const countText = document.getElementById('notificationCount');
    
    countText.textContent = `${data.count} pengajuan baru`;
    
    let html = '';
    data.data.forEach(item => {
        const date = new Date(item.created_at).toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        // Tentukan foto profil user
        let userPhoto = '';
        if (item.user.foto && item.user.foto !== '' && item.user.foto !== null) {
            userPhoto = `<img src="/storage/${item.user.foto}" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='/img/user.png';">`;
        } else {
            userPhoto = `<img src="/img/user.png" class="w-full h-full object-cover">`;
        }
        
        html += `
            <div class="mb-4 pb-4 border-b border-gray-200 last:border-0 hover:bg-primary/5 p-4 rounded-xl transition-all duration-200">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-full flex items-center justify-center flex-shrink-0 shadow-md overflow-hidden border-2 border-primary/20">
                        ${userPhoto}
                    </div>
                    <div class="flex-1">
                        <p class="font-bold text-gray-800 text-base">${item.user.name}</p>
                        <p class="text-sm text-gray-600 mt-1">Mengajukan peminjaman buku:</p>
                        <div class="mt-2 p-3 bg-primary/10 rounded-lg border border-primary/20">
                            <p class="text-sm font-bold text-primary">${item.buku.judul}</p>
                        </div>
                        <div class="flex items-center gap-2 mt-3 text-xs text-gray-500">
                            <i class="ri-time-line text-primary"></i>
                            <span>${date}</span>
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    
    content.innerHTML = html;
    
    // Mark as notified
    const ids = data.data.map(item => item.id);
    fetch('{{ route("admin.peminjaman.mark-notified") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ ids: ids })
    }).then(() => {
        console.log('✅ Marked as notified');
    });
    
    // Tampilkan popup
    console.log('🎨 Showing popup...');
    popup.classList.remove('hidden');
    setTimeout(() => {
        popup.classList.remove('scale-95', 'opacity-0');
        popup.classList.add('scale-100', 'opacity-100');
    }, 10);
    
    // Play sound - ALWAYS
    console.log('🔊 Playing sound...');
    playNotificationSound();
    
    // Auto-hide after 10 seconds
    setTimeout(() => {
        closeNotification();
    }, 10000);
}

function closeNotification() {
    const popup = document.getElementById('notificationPopup');
    popup.classList.remove('scale-100', 'opacity-100');
    popup.classList.add('scale-95', 'opacity-0');
    
    setTimeout(() => {
        popup.classList.add('hidden');
    }, 300);
}

function playNotificationSound() {
    console.log('🔔 playNotificationSound() called');
    try {
        const audioContext = new (window.AudioContext || window.webkitAudioContext)();
        console.log('🎵 AudioContext created');
        
        const beeps = [
            { time: 0, frequency: 800, duration: 0.15 },
            { time: 0.2, frequency: 1000, duration: 0.15 },
            { time: 0.4, frequency: 1200, duration: 0.2 }
        ];
        
        beeps.forEach((beep, index) => {
            const oscillator = audioContext.createOscillator();
            const gainNode = audioContext.createGain();
            
            oscillator.connect(gainNode);
            gainNode.connect(audioContext.destination);
            
            oscillator.frequency.value = beep.frequency;
            oscillator.type = 'sine';
            
            gainNode.gain.setValueAtTime(0.5, audioContext.currentTime + beep.time);
            gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + beep.time + beep.duration);
            
            oscillator.start(audioContext.currentTime + beep.time);
            oscillator.stop(audioContext.currentTime + beep.time + beep.duration);
            
            console.log(`🎶 Beep ${index + 1} scheduled`);
        });
        
        console.log('✅ Notification sound played successfully!');
    } catch (error) {
        console.error('❌ Error playing sound:', error);
    }
}

// Check for new peminjaman every 3 seconds for fast response
const checkInterval = setInterval(() => {
    // Skip jika ada flag disable dari halaman peminjaman
    if (window.disableNotificationAutoCheck) {
        console.log('⏸️ Auto-check disabled by page');
        return;
    }
    
    if (!document.querySelector('meta[name="has-flash-message"]')) {
        checkNewPeminjaman();
    }
}, 3000);

// Initial check
if (!document.querySelector('meta[name="has-flash-message"]') && !window.disableNotificationAutoCheck) {
    checkNewPeminjaman();
}
</script>

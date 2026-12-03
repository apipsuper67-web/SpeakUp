<div class="space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Statistik & Grafik Progres Kemampuan</h1>
        <p class="text-sm text-slate-500">Pantau pertumbuhan skor dan konsistensi durasi bicara Anda dari waktu ke waktu.</p>
    </div>

    <!-- 3 Stat Cards Ringkas -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="glass-card p-6 rounded-3xl">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Total Sesi Latihan</span>
            <div class="text-3xl font-black text-slate-900 mt-2">{{ $totalLatihan }}</div>
            <p class="text-xs text-slate-500 mt-1">Sesi latihan tersimpan</p>
        </div>

        <div class="glass-card p-6 rounded-3xl">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Rata-rata Skor AI</span>
            <div class="text-3xl font-black text-purple-700 mt-2">
                {{ $rataRataSkor ?? 'Belum ada' }}
                @if($rataRataSkor) <span class="text-xs font-normal text-slate-400">/ 100</span> @endif
            </div>
            <p class="text-xs text-slate-500 mt-1">Berdasarkan kejelasan & struktur</p>
        </div>

        <div class="glass-card p-6 rounded-3xl">
            <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block">Rata-rata Durasi Bicara</span>
            <div class="text-3xl font-black text-indigo-700 mt-2">{{ $rataRataDurasi }} <span class="text-sm font-semibold text-slate-400">Detik</span></div>
            <p class="text-xs text-slate-500 mt-1">Konsistensi per sesi pidato</p>
        </div>
    </div>

    <!-- Grafik Skor Chart.js -->
    <div class="glass-card p-6 sm:p-8 rounded-3xl border border-white space-y-4">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Perkembangan Skor Latihan</h2>
            <span class="text-xs text-slate-400">15 Sesi Terakhir</span>
        </div>

        @if(empty($chartScores))
            <div class="py-12 text-center">
                <span class="text-3xl">📈</span>
                <p class="text-xs text-slate-500 mt-2">Belum cukup data skor untuk menampilkan grafik.</p>
            </div>
        @else
            <div class="relative h-72 w-full" x-data="{
                renderChart() {
                    const canvas = this.$el.querySelector('#progresChart');
                    if (!canvas || typeof Chart === 'undefined') return;
                    if (window.__speakupProgresChart) {
                        window.__speakupProgresChart.destroy();
                    }
                    window.__speakupProgresChart = new Chart(canvas.getContext('2d'), {
                        type: 'line',
                        data: {
                            labels: @js($chartLabels),
                            datasets: [{
                                label: 'Skor Latihan',
                                data: @js($chartScores),
                                borderColor: '#7E74F1',
                                backgroundColor: 'rgba(126, 116, 241, 0.14)',
                                tension: 0.35,
                                fill: true,
                                borderWidth: 3.5,
                                pointBackgroundColor: '#7E74F1',
                                pointBorderColor: '#FFFFFF',
                                pointBorderWidth: 2,
                                pointRadius: 6,
                                pointHoverRadius: 8
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            scales: {
                                y: {
                                    min: 0,
                                    max: 100,
                                    grid: { color: 'rgba(226, 232, 240, 0.6)' }
                                },
                                x: { grid: { display: false } }
                            },
                            plugins: { legend: { display: false } }
                        }
                    });
                }
            }" x-init="
                if (typeof Chart !== 'undefined') {
                    renderChart();
                } else {
                    const s = document.createElement('script');
                    s.src = 'https://cdn.jsdelivr.net/npm/chart.js';
                    s.onload = () => renderChart();
                    document.head.appendChild(s);
                }
            ">
                <canvas id="progresChart"></canvas>
            </div>
        @endif
    </div>
</div>

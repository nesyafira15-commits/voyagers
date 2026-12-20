<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <title>WebAR Scanner — VOYAGERS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@700&family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- A-Frame & MindAR Image Tracking -->
    <script src="https://aframe.io/releases/1.5.0/aframe.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/mind-ar@1.2.5/dist/mindar-image-aframe.prod.js"></script>

    <style>
        body {
            margin: 0;
            overflow: hidden;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #0b2538;
        }
        .font-cinzel { font-family: 'Cinzel', serif; }

        /* HUD Atas */
        .top-hud {
            position: fixed;
            top: 12px;
            left: 12px;
            right: 12px;
            z-index: 100;
            display: flex;
            justify-content: space-between;
            align-items: center;
            pointer-events: none;
        }
        .top-hud > * { pointer-events: auto; }

        /* Panel Info Kartu (Muncul saat ter-scan) */
        .card-info-popup {
            position: fixed;
            bottom: 16px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 24px);
            max-width: 440px;
            z-index: 105;
            background: linear-gradient(145deg, #f7eedc, #ead7b7);
            color: #3e2723;
            border: 3px solid #6d4c41;
            border-radius: 16px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.55);
            display: none;
        }
        .btn-gold {
            background: linear-gradient(135deg, #f3c64f, #d4a017);
            color: #3e2723;
            border: 2px solid #3e2723;
            font-weight: 700;
        }
    </style>
</head>
<body>

    <!-- HUD ATAS -->
    <div class="top-hud">
        <a href="{{ route('home') }}" class="btn btn-sm btn-dark border-warning text-warning fw-bold shadow">
            ← Kembali
        </a>
        <button class="btn btn-sm btn-gold shadow" data-bs-toggle="offcanvas" data-bs-target="#historyDrawer">
            🎒 Riwayat Kartu (<span id="historyCount">0</span>)
        </button>
    </div>

    <!-- PANEL INFO KARTU HASIL SCAN -->
    <div id="cardPopup" class="card-info-popup p-3">
        <div class="d-flex justify-content-between align-items-start mb-1">
            <div>
                <span id="popupCategory" class="badge bg-dark text-warning mb-1">Kategori</span>
                <span id="popupTarget" class="badge bg-danger mb-1">Target</span>
            </div>
            <button type="button" class="btn-close btn-sm" onclick="closePopup()"></button>
        </div>
        <h5 id="popupName" class="font-cinzel fw-bold mb-1">Nama Kartu</h5>
        <p id="popupEffect" class="small mb-2" style="line-height: 1.5;"></p>
        <div class="d-flex justify-content-between align-items-center pt-2 border-top border-dark-subtle">
            <span class="small fw-bold text-success" id="popupPoint">+0 Koin / Poin</span>
            <button id="btnAddScanned" class="btn btn-sm btn-gold" onclick="addCurrentCardToHistory()">
                + Tambah ke Riwayat
            </button>
        </div>
    </div>

    <!-- DRAWER RIWAYAT / INVENTARIS KARTU PEMAIN -->
    <div class="offcanvas offcanvas-end" tabindex="-1" id="historyDrawer" style="background: #0b2538; color: #f7eedc;">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title font-cinzel text-warning fw-bold">🎒 Kartu Saya</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <!-- Form Tambah Manual -->
            <div class="p-3 rounded-3 mb-3" style="background: rgba(255,255,255,0.06); border: 1px solid rgba(212,160,23,0.4);">
                <label class="form-label small fw-bold text-warning mb-2">Tambah Kartu Manual</label>
                <div class="input-group input-group-sm">
                    <select id="manualCardSelect" class="form-select">
                        <option value="">-- Pilih Kartu --</option>
                        @foreach($cards as $card)
                            <option value="{{ $card->target_name }}">[{{ $card->category->name }}] {{ $card->name }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-gold" type="button" onclick="addManualCard()">+ Add</button>
                </div>
            </div>

            <!-- Daftar Kartu yang Dimiliki Pemain -->
            <div id="historyList" class="flex-grow-1 overflow-auto d-flex flex-column gap-2">
                <!-- Diisi otomatis oleh JavaScript -->
            </div>

            <div class="pt-3 mt-2 border-top border-secondary">
                <button class="btn btn-sm btn-outline-danger w-100" onclick="clearHistory()">
                    Hapus Semua Riwayat
                </button>
            </div>
        </div>
    </div>

    <!-- SCENE WEBAR (MINDAR + A-FRAME) -->
    <!-- Catatan: File targets.mind ditaruh di public/ar/targets.mind -->
    <a-scene
        mindar-image="imageTargetSrc: {{ asset('ar/targets.mind') }}; autoStart: true; uiScanning: yes;"
        color-space="sRGB"
        renderer="colorManagement: true, physicallyCorrectLights"
        vr-mode-ui="enabled: false"
        device-orientation-permission-ui="enabled: false">

        <a-camera position="0 0 0" look-controls="enabled: false"></a-camera>

       @foreach($cards as $index => $card)
            @php
                $glbPath = 'models/' . $card->target_name . '.glb';
                $hasModel = file_exists(public_path($glbPath));
            @endphp

            <a-entity mindar-image-target="targetIndex: {{ $index }}" data-target-name="{{ $card->target_name }}">
                @if($hasModel)
                    <!-- Model 3D asli (.glb) -->
                    <a-gltf-model
                        src="{{ asset($glbPath) }}"
                        position="0 0 0.05"
                        scale="0.5 0.5 0.5"
                        rotation="90 0 0"
                        animation="property: rotation; to: 90 360 0; loop: true; dur: 8000; easing: linear">
                    </a-gltf-model>
                @else
                    <!-- Fallback sementara kalau file .glb kartu ini belum ditaruh -->
                    <a-box position="0 0.25 0"
                           scale="0.5 0.7 0.04"
                           color="#d4a017"
                           animation="property: rotation; to: 0 360 0; loop: true; dur: 5000; easing: linear">
                    </a-box>
                @endif

                <a-text value="{{ $card->name }}"
                        align="center"
                        color="#f7eedc"
                        position="0 0.75 0"
                        scale="0.6 0.6 0.6">
                </a-text>
            </a-entity>
        @endforeach
    </a-scene>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Data semua kartu dari Laravel (diubah ke format JSON agar cepat diakses)
        const allCards = @json($cards);
        const STORAGE_KEY = 'voyagers_player_cards';
        let currentScannedCard = null;

        // 1. Fungsi Render Riwayat Kartu dari localStorage
        function getHistory() {
            return JSON.parse(localStorage.getItem(STORAGE_KEY) || '[]');
        }

        function saveHistory(list) {
            localStorage.setItem(STORAGE_KEY, JSON.stringify(list));
            renderHistory();
        }

        function renderHistory() {
            const list = getHistory();
            document.getElementById('historyCount').textContent = list.length;
            const container = document.getElementById('historyList');

            if (list.length === 0) {
                container.innerHTML = `<div class="text-center text-light opacity-50 small py-4">Belum ada kartu di riwayatmu.<br>Scan kartu atau tambah manual di atas.</div>`;
                return;
            }

            container.innerHTML = list.map((item, idx) => `
                <div class="p-2 rounded-3" style="background: #f7eedc; color: #3e2723; border: 2px solid #6d4c41;">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <span class="badge bg-dark text-warning" style="font-size: 0.65rem;">${item.category}</span>
                            <div class="fw-bold small mt-1">${item.name}</div>
                            <div class="text-muted" style="font-size: 0.72rem; line-height: 1.3;">${item.effect}</div>
                        </div>
                        <button class="btn btn-sm btn-outline-danger py-0 px-2" onclick="deleteHistoryItem(${idx})" title="Hapus kartu">×</button>
                    </div>
                </div>
            `).join('');
        }

        // 2. Fungsi Add & Delete Riwayat
        function addCardByTargetName(targetName) {
            const card = allCards.find(c => c.target_name === targetName);
            if (!card) return;

            const list = getHistory();
            list.unshift({
                target_name: card.target_name,
                name: card.name,
                category: card.category ? card.category.name : 'Card',
                effect: card.effect,
                point_or_coin: card.point_or_coin
            });
            saveHistory(list);
        }

        function addCurrentCardToHistory() {
            if (!currentScannedCard) return;
            addCardByTargetName(currentScannedCard.target_name);
            const btn = document.getElementById('btnAddScanned');
            btn.textContent = '✓ Ditambahkan!';
            setTimeout(() => { btn.textContent = '+ Tambah ke Riwayat'; }, 1500);
        }

        function addManualCard() {
            const select = document.getElementById('manualCardSelect');
            if (!select.value) return;
            addCardByTargetName(select.value);
            select.value = '';
        }

        function deleteHistoryItem(index) {
            const list = getHistory();
            list.splice(index, 1);
            saveHistory(list);
        }

        function clearHistory() {
            if (confirm('Hapus semua kartu dari riwayat permainanmu?')) {
                saveHistory([]);
            }
        }

        // 3. Fungsi Tampilkan Pop-up Info Kartu saat AR Terdeteksi
        function showCardPopup(card) {
            currentScannedCard = card;
            document.getElementById('popupCategory').textContent = card.category ? card.category.name : 'Card';
            document.getElementById('popupTarget').textContent = card.target_name;
            document.getElementById('popupName').textContent = card.name;
            document.getElementById('popupEffect').textContent = card.effect;
            document.getElementById('popupPoint').textContent = card.point_or_coin > 0 ? `+${card.point_or_coin} Koin / Poin` : 'Efek Aksi';
            document.getElementById('cardPopup').style.display = 'block';
        }

        function closePopup() {
            document.getElementById('cardPopup').style.display = 'none';
        }

        // Event Listener MindAR saat target ditemukan
        document.addEventListener('DOMContentLoaded', () => {
            renderHistory();
            document.querySelectorAll('[mindar-image-target]').forEach(el => {
                el.addEventListener('targetFound', () => {
                    const targetName = el.getAttribute('data-target-name');
                    const card = allCards.find(c => c.target_name === targetName);
                    if (card) showCardPopup(card);
                });
            });
        });
    </script>
</body>
</html>
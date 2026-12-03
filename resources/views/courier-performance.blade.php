
@extends('layouts.app')

@section('title', 'Courier Rating')

@section('content')
@php
    $couriers = $couriers ?? collect();
@endphp

<div class="rating-page">

    <div class="rating-page-header">
        <div>
            <h1>Courier Rating</h1>
            <p>
                Temukan performa courier berdasarkan rute pengiriman.
            </p>
        </div>
    </div>

    
    
            {{-- Pencarian rute --}}
            <form
                class="rating-search"
                id="ratingSearchForm"
                method="GET"
                action="{{ route('courier-performance') }}"
            >

                {{-- ID wilayah asal yang dipilih dari autocomplete --}}
                <input
                    type="hidden"
                    name="origin_id"
                    id="originId"
                    value="{{ request('origin_id', '') }}"
                >

                {{-- ID wilayah tujuan yang dipilih dari autocomplete --}}
                <input
                    type="hidden"
                    name="destination_id"
                    id="destinationId"
                    value="{{ request('destination_id', '') }}"
                >

                {{-- Asal Pengiriman --}}
                <div class="search-field autocomplete-field">

                    <label for="originInput">Asal Pengiriman</label>

                    <input
                        type="text"
                        id="originInput"
                        name="origin_text"
                        value="{{ $originText ?? '' }}"
                        placeholder="Ketik minimal 4 huruf kecamatan atau kota..."
                        autocomplete="off"
                        aria-autocomplete="list"
                        aria-controls="originSuggestions"
                        required
                    >

                    <div
                        class="suggestion-list"
                        id="originSuggestions"
                        role="listbox"
                    ></div>

                </div>

                {{-- Tujuan Pengiriman --}}
                <div class="search-field autocomplete-field">

                    <label for="destinationInput">Tujuan Pengiriman</label>

                    <input
                        type="text"
                        id="destinationInput"
                        name="destination_text"
                        value="{{ $destinationText ?? '' }}"
                        placeholder="Ketik minimal 4 huruf kecamatan atau kota..."
                        autocomplete="off"
                        aria-autocomplete="list"
                        aria-controls="destinationSuggestions"
                        required
                    >

                    <div
                        class="suggestion-list"
                        id="destinationSuggestions"
                        role="listbox"
                    ></div>

                </div>

                {{-- Tombol pencarian --}}
                <button
                    type="submit"
                    id="searchButton"
                    class="search-button"
                >
                    Cek Rating
                </button>
                <div id="searchMessage" class="search-message" role="status" aria-live="polite"></div>

            </form>


    {{-- Filter rating --}}
    <div class="rating-filter">
        <div>
            <h2>Daftar Courier</h2>
            <p>Rating berdasarkan rute pengiriman</p>
        </div>

        <div class="filter-control">
            <label for="ratingFilter">Urutkan rating:</label>

            <select id="ratingFilter">
                <option value="highest">Tertinggi</option>
                <option value="lowest">Terendah</option>
            </select>
        </div>
    </div>

    
{{-- Daftar courier --}}
<div class="courier-list" id="courierList">

    @if (isset($hasSearched) && $hasSearched)

        @forelse ($couriers as $courier)

            <div
                class="courier-card"
                data-origin="{{ strtolower($courier->origin_kecamatan . ', ' . $courier->origin) }}"
                data-destination="{{ strtolower($courier->destination_kecamatan . ', ' . $courier->destination) }}"
                data-rating="{{ $courier->rate_star }}"
            >

                <div class="courier-information">

                    <h3>{{ $courier->courier_name }}</h3>


                    <div class="courier-route">

                        <div class="route-item">
                            <span class="route-label">Origin</span>
                            <span class="route-location">
                                {{ $courier->origin_kecamatan }},
                                {{ $courier->origin }}
                            </span>
                        </div>

                        <span class="route-arrow">→</span>

                        <div class="route-item">
                            <span class="route-label">Destination</span>
                            <span class="route-location">
                                {{ $courier->destination_kecamatan }},
                                {{ $courier->destination }}
                            </span>
                        </div>

                    </div>

                </div>

                <div class="courier-rating">

                    <div
                        class="rating-stars"
                        aria-label="Rating {{ $courier->rate_star }} dari 5"
                    >

                        @for ($i = 1; $i <= 5; $i++)
                            @php
                                $fill = max(
                                    0,
                                    min(1, $courier->rate_star - ($i - 1))
                                ) * 100;
                            @endphp

                            <span
                                class="rating-star"
                                style="--fill: {{ $fill }}%;"
                            >★</span>
                        @endfor

                    </div>

                    <div class="rating-number">
                        {{ number_format((float) $courier->rate_star, 2) }}
                        <span>/ 5.00</span>
                    </div>

                </div>

            </div>

        @empty

            <div class="empty-result">
                <h3>Data tidak ditemukan</h3>
                <p>
                    Tidak ada courier yang sesuai dengan rute pencarian.
                </p>
            </div>

        @endforelse

    @else

        {{-- Tampilan awal sebelum pencarian --}}
        <div class="initial-search">

            <div class="initial-search-icon">
                <svg
                    xmlns="http://www.w3.org/2000/svg"
                    width="54"
                    height="54"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <circle cx="11" cy="11" r="7"></circle>
                    <path d="m20 20-4-4"></path>
                </svg>
            </div>

            <h3>Cari Performa Courier</h3>

            <p>
                Pilih asal dan tujuan pengiriman untuk melihat
                rating courier berdasarkan rute.
            </p>

        </div>

    @endif

</div>


    {{-- Pesan ketika data tidak ditemukan --}}
    <div class="empty-result" id="emptyResult" style="display: none;">
        <h3>Data tidak ditemukan</h3>
        <p>
            Tidak ada courier yang sesuai dengan rute pencarian.
        </p>
    </div>

</div>

{{-- JavaScript untuk pencarian dan filter --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    const originInput = document.getElementById('originInput');
    const destinationInput = document.getElementById('destinationInput');

    const searchButton = document.getElementById('searchButton');
    const ratingFilter = document.getElementById('ratingFilter');
    const courierList = document.getElementById('courierList');
    const emptyResult = document.getElementById('emptyResult');

    // =========================================
    // AUTOCOMPLETE WILAYAH
    // =========================================

    function setupAutocomplete(input, suggestionBox, hiddenInput) {

    let activeIndex = -1;
    let debounceTimer = null;
    let requestController = null;

    // Simpan pilihan wilayah terakhir yang sudah dikonfirmasi.
    let lastSelectedValue = {
        text: input.value,
        id: hiddenInput.value
    };

        // Tutup dropdown saran
        function closeSuggestions() {
            suggestionBox.classList.remove('show');
            suggestionBox.innerHTML = '';
            activeIndex = -1;
        }

        // Pilih wilayah
        function selectSuggestion(wilayah) {

            input.value = `${wilayah.kecamatan}, ${wilayah.kota}`;

            // Simpan ID wilayah yang dipilih
            hiddenInput.value = wilayah.id;

            // Perbarui pilihan terakhir yang sudah dikonfirmasi.
            lastSelectedValue = {
                text: input.value,
                id: wilayah.id
            };

            closeSuggestions();
            input.focus();
        }

        // Kembalikan input ke pilihan wilayah terakhir.
        function restoreLastSelectedValue() {

            input.value = lastSelectedValue.text;
            hiddenInput.value = lastSelectedValue.id;

            closeSuggestions();
        }

        // Mengatur pilihan menggunakan keyboard
        function updateActiveSuggestion(items) {

            items.forEach(function (item, index) {
                item.classList.toggle(
                    'active',
                    index === activeIndex
                );
            });

            if (items[activeIndex]) {
                items[activeIndex].scrollIntoView({
                    block: 'nearest'
                });
            }
        }

        // =========================================
        // PENCARIAN WILAYAH DENGAN DEBOUNCE 4 DETIK
        // =========================================

       function showSuggestions() {

        const keyword = input.value.trim();

        // Jika input dikosongkan, kembalikan pilihan terakhir.
        if (keyword.length === 0) {
            restoreLastSelectedValue();
            return;
        }

        // Hapus ID lama jika user mengubah pencarian
        hiddenInput.value = '';

        // Batalkan timer pencarian sebelumnya
        clearTimeout(debounceTimer);

            // Batalkan request sebelumnya
            if (requestController) {
                requestController.abort();
                requestController = null;
            }

            suggestionBox.innerHTML = '';
            activeIndex = -1;

            // Minimal 4 karakter
            if (keyword.length < 4) {
                closeSuggestions();
                return;
            }

            // Tampilkan pesan menunggu
            const hint = document.createElement('div');
            hint.className = 'suggestion-hint';
            hint.textContent = 'Mencari wilayah dalam 2 detik...';

            suggestionBox.appendChild(hint);
            suggestionBox.classList.add('show');

            // Tunggu 4 detik setelah ketikan terakhir
            debounceTimer = setTimeout(async function () {

                // Pastikan keyword belum berubah
                if (input.value.trim() !== keyword) {
                    return;
                }

                const controller = new AbortController();
                requestController = controller;

                try {

                    // Memanggil API Laravel
                    const response = await fetch(
                        `/api/wilayah?q=${encodeURIComponent(keyword)}`,
                        {
                            signal: controller.signal
                        }
                    );

                    const result = await response.json();

                    // Pastikan hasil masih sesuai input terbaru
                    if (input.value.trim() !== keyword) {
                        return;
                    }

                    // Periksa status HTTP
                    if (!response.ok) {
                        throw new Error(
                            result.message || 'Gagal mengambil data wilayah.'
                        );
                    }

                    suggestionBox.innerHTML = '';

                    // Periksa status dari API
                    if (result.success !== true) {

                        const message = document.createElement('div');
                        message.className = 'suggestion-empty';
                        message.textContent = result.message;

                        suggestionBox.appendChild(message);
                        suggestionBox.classList.add('show');

                        return;
                    }

                    // Ambil data dari properti data
                    const results = result.data;

                    // Periksa apakah data berupa array
                    if (!Array.isArray(results) || results.length === 0) {

                        const message = document.createElement('div');
                        message.className = 'suggestion-empty';
                        message.textContent = 'Wilayah tidak ditemukan.';

                        suggestionBox.appendChild(message);
                        suggestionBox.classList.add('show');

                        return;
                    }

                    // Pesan petunjuk dropdown
                    const resultHint = document.createElement('div');
                    resultHint.className = 'suggestion-hint';
                    resultHint.textContent = 'Pilih wilayah yang kamu cari';

                    suggestionBox.appendChild(resultHint);

                    // Tampilkan hasil pencarian
                    results.forEach(function (wilayah) {

                        const button = document.createElement('button');

                        button.type = 'button';
                        button.className = 'suggestion-item';
                        button.setAttribute('role', 'option');

                        const icon = document.createElement('span');
                        icon.className = 'suggestion-icon';
                        icon.textContent = '⌖';

                        const information = document.createElement('span');
                        information.className = 'suggestion-information';

                        const name = document.createElement('span');
                        name.className = 'suggestion-name';
                        name.textContent = wilayah.kecamatan;

                        const detail = document.createElement('span');
                        detail.className = 'suggestion-detail';
                        detail.textContent =
                            `${wilayah.kota}, ${wilayah.propinsi}`;

                        information.appendChild(name);
                        information.appendChild(detail);

                        button.appendChild(icon);
                        button.appendChild(information);

                        // Pilih wilayah dengan mouse
                        button.addEventListener('pointerdown', function (event) {
                            event.preventDefault();
                            selectSuggestion(wilayah);
                        });

                        suggestionBox.appendChild(button);
                    });

                    suggestionBox.classList.add('show');

                } catch (error) {

                    // Abaikan request yang dibatalkan
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Autocomplete error:', error);

                    suggestionBox.innerHTML = '';

                    const message = document.createElement('div');
                    message.className = 'suggestion-empty';
                    message.textContent =
                        'Gagal mengambil data wilayah. Silakan coba lagi.';

                    suggestionBox.appendChild(message);
                    suggestionBox.classList.add('show');
                }

            }, 2000);
        }

        // Jalankan pencarian setiap input berubah
        input.addEventListener('input', showSuggestions);

        // =========================================
        // NAVIGASI KEYBOARD
        // =========================================

        input.addEventListener('keydown', function (event) {

            const items = Array.from(
                suggestionBox.querySelectorAll('.suggestion-item')
            );

            if (!suggestionBox.classList.contains('show')) {
                return;
            }

            if (event.key === 'ArrowDown') {

                event.preventDefault();

                if (items.length > 0) {
                    activeIndex = (activeIndex + 1) % items.length;
                    updateActiveSuggestion(items);
                }
            }

            else if (event.key === 'ArrowUp') {

                event.preventDefault();

                if (items.length > 0) {
                    activeIndex = activeIndex <= 0
                        ? items.length - 1
                        : activeIndex - 1;

                    updateActiveSuggestion(items);
                }
            }

            else if (event.key === 'Enter' && activeIndex >= 0) {

                event.preventDefault();

                items[activeIndex].dispatchEvent(
                    new PointerEvent('pointerdown', {
                        bubbles: true
                    })
                );
            }

           else if (event.key === 'Escape') {
                restoreLastSelectedValue();
            }
        });

        // Tutup dropdown ketika input kehilangan fokus
        input.addEventListener('blur', function () {
            setTimeout(closeSuggestions, 150);
        });
    }
// =========================================
// PASANG AUTOCOMPLETE ORIGIN DAN DESTINATION
// =========================================

        setupAutocomplete(
            originInput,
            document.getElementById('originSuggestions'),
            document.getElementById('originId')
        );

        setupAutocomplete(
            destinationInput,
            document.getElementById('destinationSuggestions'),
            document.getElementById('destinationId')
        );

        // =========================================
        // VALIDASI FORM PENCARIAN
        // =========================================

        const ratingSearchForm = document.getElementById('ratingSearchForm');
        const searchMessage = document.getElementById('searchMessage');

        ratingSearchForm.addEventListener('submit', function(event) {
            const originId = document.getElementById('originId').value;
            const destinationId = document.getElementById('destinationId').value;

            // Validasi wilayah asal dan tujuan
            if (!originId || !destinationId) {
                event.preventDefault();

                alert(
                    'Silakan pilih wilayah asal dan tujuan dari daftar saran autocomplete.'
                );

                return;
            }

            // Tampilkan pesan loading
            searchMessage.textContent =
                'Sedang menghitung rating courier. Mohon tunggu...';

            searchMessage.classList.add('show');

            // Cegah tombol diklik berulang kali
            searchButton.disabled = true;
            searchButton.textContent = 'Memproses...';
        });

        // =========================================
        // PENGURUTAN RATING
        // =========================================

        function sortCouriers() {

            const cards = Array.from(
                courierList.querySelectorAll('.courier-card')
            );

            const sortValue = ratingFilter.value;

            cards.sort(function (a, b) {

                const ratingA = Number(a.dataset.rating);
                const ratingB = Number(b.dataset.rating);

                return sortValue === 'highest'
                    ? ratingB - ratingA
                    : ratingA - ratingB;
            });

            cards.forEach(function (card) {
                courierList.appendChild(card);
            });
        }

        ratingFilter.addEventListener('change', sortCouriers);

        // Urutkan hasil yang sudah ditampilkan.
        sortCouriers();

    // =========================================
    // FILTER COURIER
    // =========================================

    function filterCouriers() {

        const origin = originInput.value.trim().toLowerCase();
        const destination = destinationInput.value.trim().toLowerCase();
        const sortValue = ratingFilter.value;

        const cards = Array.from(
            courierList.querySelectorAll('.courier-card')
        );

        const visibleCards = cards.filter(function (card) {

            const cardOrigin = card.dataset.origin;
            const cardDestination = card.dataset.destination;

            const matchOrigin = cardOrigin.includes(origin);
            const matchDestination = cardDestination.includes(destination);

            return matchOrigin && matchDestination;
        });

        // Urutkan rating
        visibleCards.sort(function (a, b) {

            const ratingA = Number(a.dataset.rating);
            const ratingB = Number(b.dataset.rating);

            if (sortValue === 'highest') {
                return ratingB - ratingA;
            }

            return ratingA - ratingB;
        });

        // Sembunyikan semua kartu
        cards.forEach(function (card) {
            card.style.display = 'none';
        });

        // Tampilkan hasil pencarian
        visibleCards.forEach(function (card) {
            card.style.display = 'flex';
            courierList.appendChild(card);
        });

        // Tampilkan pesan jika tidak ada hasil
        emptyResult.style.display =
            visibleCards.length === 0 ? 'block' : 'none';
    }



    // Enter untuk menjalankan filter courier
    [originInput, destinationInput].forEach(function (input) {

        input.addEventListener('keydown', function (event) {

            if (event.key === 'Enter') {

                const suggestionBox = input.parentElement.querySelector(
                    '.suggestion-list'
                );

                if (
                    suggestionBox &&
                    suggestionBox.classList.contains('show')
                ) {

                    const activeItem = suggestionBox.querySelector(
                        '.suggestion-item.active'
                    );

                    if (activeItem) {
                        return;
                    }
                }

                event.preventDefault();
                filterCouriers();
            }
        });
    });


});
</script>


@endsection

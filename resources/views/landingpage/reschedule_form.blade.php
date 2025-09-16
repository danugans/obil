<x-layout>
    <div class="container py-5">
        <h3>Reschedule Booking #{{ $pemesanan->order_id }}</h3>
        <p>Meja: {{ $pemesanan->meja->tipe_meja }} | Jadwal lama: {{ $pemesanan->tanggal }}</p>

        <form action="{{ route('pemesanan.reschedule.submit', $pemesanan->id) }}" method="POST">
            @csrf

            <!-- Pilih Tanggal Baru -->
            <div class="mb-3">
                <label for="tanggal" class="form-label">Pilih Tanggal Baru</label>
                <input type="date" id="tanggal" name="tanggal" class="form-control" required>
            </div>

            <!-- Slot Availability -->
            <div class="mb-3">
                <label class="form-label">Pilih Slot Baru</label>
                <div id="time-slots" class="row row-cols-2 row-cols-sm-3 row-cols-md-4 g-3"></div>
            </div>

            <div id="selected-slots" class="mt-3"></div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Ajukan Reschedule</button>
                <a href="{{ route('riwayat.pemesanan') }}" class="btn btn-link">Batal</a>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tanggalInput = document.getElementById('tanggal');
            const timeSlots = document.getElementById('time-slots');
            const selectedContainer = document.getElementById('selected-slots');
            let selectedSlots = [];

            tanggalInput.addEventListener('change', function () {
                fetch(`{{ route('pemesanan.cek') }}?tanggal=${this.value}&id_meja={{ $pemesanan->id_meja }}&exclude_id={{ $pemesanan->id }}`)
                    .then(res => res.json())
                    .then(bookedSlots => {
                        timeSlots.innerHTML = '';
                        selectedSlots = [];
                        selectedContainer.innerHTML = '';

                        const timeOptions = [
                            "09:00", "10:00", "11:00", "12:00",
                            "13:00", "14:00", "15:00", "16:00",
                            "17:00", "18:00", "19:00", "20:00",
                            "21:00", "22:00", "23:00"
                        ];

                        timeOptions.forEach(start => {
                            const end = nextHour(start);
                            const isBooked = bookedSlots.includes(start);

                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.className = `btn ${isBooked ? 'btn-secondary disabled' : 'btn-outline-danger'} w-100 schedule-btn`;
                            btn.textContent = `${start} - ${end}`;
                            btn.dataset.start = start;
                            btn.dataset.end = end;
                            btn.dataset.price = {{ $pemesanan->meja->harga_sewa }};

                            if (!isBooked) {
                                btn.addEventListener('click', () => toggleSlot(btn));
                            }

                            const col = document.createElement('div');
                            col.className = 'col';
                            col.appendChild(btn);
                            timeSlots.appendChild(col);
                        });
                    });
            });

            function toggleSlot(btn) {
                const start = btn.dataset.start;
                const end = btn.dataset.end;
                const price = btn.dataset.price;

                const exists = selectedSlots.find(s => s.jam_mulai === start);

                if (exists) {
                    selectedSlots = selectedSlots.filter(s => s.jam_mulai !== start);
                    btn.classList.remove('btn-danger');
                    btn.classList.add('btn-outline-danger');
                } else {
                    selectedSlots.push({ jam_mulai: start, jam_akhir: end, harga: price });
                    btn.classList.remove('btn-outline-danger');
                    btn.classList.add('btn-danger');
                }

                updateHiddenInputs();
            }

            function updateHiddenInputs() {
                selectedContainer.innerHTML = '';
                selectedSlots.forEach((slot, idx) => {
                    selectedContainer.innerHTML += `
                        <input type="hidden" name="slots[${idx}][jam_mulai]" value="${slot.jam_mulai}">
                        <input type="hidden" name="slots[${idx}][jam_akhir]" value="${slot.jam_akhir}">
                        <input type="hidden" name="slots[${idx}][harga]" value="${slot.harga}">
                        <p>Jam: ${slot.jam_mulai} - ${slot.jam_akhir} | Rp${slot.harga.toLocaleString('id-ID')}</p>
                    `;
                });
            }

            function nextHour(time) {
                const [h, m] = time.split(':').map(Number);
                let date = new Date();
                date.setHours(h + 1, m);
                return date.toTimeString().slice(0,5);
            }
        });
    </script>
</x-layout>

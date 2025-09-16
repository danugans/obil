<x-layout>
    <div class="container py-5">
        <h3 class="mb-4 text-center">Beri Rating untuk Pemesanan #{{ $pemesanan->order_id }}</h3>

        <form method="POST" action="{{ route('rating.store') }}">
            @csrf
            <input type="hidden" name="pemesanan_id" value="{{ $pemesanan->id }}">

            <div class="mb-3 text-center">
                <label class="form-label fw-bold">Rating:</label>
                <div id="star-rating" class="mb-2">
                    @for ($i = 1; $i <= 5; $i++)
                        <i class="fas fa-star star" data-value="{{ $i }}"></i>
                    @endfor
                </div>
                <input type="hidden" name="nilai_rating" id="rating-value" required>
            </div>

            <div class="mb-3">
                <label for="komentar" class="form-label fw-bold">Komentar:</label>
                <textarea name="komentar" class="form-control" rows="3" placeholder="Tulis komentar Anda (opsional)"></textarea>
            </div>

            <button type="submit" class="btn btn-success w-100">Kirim Rating</button>
        </form>
    </div>

    <style>
        .star {
            font-size: 2rem;
            color: #ccc;
            cursor: pointer;
        }
        .star.active {
            color: gold;
        }
    </style>

    <script>
        const stars = document.querySelectorAll('.star');
        const ratingInput = document.getElementById('rating-value');

        stars.forEach(star => {
            star.addEventListener('click', function () {
                const rating = this.getAttribute('data-value');
                ratingInput.value = rating;

                stars.forEach(s => {
                    s.classList.remove('active');
                    if (s.getAttribute('data-value') <= rating) {
                        s.classList.add('active');
                    }
                });
            });
        });
    </script>
</x-layout>

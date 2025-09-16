<x-login>
  <section class="bg-light" style="padding-top: 6cm; padding-bottom: 3cm;">
    <div class="container">
      <div class="row justify-content-md-center">
        <div class="col-12 col-md-10 col-lg-8 col-xl-7 col-xxl-6">
          <h2 class="fs-1 mb-2 text-center">Daftar Akun</h2>
          <p class="fs-6 mb-2 text-center">Sudah punya akun? 
            <a href="{{ route('login') }}" style="color: #0094A8; text-decoration: none;">Login di sini</a>
          </p>
          <hr class="w-50 mx-auto mb-5 mb-xl-9 border-dark-subtle">
        </div>
      </div>
    </div>

    <div class="container">
      <div class="row gy-3 gy-md-4 gy-lg-0 align-items-xl-center">
        <div class="row justify-content-xl-center">
          <div class="col-12 col-xl-11">
            <div class="bg-white border rounded shadow-sm overflow-hidden">
              <!-- Update form action ke route proses registrasi -->
              <form action="{{ route('register.submit') }}" method="POST">
                @csrf
                <div class="row gy-4 gy-xl-5 p-4 p-xl-5">
                  <div class="col-12 col-md-6">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" placeholder="Masukkan Nama Lengkap" >
                  </div>
                  <div class="col-12 col-md-6">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan Username" value="{{ old('username') }}">
                  </div>
                  <div class="col-12 col-md-6">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                      <span class="input-group-text">@</span>
                      <input type="email" class="form-control" id="email" name="email" placeholder="Masukkan Email" value="{{ old('email') }}">
                    </div>
                  </div>
                  <div class="col-12 col-md-6">
                    <label for="nomor_telepon" class="form-label">Nomer WhatsApp Aktif</label>
                    <input type="text" class="form-control" id="nomor_telepon" name="nomor_telepon" placeholder="08Xxxxx" value="{{ old('nomor_telepon') }}">
                  </div>
                  <div class="col-12 col-md-6">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password (Minimal 6 Karakter)" >
                  </div>
                  <div class="col-12 col-md-6">
                    <label for="confirm_password" class="form-label">Konfirmasi Password</label>
                    <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="Konfirmasi Password" >
                  </div>
                  <div class="col-12">
                    <div class="form-check">
                      <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" >
                      <label class="form-check-label" for="flexCheckDefault">
                        Saya telah membaca dan menyetujui <span style="color: #0094A8;">Syarat Ketentuan</span> & <span style="color: #0094A8;">Kebijakan Privasi</span>
                      </label>
                    </div>
                  </div>
                  <div class="col-12">
                    <div class="d-grid">
                      <button class="btn btn-lg" type="submit" style="background-color: #0094A8; color: aliceblue;">Daftar Sekarang</button>
                    </div>
                  </div>
                </div>
              </form>
              
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</x-login>

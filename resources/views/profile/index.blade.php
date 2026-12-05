
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pelanggan - OVEnoma</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #FAF6EF;
            color: #29231F;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        a { text-decoration: none; color: inherit; }

        .navbar {
            min-height: 90px;
            background: #fff;
            border-bottom: 1px solid #EADBCE;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 15px 5%;
            gap: 25px;
        }

        .logo {
            font-family: 'Playfair Display', serif;
            font-size: 25px;
            font-weight: 700;
            color: #311B0F;
        }

        .logo small {
            display: block;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 10px;
            letter-spacing: 3px;
            font-weight: 500;
            color: #8B725F;
        }

        .nav-links {
            display: flex;
            gap: 30px;
            font-size: 14px;
            font-weight: 600;
            color: #51463E;
        }

        .account {
            border: 1px solid #EADBCE;
            padding: 12px 18px;
            border-radius: 30px;
            font-size: 13px;
        }

        .container {
            max-width: 1250px;
            margin: 30px auto 50px;
            padding: 0 25px;
        }

        .breadcrumb {
            font-size: 13px;
            color: #6E6259;
            margin-bottom: 18px;
        }

        .profile-banner {
            background: white;
            border: 1px solid #EADBCE;
            border-radius: 18px;
            padding: 25px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 3px 10px rgba(49, 27, 15, .03);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .avatar {
            width: 95px;
            height: 95px;
            border-radius: 50%;
            background: #F4EADB;
            border: 4px solid #F4EADB;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 34px;
            color: #493022;
        }

        .user-info h1 {
            font-family: 'Playfair Display', serif;
            font-size: 27px;
            margin: 0 0 8px;
            color: #311B0F;
        }

        .member {
            display: inline-block;
            background: #F4EADB;
            color: #805B3D;
            padding: 5px 10px;
            border-radius: 20px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 11px;
            vertical-align: middle;
        }

        .user-info p {
            margin: 5px 0;
            font-size: 13px;
            color: #6E6259;
        }

        .primary-button {
            background: #311B0F;
            color: white;
            padding: 13px 23px;
            border: 0;
            border-radius: 30px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .content {
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 38px;
            margin-top: 38px;
            margin-bottom: 50px;
        }

        .sidebar, .profile-card {
            background: white;
            border: 1px solid #EADBCE;
            border-radius: 18px;
            padding: 20px;
            height: fit-content;
            box-shadow: 0 3px 10px rgba(49, 27, 15, .03);
        }

        .side-item {
            display: block;
            padding: 15px;
            border-radius: 12px;
            margin-bottom: 5px;
            font-size: 14px;
            color: #51463E;
        }

        .side-item.active {
            background: #F4EADB;
            color: #311B0F;
            font-weight: 700;
        }

        .card-heading {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #EADBCE;
            padding-bottom: 18px;
            margin-bottom: 25px;
            gap: 15px;
        }

        .heading-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .heading-icon {
            background: #F4EADB;
            padding: 13px;
            border-radius: 12px;
            font-size: 20px;
        }

        .card-heading h2 {
            font-family: 'Playfair Display', serif;
            font-size: 23px;
            margin: 0 0 5px;
            color: #311B0F;
        }

        .card-heading p {
            font-size: 12px;
            color: #6E6259;
            margin: 0;
        }

        .edit-button {
            background: white;
            color: #493022;
            border: 1px solid #EADBCE;
            border-radius: 25px;
            padding: 9px 17px;
            font-family: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .fields {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .field {
            background: #F8F0E8;
            border-radius: 13px;
            padding: 17px;
        }

        .field.full { grid-column: 1 / -1; }

        .field label {
            display: block;
            font-size: 11px;
            font-weight: 700;
            color: #6E6259;
            margin-bottom: 7px;
        }

        .field input {
            width: 100%;
            border: 0;
            outline: none;
            background: transparent;
            color: #311B0F;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
        }

        .field input:disabled {
            opacity: 1;
            color: #311B0F;
        }

        .password-section {
            margin-top: 25px;
            border-top: 1px solid #EADBCE;
            padding-top: 20px;
        }

        .password-section h3 {
            font-family: 'Playfair Display', serif;
            color: #311B0F;
        }

        .form-actions {
            margin-top: 20px;
            display: none;
            gap: 10px;
        }

        .form-actions button {
            padding: 12px 20px;
            border-radius: 25px;
            cursor: pointer;
            font-family: inherit;
            font-weight: 600;
        }

        .save-button {
            background: #311B0F;
            color: white;
            border: 0;
        }

        .cancel-button {
            background: white;
            color: #493022;
            border: 1px solid #EADBCE;
        }

        .success {
            color: #287044;
            background: #EAF5EC;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .error {
            color: #A52D2D;
            font-size: 12px;
        }

        footer {
            background: #F8F0E8;
            border-top: 1px solid #EADBCE;
            padding: 40px 5% 20px;
        }

        .footer-grid {
            max-width: 1250px;
            margin: auto;
            display: grid;
            grid-template-columns: 1.5fr 1fr 1fr;
            gap: 50px;
        }

        footer h3 {
            font-family: 'Playfair Display', serif;
            color: #311B0F;
            font-size: 20px;
        }

        footer p, footer a {
            font-size: 13px;
            line-height: 1.9;
            color: #6E6259;
        }

        .copyright {
            max-width: 1250px;
            margin: 25px auto 0;
            padding-top: 18px;
            border-top: 1px solid #EADBCE;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            font-size: 11px;
            color: #6E6259;
        }

        @media (max-width: 800px) {
            .navbar { flex-wrap: wrap; }
            .nav-links {
                order: 3;
                width: 100%;
                overflow-x: auto;
                gap: 20px;
            }
            .content { grid-template-columns: 1fr; gap: 20px; }
            .footer-grid { grid-template-columns: 1fr; gap: 15px; }
            .profile-banner { align-items: flex-start; flex-direction: column; }
        }

        @media (max-width: 550px) {
            .container { padding: 0 15px; }
            .user-info { align-items: flex-start; }
            .avatar { width: 65px; height: 65px; font-size: 25px; }
            .user-info h1 { font-size: 20px; }
            .fields { grid-template-columns: 1fr; }
            .field.full { grid-column: auto; }
            .card-heading { align-items: flex-start; flex-wrap: wrap; }
            .copyright { flex-direction: column; }
        }
    </style>
</head>

<body>

<header class="navbar">
    <a href="{{ route('home') }}" class="logo">
        OVENoma
        <small>ARTISAN BAKEHOUSE</small>
    </a>

    <nav class="nav-links">
        <a href="{{ route('home') }}">Home</a>
        <a href="{{ route('home') }}#about">About Us</a>
        <a href="{{ route('catalog') }}">Katalog Produk</a>
        <span>Riwayat Pesanan</span>
    </nav>

    <a href="{{ route('profile.index') }}" class="account">♙ Akun Saya⌄</a>
</header>

<main class="container">

    <div class="breadcrumb">
        <a href="{{ route('home') }}">⌂ Beranda</a> › Profil Pelanggan
    </div>

    <section class="profile-banner">
        <div class="user-info">
            <div class="avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>

            <div>
                <h1>
                    {{ $user->name }}
                    <span class="member">✧ Member</span>
                </h1>
                <p>✉ {{ $user->email }}</p>
                <p>♧ {{ $user->phone }}</p>
            </div>
        </div>

        <button class="primary-button" type="button"
            onclick="enableEdit()">✎ Edit Profil</button>
    </section>

    <section class="content">

        <aside class="sidebar">
            <a href="{{ route('profile.index') }}" class="side-item active">
                ♙ &nbsp; 1. Profil
            </a>
            <div class="side-item">▤ &nbsp; 2. Pesanan Saya</div>
            <div class="side-item">☆ &nbsp; 3. Loyalty Card</div>
        </aside>

        <section class="profile-card">

            <div class="card-heading">
                <div class="heading-left">
                    <div class="heading-icon">♙</div>
                    <div>
                        <h2>Profil Pelanggan</h2>
                        <p>Data identitas utama untuk pesanan dan sapaan di toko.</p>
                    </div>
                </div>

                <button class="edit-button" type="button"
                    onclick="enableEdit()">✎ Ubah</button>
            </div>

            @if(session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="error">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" id="profileForm">
                @csrf
                @method('PUT')

                <div class="fields">
                    <div class="field">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name"
                            value="{{ old('name', $user->name) }}" disabled required>
                    </div>

                    <div class="field">
                        <label>Alamat Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $user->email) }}" disabled required>
                    </div>

                    <div class="field full">
                        <label>Nomor Telepon / WhatsApp</label>
                        <input type="text" name="phone"
                            value="{{ old('phone', $user->phone) }}" disabled required>
                    </div>
                </div>

                <div class="password-section" id="passwordSection" style="display:none;">
                    <h3>Ganti Password</h3>

                    <div class="fields">
                        <div class="field">
                            <label>Password Baru</label>
                            <input type="password" name="password">
                        </div>

                        <div class="field">
                            <label>Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation">
                        </div>
                    </div>
                </div>

                <div class="form-actions" id="formActions">
                    <button type="submit" class="save-button">Simpan Perubahan</button>
                    <button type="button" class="cancel-button" onclick="location.reload()">
                        Batal
                    </button>
                </div>
            </form>
        </section>
    </section>
</main>

<footer>
    <div class="footer-grid">
        <div>
            <h3>◉ OVENoma</h3>
            <p>Toko bakery & patisserie artisan yang menyajikan roti sourdough fermentasi alami, pastry bermentega Prancis, dan kue klasik berkualitas tinggi.</p>
            <p><b>Bakehouse Malang:</b> Jl. Janalin Aja Dulu, No. 1, Lowokwaru, Kota Malang</p>
            <p><b>Jam Operasional:</b> Setiap Hari, 07:00 – 20:00 WIB</p>
        </div>

        <div>
            <h3>Menu Navigasi</h3>
            <p><a href="{{ route('home') }}">Home</a></p>
            <p><a href="{{ route('home') }}#about">About Us</a></p>
            <p><a href="{{ route('catalog') }}">Katalog Produk</a></p>
            <p>Riwayat Pesanan</p>
            <p>Detail Pesanan</p>
        </div>

        <div>
            <h3>Layanan Pelanggan</h3>
            <p>Menerima pesanan pre-order, catering acara, dan pengiriman kurir instan seluruh wilayah Jakarta & Tangerang Selatan.</p>
            <p><b>WhatsApp: +62 812-3456-7890</b></p>
        </div>
    </div>

    <div class="copyright">
        <span>© 2025 OVENoma Artisan Bakery & Pastry. Hak Cipta Dilindungi.</span>
        <span>Dipanggang dengan cinta, fermentasi alami & mentega Prancis murni.</span>
    </div>
</footer>

<script>
    function enableEdit() {
        document.querySelectorAll('#profileForm input[name="name"], #profileForm input[name="email"], #profileForm input[name="phone"]')
            .forEach(input => input.disabled = false);

        document.getElementById('passwordSection').style.display = 'block';
        document.getElementById('formActions').style.display = 'flex';
    }
</script>

</body>
</html>

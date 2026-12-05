
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pelanggan - OVEnoma</title>

    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,400;1,600&amp;family=Plus+Jakarta+Sans:wght@400;500;600;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&amp;display=swap" rel="stylesheet"/>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        "background": "#FAF6EF",
                        "surface": "#FAF6EF",
                        "surface-card": "#FFFFFF",
                        "primary": "#493022",
                        "primary-dark": "#311B0F",
                        "secondary": "#A9784F",
                        "secondary-light": "#F4EADB",
                        "on-surface": "#29231F",
                        "on-surface-muted": "#6E6259",
                        "outline-soft": "#EADBCE",
                    },
                    fontFamily: {
                        serif: ["Playfair Display", "serif"],
                        sans: ["Plus Jakarta Sans", "sans-serif"],
                    }
                }
            }
        }
    </script>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #FAF6EF;
            color: #29231F;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        a { text-decoration: none; }

        .profile-container {
            max-width: 1250px;
            width: 100%;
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
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 13px 15px;
            border-radius: 12px;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 500;
            color: #51463E;
            border: 1px solid transparent;
            transition: background-color 0.2s ease, color 0.2s ease, border-color 0.2s ease, transform 0.2s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.2s ease;
        }

        .side-item:not(.active):hover {
            background: #FAF2E6;
            color: #311B0F;
            border-color: #EADBCE;
            transform: translateX(4px);
        }

        .side-item.active {
            background: #F4EADB;
            color: #311B0F;
            font-weight: 700;
        }

        .side-logout {
            width: 100%;
            border: 1px solid transparent;
            border-top-color: #EADBCE;
            background: transparent;
            text-align: left;
            font-family: inherit;
            cursor: pointer;
            color: #A52D2D;
            margin-top: 10px;
            padding-top: 14px;
            border-radius: 12px;
        }

        .side-logout:hover {
            background: #FDF2F2;
            color: #841E1E;
            border-color: #F3C5C5;
            transform: translateX(4px);
        }

        @keyframes fadeUpProfile {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .profile-banner, .sidebar, .profile-card {
            animation: fadeUpProfile 0.4s cubic-bezier(0.22, 1, 0.36, 1) both;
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
            font-size: 17px;
            font-weight: 700;
            margin: 0 0 12px;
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

        @media (max-width: 800px) {
            .content { grid-template-columns: 1fr; gap: 20px; }
            .profile-banner { align-items: flex-start; flex-direction: column; }
        }

        @media (max-width: 550px) {
            .profile-container { padding: 0 15px; }
            .user-info { align-items: flex-start; }
            .avatar { width: 65px; height: 65px; font-size: 25px; }
            .user-info h1 { font-size: 20px; }
            .fields { grid-template-columns: 1fr; }
            .field.full { grid-column: auto; }
            .card-heading { align-items: flex-start; flex-wrap: wrap; }
        }
    </style>
</head>

<body class="min-h-screen flex flex-col bg-background text-on-surface font-sans antialiased">

@include('checkout.partials.customer_header', ['activeNav' => 'profile'])

<main class="profile-container flex-1">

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
                ♙ &nbsp; Profil
            </a>
            <a href="{{ route('orders.index') }}" class="side-item">▤ &nbsp; Pesanan Saya</a>
            <a href="{{ route('loyalty.index') }}" class="side-item">☆ &nbsp; Loyalty Card</a>
            <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                @csrf
                <button type="submit" class="side-item side-logout">↪ &nbsp; Logout</button>
            </form>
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

@include('checkout.partials.customer_footer')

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

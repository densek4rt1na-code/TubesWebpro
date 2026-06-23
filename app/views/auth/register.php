<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Smart Maritim</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{
            font-family:'Poppins',sans-serif;
        }

        body{
            min-height:100vh;
            background:
            linear-gradient(
                rgba(0,0,0,.7),
                rgba(0,0,0,.7)
            ),
            url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e');
            background-size:cover;
            background-position:center;
            display:flex;
            justify-content:center;
            align-items:center;
            padding:30px;
        }

        .register-card{
            width:700px;
            background:rgba(255,255,255,.08);
            backdrop-filter:blur(15px);
            border:1px solid rgba(255,255,255,.2);
            border-radius:20px;
            padding:40px;
            color:white;
        }

        .logo{
            text-align:center;
            margin-bottom:30px;
        }

        .logo h1{
            color:#14B8A6;
            font-size:36px;
            font-weight:700;
        }

        .form-control,
        .form-select{
            background:rgba(255,255,255,.08);
            border:1px solid rgba(255,255,255,.15);
            color:white;
        }

        .form-control:focus,
        .form-select:focus{
            background:rgba(255,255,255,.12);
            color:white;
            border-color:#14B8A6;
            box-shadow:none;
        }

        .form-control::placeholder{
            color:#bbb;
        }

        .btn-register{
            background:#14B8A6;
            border:none;
        }

        .btn-register:hover{    
            background:#0F9B8E;
        }

        a{
            color:#14B8A6;
            text-decoration:none;
        }
    </style>
</head>
<body>  
    <div class="register-card">
        <div class="logo">
            <h1>⚓</h1>
            <h2>Smart Maritim</h2>
            <p>Buat Akun Baru</p>
        </div>

        <form method="POST" action="?page=register-process">
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama_lengkap" class="form-control" required>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="confirm_password" class="form-control" required>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Jenis Kelamin</label>
                    <select name="jenis_kelamin" class="form-select">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" class="form-control">
                </div>
            </div>

            <div class="mb-3">
                <label>No HP / WhatsApp</label>
                <input type="text" name="no_hp" class="form-control">
            </div>

            <button type="submit" class="btn btn-register text-white w-100"> Daftar Sekarang </button>
            <div class="text-center mt-3">
                Sudah punya akun?
                <a href="?page=login">
                    Login di sini
                </a>
            </div>
        </form>
    </div>
</body>
</html>
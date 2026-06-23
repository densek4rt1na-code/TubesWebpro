<!DOCTYPE html>
<html>
<head>

<meta charset="UTF-8">
<title>Login Smart Maritim</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
    *{
        font-family:'Poppins',sans-serif;
    }

    body{
        height:100vh;
        background:
        linear-gradient(
            rgba(0,0,0,.65),
            rgba(0,0,0,.65)
        ),
        url('https://images.unsplash.com/photo-1500375592092-40eb2168fd21');
        background-size:cover;
        background-position:center;
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .login-card{
        width:450px;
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

    .btn-login{
        background:#14B8A6;
        border:none;
    }

    .btn-login:hover{
        background:#0F9B8E;
    }
</style>
</head>

<body>
    <div class="login-card">
        <div class="logo">
            <h1>⚓</h1>
            <h2>Smart Maritim</h2>
            <p>Kupang Dashboard</p>
        </div>

        <a href="?page=home" class="d-inline-block mb-3" style="color:#94A3B8;text-decoration:none;font-size:14px;">
            &larr; Kembali ke Homepage
        </a>

        <form method="POST">
            <div class="mb-3">
                <label>Email</label>
                <input type="text" name="username" class="form-control">
            </div>

            <div class="mb-3">
                <label>Password</label>
            <input type="password" name="password" class="form-control">
            </div>

            <button type="submit" name="login" class="btn btn-login text-white w-100"> Masuk </button>
            <div class="text-center mt-3">
                Belum punya akun?
                <a href="?page=register" style="color:#14B8A6;text-decoration:none;font-weight:600;"> Daftar Sekarang </a>
            </div>
        </form>
    </div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart Maritim Kupang</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{
            font-family: 'Poppins', sans-serif;
        }

        body{
            background:#0B1120;
            color:white;
            min-height:100vh;

            overflow-x:hidden;
        }

        .navbar-custom{
            background:#111827;
            border-bottom:1px solid #1F2937;
            height:70px;

            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            z-index: 9999;
        }

        .logo-text{
            font-size:22px;
            font-weight:700;
            color:#14B8A6;
        }

        .welcome-text{
            color:#9CA3AF;
            font-size:14px;
        }

        .user-badge{
            background:#14B8A6;
            color:white;
            padding:10px 15px;
            border-radius:50px;
            font-weight:600;
        }

        .sidebar{
            position:fixed;
            top:70px;
            left:0;
            width:250px;
            height:100vh;
            background:#111827;
            border-right:1px solid #1F2937;
            padding:20px;
        }

        .sidebar-title{
            color:#14B8A6;
            font-size:14px;
            text-transform:uppercase;
            margin-bottom:20px;
            font-weight:600;
        }

        .sidebar a{
            display:block;
            color:#E5E7EB;
            text-decoration:none;
            padding:12px 15px;
            margin-bottom:10px;
            border-radius:10px;
            transition:.3s;
        }

        .sidebar a:hover{
            background:#14B8A6;
            color:white;
        }

        .main-content{
            margin-left:260px;
            margin-top:70px;
            padding:30px;

            max-width:calc(100% - 260px);
            overflow:hidden;
        }

        .card{
            background:#111827;
            color:white;
            border:1px solid #1F2937;
            border-radius:15px;
        }

        .card-header{
            background:#0F172A;
            color:#14B8A6;
            border-bottom:1px solid #1F2937;
        }

        .table{
            color:white;
        }

        .table th{
            color:#14B8A6;
        }

        .table-hover tbody tr:hover{
            background:#1F2937;
            color:white;
        }

        .modal-content{
            background:#111827;
            border:1px solid #14B8A6;
            border-radius:20px;
        }

        .modal-backdrop.show{
            backdrop-filter: blur(8px);
        }
        .page-heading{display:flex;align-items:flex-end;justify-content:space-between;gap:24px;margin-bottom:26px}.page-heading h1{font-size:30px;font-weight:700;margin:5px 0 6px}.page-heading p{color:#94A3B8;margin:0;max-width:620px}.page-kicker,.modal-kicker{color:#2DD4BF;font-size:12px;font-weight:700;letter-spacing:.12em;text-transform:uppercase}
        .btn-maritime{background:#14B8A6;border-color:#14B8A6;color:#fff;font-weight:600;padding:10px 18px;border-radius:10px}.btn-maritime:hover{background:#0D9488;border-color:#0D9488;color:#fff;transform:translateY(-1px)}
        .data-card{background:#111827;border:1px solid #1F2937;border-radius:16px;overflow:hidden;box-shadow:0 18px 45px rgba(0,0,0,.16)}.maritime-table thead th{background:#0F172A;color:#94A3B8;border-bottom:1px solid #263244;padding:15px 18px;font-size:12px;letter-spacing:.05em;text-transform:uppercase;white-space:nowrap}.maritime-table tbody td{background:#111827;color:#E5E7EB;border-color:#1F2937;padding:14px 18px;white-space:nowrap}.maritime-table tbody tr:hover td{background:#151F30}
        .data-thumbnail,.photo-placeholder{width:72px;height:54px;border-radius:10px}.data-thumbnail{object-fit:cover;border:1px solid #334155}.photo-placeholder{display:grid;place-items:center;background:#1E293B;color:#64748B;font-size:20px;border:1px dashed #475569}.record-id{display:block;color:#64748B;font-size:11px;margin-top:3px}.status-pill{display:inline-flex;padding:6px 10px;border-radius:999px;font-size:12px;font-weight:600}.status-sailing{background:rgba(20,184,166,.15);color:#5EEAD4}.status-docked{background:rgba(59,130,246,.15);color:#93C5FD}.status-maintenance{background:rgba(245,158,11,.15);color:#FCD34D}
        .btn-icon{width:34px;height:34px;display:inline-grid;place-items:center;padding:0;border-radius:8px;margin-left:4px}.btn-edit{background:rgba(59,130,246,.13);color:#93C5FD;border:1px solid rgba(59,130,246,.2)}.btn-edit:hover{background:#2563EB;color:#fff}.btn-delete{background:rgba(239,68,68,.12);color:#FCA5A5;border:1px solid rgba(239,68,68,.2)}.btn-delete:hover{background:#DC2626;color:#fff}
        .modal-header,.modal-footer{border-color:#263244;padding:20px 24px}.modal-body{padding:24px}.modal-title{font-weight:700;margin-top:3px}.form-label{font-size:13px;font-weight:600;color:#CBD5E1}.form-label span,.form-hint{color:#64748B;font-weight:400}.form-hint{font-size:12px;margin-top:7px}.form-control,.form-select{background:#0F172A;border:1px solid #334155;color:#F8FAFC;border-radius:9px;padding:10px 12px}.form-control:focus,.form-select:focus{background:#0F172A;color:#fff;border-color:#14B8A6;box-shadow:0 0 0 .2rem rgba(20,184,166,.13)}.form-control::placeholder{color:#64748B}.form-select option{background:#0F172A;color:#fff}.alert{border:0;border-radius:11px;display:flex;align-items:center;gap:9px}.text-maritime{color:#2DD4BF}.empty-state{text-align:center;padding:45px;color:#64748B}.empty-state i{font-size:34px}.empty-state p{margin:8px 0 0}
        @media(max-width:768px){.navbar-custom{height:62px}.logo-text{font-size:17px}.welcome-text,.navbar-custom strong{display:none}.sidebar{position:fixed;top:auto;bottom:0;width:100%;height:70px;padding:8px;display:flex;overflow-x:auto;z-index:9998;border-right:0;border-top:1px solid #1F2937}.sidebar-title,.sidebar hr{display:none}.sidebar a{flex:0 0 88px;text-align:center;padding:9px 4px;margin:0;font-size:10px}.sidebar a i{display:block;font-size:18px}.main-content{margin:62px 0 76px;padding:20px 14px;max-width:100%;overflow:visible}.page-heading{align-items:flex-start;flex-direction:column}.page-heading h1{font-size:25px}.page-heading .btn{width:100%}}
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom">
    <div class="container-fluid px-4">
        <span class="logo-text">
            ⚓ Smart Maritim Kupang
        </span>
        <div class="ms-auto d-flex align-items-center gap-3">
            <div class="text-end">
                <div class="welcome-text">
                    Selamat Datang
                </div>

                <strong>
                    <?= $_SESSION['nama'] ?? 'User'; ?>
                </strong>
            </div>

            <div class="user-badge">
                <?= strtoupper(substr($_SESSION['nama'] ?? 'U',0,1)); ?>
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid mt-4">

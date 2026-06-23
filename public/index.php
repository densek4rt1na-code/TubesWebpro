<?php

session_start();

$page = $_GET['page'] ?? 'home';

require_once '../app/controllers/AuthController.php';
require_once '../app/controllers/DashboardController.php';
require_once '../app/controllers/KapalController.php';
require_once '../app/controllers/TangkapanController.php';
require_once '../app/controllers/ParkingController.php';
require_once '../app/controllers/FishPriceController.php';
require_once '../app/controllers/ApiController.php';

$auth = new AuthController();

if (isset($_POST['login'])) {
    $auth->login();
}

$page = $_GET['page'] ?? 'home';

switch ($page) {

    case 'login':
        require '../app/views/auth/login.php';
        break;

    case 'register':
        require '../app/views/auth/register.php';
        break;

    case 'register-process':
        $auth = new AuthController();
        $auth->register();
        break;

    case 'dashboard':
        $dashboard = new DashboardController();
        $dashboard->index();
        break;

    case 'home':
    require '../app/views/home/index.php';
    break;

    case 'kapal':
        $kapalController = new KapalController();
        $kapalController->index();
        break;

    case 'tambah-kapal':
        $kapalController = new KapalController();
        $kapalController->create();
        break;

    case 'edit-kapal':
        $kapalController = new KapalController();
        $kapalController->edit();
        break;

    case 'update-kapal':
        $kapalController = new KapalController();
        $kapalController->update();
        break;

    case 'hapus-kapal':
        $kapalController = new KapalController();
        $kapalController->delete();
        break;

    case 'tangkapan':
        $tangkapanController = new TangkapanController();
        $tangkapanController->index();
        break;

    case 'tambah-tangkapan':
        $tangkapanController = new TangkapanController();
        $tangkapanController->create();
        break;

    case 'edit-tangkapan':
        $tangkapanController = new TangkapanController();
        $tangkapanController->edit();
        break;

    case 'update-tangkapan':
        $tangkapanController = new TangkapanController();
        $tangkapanController->update();
        break;

    case 'hapus-tangkapan':
        $tangkapanController = new TangkapanController();
        $tangkapanController->delete();
        break;

    case 'parking': (new ParkingController())->index(); break;
    case 'tambah-parking': (new ParkingController())->create(); break;
    case 'update-parking': (new ParkingController())->update(); break;
    case 'hapus-parking': (new ParkingController())->delete(); break;

    case 'fish-price': (new FishPriceController())->index(); break;
    case 'tambah-fish-price': (new FishPriceController())->create(); break;
    case 'update-fish-price': (new FishPriceController())->update(); break;
    case 'hapus-fish-price': (new FishPriceController())->delete(); break;

    case 'api-kapal':
        (new ApiController())->kapal();
        break;

    case 'api-tangkapan':
        (new ApiController())->tangkapan();
        break;

    case 'logout':
        session_destroy();
        header("Location: ?page=home");
        exit;
    
    default:
        echo "404 Page Not Found";
}

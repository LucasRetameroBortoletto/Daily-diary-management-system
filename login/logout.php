<?php 

require_once __DIR__ . '/../database/config.php';

if(isset($_SESSION['user_info'])) {
    $_SESSION['user_info'] = [];
    session_unset();
    session_destroy();

    echo "<script>
        alert('Logout realizado com sucesso');
        window.location.href = '/login/login.php';
    </script>";
    exit();
} else {
    echo "<script>
        alert('Você não possui uma sessão ativa');
        window.location.href = '/login/login.php';
    </script>";
    exit();
}


?>
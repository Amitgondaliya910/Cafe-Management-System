<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 🛑 આખી સેશન ડિસ્ટ્રોય કરવાના બદલે, જે રોલ લૉગઆઉટ કરવા માગે છે માત્ર તેના જ સેશન કીઝ અનસેટ કરો
// જેથી એક બ્રાઉઝરમાં એડમિન, સ્ટાફ કે કસ્ટમર એકબીજાના સેશનને અસર ન કરે.

if (isset($_GET['role']) && $_GET['role'] === 'admin') {
    unset($_SESSION['admin_id'], $_SESSION['admin_uid'], $_SESSION['admin_name'], $_SESSION['admin_role'], $_SESSION['admin_email']);
} elseif (isset($_GET['role']) && $_GET['role'] === 'staff') {
    unset($_SESSION['staff_id'], $_SESSION['staff_uid'], $_SESSION['staff_name'], $_SESSION['staff_role'], $_SESSION['staff_email']);
} else {
    // ડિફોલ્ટ કસ્ટમર સેશન સાફ કરો
    unset($_SESSION['user_id'], $_SESSION['user_uid'], $_SESSION['first_name'], $_SESSION['role'], $_SESSION['user_email']);
}

// જો સેશનમાં બીજું કશું જ ન બચ્યું હોય તો જ સેશન ડિસ્ટ્રોય કરો, બાકી ચાલુ રાખો
if (empty($_SESSION['user_id']) && empty($_SESSION['admin_id']) && empty($_SESSION['staff_id'])) {
    $_SESSION = array();
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    session_destroy();
}

// 🚪 કસ્ટમર કે એડમિનને સક્સેસફુલી લોગિન પેજ પર મોકલી આપો
header("Location: login.php");
exit;
?>
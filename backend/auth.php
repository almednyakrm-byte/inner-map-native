<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// تسجيل دخول
function login($username, $password) {
    // استعلام للتحقق من وجود المستخدم
    $query = "SELECT * FROM user WHERE username = ? AND password = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
    
    // إذا وجد المستخدم، قم بإنشاء جلسة
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        return true;
    } else {
        return false;
    }
}

// تسجيل مستخدم جديد
function register($username, $password, $email) {
    // استعلام لإضافة مستخدم جديد
    $query = "INSERT INTO user (username, password, email) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("sss", $username, $password, $email);
    $stmt->execute();
    
    // إذا تم إضافة المستخدم بنجاح، قم بإنشاء جلسة
    if ($stmt->affected_rows > 0) {
        $_SESSION['user_id'] = $conn->insert_id;
        return true;
    } else {
        return false;
    }
}

// تسجيل خروج
function logout() {
    // حذف الجلسة
    unset($_SESSION['user_id']);
    session_destroy();
}

// واجهة برمجة تطبيقات REST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['action']) && $_POST['action'] == 'login') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        if (login($username, $password)) {
            echo json_encode(array('success' => true));
        } else {
            echo json_encode(array('success' => false));
        }
    } elseif (isset($_POST['action']) && $_POST['action'] == 'register') {
        $username = $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        if (register($username, $password, $email)) {
            echo json_encode(array('success' => true));
        } else {
            echo json_encode(array('success' => false));
        }
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (isset($_GET['action']) && $_GET['action'] == 'logout') {
        logout();
        echo json_encode(array('success' => true));
    }
}
?>
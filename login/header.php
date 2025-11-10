session_start();
require_once '../inc/db_connect.php';

if (!isset($_SESSION['loggedin']) && isset($_COOKIE['rememberme'])) {
    $token = $_COOKIE['rememberme'];
    $query = $conn->prepare("SELECT id, username FROM users WHERE remember_token = ?");
    $query->bind_param("s", $token);
    $query->execute();
    $result = $query->get_result();
    if ($user = $result->fetch_assoc()) {
        $_SESSION['loggedin'] = true;
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = 'user';
    }
    $query->close();
}

    <?php
    require '../config/db.php';

    $user_id = $_GET['user_id'];

    $sql = "SELECT COUNT(*) as cnt FROM fit_member WHERE mb_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $user_id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();

    echo json_encode([
        "exists" => $result['cnt'] > 0
    ]);
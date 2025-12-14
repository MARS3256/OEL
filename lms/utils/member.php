<?php
// utils/member.php - Member related functions

// Get all members
function getAllMembers($db, $where = [], $params = []) {
    $baseWhere = ["role = 'user'"];
    $allWhere = array_merge($baseWhere, $where);
    $whereClause = "WHERE " . implode(" AND ", $allWhere);
    
    $sql = "SELECT * FROM users $whereClause ORDER BY id DESC";
    $stmt = $db->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get single member by ID
function getMemberById($db, $id) {
    $stmt = $db->prepare("SELECT * FROM users WHERE id = ? AND role = 'user'");
    $stmt->execute([$id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// Get next auto ID for new member
function getNextMemberId($db) {
    return $db->query("SELECT COALESCE(MAX(id), 0) + 1 FROM users")->fetchColumn();
}

// Check if username exists
function usernameExists($db, $userid, $excludeId = null) {
    if ($excludeId) {
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE userid = ? AND id != ?");
        $stmt->execute([$userid, $excludeId]);
    } else {
        $stmt = $db->prepare("SELECT COUNT(*) FROM users WHERE userid = ?");
        $stmt->execute([$userid]);
    }
    return $stmt->fetchColumn() > 0;
}

// Add new member
function addMember($db, $name, $userid, $password, $dept = '') {
    $stmt = $db->prepare("INSERT INTO users (userid, name, password, role, dept) VALUES (?, ?, ?, 'user', ?)");
    $stmt->execute([$userid, $name, password_hash($password, PASSWORD_DEFAULT), $dept]);
    return $db->lastInsertId();
}

// Update member
function updateMember($db, $id, $name, $userid, $dept, $password = null) {
    if ($password) {
        $stmt = $db->prepare("UPDATE users SET name=?, userid=?, dept=?, password=? WHERE id=?");
        return $stmt->execute([$name, $userid, $dept, password_hash($password, PASSWORD_DEFAULT), $id]);
    } else {
        $stmt = $db->prepare("UPDATE users SET name=?, userid=?, dept=? WHERE id=?");
        return $stmt->execute([$name, $userid, $dept, $id]);
    }
}

// Delete member
function deleteMember($db, $id) {
    // Release any books first
    $db->prepare("UPDATE books SET status='available', member_id=NULL WHERE member_id=?")->execute([$id]);
    $stmt = $db->prepare("DELETE FROM users WHERE id=? AND role='user'");
    return $stmt->execute([$id]);
}

// Get departments for filter
function getDepartments($db) {
    return $db->query("SELECT DISTINCT dept FROM users WHERE role='user' AND dept IS NOT NULL AND dept != '' ORDER BY dept")->fetchAll(PDO::FETCH_COLUMN);
}
?>

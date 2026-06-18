<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// جلب جميع الخرائط
function getMaps() {
    // استعلام لجلب جميع الخرائط
    $query = "SELECT * FROM map";
    $result = $conn->query($query);
    $maps = array();
    while ($row = $result->fetch_assoc()) {
        $maps[] = $row;
    }
    return $maps;
}

// إضافة خريطة جديدة
function addMap($name, $description) {
    // استعلام لإضافة خريطة جديدة
    $query = "INSERT INTO map (name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $name, $description);
    $stmt->execute();
    
    // إذا تم إضافة الخريطة بنجاح، قم بإرجاع الرقم التعريفي للخريطة
    if ($stmt->affected_rows > 0) {
        return $conn->insert_id;
    } else {
        return null;
    }
}

// تحديث خريطة
function updateMap($id, $name, $description) {
    // استعلام لتحديث خريطة
    $query = "UPDATE map SET name = ?, description = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $name, $description, $id);
    $stmt->execute();
    
    // إذا تم تحديث الخريطة بنجاح، قم بإرجاع الرقم التعريفي للخريطة
    if ($stmt->affected_rows > 0) {
        return $id;
    } else {
        return null;
    }
}

// حذف خريطة
function deleteMap($id) {
    // استعلام لحذف خريطة
    $query = "DELETE FROM map WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    // إذا تم حذف الخريطة بنجاح، قم بإرجاع الرقم التعريفي للخريطة
    if ($stmt->affected_rows > 0) {
        return $id;
    } else {
        return null;
    }
}

// واجهة برمجة تطبيقات REST
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $maps = getMaps();
    echo json_encode($maps);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $id = addMap($name, $description);
    if ($id) {
        echo json_encode(array('id' => $id));
    } else {
        echo json_encode(array('error' => 'Failed to add map'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $name = $_PUT['name'];
    $description = $_PUT['description'];
    $id = updateMap($id, $name, $description);
    if ($id) {
        echo json_encode(array('id' => $id));
    } else {
        echo json_encode(array('error' => 'Failed to update map'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    $id = deleteMap($id);
    if ($id) {
        echo json_encode(array('id' => $id));
    } else {
        echo json_encode(array('error' => 'Failed to delete map'));
    }
}
?>
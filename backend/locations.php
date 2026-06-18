<?php
// الاتصال بقاعدة البيانات
require_once 'db.php';

// جلب جميع المواقع
function getLocations() {
    // استعلام لجلب جميع المواقع
    $query = "SELECT * FROM location";
    $result = $conn->query($query);
    $locations = array();
    while ($row = $result->fetch_assoc()) {
        $locations[] = $row;
    }
    return $locations;
}

// إضافة موقع جديد
function addLocation($name, $description) {
    // استعلام لإضافة موقع جديد
    $query = "INSERT INTO location (name, description) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ss", $name, $description);
    $stmt->execute();
    
    // إذا تم إضافة الموقع بنجاح، قم بإرجاع الرقم التعريفي للموقع
    if ($stmt->affected_rows > 0) {
        return $conn->insert_id;
    } else {
        return null;
    }
}

// تحديث موقع
function updateLocation($id, $name, $description) {
    // استعلام لتحديث موقع
    $query = "UPDATE location SET name = ?, description = ? WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ssi", $name, $description, $id);
    $stmt->execute();
    
    // إذا تم تحديث الموقع بنجاح، قم بإرجاع الرقم التعريفي للموقع
    if ($stmt->affected_rows > 0) {
        return $id;
    } else {
        return null;
    }
}

// حذف موقع
function deleteLocation($id) {
    // استعلام لحذف موقع
    $query = "DELETE FROM location WHERE id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    
    // إذا تم حذف الموقع بنجاح، قم بإرجاع الرقم التعريفي للموقع
    if ($stmt->affected_rows > 0) {
        return $id;
    } else {
        return null;
    }
}

// واجهة برمجة تطبيقات REST
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $locations = getLocations();
    echo json_encode($locations);
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $id = addLocation($name, $description);
    if ($id) {
        echo json_encode(array('id' => $id));
    } else {
        echo json_encode(array('error' => 'Failed to add location'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    $id = $_PUT['id'];
    $name = $_PUT['name'];
    $description = $_PUT['description'];
    $id = updateLocation($id, $name, $description);
    if ($id) {
        echo json_encode(array('id' => $id));
    } else {
        echo json_encode(array('error' => 'Failed to update location'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    $id = $_DELETE['id'];
    $id = deleteLocation($id);
    if ($id) {
        echo json_encode(array('id' => $id));
    } else {
        echo json_encode(array('error' => 'Failed to delete location'));
    }
}
?>
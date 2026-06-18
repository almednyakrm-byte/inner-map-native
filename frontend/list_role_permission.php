<?php
// استدعاء API للحصول على البيانات
$ch = curl_init('http://localhost/role_permission.php');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($ch);
curl_close($ch);
$data = json_decode($data, true);
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة صلاحيات الأدوار</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">قائمة صلاحيات الأدوار</h1>
        <table class="table-auto w-full">
            <thead>
                <tr>
                    <th class="px-4 py-2">اسم الدور</th>
                    <th class="px-4 py-2">اسم الصلاحية</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($data as $item) { ?>
                    <tr>
                        <td class="px-4 py-2"><?php echo $item['role_name']; ?></td>
                        <td class="px-4 py-2"><?php echo $item['permission_name']; ?></td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body>
</html>
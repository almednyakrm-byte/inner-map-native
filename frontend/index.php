<?php
// استدعاء API للحصول على البيانات
$ch = curl_init('http://localhost/auth.php');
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
    <title>الصفحة الرئيسية</title>
    <link href="https://cdn.tailwindcss.com" rel="stylesheet">
</head>
<body>
    <div class="container mx-auto p-4 pt-6 mt-10">
        <h1 class="text-3xl font-bold mb-4">الصفحة الرئيسية</h1>
        <div id="maps" class="mb-4"></div>
        <div id="locations" class="mb-4"></div>
        <div id="directions" class="mb-4"></div>
    </div>
    <script>
        // استدعاء API للحصول على البيانات
        fetch('http://localhost/maps.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('maps').innerHTML = data.map((item) => `<p>${item.name}</p>`).join('');
            });
        fetch('http://localhost/locations.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('locations').innerHTML = data.map((item) => `<p>${item.name}</p>`).join('');
            });
        fetch('http://localhost/directions.php')
            .then(response => response.json())
            .then(data => {
                document.getElementById('directions').innerHTML = data.map((item) => `<p>${item.name}</p>`).join('');
            });
    </script>
</body>
</html>
<?php
$endpoint = 'http://localhost/API1/api/api.php';

/* ===== CREATE ===== */
if (isset($_POST['create'])) {
    $data = [
        'naam' => $_POST['naam'],
        'prijs' => $_POST['prijs']
    ];

    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "POST",
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($data)
    ]);
    curl_exec($ch);
    curl_close($ch);
}

/* ===== UPDATE ===== */
if (isset($_POST['update'])) {
    $data = [
        'id' => $_POST['id'],
        'naam' => $_POST['naam'],
        'prijs' => $_POST['prijs']
    ];

    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "PUT",
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($data)
    ]);
    curl_exec($ch);
    curl_close($ch);
}

/* ===== DELETE ===== */
if (isset($_POST['delete'])) {
    $data = ['id' => $_POST['id']];

    $ch = curl_init($endpoint);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => "DELETE",
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($data)
    ]);
    curl_exec($ch);
    curl_close($ch);
}

/* ===== READ ===== */
$ch = curl_init($endpoint);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$producten = json_decode($response, true);
if (!is_array($producten)) {
    $producten = [];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product client</title>
</head>
<body>

<h2>Product toevoegen</h2>
<form method="post">
    Naam: <input type="text" name="naam" required>
    Prijs: <input type="number" step="0.01" name="prijs" required>
    <button name="create">Toevoegen</button>
</form>

<h2>Producten</h2>
<table border="1" cellpadding="5">
<tr>
    <th>ID</th><th>Naam</th><th>Prijs</th><th>Acties</th>
</tr>

<?php foreach ($producten as $p): ?>
<tr>
<form method="post">
    <td><?= $p['id'] ?></td>
    <td><input name="naam" value="<?= htmlspecialchars($p['naam']) ?>"></td>
    <td><input name="prijs" value="<?= $p['prijs'] ?>"></td>
    <td>
        <input type="hidden" name="id" value="<?= $p['id'] ?>">
        <button name="update">Update</button>
        <button name="delete">Delete</button>
    </td>
</form>
</tr>
<?php endforeach; ?>
</table>

</body>
</html>

<?php
$host = 'db';
$dbname = 'app_db';
$user = 'app_user';
$pass = trim(file_get_contents('/run/secrets/db_password'));

$conn = pg_connect("host=$host dbname=$dbname user=$user password=$pass");

if (!$conn) {
    die("Koneksi ke database gagal.");
}

$query = "SELECT id, nama, judul, isi FROM public.tes_backup ORDER BY id ASC";
$result = pg_query($conn, $query);

if (!$result) {
    die("Gagal menjalankan query: " . pg_last_error($conn));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web Orang Ganteng - Data Catatan</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #fef2f2;
            color: #1f2937;
            padding: 2rem 1rem;
        }
        .wrapper {
            max-width: 850px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(220, 38, 38, 0.12);
            border-top: 6px solid #dc2626;
            padding: 2rem;
        }
        h1 {
            color: #dc2626;
            font-size: 1.75rem;
            margin-bottom: 0.75rem;
        }
        .db-status {
            display: inline-block;
            background-color: #fee2e2;
            color: #991b1b;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-weight: 600;
            margin-bottom: 1.5rem;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 1.5rem;
        }
        th, td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #fecaca;
            text-align: left;
        }
        th {
            background-color: #dc2626;
            color: #ffffff;
            font-weight: 600;
        }
        tr:nth-child(even) {
            background-color: #fff5f5;
        }
        .empty-msg {
            padding: 1rem;
            background: #fff5f5;
            border-left: 4px solid #dc2626;
            margin-bottom: 1.5rem;
        }
        .back-link {
            display: inline-block;
            color: #dc2626;
            text-decoration: none;
            font-weight: 600;
        }
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <main class="wrapper">
        <h1>Web Orang Ganteng - Data Catatan</h1>
        <div class="db-status">Terhubung ke Database PostgreSQL</div>

        <?php if (pg_num_rows($result) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama</th>
                        <th>Judul</th>
                        <th>Isi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = pg_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['nama']) ?></td>
                            <td><?= htmlspecialchars($row['judul']) ?></td>
                            <td><?= htmlspecialchars($row['isi']) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p class="empty-msg">Belum ada data tersimpan di database.</p>
        <?php endif; ?>

        <a class="back-link" href="index.html">&larr; Kembali ke Halaman Utama</a>
    </main>
</body>
</html>
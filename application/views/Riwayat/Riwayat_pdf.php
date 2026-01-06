    <!DOCTYPE html>
    <html>
    <head>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        h3 { text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
    </head>
    <body>
    <h3>Riwayat Servis</h3>
    <table>
        <thead>
        <tr>
            <th>No</th>
            <th>Layanan</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Catatan</th>
        </tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach ($riwayat as $r): ?>
            <tr>
            <td><?= $no++ ?></td>
            <td><?= $r['layanan'] ?></td>
            <td><?= date('d M Y, H:i', strtotime($r['tanggal'])) ?></td>
            <td><?= ucfirst($r['status']) ?></td>
            <td><?= $r['catatan'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    </body>
    </html>

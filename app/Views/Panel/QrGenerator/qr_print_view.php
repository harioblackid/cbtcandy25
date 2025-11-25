<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Cetak QR Code Server</title>
    <style>
        @media print {
            .page-break {
                page-break-after: always;
            }

            body {
                margin: 0;
            }
        }

        body {
            font-family: Arial, sans-serif;
            text-align: center;
            margin: 0;
            padding: 0;
        }

        .qr-container {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            height: 100vh;
            border: 5px solid #2F539B;
            padding: 40px;
            box-sizing: border-box;
            page-break-inside: avoid;
        }

        .qr-container img.logo {
            width: 100px;
            margin-bottom: 10px;
        }

        .qr-container h1,
        .qr-container h2 {
            margin: 5px 0;
        }

        .qr-container img.qr {
            margin-top: 20px;
            width: 400px;
            height: 400px;
        }
    </style>
</head>

<body>
    <?php for ($i = 0; $i < $jumlah_ruang; $i++): ?>
        <div class="qr-container">
            <img class="logo" src="<?= base_url('assets/img/' . $setting->logo) ?>" alt="Logo">
            <h1><?= esc($setting->nama_sekolah) ?></h1>
            <h2><?= esc($nama_ujian) ?></h2>
            <h1>Ruang <?= $i + 1 ?></h1>
            <img class="qr" src="<?= $qr_codes[$i]->getDataUri() ?>" alt="QR Code Server">
        </div>
        <?php if ($i + 1 < $jumlah_ruang): ?>
            <div class="page-break"></div>
        <?php endif; ?>
    <?php endfor; ?>


    <script>
        window.onload = function() {
            window.print();
        };

        window.onafterprint = function() {
            window.close();
        };
    </script>
</body>

</html>
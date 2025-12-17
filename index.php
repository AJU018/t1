<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pelajar</title>

    <style>
        /* style keseluruhan halaman */
        body {
            font-family: Arial, sans-serif;
            background: #f7f7f7;
            padding: 20px;
        }

        /* Tajuk utama */
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 25px;
        }

        /* Kotak form carian */
        .card {
            background: white;
            max-width: 450px;
            margin: auto;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        /* Label input */
        label {
            font-weight: bold;
            color: #444;
        }

        /* Input carian */
        input[type="text"] {
            width: 95%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 16px;
        }

        /* Butang carian */
        button {
            width: 100%;
            background: #1a73e8;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 10px;
        }

        /* Hover butang */
        button:hover {
            background: #0057c2;
        }

        /* Kotak hasil carian */
        #result {
            margin-top: 25px;
            background: white;
            padding: 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        /* Setiap item/rekod subjek */
        .item-box {
            padding: 10px;
            margin-bottom: 10px;
            background: #eef3ff;
            border-left: 4px solid #1a73e8;
            border-radius: 6px;
        }
    </style>
</head>
<body>

    <h1>Carian Subjek DIPA</h1>

    <!-- Kotak form carian -->
    <div class="card">
        <form id="icForm">
            <label>Masukkan carian kod / Nama modul / Semester:</label>
            <input type="text" id="ic" name="ic" placeholder="mock" required>
            <label for="contoh" id="contoh">Contoh carian : 4063 / Semester 3</label>
            <button type="submit">Carian</button>
        </form>
    </div>

    <!-- Tempat paparan hasil API -->
    <div id="result"></div>

    <script>

        // Tangkap event submit pada form dengan id "icForm"
        document.getElementById('icForm').addEventListener('submit', function(e) {

        e.preventDefault(); // Elakkan page reload selepas submit

        // Dapatkan nilai input yang dimasukkan oleh pengguna
        const ic = document.getElementById('ic').value;

        // Hantar request POST ke API
        fetch('https://elite2b.com/kelasapi/endpointamali.php', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/x-www-form-urlencoded' // Hantar data sebagai form URL encoded
            },
            body: 'cari=' + encodeURIComponent(ic) // Sertakan input pengguna sebagai body
        })

        // Terima response dari server dan convert ke JSON
        .then(response => response.json())
        .then(data => {

            // Tangkap div untuk paparan hasil
            const resultDiv = document.getElementById('result');
            resultDiv.innerHTML = ''; // Kosongkan div sebelum paparkan hasil baru

            // Semak jika status API berjaya dan data berbentuk array
            if (data.status === 'success' && Array.isArray(data.data)) {

                const total = data.data.length; // Jumlah item yang dijumpai
                resultDiv.innerHTML += `<h1>Total Subjek Dijumpai: ${total}</h1>`;

                // Jika ada data, paparkan setiap item
                if (total > 0) {
                    data.data.forEach(item => {

                        resultDiv.innerHTML += `
                            <div class="item-box">
                                <br>
                                <strong>Nama Modul:</strong> ${item.modul}<br><br>
                                <strong>Kod Modul:</strong> ${item.kod}<br><br>
                                <strong>Semester:</strong> ${item.sem}<br><br>
                            </div>
                        `;
                    });

                } else {
                    // Jika tiada data dijumpai
                    resultDiv.innerHTML += `<p>TIADA DATA DIJUMPAI.</p>`;
                }

            } else {
                // Jika API gagal atau status bukan success
                resultDiv.textContent = 'TIADA DATA ATAU API ERROR.';
            }

        })
        .catch(error => {
            // Tangkap sebarang ralat semasa fetch
            console.error('Fetch error:', error);
            document.getElementById('result').textContent = 'GAGAL MENDAPATKAN DATA.';
        });
    });
    </script>
</body>
</html>
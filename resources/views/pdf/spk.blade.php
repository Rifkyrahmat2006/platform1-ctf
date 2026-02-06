<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Tugas - {{ $spk_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Arial', sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #000;
        }
        .container {
            padding: 20px;
            max-width: 800px;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 3px solid #000;
            padding-bottom: 15px;
        }
        .company-name {
            font-size: 18pt;
            font-weight: bold;
            color: #0066cc;
            margin-bottom: 5px;
        }
        .company-tagline {
            font-size: 10pt;
            color: #666;
            margin-bottom: 10px;
        }
        .company-info {
            font-size: 9pt;
            color: #333;
            line-height: 1.4;
        }
        .document-title {
            text-align: center;
            margin: 30px 0;
        }
        .document-title h1 {
            font-size: 16pt;
            font-weight: bold;
            text-decoration: underline;
            margin-bottom: 5px;
        }
        .document-number {
            font-size: 11pt;
            font-weight: bold;
        }
        .content {
            margin: 30px 0;
        }
        .content p {
            text-align: justify;
            margin-bottom: 15px;
        }
        .details-table {
            width: 100%;
            margin: 20px 0;
        }
        .details-table td {
            padding: 5px 0;
            vertical-align: top;
        }
        .details-table td:first-child {
            width: 30%;
            font-weight: bold;
        }
        .details-table td:nth-child(2) {
            width: 5%;
        }
        .details-table td:last-child {
            width: 65%;
        }
        .signature-section {
            margin-top: 50px;
            text-align: right;
        }
        .signature-box {
            display: inline-block;
            text-align: center;
            min-width: 200px;
        }
        .signature-box .date {
            margin-bottom: 10px;
        }
        .signature-box .title {
            margin-bottom: 70px;
            font-weight: bold;
        }
        .signature-box .name {
            font-weight: bold;
            border-top: 1px solid #000;
            padding-top: 5px;
            display: inline-block;
            min-width: 180px;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 2px solid #000;
            font-size: 9pt;
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header / Kop Surat -->
        <div class="header">
            <div class="company-name">PT LUMINTOO SUKSES INCOMSO</div>
            <div class="company-tagline">Innovation • Quality • Excellence</div>
            <div class="company-info">
                Jl. Contoh No. 123, Jakarta 12345<br>
                Telp: (021) 1234-5678 | Email: info@lumintoo.com | Website: www.lumintoo.com
            </div>
        </div>

        <!-- Judul Dokumen -->
        <div class="document-title">
            <h1>SURAT TUGAS</h1>
            <div class="document-number">Nomor: {{ $spk_number }}</div>
        </div>

        <!-- Isi Surat -->
        <div class="content">
            <p>Yang bertanda tangan di bawah ini:</p>
            
            <table class="details-table" style="margin-bottom: 25px;">
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td>Aisyah Zakiyyah, B.Eng., M.I.C.</td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td>Direktur Utama</td>
                </tr>
                <tr>
                    <td>Perusahaan</td>
                    <td>:</td>
                    <td>PT Lumintoo Sukses Incomso</td>
                </tr>
            </table>

            <p>Dengan ini memberikan tugas kepada:</p>

            <table class="details-table" style="margin-bottom: 25px;">
                <tr>
                    <td>Nama</td>
                    <td>:</td>
                    <td><strong>{{ $pic_name }}</strong></td>
                </tr>
                <tr>
                    <td>Jabatan</td>
                    <td>:</td>
                    <td><strong>{{ $pic_position->name }}</strong></td>
                </tr>
            </table>

            <p>Untuk melaksanakan pekerjaan dengan detail sebagai berikut:</p>

            <table class="details-table">
                <tr>
                    <td>Nama Project</td>
                    <td>:</td>
                    <td><strong>{{ $project->name }}</strong></td>
                </tr>
                <tr>
                    <td>Client</td>
                    <td>:</td>
                    <td>{{ $client->name }}@if($client->company) ({{ $client->company }})@endif</td>
                </tr>
                @if($project->service)
                <tr>
                    <td>Layanan</td>
                    <td>:</td>
                    <td>{{ $project->service->name }} ({{ $project->service->service_number }})</td>
                </tr>
                @elseif($project->category)
                <tr>
                    <td>Kategori</td>
                    <td>:</td>
                    <td>{{ $project->category }}</td>
                </tr>
                @endif
                <tr>
                    <td>Periode Pelaksanaan</td>
                    <td>:</td>
                    <td>
                        {{ $project->start_date->format('d F Y') }} 
                        @if($project->end_date)
                            s/d {{ $project->end_date->format('d F Y') }}
                        @else
                            (Ongoing)
                        @endif
                    </td>
                </tr>
                @if($project->description)
                <tr>
                    <td>Deskripsi</td>
                    <td>:</td>
                    <td>{{ $project->description }}</td>
                </tr>
                @endif
            </table>

            <p style="margin-top: 25px;">
                Demikian surat tugas ini dibuat untuk dapat dilaksanakan dengan sebaik-baiknya 
                dan penuh tanggung jawab.
            </p>
        </div>

        <!-- Tanda Tangan -->
        <div class="signature-section">
            <div class="signature-box">
                <div class="date">Jakarta, {{ $spk_date->format('d F Y') }}</div>
                <div class="title">Direktur Utama</div>
                <div class="name">Aisyah Zakiyyah, B.Eng., M.I.C.</div>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            Dokumen ini dibuat secara elektronik dan sah tanpa tanda tangan basah
        </div>
    </div>
</body>
</html>
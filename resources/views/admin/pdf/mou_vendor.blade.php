<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Surat Perjanjian Kerja Sama - {{ $order->mou_number ?? $order->order_number }}</title>
    <style>
        @page { size: A4 portrait; margin: 0; }
        * { box-sizing: border-box; }
        html, body { margin: 0; padding: 0; }
        body {
            color: #000;
            background: #fff;
            font-family: "Times New Roman", Times, serif;
            font-size: 11.5pt;
            line-height: 1.5;
        }
        p { margin: 0 0 4mm; padding: 0; }
        table { border-collapse: collapse; border-spacing: 0; }
        td, th { overflow-wrap: break-word; word-wrap: break-word; }

        /* Each section is deliberately authored as one A4 page to follow the supplied 13-page reference. */
        .page {
            width: 210mm;
            min-height: 297mm;
            margin: 0;
            padding: 11mm 24mm 12mm;
            page-break-after: always;
            position: relative;
        }
        .page:last-child { page-break-after: auto; }
        .mou-header {
            margin: 0 -17mm 5mm;
            padding: 0 0 4mm;
            border-bottom: 6px solid #000;
        }
        .mou-header-table { width: 100%; table-layout: fixed; }
        .mou-header-table td { padding: 0; border: 0; vertical-align: middle; }
        .mou-header-logo { width: 35%; padding-left: 2mm !important; text-align: left; }
        .mou-header-logo img { max-width: 60mm; max-height: 27mm; }
        .mou-header-text { width: 65%; text-align: right; line-height: 1.1; }
        .mou-header-main { font-size: 12.5pt; font-weight: bold; }
        .mou-header-sub { font-size: 11.5pt; font-weight: bold; }
        .mou-header-address { margin-top: 4mm; font-size: 9.5pt; line-height: 1.25; }

        .center { text-align: center; }
        .right { text-align: right; }
        .justify { text-align: justify; }
        .bold { font-weight: bold; }
        .italic { font-style: italic; }
        .underline { text-decoration: underline; }
        .paragraph { text-align: justify; line-height: 1.55; }
        .dynamic.empty { color: #e21b23; }
        .dynamic.filled { color: #000; }

        .title { margin: 2mm 0 5mm; text-align: center; }
        .title-main { font-size: 15pt; font-weight: bold; text-decoration: underline; line-height: 1.2; }
        .title-number { margin-top: 1.5mm; font-size: 11.5pt; }

        .party-table { width: 100%; table-layout: fixed; margin: 0 0 3mm; }
        .party-table td { padding: 0; border: 0; vertical-align: top; line-height: 1.5; }
        .party-number { width: 6%; }
        .party-label { width: 16%; }
        .party-colon { width: 4%; text-align: center; }
        .party-value { width: 74%; }
        .party-description { margin: 0 0 4mm; text-align: justify; line-height: 1.55; }

        .article-title { margin: 1mm 0 6mm; text-align: center; font-size: 14pt; font-weight: bold; line-height: 1.18; }
        .article-title .line { display: block; }
        .sub-heading { margin-bottom: 2.5mm; font-weight: bold; }
        .legal-list { margin: 0; padding-left: 10mm; }
        .legal-list li { margin-bottom: 2.5mm; padding-left: 1.5mm; text-align: justify; line-height: 1.52; }
        .legal-list li:last-child { margin-bottom: 0; }
        .legal-list.alpha { padding-left: 13mm; list-style-type: lower-alpha; }
        .legal-list.alpha li { margin-bottom: 0; }
        .legal-list.compact li { margin-bottom: 2mm; }
        .continued-list { list-style: none; padding-left: 0; }
        .continued-list > li { position: relative; padding-left: 10mm; }
        .continued-list > li > .continued-number { position: absolute; left: 0; width: 8.5mm; text-align: right; }

        .sub-number { margin: 2mm 0; font-weight: bold; }
        .schedule-table { width: 100%; table-layout: fixed; margin: 1mm 0 4mm; }
        .schedule-table td { padding: 0; border: 0; vertical-align: top; line-height: 1.55; }
        .schedule-label { width: 28%; padding-left: 7mm !important; }
        .schedule-colon { width: 4%; text-align: center; }
        .schedule-value { width: 68%; }

        .items-table { width: 100%; table-layout: fixed; margin-top: 2mm; }
        .items-table th, .items-table td { border: 1px solid #000; padding: 2mm 1.2mm; vertical-align: middle; overflow-wrap: break-word; word-wrap: break-word; }
        .items-table th { background: #d9e5f7; text-align: center; font-size: 8.8pt; font-weight: bold; line-height: 1.2; }
        .items-table td { font-size: 9.2pt; line-height: 1.35; }
        .items-table .col-no { width: 5%; text-align: center; }
        .items-table .col-description { width: 27%; text-align: left; }
        .items-table .col-quantity { width: 8%; text-align: center; }
        .items-table .col-unit { width: 9%; text-align: center; }
        .items-table .col-price { width: 18%; text-align: right; }
        .items-table .col-days { width: 8%; text-align: center; }
        .items-table .col-subtotal { width: 26%; text-align: right; }
        .money-table { width: 100%; table-layout: fixed; }
        .money-table td { border: 0 !important; padding: 0 !important; font-size: 9pt; line-height: 1.2; }
        .money-prefix { width: 19%; text-align: left; }
        .money-value { width: 81%; text-align: right; white-space: nowrap; }
        .items-total-row td { background: #fff2cc; font-weight: bold; }
        .empty-placeholder { color: #e21b23; }

        .signature-date { margin: 14mm 6mm 0 0; text-align: right; }
        .signature-table { width: 100%; table-layout: fixed; margin-top: 37mm; }
        .signature-table td { width: 50%; padding: 0; border: 0; vertical-align: top; text-align: left; }
        .signature-title { margin-bottom: 5mm; text-align: center; }
        .signature-space { height: 44mm; text-align: center; }
        .signature-name { font-weight: bold; text-decoration: underline; line-height: 1.3; }
        .signature-role { font-size: 10.5pt; line-height: 1.35; }

        .payment-list { margin: 0; padding-left: 11mm; list-style-type: disc; }
        .payment-list li { margin: 0; padding-left: 1mm; line-height: 1.5; }
        .keep-together { page-break-inside: avoid; }
    

/* Keep the Address label, colon, and formatted address in the same table row. */
        .party-table .party-label,
        .party-table .party-colon {
            white-space: nowrap;
            vertical-align: top !important;
        }

        .party-table .party-value {
            vertical-align: top !important;
            white-space: normal;
            overflow-wrap: break-word;
            word-wrap: break-word;
        }

    </style>
</head>
<body>
@php
    $logoDb = \App\Models\Setting::where('key', 'logo_sc')->value('value');
    $logoPath = $logoDb ? storage_path('app/public/' . $logoDb) : null;

    $partyTwoName = $order->full_name ?? optional($order->user)->name ?? '';
    $partyTwoPosition = $order->position ?? '';
    $partyTwoOrganization = $order->organization ?? '';
    $partyTwoAddress = \App\Support\DocumentAddressFormatter::format($order->address ?? '');
    $partyTwoPhone = $order->phone_number ?? '';
    $eventName = $order->proker_name ?? '';

    $agreementDate = $order->created_at
        ? \Carbon\Carbon::parse($order->created_at)->locale('id')->translatedFormat('l, d F Y')
        : '';
    $agreementDateShort = $order->created_at
        ? \Carbon\Carbon::parse($order->created_at)->locale('id')->translatedFormat('d F Y')
        : '';
    $paymentDueDate = $order->invoice_due_date ?? $order->start_date;
    $paymentDueDateFormatted = $paymentDueDate
        ? \Carbon\Carbon::parse($paymentDueDate)->locale('id')->translatedFormat('d F Y')
        : '';

    $rentalDays = max(1, (int) ($rentalDays ?? 1));
    $vendorItems = $order->orderItems->filter(function ($detail) {
        return $detail->item
            && $detail->item->transaction_type === 'Peralatan'
            && $detail->item->transaction_detail === 'Vendor Rental';
    })->values();

    $isFreeOrder = ($order->organization ?? '') === 'Student Council';
    $itemRows = $vendorItems->map(function ($detail) use ($rentalDays, $isFreeOrder) {
        $quantity = max(0, (int) ($detail->quantity ?? 0));
        $basePrice = (int) ($detail->item->price ?? 0);
        $subtotal = $isFreeOrder ? 0 : max(0, (int) ($detail->subtotal_price ?? 0));
        // Display the existing per-day catalog rate. Rental duration is shown separately in the Hari column.
        $rentalPrice = $isFreeOrder ? 0 : $basePrice;
        $name = trim((string) ($detail->item->name ?? ''));
        return [
            'name' => $name,
            'quantity' => $quantity,
            'price' => $rentalPrice,
            'days' => $rentalDays,
            'subtotal' => $subtotal,
        ];
    });

    $grandTotal = (int) $itemRows->sum('subtotal');
    $mouTaxAmount = method_exists($order, 'getMouTaxAmount')
        ? (int) $order->getMouTaxAmount($grandTotal)
        : 0;
    $mouGrandTotal = max(0, $grandTotal - $mouTaxAmount);

    $money = function ($value) {
        return number_format((int) $value, 2, ',', '.');
    };
    $moneyWhole = function ($value) {
        return number_format((int) $value, 0, ',', '.');
    };
    $dynamicClass = function ($value) {
        return ($value === null || trim((string) $value) === '')
            ? 'dynamic empty'
            : 'dynamic filled';
    };

    $terbilang = function ($number) use (&$terbilang) {
        $number = (int) abs($number);
        $words = ['', 'Satu', 'Dua', 'Tiga', 'Empat', 'Lima', 'Enam', 'Tujuh', 'Delapan', 'Sembilan', 'Sepuluh', 'Sebelas'];
        if ($number === 0) return 'Nol';
        if ($number < 12) return $words[$number];
        if ($number < 20) return $terbilang($number - 10) . ' Belas';
        if ($number < 100) return $terbilang((int) ($number / 10)) . ' Puluh' . (($number % 10) ? ' ' . $terbilang($number % 10) : '');
        if ($number < 200) return 'Seratus' . (($number - 100) ? ' ' . $terbilang($number - 100) : '');
        if ($number < 1000) return $terbilang((int) ($number / 100)) . ' Ratus' . (($number % 100) ? ' ' . $terbilang($number % 100) : '');
        if ($number < 2000) return 'Seribu' . (($number - 1000) ? ' ' . $terbilang($number - 1000) : '');
        if ($number < 1000000) return $terbilang((int) ($number / 1000)) . ' Ribu' . (($number % 1000) ? ' ' . $terbilang($number % 1000) : '');
        if ($number < 1000000000) return $terbilang((int) ($number / 1000000)) . ' Juta' . (($number % 1000000) ? ' ' . $terbilang($number % 1000000) : '');
        if ($number < 1000000000000) return $terbilang((int) ($number / 1000000000)) . ' Miliar' . (($number % 1000000000) ? ' ' . $terbilang($number % 1000000000) : '');
        return (string) $number;
    };

    $placeholderName = $partyTwoName !== '' ? $partyTwoName : 'Nama Lengkap';
    $placeholderPosition = $partyTwoPosition !== '' ? $partyTwoPosition : 'Jabatan tanpa instansi (contoh: Pemilik, Manajer, Supervisor)';
    $placeholderOrganization = $partyTwoOrganization !== '' ? $partyTwoOrganization : 'Nama Instansi';
    $placeholderAddress = $partyTwoAddress !== '' ? $partyTwoAddress : 'Nama Jalan/Nomor, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten, Provinsi - Kode Pos';
    $placeholderPhone = $partyTwoPhone !== '' ? $partyTwoPhone : '+62 XXX-XXXX-XXXX';
    $placeholderEvent = $eventName !== '' ? $eventName : 'Nama Kegiatan';
@endphp

{{-- PAGE 1: IDENTITAS PARA PIHAK --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
    <div class="title">
        <div class="title-main">SURAT PERJANJIAN KERJA SAMA</div>
        <div class="title-number">Nomor: <span class="{{ $dynamicClass($order->mou_number ?? $order->order_number) }}">{{ $order->mou_number ?? $order->order_number }}</span></div>
    </div>

    <p class="paragraph">Pada hari ini <span class="{{ $dynamicClass($agreementDate) }}">{{ $agreementDate ?: 'Tanggal Perjanjian' }}</span> kami yang bertanda tangan di bawah ini:</p>

    <table class="party-table">
        <tr><td class="party-number" rowspan="5">1.</td><td class="party-label">Nama</td><td class="party-colon">:</td><td class="party-value">Gregory Edgard Christian</td></tr>
        <tr><td class="party-label">Jabatan</td><td class="party-colon">:</td><td class="party-value">Bendahara</td></tr>
        <tr><td class="party-label">Instansi</td><td class="party-colon">:</td><td class="party-value">Student Council Universitas Ciputra Surabaya</td></tr>
        <tr><td class="party-label">Alamat</td><td class="party-colon">:</td><td class="party-value">Citraland CBD Boulevard, RT: 04/RW: 01, Kelurahan Made,<br>Kec. Sambikerep, Kota Surabaya, Jawa Timur - 60219</td></tr>
        <tr><td class="party-label">No. Telpon</td><td class="party-colon">:</td><td class="party-value">+62 813-3222-7372</td></tr>
    </table>
    <p class="party-description">Yang selanjutnya dalam Surat Perjanjian Kerja Sama ini bertindak untuk dan atas nama Student Council Universitas Ciputra Surabaya dan selanjutnya disebut sebagai <strong>PIHAK PERTAMA.</strong></p>

    <table class="party-table">
        <tr><td class="party-number" rowspan="5">2.</td><td class="party-label">Nama</td><td class="party-colon">:</td><td class="party-value"><span class="{{ $dynamicClass($partyTwoName) }}">{{ $placeholderName }}</span></td></tr>
        <tr><td class="party-label">Jabatan</td><td class="party-colon">:</td><td class="party-value"><span class="{{ $dynamicClass($partyTwoPosition) }}">{{ $placeholderPosition }}</span></td></tr>
        <tr><td class="party-label">Instansi</td><td class="party-colon">:</td><td class="party-value"><span class="{{ $dynamicClass($partyTwoOrganization) }}">{{ $placeholderOrganization }}</span></td></tr>
        <tr><td class="party-label">Alamat</td><td class="party-colon">:</td><td class="party-value"><span class="{{ $dynamicClass($partyTwoAddress) }}">{{ $placeholderAddress }}</span></td></tr>
        <tr><td class="party-label">No. Telpon</td><td class="party-colon">:</td><td class="party-value"><span class="{{ $dynamicClass($partyTwoPhone) }}">{{ \App\Support\IndonesianPdfPhoneFormatter::format($placeholderPhone) }}</span></td></tr>
    </table>
    <p class="party-description">Yang selanjutnya dalam Surat Perjanjian Kerjasama ini bertindak untuk dan atas nama <span class="{{ $dynamicClass($partyTwoOrganization) }}">{{ $placeholderOrganization }}</span> disebut sebagai <strong>PIHAK KEDUA.</strong></p>
    <p class="paragraph">Berdasarkan hal-hal tersebut di atas, <strong>PARA PIHAK</strong> sepakat untuk membuat, menandatangani, dan melaksanakan <em>Memorandum of Understanding</em> (MoU) tentang penyewaan barang untuk kegiatan <span class="{{ $dynamicClass($eventName) }}">{{ $placeholderEvent }}</span>, yang diatur dengan ketentuan sebagai berikut.</p>
</div>

{{-- PAGE 2: PASAL I --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
    <div class="article-title"><span class="line">PASAL I</span><span class="line">JENIS KESEPAKATAN</span></div>
    <p class="paragraph">Jenis kesepakatan yang disepakati dalam Surat Perjanjian Kerja Sama ini adalah kerja sama antara <strong>PIHAK PERTAMA</strong> dan <strong>PIHAK KEDUA</strong>, di mana <strong>PIHAK PERTAMA</strong> bersedia menyediakan penyewaan barang sesuai dengan kebutuhan <strong>PIHAK KEDUA</strong> untuk pelaksanaan kegiatan <span class="{{ $dynamicClass($eventName) }}">{{ $placeholderEvent }}</span>, dengan rincian sebagai berikut:</p>

    <div class="sub-number">1) Pengambilan</div>
    <table class="schedule-table">
        <tr><td class="schedule-label">Hari, Tanggal</td><td class="schedule-colon">:</td><td class="schedule-value"><span class="{{ $dynamicClass($order->start_date) }}">{{ $order->start_date ? \Carbon\Carbon::parse($order->start_date)->locale('id')->translatedFormat('l, d F Y') : '-' }}</span></td></tr>
        <tr><td class="schedule-label">Waktu Pengambilan</td><td class="schedule-colon">:</td><td class="schedule-value"><span class="{{ $dynamicClass($order->start_time) }}">{{ $order->start_time ? \Carbon\Carbon::parse($order->start_time)->format('H.i') . ' WIB' : '-' }}</span></td></tr>
        <tr><td class="schedule-label">Lokasi Pengambilan</td><td class="schedule-colon">:</td><td class="schedule-value">Ruang Student Council, Main Building Lantai 2,<br>Universitas Ciputra Surabaya</td></tr>
    </table>

    <div class="sub-number">2) Pengembalian</div>
    <table class="schedule-table">
        <tr><td class="schedule-label">Hari, Tanggal</td><td class="schedule-colon">:</td><td class="schedule-value"><span class="{{ $dynamicClass($order->end_date) }}">{{ $order->end_date ? \Carbon\Carbon::parse($order->end_date)->locale('id')->translatedFormat('l, d F Y') : '-' }}</span></td></tr>
        <tr><td class="schedule-label">Waktu Pengembalian</td><td class="schedule-colon">:</td><td class="schedule-value"><span class="{{ $dynamicClass($order->end_time) }}">{{ $order->end_time ? \Carbon\Carbon::parse($order->end_time)->format('H.i') . ' WIB' : '-' }}</span></td></tr>
        <tr><td class="schedule-label">Lokasi Pengembalian</td><td class="schedule-colon">:</td><td class="schedule-value">Ruang Student Council, Main Building Lantai 2,<br>Universitas Ciputra Surabaya</td></tr>
    </table>

    <table class="items-table">
        <thead><tr><th class="col-no">No</th><th class="col-description">Keterangan</th><th class="col-quantity">Jumlah</th><th class="col-unit">Satuan</th><th class="col-price">Harga Sewa</th><th class="col-days">Hari</th><th class="col-subtotal">Subtotal</th></tr></thead>
        <tbody>
        @forelse($itemRows as $index => $itemRow)
            <tr>
                <td class="col-no">{{ $index + 1 }}</td>
                <td class="col-description"><span class="{{ $dynamicClass($itemRow['name']) }}">{{ $itemRow['name'] ?: 'Nama Barang' }}</span></td>
                <td class="col-quantity">{{ $itemRow['quantity'] }}</td>
                <td class="col-unit"><em>Pcs</em></td>
                <td class="col-price"><table class="money-table"><tr><td class="money-prefix">Rp</td><td class="money-value">{{ $money($itemRow['price']) }}</td></tr></table></td>
                <td class="col-days">{{ $itemRow['days'] }}</td>
                <td class="col-subtotal"><table class="money-table"><tr><td class="money-prefix">Rp</td><td class="money-value">{{ $money($itemRow['subtotal']) }}</td></tr></table></td>
            </tr>
        @empty
            <tr>
                <td class="col-no empty-placeholder">1</td>
                <td class="col-description empty-placeholder">Kain Hitam</td>
                <td class="col-quantity empty-placeholder">0</td>
                <td class="col-unit"><em>Pcs</em></td>
                <td class="col-price empty-placeholder"><table class="money-table"><tr><td class="money-prefix">Rp</td><td class="money-value">0.000,00</td></tr></table></td>
                <td class="col-days empty-placeholder">2</td>
                <td class="col-subtotal empty-placeholder"><table class="money-table"><tr><td class="money-prefix">Rp</td><td class="money-value">00.000,00</td></tr></table></td>
            </tr>
        @endforelse
            <tr class="items-total-row"><td colspan="6" class="center">Total</td><td class="col-subtotal"><table class="money-table"><tr><td class="money-prefix">Rp</td><td class="money-value">{{ $money($mouGrandTotal) }}</td></tr></table></td></tr>
        </tbody>
    </table>
</div>

{{-- PAGE 3: PASAL II - HAK PIHAK PERTAMA (1-7) --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
    <div class="article-title"><span class="line">PASAL II</span><span class="line">HAK DAN KEWAJIBAN PIHAK PERTAMA</span></div>
    <div class="sub-heading">Hak:</div>
    <ol class="legal-list">
        <li><strong>PIHAK PERTAMA</strong> berhak menerima pembayaran sesuai skema, nominal dan jadwal pembayaran yang telah disepakati sebagaimana tercantum dalam Pasal IV.</li>
        <li><strong>PIHAK PERTAMA</strong> berhak menerima kembali barang yang disewakan sesuai dengan jumlah, spesifikasi, waktu dan lokasi pengembalian sebagaimana tercantum dalam Pasal I.</li>
        <li><strong>PIHAK PERTAMA</strong> berhak menerima kembali barang beserta seluruh bagian, komponen, dan kelengkapannya dalam kondisi baik, layak pakai, serta dapat digunakan sebagaimana mestinya sesuai dengan fungsi dan peruntukannya.</li>
        <li><strong>PIHAK PERTAMA</strong> berhak menerima pemberitahuan dari <strong>PIHAK KEDUA</strong> apabila selama masa penggunaan terjadi kerusakan, kehilangan, atau kondisi lain yang dapat mempengaruhi keadaan barang.</li>
        <li><strong>PIHAK PERTAMA</strong> berhak menerima kompensasi dari <strong>PIHAK KEDUA</strong> apabila terjadi kerusakan atau kehilangan barang yang menjadi tanggung jawab PIHAK KEDUA, sesuai dengan ketentuan dalam Pasal V.</li>
        <li><strong>PIHAK PERTAMA</strong> berhak menerima kembali dokumen <em>Memorandum of Understanding</em> (MoU) yang telah ditandatangani oleh <strong>PIHAK KEDUA</strong> melalui website Inventory Student Council pada status “<em>Waiting for MOU</em>” sebagai syarat persetujuan pesanan.</li>
        <li><strong>PIHAK PERTAMA</strong> berhak menerima bukti transfer atau bukti pembayaran dari <strong>PIHAK KEDUA</strong> melalui website Inventory Student Council sebagai tindak lanjut atas penerbitan <em>invoice</em>.</li>
    </ol>
</div>

{{-- PAGE 4: PASAL II - HAK PIHAK PERTAMA (8-10) --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
    <ol class="legal-list continued-list">
        <li><span class="continued-number">8.</span><strong>PIHAK PERTAMA</strong> berhak menerima kuitansi yang telah ditandatangani oleh <strong>PIHAK KEDUA</strong> melalui website Inventory Student Council pada status “<em>Waiting for Pembayaran</em>” sebagai bukti sah penyelesaian administrasi keuangan.</li>
        <li><span class="continued-number">9.</span><strong>PIHAK PERTAMA</strong> berhak menerima tautan (link) Google Drive dari <strong>PIHAK KEDUA</strong> melalui website Inventory Student Council saat proses pengembalian (<em>return</em>) pada status “<em>Handed Over</em>”, yang berisi bukti dokumentasi foto kondisi per tipe barang dengan ketentuan penamaan file foto yang wajib disamakan dengan penamaan barang di website.</li>
        <li><span class="continued-number">10.</span><strong>PIHAK PERTAMA</strong> berhak menerima dokumen Berita Acara Kerusakan dan/atau Kehilangan Barang yang telah diisi dan ditandatangani oleh <strong>PIHAK KEDUA</strong> melalui website Inventory Student Council pada status “<em>Returned (Damaged)</em>” apabila terjadi kendala, kerusakan, atau kehilangan barang selama masa peminjaman.</li>
    </ol>
</div>

{{-- PAGE 5: PASAL II - KEWAJIBAN PIHAK PERTAMA --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
    <div class="sub-heading">Kewajiban:</div>
    <ol class="legal-list">
        <li><strong>PIHAK PERTAMA</strong> berkewajiban untuk menyerahkan barang dengan tepat waktu, sesuai jumlah dan spesifikasi sebagaimana diatur dalam Pasal I, dalam kondisi baik, layak pakai, berfungsi dengan baik.</li>
        <li><strong>PIHAK PERTAMA</strong> berkewajiban menerima komplain dan menyediakan barang pengganti sesuai ketersediaan unit dengan spesifikasi setara atau lebih baik, apabila ditemukan barang yang cacat/rusak saat penyerahan dan pengecekan barang sesuai dengan hari, tanggal, waktu dan lokasi sebagaimana tercantum dalam Pasal I. Setelah proses pengecekan barang selesai, <strong>PIHAK PERTAMA</strong> tidak berkewajiban menerima komplain lanjutan terkait kondisi barang yang dapat diketahui pada saat proses tersebut.</li>
        <li><strong>PIHAK PERTAMA</strong> berkewajiban memberikan pemberitahuan kepada <strong>PIHAK KEDUA</strong> apabila terdapat kendala atau perubahan ketersediaan barang yang dapat mempengaruhi penyerahan barang sesuai dengan kesepakatan, segera setelah kondisi tersebut diketahui oleh <strong>PIHAK PERTAMA</strong>.</li>
        <li><strong>PIHAK PERTAMA</strong> berkewajiban melakukan pemeriksaan terhadap barang yang dikembalikan dan mengembalikan pembayaran yang telah diterima dari <strong>PIHAK KEDUA</strong> apabila sebelum atau pada saat penyerahan barang ditemukan kondisi yang menyebabkan barang tidak dapat diserahkan sesuai dengan jumlah, spesifikasi, kondisi, atau fungsi sebagaimana telah disepakati dan <strong>PIHAK PERTAMA</strong> tidak dapat menyediakan barang pengganti sesuai dengan ketentuan yang disepakati oleh <strong>PARA PIHAK</strong>.</li>
        <li><strong>PIHAK PERTAMA</strong> berkewajiban menyampaikan hasil pengecekan barang kepada <strong>PIHAK KEDUA</strong> apabila pada saat pengembalian ditemukan kerusakan, kehilangan, atau ketidaksesuaian pada barang, termasuk bentuk dan besaran kompensasi sesuai dengan ketentuan dalam Pasal V.</li>
    </ol>
</div>

{{-- PAGE 6: PAGE SEPARATOR FROM THE SUPPLIED TEMPLATE (HEADER ONLY) --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
</div>

{{-- PAGE 7: PASAL III - HAK PIHAK KEDUA --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
    <div class="article-title"><span class="line">PASAL III</span><span class="line">HAK DAN KEWAJIBAN PIHAK KEDUA</span></div>
    <div class="sub-heading">Hak:</div>
    <ol class="legal-list">
        <li><strong>PIHAK KEDUA</strong> berhak menerima barang sesuai dengan jumlah dan spesifikasi sebagaimana diatur dalam Pasal I, dengan waktu dan lokasi penyerahan sebagaimana tercantum dalam Pasal I, dalam kondisi baik, layak pakai, dan berfungsi dengan baik.</li>
        <li><strong>PIHAK KEDUA</strong> berhak mengajukan komplain dan memperoleh barang pengganti sesuai ketersediaan unit dengan spesifikasi setara atau lebih baik, apabila ditemukan barang yang cacat/rusak saat penyerahan dan pengecekan barang sesuai dengan hari, tanggal, waktu dan lokasi sebagaimana tercantum dalam Pasal I. Setelah proses pengecekan barang selesai, <strong>PIHAK KEDUA</strong> tidak berhak mengajukan komplain lanjutan terkait kondisi barang yang dapat diketahui pada saat proses tersebut.</li>
        <li><strong>PIHAK KEDUA</strong> berhak menerima pemberitahuan dari <strong>PIHAK PERTAMA</strong> apabila terdapat kendala atau perubahan ketersediaan barang yang dapat mempengaruhi penyerahan barang sesuai dengan kesepakatan.</li>
        <li><strong>PIHAK KEDUA</strong> berhak menerima kembali pembayaran yang telah dilakukan kepada <strong>PIHAK PERTAMA</strong> apabila sebelum atau pada saat penyerahan barang ditemukan kondisi yang menyebabkan barang tidak dapat diserahkan sesuai dengan jumlah, spesifikasi, kondisi, atau fungsi sebagaimana telah disepakati dan <strong>PIHAK PERTAMA</strong> tidak dapat menyediakan barang pengganti sesuai dengan ketentuan yang disepakati oleh <strong>PARA PIHAK</strong>.</li>
        <li><strong>PIHAK KEDUA</strong> berhak menerima hasil pemeriksaan terhadap barang yang dikembalikan apabila ditemukan kerusakan, kehilangan, atau ketidaksesuaian pada barang, sesuai dengan ketentuan dalam Pasal V.</li>
    </ol>
</div>

{{-- PAGE 8: PASAL III - KEWAJIBAN PIHAK KEDUA (1-7) --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
    <div class="sub-heading">Kewajiban:</div>
    <ol class="legal-list">
        <li><strong>PIHAK KEDUA</strong> berkewajiban melakukan pembayaran sesuai skema, nominal dan jadwal pembayaran yang telah disepakati sebagaimana tercantum dalam Pasal IV.</li>
        <li><strong>PIHAK KEDUA</strong> berkewajiban menerima barang sesuai dengan jumlah dan spesifikasi sebagaimana diatur dalam Pasal I, dengan waktu dan lokasi penyerahan sebagaimana tercantum dalam Pasal I.</li>
        <li><strong>PIHAK KEDUA</strong> berkewajiban mengembalikan barang beserta seluruh bagian, komponen, dan kelengkapannya dalam kondisi baik, layak pakai, serta dapat digunakan sebagaimana mestinya sesuai dengan fungsi dan peruntukannya, serta sesuai dengan jumlah, spesifikasi, waktu dan lokasi pengembalian sebagaimana tercantum dalam Pasal I.</li>
        <li><strong>PIHAK KEDUA</strong> berkewajiban memberikan pemberitahuan kepada <strong>PIHAK PERTAMA</strong> apabila selama masa penggunaan terjadi kerusakan, kehilangan, atau kondisi lain yang dapat mempengaruhi keadaan barang, serta memberikan kompensasi apabila kerusakan atau kehilangan tersebut menjadi tanggung jawab <strong>PIHAK KEDUA</strong>, sesuai dengan ketentuan dalam Pasal V.</li>
        <li><strong>PIHAK KEDUA</strong> berkewajiban untuk mengunduh, menandatangani, dan mengunggah kembali dokumen <em>Memorandum of Understanding</em> (MoU) ke dalam website Inventory Student Council apabila pesanan berada pada status “<em>Waiting for MoU</em>”.</li>
        <li><strong>PIHAK KEDUA</strong> berkewajiban untuk melakukan pembayaran sesuai nominal yang tertera pada <em>invoice</em> dan mengunggah bukti transfer ke dalam website Inventory Student Council apabila pesanan berada pada status “<em>Waiting for Pembayaran</em>”.</li>
        <li><strong>PIHAK KEDUA</strong> berkewajiban untuk mengunduh, menandatangani, dan mengunggah kembali dokumen kuitansi ke dalam website Inventory Student Council sebagai bukti sah penyelesaian administrasi apabila pesanan berada pada status pengunggahan Kwitansi.</li>
    </ol>
</div>

{{-- PAGE 9: PASAL III - KEWAJIBAN PIHAK KEDUA (8-9) --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
    <ol class="legal-list continued-list">
        <li><span class="continued-number">8.</span><strong>PIHAK KEDUA</strong> berkewajiban untuk mengunggah tautan (link) Google Drive ke dalam website Inventory Student Council sebelum mengembalikan barang secara fisik apabila pesanan memasuki pada status “<em>Handed Over</em>”, dengan ketentuan tautan wajib berisi bukti dokumentasi foto kondisi per tipe barang dan penamaan file foto di dalam Google Drive harus sama persis dengan penamaan barang yang tertera di website.</li>
        <li><span class="continued-number">9.</span><strong>PIHAK KEDUA</strong> berkewajiban untuk mengunduh, mengisi, menandatangani, dan mengunggah kembali dokumen Berita Acara Kerusakan dan/atau Kehilangan Barang ke dalam website Inventory Student Council pada status “<em>Returned (Damaged)</em>” apabila pesanan berada pada status penyelesaian masalah akibat kerusakan dan/atau kehilangan barang selama masa peminjaman.</li>
    </ol>
</div>

{{-- PAGE 10: PASAL IV AND PASAL V (1-2) --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
    <div class="article-title"><span class="line">PASAL IV</span><span class="line">BIAYA</span></div>
    <ol class="legal-list compact">
        <li>Harga total dari barang-barang sebagaimana dicantumkan dalam Pasal I Perjanjian ini, dibayar oleh <strong>PIHAK KEDUA</strong> kepada <strong>PIHAK PERTAMA</strong> sebesar <span class="{{ $dynamicClass($mouGrandTotal) }}">Rp{{ $moneyWhole($mouGrandTotal) }},-</span> (<span class="{{ $dynamicClass($mouGrandTotal) }}">{{ $terbilang($mouGrandTotal) }} Rupiah</span>).</li>
        <li>Nominal tersebut sudah dalam nilai bersih (neto).</li>
        <li>Pembayaran dilakukan secara lunas oleh <strong>PIHAK KEDUA</strong> kepada <strong>PIHAK PIHAK PERTAMA</strong> melalui transfer bank, setelah surat perjanjian ini ditandatangani dan paling lambat pada tangal <span class="{{ $dynamicClass($paymentDueDateFormatted) }}">{{ $paymentDueDateFormatted ?: 'Tanggal Pembayaran' }}</span>, sebelum pengambilan barang.</li>
        <li>Metode pembayaran akan dilakukan melalui transfer bank dengan rincian:</li>
    </ol>
    <ul class="payment-list">
        <li>Nama Bank : Bank Central Asia (BCA)</li>
        <li>Nama Rekening : Chalistha Dea Yuwanda</li>
        <li>Nomor Rekening: 8620797163</li>
    </ul>

    <div class="article-title" style="margin-top:7mm;"><span class="line">PASAL V</span><span class="line">SANKSI</span></div>
    <ol class="legal-list compact">
        <li>Apabila salah satu <strong>PIHAK</strong> tidak melaksanakan hak dan/atau kewajibannya sebagaimana diatur dalam Surat Perjanjian Kerja Sama ini, maka <strong>PIHAK</strong> lainnya berhak memberikan teguran dan meminta pemenuhan kewajiban tersebut dalam jangka waktu yang disepakati oleh <strong>PARA PIHAK</strong>.</li>
        <li>Apabila terjadi kerusakan atau kehilangan barang akibat kesengajaan, kelalaian, maupun penggunaan yang tidak sesuai dengan fungsi atau peruntukannya oleh <strong>PIHAK KEDUA</strong>, maka <strong>PIHAK KEDUA</strong> wajib menanggung biaya perbaikan, penggantian bagian atau komponen, maupun penggantian barang sesuai dengan tingkat kerusakan atau kehilangan yang terjadi.</li>
    </ol>
</div>

{{-- PAGE 11: PASAL V - SANKSI (3-6) --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
    <ol class="legal-list continued-list">
        <li><span class="continued-number">3.</span>Proses analisis tingkat kerusakan atau kehilangan barang, beserta penetapan besaran denda atau nominal biaya perbaikan/penggantian sebagaimana dimaksud pada ayat (2), dilakukan dan ditetapkan sepenuhnya oleh <strong>PIHAK PERTAMA</strong>. Hasil penetapan tersebut akan diinformasikan dan didiskusikan secara transparan dengan <strong>PIHAK KEDUA</strong> sebagai dasar penyelesaian kompensasi.</li>
        <li><span class="continued-number">4.</span><strong>PIHAK PERTAMA</strong> berkewajiban melakukan pemeriksaan terhadap kondisi barang dan menyampaikan Berita Acara Kerusakan dan/atau Kehilangan Barang kepada <strong>PIHAK KEDUA</strong> yang memuat jenis dan kondisi kerusakan dan/atau kehilangan, bagian atau komponen yang terdampak, serta besaran biaya perbaikan atau penggantian yang wajib dibayarkan oleh <strong>PIHAK KEDUA</strong>.</li>
        <li><span class="continued-number">5.</span>Apabila setelah diberikan teguran sebagaimana dimaksud pada ayat (1) pihak yang bersangkutan tetap tidak memenuhi kewajibannya tanpa alasan yang dapat dipertanggungjawabkan, maka <strong>PIHAK</strong> lainnya berhak mengenakan sanksi sesuai dengan ketentuan dalam Surat Perjanjian Kerja Sama ini, termasuk namun tidak terbatas pada:
            <ol class="legal-list alpha" type="a">
                <li>pengakhiran Surat Perjanjian Kerja Sama atas kesepakatan atau karena wanprestasi;</li>
                <li>pembayaran ganti rugi atau kompensasi sesuai dengan ketentuan yang berlaku dalam Surat Perjanjian Kerja Sama ini;</li>
                <li>tidak direkomendasikan untuk menjalin kerja sama kembali dengan Student Council Universitas Ciputra Surabaya pada kegiatan selanjutnya.</li>
            </ol>
        </li>
        <li><span class="continued-number">6.</span>Pembayaran kompensasi atau ganti rugi sebagaimana dimaksud dalam Pasal ini wajib diselesaikan paling lambat 7 (tujuh) hari kerja sejak disepakatinya nilai kompensasi atau ganti rugi oleh <strong>PARA PIHAK</strong>.</li>
    </ol>
</div>

{{-- PAGE 12: PASAL VI, VII, VIII, IX --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
    <div class="article-title"><span class="line">PASAL VI</span><span class="line">JANGKA WAKTU PERJANJIAN</span></div>
    <p class="paragraph">Perjanjian ini berlaku sejak tanggal ditandatangani oleh <strong>PARA PIHAK</strong> sampai dengan seluruh hak dan kewajiban <strong>PARA PIHAK</strong> berdasarkan Perjanjian ini telah dipenuhi, termasuk namun tidak terbatas pada penyerahan dan pengembalian barang, pembayaran biaya sewa, serta penyelesaian kewajiban lainnya sesuai dengan ketentuan dalam Perjanjian ini.</p>

    <div class="article-title" style="margin-top:6mm;"><span class="line">PASAL VII</span><span class="line">PENYELESAIAN PERSELISIHAN</span></div>
    <p class="paragraph">Bila terjadi perselisihan antara <strong>PIHAK PERTAMA</strong> dan <strong>PIHAK KEDUA</strong> maka akan diselesaikan dengan cara musyawarah dan mufakat.</p>

    <div class="article-title" style="margin-top:6mm;"><span class="line">PASAL VIII</span><span class="line">LAIN-LAIN</span></div>
    <ol class="legal-list compact">
        <li>Hal-hal yang belum diatur dalam Surat Perjanjian Kerja Sama ini akan disepakati kemudian oleh <strong>PARA PIHAK</strong> dan menjadi bagian yang tidak terpisahkan dari Perjanjian ini. Setiap perubahan terhadap Surat Perjanjian Kerja Sama ini hanya sah apabila dibuat secara tertulis dan disetujui oleh <strong>PARA PIHAK</strong>.</li>
        <li>Surat Perjanjian Kerja Sama ini disepakati semata-mata untuk menjaga agar tidak terjadi perselisihan antara kedua belah pihak tanpa ada maksud lain.</li>
    </ol>

    <div class="article-title" style="margin-top:6mm;"><span class="line">PASAL IX</span><span class="line">PENUTUP</span></div>
    <p class="paragraph">Demikian Surat Perjanjian Kerja Sama ini dibuat atas kesepakatan kedua belah pihak secara sadar dan tanpa tekanan dari pihak manapun. Serta dibuat 2 (dua) rangkap yang masing-masing mempunyai kekuatan hukum yang sama.</p>
</div>

{{-- PAGE 13: TANDA TANGAN PARA PIHAK --}}
<div class="page">
    @include('admin.pdf.partials.mou_vendor_header', ['logoPath' => $logoPath])
    <div class="signature-date">Surabaya, <span class="{{ $dynamicClass($agreementDateShort) }}">{{ $agreementDateShort ?: 'Tanggal Perjanjian' }}</span></div>
    <table class="signature-table">
        <tr>
            <td>
                <div class="signature-title">PIHAK PERTAMA</div>
                <div class="signature-space"></div>
                <div class="signature-name">Gregory Edgard Christian</div>
                <div class="signature-role">Bendahara Student Council Universitas Ciputra<br>Surabaya</div>
            </td>
            <td>
                <div class="signature-title">PIHAK KEDUA</div>
                <div class="signature-space"></div>
                <div class="signature-name">{{ $partyTwoName !== '' ? $partyTwoName : 'NAMA PIHAK 2' }}</div>
                <div class="signature-role">{{ $partyTwoPosition !== '' ? $partyTwoPosition : 'Jabatan Pihak 2' }}</div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Tiket</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      font-size: 12px;
      margin: 40px;
    }
    h1 {
      text-align: center;
      font-size: 20px;
      margin-bottom: 5px;
    }
    h2 {
      text-align: center;
      font-size: 14px;
      margin-bottom: 10px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      table-layout: fixed; 
    }
    td, th {
      border: 1px solid black;
      padding: 6px;
      vertical-align: top;
      word-wrap: break-word;
      word-break: break-word;
      overflow-wrap: break-word;
    }
    .section-box {
      border: 1px solid black;
      margin-top: 15px;
    }
    .section-header {
      background-color: #f2f2f2;
      font-weight: bold;
      padding: 8px;
      border-bottom: 1px solid black;
    }
    .section-body {
      padding: 10px;
      line-height: 1.6;
      word-wrap: break-word;
      word-break: break-word;
      overflow-wrap: break-word;
    }
    .signature-table {
      margin-top: 40px;
      width: 100%;
      border-collapse: collapse;
      text-align: center;
    }
    .signature-table td {
      border: 1px solid black;
      height: 100px;
      vertical-align: bottom;
      padding: 5px;
    }
    .info-table td:first-child {
      width: 30%;
      border-right: 1px solid black;
    }
  </style>
</head>
<body>

  <h1>FORM LAPORAN HASIL KERJA</h1>
  <h2>Department IT Support Tribun Solo</h2>
  <h3 style="text-align: center; font-size: 14px; font-weight: normal; font-style: italic; margin-bottom: 20px;">No.:{{$ticket->invoice_number}}</h3>

  {{-- Tanggal & Engineer --}}
  <table class="info-table">
    <tr>
      <td><strong>Tanggal Laporan</strong></td>
      <td>: {{ \Carbon\Carbon::parse($ticket->tanggal)->format('d F Y') }}</td>
    </tr>
    <tr>
      <td><strong>Nama Engineer</strong></td>
      <td>: {{ $ticket->admin->teknisi }}</td>
    </tr>
  </table>

  <br>

  {{-- Informasi Barang --}}
  <table class="info-table">
    <tr>
      <td><strong>Jenis Barang</strong></td>
      <td>{{ ucwords(strtolower($ticket->barang)) }}</td>
    </tr>
    <tr>
      <td><strong>Lokasi</strong></td>
      <td>Solo</td>
    </tr>
    <tr>
      <td><strong>Nama User Pemakai</strong></td>
      <td>{{ $ticket->nama }}</td>
    </tr>
    <tr>
      <td><strong>Departemen</strong></td>
      <td>{{ $ticket->grup }}</td>
    </tr>
    <tr>
      <td><strong>Status Pengerjaan</strong></td>
      <td>{{ $ticket->status }}</td>
    </tr>
  </table>

  <br>

  {{-- Uraian & Analisis --}}
  <div class="section-box">
    <div class="section-header">Uraian Kerusakan:</div>
    <div class="section-body">
      {!! nl2br(e($ticket->kendala)) !!}
    </div>
  </div>

  <div class="section-box">
    <div class="section-header">Analisis Penyebab Kerusakan:</div>
    <div class="section-body">
      {!! nl2br(e($ticket->analisis)) !!}
    </div>
  </div>

  <div class="section-box">
    <div class="section-header">Tindakan Perbaikan / Penggantian yg Telah Dilakukan:</div>
    <div class="section-body">
      {!! nl2br(e($ticket->tindakan)) !!}
    </div>
  </div>

  <div class="section-box">
    <div class="section-header">Rekomendasi Teknis:</div>
    <div class="section-body">
      {!! nl2br(e($ticket->rekomendasi)) !!}
    </div>
  </div>
    <br><br>
  <p>Demikian laporan ini dibuat sebagaimana adanya, sesuai dengan kondisi yang sebenarnya.</p>

{{-- Tanda Tangan --}}
<div style="float: right; width: 300px; margin-top: 20px; text-align: center;">
    <div style="padding: 10px; height: 100px; vertical-align: bottom;">
        Pembuat Laporan:<br>
        {{ $ticket->created_at->format('d F Y') }}<br><br><br><br><br><br>
        ( {{ $ticket->admin->teknisi }} )
    </div>
</div>
</body>
</html>

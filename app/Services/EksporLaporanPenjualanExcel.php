<?php

namespace App\Services;

use App\Models\DetailPenjualan;
use App\Models\Penjualan;
use Illuminate\Database\Eloquent\Collection;

class EksporLaporanPenjualanExcel
{
    /**
     * Bangun dokumen XML SpreadsheetML (.xls) laporan penjualan yang rapi, terstruktur, dan langsung terbuka di Microsoft Excel.
     *
     * @param  Collection<int, Penjualan>  $daftarPenjualan
     */
    public function bangunXml(Collection $daftarPenjualan, string $labelPeriode, string $namaPencetak): string
    {
        $escape = static fn (string|int|float|null $teks): string => htmlspecialchars((string) $teks, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $barisData = '';
        $no = 1;
        $totalItem = 0;
        $totalSubtotal = 0.0;
        $totalDiskon = 0.0;
        $totalDpp = 0.0;
        $totalPajak = 0.0;
        $totalBayar = 0.0;

        foreach ($daftarPenjualan as $trx) {
            $daftarMenu = $trx->detailPenjualan
                ->map(static fn (DetailPenjualan $d): string => ($d->produk->nama_produk ?? '-')." ({$d->jumlah}x)")
                ->implode(', ');

            $jumlahItem = $trx->detailPenjualan->sum('jumlah');
            $subtotal = (float) $trx->subtotal;
            $diskon = (float) $trx->diskon;
            $dpp = $subtotal - $diskon;
            $pajak = (float) $trx->total_pajak;
            $bayar = (float) $trx->total_bayar;
            $tunai = (float) $trx->uang_diterima;
            $kembalian = (float) $trx->kembalian;

            $totalItem += $jumlahItem;
            $totalSubtotal += $subtotal;
            $totalDiskon += $diskon;
            $totalDpp += $dpp;
            $totalPajak += $pajak;
            $totalBayar += $bayar;

            $barisData .= '<Row ss:Height="20">'
                .'<Cell ss:StyleID="CellCenter"><Data ss:Type="Number">'.$no.'</Data></Cell>'
                .'<Cell ss:StyleID="CellText"><Data ss:Type="String">'.$escape($trx->nomor_invoice).'</Data></Cell>'
                .'<Cell ss:StyleID="CellText"><Data ss:Type="String">'.$escape($trx->tanggal_penjualan->format('d/m/Y H:i')).'</Data></Cell>'
                .'<Cell ss:StyleID="CellText"><Data ss:Type="String">'.$escape($trx->pengguna->nama ?? '-').'</Data></Cell>'
                .'<Cell ss:StyleID="CellText"><Data ss:Type="String">'.$escape($daftarMenu ?: '-').'</Data></Cell>'
                .'<Cell ss:StyleID="CellCenter"><Data ss:Type="Number">'.$jumlahItem.'</Data></Cell>'
                .'<Cell ss:StyleID="CellCurrency"><Data ss:Type="Number">'.$subtotal.'</Data></Cell>'
                .'<Cell ss:StyleID="CellCurrency"><Data ss:Type="Number">'.$diskon.'</Data></Cell>'
                .'<Cell ss:StyleID="CellCurrency"><Data ss:Type="Number">'.$dpp.'</Data></Cell>'
                .'<Cell ss:StyleID="CellCurrency"><Data ss:Type="Number">'.$pajak.'</Data></Cell>'
                .'<Cell ss:StyleID="CellCurrencyBold"><Data ss:Type="Number">'.$bayar.'</Data></Cell>'
                .'<Cell ss:StyleID="CellCurrency"><Data ss:Type="Number">'.$tunai.'</Data></Cell>'
                .'<Cell ss:StyleID="CellCurrency"><Data ss:Type="Number">'.$kembalian.'</Data></Cell>'
                .'</Row>';
            $no++;
        }

        $dicetakPada = now()->format('d/m/Y H:i').' WIB';
        $tarifPajak = (int) config('pos.pajak');
        $jumlahTransaksi = $daftarPenjualan->count();

        return <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<?mso-application progid="Excel.Sheet"?>
<Workbook xmlns="urn:schemas-microsoft-com:office:spreadsheet"
 xmlns:o="urn:schemas-microsoft-com:office:office"
 xmlns:x="urn:schemas-microsoft-com:office:excel"
 xmlns:ss="urn:schemas-microsoft-com:office:spreadsheet">
 <Styles>
  <Style ss:ID="Title">
   <Font ss:FontName="Calibri" ss:Size="14" ss:Bold="1" ss:Color="#1A120E"/>
  </Style>
  <Style ss:ID="Subtitle">
   <Font ss:FontName="Calibri" ss:Size="10" ss:Color="#796F66"/>
  </Style>
  <Style ss:ID="Header">
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1A120E"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D4C9BA"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#D4C9BA"/>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1A120E"/>
   </Borders>
   <Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#FFFFFF"/>
   <Interior ss:Color="#1A120E" ss:Pattern="Solid"/>
  </Style>
  <Style ss:ID="CellText">
   <Alignment ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DFD4"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DFD4"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DFD4"/>
   </Borders>
   <Font ss:FontName="Calibri" ss:Size="10"/>
  </Style>
  <Style ss:ID="CellCenter">
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DFD4"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DFD4"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DFD4"/>
   </Borders>
   <Font ss:FontName="Calibri" ss:Size="10"/>
  </Style>
  <Style ss:ID="CellCurrency">
   <Alignment ss:Horizontal="Right" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DFD4"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DFD4"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DFD4"/>
   </Borders>
   <Font ss:FontName="Calibri" ss:Size="10"/>
   <NumberFormat ss:Format="&quot;Rp &quot;#,##0"/>
  </Style>
  <Style ss:ID="CellCurrencyBold">
   <Alignment ss:Horizontal="Right" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DFD4"/>
    <Border ss:Position="Left" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DFD4"/>
    <Border ss:Position="Right" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#E7DFD4"/>
   </Borders>
   <Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#1A120E"/>
   <NumberFormat ss:Format="&quot;Rp &quot;#,##0"/>
  </Style>
  <Style ss:ID="TotalLabel">
   <Alignment ss:Horizontal="Right" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1A120E"/>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1A120E"/>
   </Borders>
   <Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#1A120E"/>
   <Interior ss:Color="#F5EFE6" ss:Pattern="Solid"/>
  </Style>
  <Style ss:ID="TotalCenter">
   <Alignment ss:Horizontal="Center" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1A120E"/>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1A120E"/>
   </Borders>
   <Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#1A120E"/>
   <Interior ss:Color="#F5EFE6" ss:Pattern="Solid"/>
  </Style>
  <Style ss:ID="TotalCurrency">
   <Alignment ss:Horizontal="Right" ss:Vertical="Center"/>
   <Borders>
    <Border ss:Position="Top" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1A120E"/>
    <Border ss:Position="Bottom" ss:LineStyle="Continuous" ss:Weight="1" ss:Color="#1A120E"/>
   </Borders>
   <Font ss:FontName="Calibri" ss:Size="10" ss:Bold="1" ss:Color="#1A120E"/>
   <Interior ss:Color="#F5EFE6" ss:Pattern="Solid"/>
   <NumberFormat ss:Format="&quot;Rp &quot;#,##0"/>
  </Style>
 </Styles>
 <Worksheet ss:Name="Laporan Penjualan">
  <Table>
   <Column ss:Width="32"/>
   <Column ss:Width="150"/>
   <Column ss:Width="105"/>
   <Column ss:Width="110"/>
   <Column ss:Width="250"/>
   <Column ss:Width="65"/>
   <Column ss:Width="95"/>
   <Column ss:Width="85"/>
   <Column ss:Width="95"/>
   <Column ss:Width="90"/>
   <Column ss:Width="105"/>
   <Column ss:Width="95"/>
   <Column ss:Width="95"/>
   <Row ss:Height="24">
    <Cell ss:StyleID="Title"><Data ss:Type="String">LAPORAN PENJUALAN RESMI — KAFEINA</Data></Cell>
   </Row>
   <Row ss:Height="18">
    <Cell ss:StyleID="Subtitle"><Data ss:Type="String">{$escape("Periode: {$labelPeriode} | Pajak Otomatis: {$tarifPajak}% | Admin: {$namaPencetak} | Dicetak: {$dicetakPada}")}</Data></Cell>
   </Row>
   <Row ss:Height="10"/>
   <Row ss:Height="24">
    <Cell ss:StyleID="Header"><Data ss:Type="String">No</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Nomor Invoice</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Tanggal &amp; Jam</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Kasir</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Rincian Menu Terjual</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Qty Item</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Subtotal</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Diskon</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">DPP</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Pajak (10%)</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Total Bayar</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Tunai Diterima</Data></Cell>
    <Cell ss:StyleID="Header"><Data ss:Type="String">Kembalian</Data></Cell>
   </Row>
   {$barisData}
   <Row ss:Height="24">
    <Cell ss:MergeAcross="4" ss:StyleID="TotalLabel"><Data ss:Type="String">TOTAL KESELURUHAN ({$jumlahTransaksi} TRANSAKSI)</Data></Cell>
    <Cell ss:StyleID="TotalCenter"><Data ss:Type="Number">{$totalItem}</Data></Cell>
    <Cell ss:StyleID="TotalCurrency"><Data ss:Type="Number">{$totalSubtotal}</Data></Cell>
    <Cell ss:StyleID="TotalCurrency"><Data ss:Type="Number">{$totalDiskon}</Data></Cell>
    <Cell ss:StyleID="TotalCurrency"><Data ss:Type="Number">{$totalDpp}</Data></Cell>
    <Cell ss:StyleID="TotalCurrency"><Data ss:Type="Number">{$totalPajak}</Data></Cell>
    <Cell ss:StyleID="TotalCurrency"><Data ss:Type="Number">{$totalBayar}</Data></Cell>
    <Cell ss:StyleID="TotalLabel"><Data ss:Type="String"></Data></Cell>
    <Cell ss:StyleID="TotalLabel"><Data ss:Type="String"></Data></Cell>
   </Row>
  </Table>
 </Worksheet>
</Workbook>
XML;
    }
}

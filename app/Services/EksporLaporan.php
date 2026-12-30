<?php

namespace App\Services;

use ZipArchive;

// Penulis file .xlsx sederhana tanpa paket tambahan (butuh ekstensi PHP zip)
class EksporLaporan
{
    /** @param array<string, array<int, array<int, string|int|null>>> $sheets nama sheet => baris; baris pertama adalah judul kolom */
    public function xlsx(array $sheets): string
    {
        $file = tempnam(sys_get_temp_dir(), 'laporan');
        $zip = new ZipArchive;
        $zip->open($file, ZipArchive::OVERWRITE);

        $tipe = $daftar = $relasi = '';
        $n = 0;

        foreach ($sheets as $nama => $baris) {
            $n++;
            $tipe .= "<Override PartName=\"/xl/worksheets/sheet{$n}.xml\" ContentType=\"application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml\"/>";
            $daftar .= '<sheet name="'.$this->aman($nama)."\" sheetId=\"{$n}\" r:id=\"rId{$n}\"/>";
            $relasi .= "<Relationship Id=\"rId{$n}\" Type=\"http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet\" Target=\"worksheets/sheet{$n}.xml\"/>";
            $zip->addFromString("xl/worksheets/sheet{$n}.xml", $this->sheet($baris));
        }

        $gaya = $n + 1;
        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $main = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $rels = 'http://schemas.openxmlformats.org/package/2006/relationships';
        $doc = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';

        $zip->addFromString('[Content_Types].xml', "{$xml}<Types xmlns=\"http://schemas.openxmlformats.org/package/2006/content-types\"><Default Extension=\"rels\" ContentType=\"application/vnd.openxmlformats-package.relationships+xml\"/><Default Extension=\"xml\" ContentType=\"application/xml\"/><Override PartName=\"/xl/workbook.xml\" ContentType=\"application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml\"/><Override PartName=\"/xl/styles.xml\" ContentType=\"application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml\"/>{$tipe}</Types>");
        $zip->addFromString('_rels/.rels', "{$xml}<Relationships xmlns=\"{$rels}\"><Relationship Id=\"rId1\" Type=\"{$doc}/officeDocument\" Target=\"xl/workbook.xml\"/></Relationships>");
        $zip->addFromString('xl/workbook.xml', "{$xml}<workbook xmlns=\"{$main}\" xmlns:r=\"{$doc}\"><sheets>{$daftar}</sheets></workbook>");
        $zip->addFromString('xl/_rels/workbook.xml.rels', "{$xml}<Relationships xmlns=\"{$rels}\">{$relasi}<Relationship Id=\"rId{$gaya}\" Type=\"{$doc}/styles\" Target=\"styles.xml\"/></Relationships>");
        $zip->addFromString('xl/styles.xml', "{$xml}<styleSheet xmlns=\"{$main}\"><fonts count=\"2\"><font><sz val=\"11\"/><name val=\"Calibri\"/></font><font><b/><sz val=\"11\"/><name val=\"Calibri\"/></font></fonts><fills count=\"2\"><fill><patternFill patternType=\"none\"/></fill><fill><patternFill patternType=\"gray125\"/></fill></fills><borders count=\"1\"><border/></borders><cellStyleXfs count=\"1\"><xf/></cellStyleXfs><cellXfs count=\"3\"><xf fontId=\"0\" xfId=\"0\"/><xf fontId=\"1\" xfId=\"0\" applyFont=\"1\"/><xf numFmtId=\"3\" fontId=\"0\" xfId=\"0\" applyNumberFormat=\"1\"/></cellXfs><cellStyles count=\"1\"><cellStyle name=\"Normal\" xfId=\"0\" builtinId=\"0\"/></cellStyles></styleSheet>");
        $zip->close();

        return $file;
    }

    private function sheet(array $baris): string
    {
        $kolom = '';
        foreach (array_keys($baris[0]) as $i) {
            $lebar = min(45, max(array_map(fn ($b) => mb_strlen((string) ($b[$i] ?? '')), $baris)) + 3);
            $kolom .= '<col min="'.($i + 1).'" max="'.($i + 1)."\" width=\"{$lebar}\" customWidth=\"1\"/>";
        }

        $isi = '';
        foreach ($baris as $b => $sel) {
            $isi .= '<row r="'.($b + 1).'">';
            foreach ($sel as $k => $nilai) {
                $alamat = chr(65 + $k).($b + 1); // laporan tidak lebih dari 26 kolom
                $isi .= is_int($nilai)
                    ? "<c r=\"{$alamat}\" s=\"2\"><v>{$nilai}</v></c>"
                    : "<c r=\"{$alamat}\" t=\"inlineStr\" s=\"".($b === 0 ? 1 : 0).'"><is><t xml:space="preserve">'.$this->aman((string) $nilai).'</t></is></c>';
            }
            $isi .= '</row>';
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            .'<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
            ."<cols>{$kolom}</cols><sheetData>{$isi}</sheetData></worksheet>";
    }

    private function aman(string $teks): string
    {
        // karakter kontrol tidak boleh ada di XML
        return htmlspecialchars(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', $teks), ENT_XML1 | ENT_QUOTES, 'UTF-8');
    }
}

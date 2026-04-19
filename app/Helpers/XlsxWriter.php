<?php
/**
 * XlsxWriter — Generator XLSX murni PHP tanpa library eksternal
 * Menghasilkan file .xlsx yang valid (OpenXML format) untuk semua platform termasuk mobile
 */
class XlsxWriter
{
    private array $sheets = [];
    private string $currentSheet = '';
    private array $styles = [];
    private array $sharedStrings = [];
    private array $sharedIndex = [];

    public function __construct()
    {
        // Default styles: normal, header (biru), subtotal (kuning), grandtotal (biru gelap)
        $this->styles = [
            'normal'     => ['font' => '', 'fill' => '', 'align' => 'left'],
            'header'     => ['font' => 'bold,white', 'fill' => '4472C4', 'align' => 'center'],
            'subheader'  => ['font' => 'bold', 'fill' => 'D9E1F2', 'align' => 'left'],
            'subtotal'   => ['font' => 'bold', 'fill' => 'FFF2CC', 'align' => 'right'],
            'grandtotal' => ['font' => 'bold,white', 'fill' => '4472C4', 'align' => 'right'],
            'right'      => ['font' => '', 'fill' => '', 'align' => 'right'],
            'center'     => ['font' => '', 'fill' => '', 'align' => 'center'],
            'bold'       => ['font' => 'bold', 'fill' => '', 'align' => 'left'],
        ];
    }

    public function addSheet(string $name): void
    {
        $this->currentSheet = $name;
        $this->sheets[$name] = [];
    }

    /**
     * Tambah baris ke sheet aktif
     * @param array $cells  [value, value, ...] atau [['v'=>value,'s'=>style,'span'=>n], ...]
     */
    public function addRow(array $cells): void
    {
        $this->sheets[$this->currentSheet][] = $cells;
    }

    public function addBlankRow(): void
    {
        $this->sheets[$this->currentSheet][] = [];
    }

    /** Output file ke browser */
    public function output(string $filename): void
    {
        $zip = $this->build();
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . rawurlencode($filename) . '"');
        header('Content-Length: ' . strlen($zip));
        header('Cache-Control: max-age=0');
        header('Pragma: public');
        echo $zip;
    }

    private function build(): string
    {
        // Collect shared strings
        $this->sharedStrings = [];
        $this->sharedIndex   = [];
        foreach ($this->sheets as $rows) {
            foreach ($rows as $cells) {
                foreach ($cells as $cell) {
                    $v = is_array($cell) ? ($cell['v'] ?? '') : $cell;
                    if (is_string($v) && !is_numeric($v) && $v !== '') {
                        if (!isset($this->sharedIndex[$v])) {
                            $this->sharedIndex[$v] = count($this->sharedStrings);
                            $this->sharedStrings[] = $v;
                        }
                    }
                }
            }
        }

        // Build zip in memory
        $tmpFile = tempnam(sys_get_temp_dir(), 'xlsx_');
        $zip = new ZipArchive();
        $zip->open($tmpFile, ZipArchive::OVERWRITE);

        $zip->addFromString('[Content_Types].xml', $this->contentTypes());
        $zip->addFromString('_rels/.rels', $this->rootRels());
        $zip->addFromString('xl/workbook.xml', $this->workbook());
        $zip->addFromString('xl/_rels/workbook.xml.rels', $this->workbookRels());
        $zip->addFromString('xl/styles.xml', $this->stylesXml());
        $zip->addFromString('xl/sharedStrings.xml', $this->sharedStringsXml());

        $i = 1;
        foreach ($this->sheets as $name => $rows) {
            $zip->addFromString("xl/worksheets/sheet{$i}.xml", $this->worksheet($rows));
            $i++;
        }

        $zip->close();
        $data = file_get_contents($tmpFile);
        unlink($tmpFile);
        return $data;
    }

    private function contentTypes(): string
    {
        $sheets = '';
        for ($i = 1; $i <= count($this->sheets); $i++) {
            $sheets .= '<Override PartName="/xl/worksheets/sheet' . $i . '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">
  <Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>
  <Default Extension="xml" ContentType="application/xml"/>
  <Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>
  <Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>
  <Override PartName="/xl/sharedStrings.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sharedStrings+xml"/>
  ' . $sheets . '
</Types>';
    }

    private function rootRels(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">
  <Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>
</Relationships>';
    }

    private function workbook(): string
    {
        $sheets = '';
        $i = 1;
        foreach ($this->sheets as $name => $_) {
            $sheets .= '<sheet name="' . htmlspecialchars($name, ENT_XML1) . '" sheetId="' . $i . '" r:id="rId' . $i . '"/>';
            $i++;
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"
          xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">
  <sheets>' . $sheets . '</sheets>
</workbook>';
    }

    private function workbookRels(): string
    {
        $rels = '';
        $i = 1;
        foreach ($this->sheets as $_ => $__) {
            $rels .= '<Relationship Id="rId' . $i . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet' . $i . '.xml"/>';
            $i++;
        }
        $rels .= '<Relationship Id="rId' . $i . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>';
        $i++;
        $rels .= '<Relationship Id="rId' . $i . '" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/sharedStrings" Target="sharedStrings.xml"/>';
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' . $rels . '</Relationships>';
    }

    private function stylesXml(): string
    {
        // Fonts: 0=normal, 1=bold, 2=bold+white
        // Fills: 0=none, 1=gray(reserved), 2=blue(4472C4), 3=lightblue(D9E1F2), 4=yellow(FFF2CC)
        // numFmts: 164=Rp format
        // xf map: style_index => xfId
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <numFmts count="2">
    <numFmt numFmtId="164" formatCode="#,##0"/>
    <numFmt numFmtId="165" formatCode="DD/MM/YYYY"/>
  </numFmts>
  <fonts count="3">
    <font><sz val="10"/><name val="Calibri"/></font>
    <font><sz val="10"/><b/><name val="Calibri"/></font>
    <font><sz val="10"/><b/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>
  </fonts>
  <fills count="6">
    <fill><patternFill patternType="none"/></fill>
    <fill><patternFill patternType="gray125"/></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FF4472C4"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFD9E1F2"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFFFF2CC"/></patternFill></fill>
    <fill><patternFill patternType="solid"><fgColor rgb="FFE2EFDA"/></patternFill></fill>
  </fills>
  <borders count="2">
    <border><left/><right/><top/><bottom/><diagonal/></border>
    <border><left style="thin"><color auto="1"/></left><right style="thin"><color auto="1"/></right><top style="thin"><color auto="1"/></top><bottom style="thin"><color auto="1"/></bottom><diagonal/></border>
  </borders>
  <cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>
  <cellXfs count="12">
    <xf numFmtId="0"   fontId="0" fillId="0" borderId="1" xfId="0"><alignment horizontal="left" wrapText="1"/></xf>
    <xf numFmtId="0"   fontId="2" fillId="2" borderId="1" xfId="0"><alignment horizontal="center" wrapText="1"/></xf>
    <xf numFmtId="0"   fontId="1" fillId="3" borderId="1" xfId="0"><alignment horizontal="left" wrapText="1"/></xf>
    <xf numFmtId="164" fontId="1" fillId="4" borderId="1" xfId="0"><alignment horizontal="right"/></xf>
    <xf numFmtId="164" fontId="2" fillId="2" borderId="1" xfId="0"><alignment horizontal="right"/></xf>
    <xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0"><alignment horizontal="right"/></xf>
    <xf numFmtId="0"   fontId="0" fillId="0" borderId="1" xfId="0"><alignment horizontal="right" wrapText="1"/></xf>
    <xf numFmtId="0"   fontId="0" fillId="0" borderId="1" xfId="0"><alignment horizontal="center" wrapText="1"/></xf>
    <xf numFmtId="0"   fontId="1" fillId="0" borderId="1" xfId="0"><alignment horizontal="left" wrapText="1"/></xf>
    <xf numFmtId="165" fontId="0" fillId="0" borderId="1" xfId="0"><alignment horizontal="center"/></xf>
    <xf numFmtId="0"   fontId="1" fillId="5" borderId="1" xfId="0"><alignment horizontal="left" wrapText="1"/></xf>
    <xf numFmtId="164" fontId="0" fillId="5" borderId="1" xfId="0"><alignment horizontal="right"/></xf>
  </cellXfs>
</styleSheet>';
    }

    // Style name → xfId mapping
    private function xfId(string $style): int
    {
        $map = [
            'normal'     => 0,
            'header'     => 1,
            'subheader'  => 2,
            'subtotal'   => 3,
            'grandtotal' => 4,
            'number'     => 5,
            'right'      => 6,
            'center'     => 7,
            'bold'       => 8,
            'date'       => 9,
            'highlight'  => 10,
            'highlight_number' => 11,
        ];
        return $map[$style] ?? 0;
    }

    private function sharedStringsXml(): string
    {
        $count = count($this->sharedStrings);
        $items = '';
        foreach ($this->sharedStrings as $s) {
            $items .= '<si><t xml:space="preserve">' . htmlspecialchars($s, ENT_XML1) . '</t></si>';
        }
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="' . $count . '" uniqueCount="' . $count . '">' . $items . '</sst>';
    }

    private function worksheet(array $rows): string
    {
        $rowsXml = '';
        $rowNum = 1;
        foreach ($rows as $cells) {
            if (empty($cells)) {
                $rowNum++;
                continue;
            }
            $rowXml = '<row r="' . $rowNum . '">';
            $colNum = 1;
            foreach ($cells as $cell) {
                $v     = is_array($cell) ? ($cell['v'] ?? '') : $cell;
                $style = is_array($cell) ? ($cell['s'] ?? 'normal') : 'normal';
                $span  = is_array($cell) ? ($cell['span'] ?? 1) : 1;
                $colRef = $this->colRef($colNum) . $rowNum;
                $xf = $this->xfId($style);

                if ($v === '' || $v === null) {
                    $rowXml .= '<c r="' . $colRef . '" s="' . $xf . '"/>';
                } elseif (is_numeric($v) && !in_array($style, ['normal', 'subheader', 'header', 'bold', 'highlight'])) {
                    $rowXml .= '<c r="' . $colRef . '" t="n" s="' . $xf . '"><v>' . $v . '</v></c>';
                } else {
                    $si = $this->sharedIndex[(string)$v] ?? null;
                    if ($si !== null) {
                        $rowXml .= '<c r="' . $colRef . '" t="s" s="' . $xf . '"><v>' . $si . '</v></c>';
                    } else {
                        // inline string
                        $rowXml .= '<c r="' . $colRef . '" t="inlineStr" s="' . $xf . '"><is><t>' . htmlspecialchars((string)$v, ENT_XML1) . '</t></is></c>';
                    }
                }
                $colNum++;
            }
            $rowXml .= '</row>';
            $rowsXml .= $rowXml;
            $rowNum++;
        }

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>
<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">
  <sheetView workbookViewId="0" showGridLines="1"/>
  <sheetData>' . $rowsXml . '</sheetData>
</worksheet>';
    }

    private function colRef(int $n): string
    {
        $ref = '';
        while ($n > 0) {
            $n--;
            $ref = chr(65 + ($n % 26)) . $ref;
            $n = intdiv($n, 26);
        }
        return $ref;
    }
}

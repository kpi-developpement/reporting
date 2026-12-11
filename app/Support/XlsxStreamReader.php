<?php

namespace App\Support;

use Generator;
use RuntimeException;
use XMLReader;
use ZipArchive;

/**
 * Lecteur XLSX en streaming, très rapide (XMLReader pur) et peu gourmand en mémoire.
 * Retourne [headers, generator] : chaque ligne est un tableau dense (0..n).
 *
 * - textes partagés chargés en mémoire (sauf fichiers énormes => exception => repli OpenSpout)
 * - cellules date détectées via styles.xml et renvoyées en "d/m/Y" (comme le fait déjà le controller)
 */
final class XlsxStreamReader
{
    private const MAX_UNIQUE_STRINGS = 4000000;

    /** @return array{0: array<int,mixed>, 1: Generator} */
    public static function open(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new RuntimeException('Archive XLSX illisible.');
        }

        $sheetPath = self::firstSheetPath($zip);
        $date1904 = self::isDate1904($zip);
        $hasSst = $zip->locateName('xl/sharedStrings.xml') !== false;
        $hasStyles = $zip->locateName('xl/styles.xml') !== false;
        $zip->close();

        if (!self::zipHas($path, $sheetPath)) {
            throw new RuntimeException('Feuille introuvable : ' . $sheetPath);
        }

        $strings = $hasSst ? self::loadSharedStrings($path) : [];
        $dateStyles = $hasStyles ? self::loadDateStyles($path) : [];

        $gen = self::rows($path, $sheetPath, $strings, $dateStyles, $date1904);

        // En-têtes = première ligne non vide
        if (!$gen->valid()) {
            return [[], (static function () {
                yield from [];
            })()];
        }

        $headers = $gen->current();
        $gen->next();

        // Wrapper : un générateur déjà avancé ne peut pas être relu par foreach (rewind interdit).
        $rest = (static function () use ($gen) {
            while ($gen->valid()) {
                yield $gen->current();
                $gen->next();
            }
        })();

        return [$headers, $rest];
    }

    private static function zipHas(string $path, string $name): bool
    {
        $z = new ZipArchive();
        if ($z->open($path) !== true) {
            return false;
        }
        $ok = $z->locateName($name) !== false;
        $z->close();

        return $ok;
    }

    private static function uri(string $path, string $entry): string
    {
        return 'zip://' . $path . '#' . $entry;
    }

    private static function firstSheetPath(ZipArchive $zip): string
    {
        $default = 'xl/worksheets/sheet1.xml';

        $wb = $zip->getFromName('xl/workbook.xml');
        $rels = $zip->getFromName('xl/_rels/workbook.xml.rels');
        if ($wb === false || $rels === false) {
            return $default;
        }

        $rid = null;
        if (preg_match('/<(?:\w+:)?sheet\b[^>]*\br:id="([^"]+)"/i', $wb, $m)) {
            $rid = $m[1];
        } elseif (preg_match('/<(?:\w+:)?sheet\b[^>]*\bid="([^"]+)"/i', $wb, $m)) {
            $rid = $m[1];
        }
        if ($rid === null) {
            return $default;
        }

        if (preg_match_all('/<Relationship\b[^>]*>/i', $rels, $all)) {
            foreach ($all[0] as $tag) {
                if (preg_match('/\bId="' . preg_quote($rid, '/') . '"/', $tag) && preg_match('/\bTarget="([^"]+)"/', $tag, $t)) {
                    $target = $t[1];

                    return str_starts_with($target, '/') ? ltrim($target, '/') : 'xl/' . ltrim($target, './');
                }
            }
        }

        return $default;
    }

    private static function isDate1904(ZipArchive $zip): bool
    {
        $wb = $zip->getFromName('xl/workbook.xml');

        return $wb !== false && (bool) preg_match('/<workbookPr\b[^>]*\bdate1904="(1|true)"/i', $wb);
    }

    /** @return array<int,string> */
    private static function loadSharedStrings(string $path): array
    {
        $x = new XMLReader();
        if (!$x->open(self::uri($path, 'xl/sharedStrings.xml'))) {
            return [];
        }

        $out = [];
        $cur = null;
        $inT = false;

        while ($x->read()) {
            $type = $x->nodeType;

            if ($type === XMLReader::ELEMENT) {
                $name = $x->name;

                if ($name === 'si') {
                    $cur = '';
                    if ($x->isEmptyElement) {
                        $out[] = '';
                        $cur = null;
                    }
                } elseif ($name === 't' && $cur !== null) {
                    $cur .= $x->readString();
                } elseif ($name === 'rPh') {
                    $x->next(); // ignore le phonétique
                } elseif ($name === 'sst') {
                    $u = (int) $x->getAttribute('uniqueCount');
                    if ($u > self::MAX_UNIQUE_STRINGS) {
                        $x->close();
                        throw new RuntimeException('Trop de textes partagés pour le mode mémoire.');
                    }
                }
            } elseif ($type === XMLReader::END_ELEMENT && $x->name === 'si' && $cur !== null) {
                $out[] = $cur;
                $cur = null;
            }
        }

        $x->close();

        return $out;
    }

    /** @return array<int,bool> index de style (cellXfs) => est une date */
    private static function loadDateStyles(string $path): array
    {
        $x = new XMLReader();
        if (!$x->open(self::uri($path, 'xl/styles.xml'))) {
            return [];
        }

        $custom = [];
        $xfs = [];
        $inCellXfs = false;

        while ($x->read()) {
            if ($x->nodeType === XMLReader::ELEMENT) {
                $name = $x->name;

                if ($name === 'numFmt') {
                    $custom[(int) $x->getAttribute('numFmtId')] = (string) $x->getAttribute('formatCode');
                } elseif ($name === 'cellXfs') {
                    $inCellXfs = true;
                } elseif ($name === 'xf' && $inCellXfs) {
                    $xfs[] = (int) $x->getAttribute('numFmtId');
                }
            } elseif ($x->nodeType === XMLReader::END_ELEMENT && $x->name === 'cellXfs') {
                break;
            }
        }

        $x->close();

        $isDate = [];
        foreach ($xfs as $i => $fmtId) {
            if (isset($custom[$fmtId])) {
                $code = preg_replace('/"[^"]*"|\[[^\]]*\]|\\\\.|_.|\*./', '', $custom[$fmtId]);
                $isDate[$i] = (bool) preg_match('/[dmyhs]/i', (string) $code);
            } else {
                $isDate[$i] = ($fmtId >= 14 && $fmtId <= 22)
                    || ($fmtId >= 27 && $fmtId <= 36)
                    || ($fmtId >= 45 && $fmtId <= 47)
                    || ($fmtId >= 50 && $fmtId <= 58)
                    || ($fmtId >= 71 && $fmtId <= 81);
            }
        }

        return $isDate;
    }

    private static function colIndex(string $ref): int
    {
        $n = 0;
        $len = strlen($ref);

        for ($i = 0; $i < $len; $i++) {
            $c = ord($ref[$i]);

            if ($c >= 65 && $c <= 90) {
                $n = $n * 26 + ($c - 64);
            } elseif ($c >= 97 && $c <= 122) {
                $n = $n * 26 + ($c - 96);
            } else {
                break;
            }
        }

        return $n - 1;
    }

    private static function serialToDate(float $serial, bool $date1904): string
    {
        $offset = $date1904 ? 24107 : 25569;
        $ts = (int) round(($serial - $offset) * 86400);

        if ($serial > 0 && $serial < 1) {
            return gmdate('H:i:s', $ts);
        }

        return gmdate('d/m/Y', $ts);
    }

    /** @return Generator<int,array<int,mixed>> */
    private static function rows(string $path, string $sheetPath, array $strings, array $dateStyles, bool $date1904): Generator
    {
        $x = new XMLReader();
        if (!$x->open(self::uri($path, $sheetPath))) {
            throw new RuntimeException('Impossible d’ouvrir la feuille.');
        }

        try {
            $row = null;

            while ($x->read()) {
                $type = $x->nodeType;

                if ($type === XMLReader::ELEMENT) {
                    $name = $x->name;

                    if ($name === 'row') {
                        $row = [];
                        if ($x->isEmptyElement) {
                            $row = null;
                        }
                    } elseif ($name === 'c' && $row !== null) {
                        $ref = $x->getAttribute('r');
                        $t = $x->getAttribute('t');
                        $s = $x->getAttribute('s');
                        $idx = $ref !== null ? self::colIndex($ref) : count($row);
                        $val = '';

                        if (!$x->isEmptyElement) {
                            $raw = null;
                            $inline = null;
                            $depth = $x->depth;

                            while ($x->read()) {
                                if ($x->nodeType === XMLReader::END_ELEMENT && $x->depth === $depth) {
                                    break;
                                }

                                if ($x->nodeType !== XMLReader::ELEMENT) {
                                    continue;
                                }

                                $n = $x->name;

                                if ($n === 'v') {
                                    $raw = $x->readString();
                                } elseif ($n === 't') {
                                    $inline = ($inline ?? '') . $x->readString();
                                } elseif ($n === 'rPh') {
                                    $x->next();
                                }
                            }

                            if ($t === 's') {
                                $val = $raw !== null ? ($strings[(int) $raw] ?? '') : '';
                            } elseif ($t === 'inlineStr') {
                                $val = $inline ?? '';
                            } elseif ($t === 'str' || $t === 'e') {
                                $val = $raw ?? '';
                            } elseif ($t === 'b') {
                                $val = $raw === '1';
                            } elseif ($t === 'd') {
                                $ts = $raw !== null ? strtotime($raw) : false;
                                $val = $ts !== false ? gmdate('d/m/Y', $ts) : (string) $raw;
                            } elseif ($raw !== null && $raw !== '') {
                                if (is_numeric($raw)) {
                                    if ($s !== null && !empty($dateStyles[(int) $s])) {
                                        $val = self::serialToDate((float) $raw, $date1904);
                                    } else {
                                        $val = $raw + 0;
                                    }
                                } else {
                                    $val = $raw;
                                }
                            } elseif ($inline !== null) {
                                $val = $inline;
                            }
                        }

                        $cnt = count($row);
                        if ($idx > $cnt) {
                            for ($k = $cnt; $k < $idx; $k++) {
                                $row[] = '';
                            }
                        }
                        if ($idx >= $cnt) {
                            $row[] = $val;
                        } else {
                            $row[$idx] = $val;
                        }
                    }
                } elseif ($type === XMLReader::END_ELEMENT && $x->name === 'row') {
                    if ($row !== null) {
                        $empty = true;
                        foreach ($row as $v) {
                            if ($v !== '' && $v !== null) {
                                $empty = false;
                                break;
                            }
                        }

                        if (!$empty) {
                            yield $row;
                        }
                    }

                    $row = null;
                }
            }
        } finally {
            $x->close();
        }
    }
}
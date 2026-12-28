<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Menggabungkan titik UMKM (assets/umkm_pondok_betung.geojson)
 * dengan tabel isian (assets/detail_umkm.csv) berdasarkan nomor UMKM.
 *
 * CSV boleh disimpan dari Excel dengan pemisah titik koma maupun koma.
 */
if ( ! function_exists('data_umkm'))
{
    function data_umkm()
    {
        $geo = json_decode(file_get_contents(FCPATH.'assets/umkm_pondok_betung.geojson'), TRUE);
        $detail = baca_detail_umkm(FCPATH.'assets/detail_umkm.csv');
        $kolom = array('keterangan', 'keterangan_lengkap', 'skala_usaha', 'status_halal', 'jam_buka', 'layanan', 'no_telepon', 'kisaran_harga');

        foreach ($geo['features'] as &$f)
        {
            $id = (int) $f['properties']['id_umkm'];
            foreach ($kolom as $k)
            {
                $isi = isset($detail[$id][$k]) ? $detail[$id][$k] : '';
                if ($isi !== '' OR ! isset($f['properties'][$k]))
                {
                    $f['properties'][$k] = $isi;
                }
            }
        }
        unset($f);

        return $geo;
    }

    function baca_detail_umkm($file)
    {
        if ( ! is_readable($file))
        {
            return array();
        }

        $teks = preg_replace('/^\xEF\xBB\xBF/', '', file_get_contents($file));
        if ( ! preg_match('//u', $teks))
        {
            $teks = mb_convert_encoding($teks, 'UTF-8', 'Windows-1252');
        }
        $teks = preg_replace('/^"?sep=.*\R/', '', $teks);
        $judul = strtok($teks, "\r\n");
        $pemisah = substr_count($judul, ';') >= substr_count($judul, ',') ? ';' : ',';

        $h = fopen('php://temp', 'r+');
        fwrite($h, $teks);
        rewind($h);
        $kolom = array_map('trim', fgetcsv($h, 0, $pemisah, '"', ''));
        $hasil = array();
        while (($baris = fgetcsv($h, 0, $pemisah, '"', '')) !== FALSE)
        {
            $baris = array_slice(array_pad($baris, count($kolom), ''), 0, count($kolom));
            $r = array_combine($kolom, array_map('trim', array_map('strval', $baris)));
            if (isset($r['no']) && (int) $r['no'] > 0)
            {
                $hasil[(int) $r['no']] = $r;
            }
        }
        fclose($h);

        return $hasil;
    }
}

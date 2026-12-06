<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Partial alamat bersama untuk checkout dan profil.
 * Variabel: $wilayah_json (string JSON), $alamat (object/array opsional),
 * $alamat_mode (jabodetabek|luar), $alamat_required (bool opsional).
 */
$alamat = isset($alamat) ? $alamat : NULL;

$nilai = function ($key) use ($alamat) {
    $post = set_value($key);

    if ($post !== FALSE && $post !== NULL && $post !== '') {
        return (string) $post;
    }

    if (is_object($alamat) && isset($alamat->{$key})) {
        return trim((string) $alamat->{$key});
    }

    if (is_array($alamat) && isset($alamat[$key])) {
        return trim((string) $alamat[$key]);
    }

    return '';
};

$mode = set_value('wilayah_mode', isset($alamat_mode) ? $alamat_mode : 'jabodetabek');
$mode = $mode === 'luar' ? 'luar' : 'jabodetabek';

$provinsi_value = $nilai('address_province');
$kota_value = $nilai('address_city');
$kecamatan_value = $nilai('address_region_code');
$district_name = $nilai('address_district');

if ($mode === 'jabodetabek' && $kecamatan_value !== '') {
    if (!preg_match('/^\d{2}$/', $provinsi_value)) {
        $provinsi_value = substr($kecamatan_value, 0, 2);
    }

    if (!preg_match('/^\d{5}$/', $kota_value)) {
        $kota_value = substr($kecamatan_value, 0, 5);
    }
}

$luar_provinsi_post = set_value('address_province_luar');
$luar_kota_post = set_value('address_city_luar');
$luar_kecamatan_post = set_value('address_region_code_luar');
$luar_provinsi = $mode === 'luar'
    ? ($luar_provinsi_post !== FALSE && $luar_provinsi_post !== '' ? (string) $luar_provinsi_post : $provinsi_value)
    : '';
$luar_kota = $mode === 'luar'
    ? ($luar_kota_post !== FALSE && $luar_kota_post !== '' ? (string) $luar_kota_post : $kota_value)
    : '';
$luar_kecamatan = $mode === 'luar'
    ? ($luar_kecamatan_post !== FALSE && $luar_kecamatan_post !== '' ? (string) $luar_kecamatan_post : ($district_name !== '' ? $district_name : $kecamatan_value))
    : '';

$peta = array();
if (isset($wilayah_json)) {
    $decoded = json_decode((string) $wilayah_json, TRUE);
    $peta = is_array($decoded) && isset($decoded['provinsi']) ? $decoded['provinsi'] : array();
}

$opsi = function ($value, $label, $selected) {
    return '<option value="'.html_escape($value).'"'.($value === $selected ? ' selected' : '').'>'
        .html_escape($label).'</option>';
};

$selected_provinsi = '';
$selected_kota = '';
$selected_kecamatan = '';

if ($mode === 'jabodetabek') {
    $selected_kecamatan = $kecamatan_value;
    $selected_kota = $kota_value;
    $selected_provinsi = $provinsi_value;

    // Akun lama bisa menyimpan nama wilayah tanpa kode kecamatan.
    if ($selected_kecamatan === '' && ($district_name !== '' || $kota_value !== '' || $provinsi_value !== '')) {
        foreach ($peta as $provinsi) {
            $nama_provinsi = isset($provinsi['nama']) ? (string) $provinsi['nama'] : '';
            $kode_provinsi = isset($provinsi['kode']) ? (string) $provinsi['kode'] : '';
            if ($provinsi_value === '' || strcasecmp($provinsi_value, $nama_provinsi) !== 0) {
                continue;
            }
            $selected_provinsi = $kode_provinsi;
            foreach ((isset($provinsi['kota']) && is_array($provinsi['kota'])) ? $provinsi['kota'] : array() as $kota) {
                $nama_kota = isset($kota['nama']) ? (string) $kota['nama'] : '';
                $kode_kota = isset($kota['kode']) ? (string) $kota['kode'] : '';
                if ($kota_value === '' || strcasecmp($kota_value, $nama_kota) !== 0) {
                    continue;
                }
                $selected_kota = $kode_kota;
                foreach ((isset($kota['kecamatan']) && is_array($kota['kecamatan'])) ? $kota['kecamatan'] : array() as $kec) {
                    $nama_kec = isset($kec['nama']) ? (string) $kec['nama'] : '';
                    $kode_kec = isset($kec['kode']) ? (string) $kec['kode'] : '';
                    if ($district_name !== '' && strcasecmp($district_name, $nama_kec) === 0) {
                        $selected_kecamatan = $kode_kec;
                        break 3;
                    }
                }
                break 2;
            }
        }
    }

    if ($selected_provinsi !== '' && !preg_match('/^\d{2}$/', $selected_provinsi) && $selected_kecamatan !== '') {
        $selected_provinsi = substr($selected_kecamatan, 0, 2);
    }
    if ($selected_kota !== '' && !preg_match('/^\d{5}$/', $selected_kota) && $selected_kecamatan !== '') {
        $selected_kota = substr($selected_kecamatan, 0, 5);
    }
}
?>

<div class="alamat-form" data-alamat-form data-selected-provinsi="<?= html_escape($selected_provinsi) ?>" data-selected-kota="<?= html_escape($selected_kota) ?>" data-selected-kecamatan="<?= html_escape($selected_kecamatan) ?>">

    <label class="form-label">Wilayah pengiriman</label>

    <div class="mb-3">
        <div class="form-check form-check-inline">
            <input
                class="form-check-input alamat-mode"
                type="radio"
                name="wilayah_mode"
                id="wilayah-jabodetabek"
                value="jabodetabek"
                <?= $mode === 'jabodetabek' ? 'checked' : '' ?>
            >
            <label class="form-check-label" for="wilayah-jabodetabek">
                Jabodetabek
            </label>
        </div>

        <div class="form-check form-check-inline">
            <input
                class="form-check-input alamat-mode"
                type="radio"
                name="wilayah_mode"
                id="wilayah-luar"
                value="luar"
                <?= $mode === 'luar' ? 'checked' : '' ?>
            >
            <label class="form-check-label" for="wilayah-luar">
                Luar Jabodetabek
            </label>
        </div>
    </div>

    <div class="row g-3" data-alamat-jabodetabek>

        <div class="col-md-4">
            <label class="form-label" for="alamat-provinsi">Provinsi</label>
            <select
                id="alamat-provinsi"
                name="address_province"
                class="form-control"
                data-alamat-provinsi
            >
                <?= $opsi('', 'Pilih Provinsi', '') ?>
                <?php foreach ($peta as $provinsi): ?>
                    <?= $opsi($provinsi['kode'], $provinsi['nama'], $provinsi_value) ?>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label" for="alamat-kota">Kota/Kabupaten</label>
            <select
                id="alamat-kota"
                name="address_city"
                class="form-control"
                data-alamat-kota
                disabled
            >
                <?= $opsi('', 'Pilih Kota/Kabupaten', '') ?>
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label" for="alamat-kecamatan">Kecamatan</label>
            <select
                id="alamat-kecamatan"
                name="address_region_code"
                class="form-control"
                data-alamat-kecamatan
                disabled
            >
                <?= $opsi('', 'Pilih Kecamatan', '') ?>
            </select>
        </div>

    </div>

    <div class="row g-3 d-none" data-alamat-luar>

        <div class="col-md-4">
            <label class="form-label" for="alamat-provinsi-luar">Provinsi</label>
            <input
                id="alamat-provinsi-luar"
                type="text"
                name="address_province_luar"
                class="form-control"
                maxlength="100"
                value="<?= html_escape($luar_provinsi) ?>"
            >
        </div>

        <div class="col-md-4">
            <label class="form-label" for="alamat-kota-luar">Kota/Kabupaten</label>
            <input
                id="alamat-kota-luar"
                type="text"
                name="address_city_luar"
                class="form-control"
                maxlength="100"
                value="<?= html_escape($luar_kota) ?>"
            >
        </div>

        <div class="col-md-4">
            <label class="form-label" for="alamat-kecamatan-luar">Kecamatan</label>
            <input
                id="alamat-kecamatan-luar"
                type="text"
                name="address_region_code_luar"
                class="form-control"
                maxlength="100"
                value="<?= html_escape($luar_kecamatan) ?>"
            >
        </div>

    </div>

    <div class="mt-3">
        <label class="form-label" for="customer-address">Alamat Lengkap</label>
        <textarea
            id="customer-address"
            name="address"
            rows="2"
            class="form-control"
            data-alamat-jalan
            <?= !empty($alamat_required) ? 'required' : '' ?>
        ><?= html_escape($nilai('address')) ?></textarea>
    </div>

    <script
        type="application/json"
        data-wilayah-json
    ><?= isset($wilayah_json) ? $wilayah_json : '{"provinsi":[],"luar":0}' ?></script>

</div>

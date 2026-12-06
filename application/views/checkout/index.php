<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 * Pastikan variabel yang dibutuhkan view selalu memiliki nilai.
 */
$me = isset($me) && is_object($me) ? $me : NULL;

$cart = isset($cart) && is_array($cart)
    ? $cart
    : array(
        'items' => array(),
        'total' => 0
    );

$cart_items = isset($cart['items']) && is_array($cart['items'])
    ? $cart['items']
    : array();

$payments = isset($payments) && is_array($payments)
    ? $payments
    : array();

/*
 * Pastikan metode pembayaran kasir tersedia.
 * Nilai key harus sesuai dengan Checkout.php.
 */
if (!isset($payments['kasir'])) {
    $payments['kasir'] = 'Bayar di kasir';
}

/*
 * Jenis pesanan harus menggunakan value yang sama
 * dengan validasi di Checkout.php:
 *
 * instore
 * pickup
 * delivery
 */
$order_type_options = array(
    'instore'  => 'Beli di Toko (Kasir)',
    'pickup'   => 'Ambil di Toko',
    'delivery' => 'Dikirim'
);

$customer_source = set_value('customer_source', 'account');
$use_account_data = $me && $customer_source !== 'other';

$has_account_address = $me
    && (
        trim((string) $me->address) !== ''
        || trim((string) $me->address_province) !== ''
        || trim((string) $me->address_city) !== ''
        || trim((string) $me->address_district) !== ''
        || trim((string) $me->address_region_code) !== ''
    );

$address_source = $has_account_address
    ? set_value('address_source', 'account')
    : 'other';

$use_account_address = $has_account_address
    && $address_source !== 'other';

$alamat_mode = !empty($me->address_region_code)
    ? 'jabodetabek'
    : (!empty($me->address_province) || !empty($me->address_city) ? 'luar' : 'jabodetabek');

$name_value = $use_account_data
    ? (string) $me->name
    : set_value('customer_name', '');

$phone_value = $use_account_data
    ? (string) $me->phone
    : set_value('phone', '');

$cart_total = isset($cart['total'])
    ? (int) $cart['total']
    : 0;

$discount = isset($discount)
    ? (int) $discount
    : 0;

$base_fee = (int) site('base_fee');

$base = max(
    0,
    $cart_total + $base_fee - $discount
);
?>

<div class="container">

    <h3 class="section-title mb-4">Checkout</h3>

    <?php if (!$me && (int) site('first_discount') > 0): ?>
        <div class="alert alert-warning small">
            <i class="bi bi-gem"></i>
            Punya akun?
            <a href="<?= site_url('login') ?>">Masuk</a> atau
            <a href="<?= site_url('daftar') ?>">daftar</a> dulu untuk diskon
            <?= (int) site('first_discount') ?>% pesanan pertama dan poin rewards.
            Atau lanjut sebagai tamu.
        </div>
    <?php endif; ?>

    <?= validation_errors(
        '<div class="alert alert-danger py-2">',
        '</div>'
    ) ?>

    <form
        id="checkout-form"
        action="<?= site_url('checkout/proses') ?>"
        method="post"
        accept-charset="utf-8"
        data-base="<?= (int) $base ?>"
    >

        <input
            type="hidden"
            name="<?= html_escape($this->security->get_csrf_token_name()) ?>"
            value="<?= html_escape($this->security->get_csrf_hash()) ?>"
        >

        <div class="row g-4">

            <!-- Data pemesan -->
            <div class="col-lg-7">

                <div class="panel p-4">

                    <h5 class="brand-font mb-3">
                        Data Pemesan
                    </h5>

                    <?php if ($me): ?>

                        <div class="panel p-3 mb-3">

                            <div class="form-check form-check-inline">

                                <input
                                    class="form-check-input customer-source"
                                    type="radio"
                                    name="customer_source"
                                    id="cs_account"
                                    value="account"
                                    <?= set_radio(
                                        'customer_source',
                                        'account',
                                        TRUE
                                    ) ?>
                                >

                                <label
                                    class="form-check-label"
                                    for="cs_account"
                                >
                                    Sesuai data akun
                                </label>

                            </div>

                            <div class="form-check form-check-inline">

                                <input
                                    class="form-check-input customer-source"
                                    type="radio"
                                    name="customer_source"
                                    id="cs_other"
                                    value="other"
                                    <?= set_radio(
                                        'customer_source',
                                        'other'
                                    ) ?>
                                >

                                <label
                                    class="form-check-label"
                                    for="cs_other"
                                >
                                    Isi data lain
                                </label>

                            </div>

                        </div>

                    <?php endif; ?>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label
                                for="customer-name"
                                class="form-label"
                            >
                                Nama
                            </label>

                            <input
                                id="customer-name"
                                type="text"
                                name="customer_name"
                                class="form-control"
                                value="<?= html_escape($name_value) ?>"
                                <?= $use_account_data ? 'readonly' : '' ?>
                                required
                            >

                        </div>

                        <div class="col-md-6">

                            <label
                                for="customer-phone"
                                class="form-label"
                            >
                                No. WhatsApp
                            </label>

                            <input
                                id="customer-phone"
                                type="tel"
                                name="phone"
                                class="form-control"
                                value="<?= html_escape($phone_value) ?>"
                                placeholder="08xxxxxxxxxx"
                                <?= $use_account_data ? 'readonly' : '' ?>
                                required
                            >

                        </div>

                    </div>

                    <!-- Jenis pesanan -->
                    <h5 class="brand-font mt-4 mb-3">
                        Pesanan
                    </h5>

                    <label class="form-label">
                        Jenis Pesanan
                    </label>

                    <div class="mb-3">

                        <?php foreach (
                            $order_type_options
                            as $k => $v
                        ): ?>

                            <div class="form-check form-check-inline">

                                <input
                                    class="form-check-input order-type"
                                    type="radio"
                                    name="order_type"
                                    id="ot_<?= html_escape($k) ?>"
                                    value="<?= html_escape($k) ?>"
                                    <?= set_radio(
                                        'order_type',
                                        $k,
                                        $k === 'instore'
                                    ) ?>
                                    required
                                >

                                <label
                                    class="form-check-label"
                                    for="ot_<?= html_escape($k) ?>"
                                >
                                    <?= html_escape($v) ?>
                                </label>

                            </div>

                        <?php endforeach; ?>

                    </div>

                    <!-- Alamat pengantaran -->
                    <div
                        class="mb-3 d-none"
                        id="box-address"
                    >

                        <?php if ($has_account_address): ?>

                            <div class="panel p-3 mb-3">

                                <div class="form-check form-check-inline">

                                    <input
                                        class="form-check-input address-source"
                                        type="radio"
                                        name="address_source"
                                        id="as_account"
                                        value="account"
                                        <?= set_radio(
                                            'address_source',
                                            'account',
                                            TRUE
                                        ) ?>
                                    >

                                    <label
                                        class="form-check-label"
                                        for="as_account"
                                    >
                                        Pakai alamat akun
                                    </label>

                                </div>

                                <div class="form-check form-check-inline">

                                    <input
                                        class="form-check-input address-source"
                                        type="radio"
                                        name="address_source"
                                        id="as_other"
                                        value="other"
                                        <?= set_radio(
                                            'address_source',
                                            'other'
                                        ) ?>
                                    >

                                    <label
                                        class="form-check-label"
                                        for="as_other"
                                    >
                                        Alamat lain
                                    </label>

                                </div>

                            </div>

                        <?php endif; ?>

                        <?php $this->load->view('partials/form_alamat', array(
                            'wilayah_json' => $wilayah_json,
                            'alamat' => $me,
                            'alamat_mode' => $alamat_mode,
                            'alamat_required' => TRUE,
                        )); ?>

                        <?php if ($me): ?>

                            <div
                                class="form-check mt-2"
                                id="box-save-address"
                            >

                                <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="save_address"
                                    id="save-address"
                                    value="1"
                                    <?= set_checkbox(
                                        'save_address',
                                        '1'
                                    ) ?>
                                >

                                <label
                                    class="form-check-label"
                                    for="save-address"
                                >
                                    Simpan sebagai alamat akun
                                </label>

                            </div>

                        <?php endif; ?>

                        <div class="form-text">
                            Ongkir dihitung dari wilayah yang dipilih.
                        </div>

                    </div>

                    <!-- Catatan -->
                    <div class="mb-3">

                        <label
                            for="order-notes"
                            class="form-label"
                        >
                            Catatan (opsional)
                        </label>

                        <textarea
                            id="order-notes"
                            name="notes"
                            rows="2"
                            class="form-control"
                            placeholder="Contoh: tolong dibungkus rapi, ambil jam 5 sore"
                        ><?= html_escape(
                            set_value('notes')
                        ) ?></textarea>

                    </div>

                    <!-- Metode pembayaran -->
                    <label class="form-label">
                        Metode Pembayaran
                    </label>

                    <?php foreach ($payments as $k => $v): ?>

                        <?php
                        if (!in_array(
                            $k,
                            array('kasir'),
                            TRUE
                        )) {
                            continue;
                        }
                        ?>

                        <div class="form-check">

                            <input
                                class="form-check-input payment-method"
                                type="radio"
                                name="payment_method"
                                id="pay_<?= html_escape($k) ?>"
                                value="<?= html_escape($k) ?>"
                                <?= set_radio(
                                    'payment_method',
                                    $k,
                                    $k === 'kasir'
                                ) ?>
                                required
                            >

                            <label
                                class="form-check-label"
                                for="pay_<?= html_escape($k) ?>"
                                id="pay_<?= html_escape($k) ?>_label"
                            >
                                <?= html_escape($v) ?>
                            </label>

                        </div>

                    <?php endforeach; ?>

                </div>

            </div>

            <!-- Ringkasan pesanan -->
            <div class="col-lg-5">

                <div class="panel p-4">

                    <h5 class="brand-font mb-3">
                        Ringkasan Pesanan
                    </h5>

                    <?php if (!empty($cart_items)): ?>

                        <?php foreach ($cart_items as $it): ?>

                            <?php
                            $product = (
                                isset($it->product) &&
                                is_object($it->product)
                            )
                                ? $it->product
                                : NULL;

                            if (!$product) {
                                continue;
                            }

                            $item_name = isset($product->name)
                                ? $product->name
                                : 'Produk';

                            if (!empty($it->size)) {
                                $item_name .= ' (Ukuran ' . $it->size . ')';
                            }

                            $item_qty = isset($it->qty)
                                ? (int) $it->qty
                                : 0;

                            $item_subtotal = isset($it->subtotal)
                                ? (int) $it->subtotal
                                : 0;
                            ?>

                            <div class="d-flex justify-content-between small mb-2">

                                <span>

                                    <?= html_escape($item_name) ?>

                                    <span class="text-muted">
                                        &times; <?= $item_qty ?>
                                    </span>

                                </span>

                                <span>
                                    <?= rupiah($item_subtotal) ?>
                                </span>

                            </div>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <div class="alert alert-warning small">
                            Keranjang tidak memiliki produk.
                        </div>

                    <?php endif; ?>

                    <hr>

                    <div class="d-flex justify-content-between small">

                        <span>
                            Subtotal produk
                        </span>

                        <span>
                            <?= rupiah($cart_total) ?>
                        </span>

                    </div>

                    <div class="d-flex justify-content-between small">

                        <span>
                            Biaya layanan
                        </span>

                        <span>
                            <?= rupiah($base_fee) ?>
                        </span>

                    </div>

                    <?php if ($discount > 0): ?>

                        <div class="d-flex justify-content-between small text-success">

                            <span>
                                Diskon pesanan pertama
                            </span>

                            <span>
                                - <?= rupiah($discount) ?>
                            </span>

                        </div>

                    <?php endif; ?>

                    <div
                        class="d-flex justify-content-between small d-none"
                        id="row-delivery"
                    >

                        <span data-ongkir-label>
                            Ongkir
                        </span>

                        <span data-ongkir-fee>
                            <?= rupiah(0) ?>
                        </span>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between">

                        <span class="fw-bold">
                            Total
                        </span>

                        <span
                            class="price fs-4"
                            id="grand-total"
                            data-grand-total
                        >
                            <?= rupiah($base) ?>
                        </span>

                    </div>

                    <button
                        id="checkout-submit"
                        type="submit"
                        class="btn btn-brand btn-lg w-100 mt-3"
                    >

                        <i class="bi bi-bag-check"></i>

                        <span id="checkout-submit-text">
                            Buat Pesanan
                        </span>

                    </button>

                    <div
                        id="checkout-status"
                        class="small text-muted text-center mt-2"
                        role="status"
                        aria-live="polite"
                    ></div>

                    <a
                        href="<?= site_url('keranjang') ?>"
                        class="btn btn-link w-100 mt-1"
                    >
                        Kembali ke pesanan
                    </a>

                </div>

            </div>

        </div>

    </form>

</div>

<script src="<?= base_url('assets/js/alamat.js') . '?v=' . filemtime(FCPATH . 'assets/js/alamat.js') ?>"></script>

<script>
(function () {
    'use strict';

    var memberCheckout = <?= $me ? 'true' : 'false' ?>;
    var hasAccountAddress = <?= $has_account_address ? 'true' : 'false' ?>;
    var accountName = <?= json_encode((string) ($me ? $me->name : ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    var accountPhone = <?= json_encode((string) ($me ? $me->phone : ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    var accountAddress = <?= json_encode((string) ($me ? $me->address : ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    var accountRegion = <?= json_encode((string) ($me ? $me->address_region_code : ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>;
    var accountAlamat = {
        mode: <?= json_encode($alamat_mode, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        province: <?= json_encode($alamat_mode === 'jabodetabek' && $me && strlen((string) $me->address_region_code) >= 2 ? substr((string) $me->address_region_code, 0, 2) : (string) ($me ? $me->address_province : ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        city: <?= json_encode($alamat_mode === 'jabodetabek' && $me && strlen((string) $me->address_region_code) >= 5 ? substr((string) $me->address_region_code, 0, 5) : (string) ($me ? $me->address_city : ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        district: <?= json_encode((string) ($me ? $me->address_district : ''), JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) ?>,
        region: accountRegion,
        address: accountAddress
    };
    var lastCustomerSource = <?= json_encode($customer_source) ?>;
    var lastAddressSource = <?= json_encode($address_source) ?>;

    var form = document.getElementById('checkout-form');
    var submitButton = document.getElementById('checkout-submit');
    var submitText = document.getElementById('checkout-submit-text');
    var status = document.getElementById('checkout-status');
    var nameInput = document.getElementById('customer-name');
    var phoneInput = document.getElementById('customer-phone');
    var addressInput = document.getElementById('customer-address');
    var saveBox = document.getElementById('box-save-address');

    function selectedRadio(name, fallback) {
        var radio = document.querySelector(
            'input[name="' + name + '"]:checked'
        );

        return radio ? radio.value : fallback;
    }

    function syncCustomerSource() {

        if (!memberCheckout || !nameInput || !phoneInput) {
            return;
        }

        var selected = selectedRadio('customer_source', 'account');
        var other = selected === 'other';

        nameInput.readOnly = !other;
        phoneInput.readOnly = !other;

        if (!other) {
            nameInput.value = accountName;
            phoneInput.value = accountPhone;
        } else if (selected !== lastCustomerSource) {
            nameInput.value = '';
            phoneInput.value = '';
        }

        lastCustomerSource = selected;
    }

    function syncAddressSource() {

        if (!memberCheckout) {
            return;
        }

        if (!hasAccountAddress) {
            if (addressInput) {
                addressInput.readOnly = false;
            }

            if (saveBox) {
                saveBox.style.display = '';
            }

            return;
        }

        var selected = selectedRadio('address_source', 'account');
        var other = selected === 'other';

        if (addressInput) {
            addressInput.readOnly = !other;
        }

        if (!other && window.FlobizAlamat) {
            window.FlobizAlamat.set(accountAlamat);
        } else if (other && selected !== lastAddressSource && window.FlobizAlamat) {
            window.FlobizAlamat.set({
                mode: 'jabodetabek',
                province: '',
                city: '',
                district: '',
                region: '',
                address: ''
            });
        }

        if (saveBox) {
            saveBox.style.display = other ? '' : 'none';
        }

        lastAddressSource = selected;
    }

    function syncOrderType() {

        var selected = document.querySelector(
            'input.order-type:checked'
        );

        var type = selected
            ? selected.value
            : 'instore';

        var addressBox = document.getElementById('box-address');
        var addressInput = document.getElementById('customer-address');
        var paymentLabel = document.getElementById('pay_kasir_label');

        if (!addressBox) {
            return;
        }

        if (paymentLabel) {
            paymentLabel.textContent = type === 'delivery'
                ? 'COD (Bayar di tempat)'
                : 'Bayar di kasir';
        }

        addressBox.classList.toggle('d-none', type !== 'delivery');

        if (addressInput) {
            addressInput.disabled = type !== 'delivery';
        }

        if (window.FlobizAlamat) {
            window.FlobizAlamat.update();
        }
    }

    document.querySelectorAll(
        'input.order-type'
    ).forEach(function (radio) {

        radio.addEventListener(
            'change',
            syncOrderType
        );

    });

    document.querySelectorAll(
        'input.customer-source'
    ).forEach(function (radio) {

        radio.addEventListener(
            'change',
            syncCustomerSource
        );

    });

    document.querySelectorAll(
        'input.address-source'
    ).forEach(function (radio) {

        radio.addEventListener(
            'change',
            syncAddressSource
        );

    });

    syncCustomerSource();
    syncAddressSource();
    syncOrderType();

    /*
     * Cegah pengiriman form berulang kali.
     * Pengiriman pertama tetap berjalan secara normal.
     */
    if (form && submitButton) {

        form.addEventListener(
            'submit',
            function (event) {

                if (
                    form.dataset.submitting === 'true'
                ) {

                    event.preventDefault();

                    return;
                }

                form.dataset.submitting = 'true';

                if (submitText) {

                    submitText.textContent =
                        'Mengirim Pesanan...';
                }

                if (status) {

                    status.textContent =
                        'Mohon tunggu sebentar.';
                }

                /*
                 * Jangan memanggil preventDefault()
                 * pada pengiriman pertama.
                 * Form akan dikirim ke
                 * checkout/proses.
                 */
            }
        );

    }

})();
</script>
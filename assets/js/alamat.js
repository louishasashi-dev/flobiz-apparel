(function () {
    'use strict';

    function rupiah(n) {
        return 'Rp ' + (Number(n) || 0).toLocaleString('id-ID');
    }

    function opsi(select, value, label, selected) {
        var option = document.createElement('option');
        option.value = value;
        option.textContent = label;
        option.selected = value === selected;
        select.appendChild(option);
    }

    function isiSelect(select, items, label, selected) {
        while (select.options.length) {
            select.remove(0);
        }
        opsi(select, '', label, selected || '');
        items.forEach(function (item) {
            opsi(select, item.kode, item.nama, selected);
        });
        select.disabled = items.length === 0;
    }

    function init(root) {
        var source = root.querySelector('[data-wilayah-json]');
        if (!source) {
            return;
        }

        var data;
        try {
            data = JSON.parse(source.textContent || '{}');
        } catch (error) {
            console.warn('Flobiz alamat: data wilayah gagal diparse', error);
            return;
        }

        var provinsi = data.provinsi || [];
        if (!provinsi.length) {
            console.warn('Flobiz alamat: data wilayah kosong');
        }
        var modeRadios = root.querySelectorAll('.alamat-mode');
        var provinsiSelect = root.querySelector('[data-alamat-provinsi]');
        var kotaSelect = root.querySelector('[data-alamat-kota]');
        var kecamatanSelect = root.querySelector('[data-alamat-kecamatan]');
        var jabodetabekBox = root.querySelector('[data-alamat-jabodetabek]');
        var luarBox = root.querySelector('[data-alamat-luar]');
        var luarProvinsi = root.querySelector('[name="address_province_luar"]');
        var luarKota = root.querySelector('[name="address_city_luar"]');
        var luarKecamatan = root.querySelector('[name="address_region_code_luar"]');
        var jalan = root.querySelector('[data-alamat-jalan]');
        var orderTypeSelect = document.querySelector('select[name="order_type"]');
        var orderTypes = orderTypeSelect ? [orderTypeSelect] : Array.prototype.slice.call(document.querySelectorAll('input.order-type'));
        var feeLabel = document.querySelector('[data-ongkir-label]');
        var feeValue = document.querySelector('[data-ongkir-fee]');
        var grandTotal = document.querySelector('[data-grand-total], #grand-total');
        var deliveryRow = document.getElementById('row-delivery');
        var checkoutForm = document.getElementById('checkout-form');

        function modeAktif() {
            var checked = root.querySelector('.alamat-mode:checked');
            return checked ? checked.value : 'jabodetabek';
        }

        function orderAktif() {
            if (orderTypeSelect) {
                return orderTypeSelect.value || '';
            }
            var checked = document.querySelector('input.order-type:checked');
            return checked ? checked.value : '';
        }

        function kotaList() {
            var p = provinsi.filter(function (item) {
                return item.kode === provinsiSelect.value;
            })[0];
            return p ? p.kota || [] : [];
        }

        function kecamatanList() {
            var kota = kotaList().filter(function (item) {
                return item.kode === kotaSelect.value;
            })[0];
            return kota ? kota.kecamatan || [] : [];
        }

        function ongkirSaatIni() {
            if (modeAktif() === 'luar') {
                return { amount: Number(data.luar) || 0, label: 'Ongkir (Luar Jabodetabek)' };
            }

            var kota = kotaList().filter(function (item) {
                return item.kode === kotaSelect.value;
            })[0];
            var kec = kecamatanList().filter(function (item) {
                return item.kode === kecamatanSelect.value;
            })[0];

            if (!kec || !kota) {
                return { amount: 0, label: 'Ongkir' };
            }

            return {
                amount: kec.ongkir === null ? Number(kota.ongkir) || 0 : Number(kec.ongkir) || 0,
                label: 'Ongkir (' + kec.nama + ', ' + kota.nama + ')'
            };
        }

        function updateRingkasan() {
            var delivery = orderAktif() === 'delivery';

            if (deliveryRow) {
                deliveryRow.classList.toggle('d-none', !delivery);
            }

            if (!feeLabel || !feeValue || !grandTotal || !checkoutForm) {
                return;
            }

            var ongkir = delivery ? ongkirSaatIni() : { amount: 0, label: 'Ongkir' };
            var base = Number(checkoutForm.dataset.base) || 0;

            feeLabel.textContent = ongkir.label;
            feeValue.textContent = rupiah(ongkir.amount);
            grandTotal.textContent = rupiah(base + ongkir.amount);
        }

        function isiKota(selected) {
            isiSelect(kotaSelect, kotaList(), 'Pilih Kota/Kabupaten', selected || '');
        }

        function isiKecamatan(selected) {
            isiSelect(kecamatanSelect, kecamatanList(), 'Pilih Kecamatan', selected || '');
        }

        function toggleMode() {
            var luar = modeAktif() === 'luar';

            if (jabodetabekBox) {
                jabodetabekBox.classList.toggle('d-none', luar);
            }
            if (luarBox) {
                luarBox.classList.toggle('d-none', !luar);
            }

            if (provinsiSelect) {
                provinsiSelect.disabled = luar;
            }
            [kotaSelect, kecamatanSelect].forEach(function (el) {
                if (el) {
                    el.disabled = luar || el.options.length <= 1;
                }
            });
            [luarProvinsi, luarKota, luarKecamatan].forEach(function (el) {
                if (el) {
                    el.disabled = !luar;
                }
            });

            updateRingkasan();
        }

        function cariKodeByNama(list, nama) {
            var needle = (nama || '').toString().trim().toLowerCase();
            if (!needle) return '';
            for (var i = 0; i < list.length; i++) {
                if (((list[i].nama || '') + '').toLowerCase() === needle) {
                    return list[i].kode || '';
                }
            }
            return '';
        }

        function resolveJabodetabek(values) {
            var provKode = values.province || '';
            var kotaKode = values.city || '';
            var kecKode = values.region || '';

            if (kecKode && provKode && kotaKode) {
                return { province: provKode, city: kotaKode, region: kecKode };
            }

            if (kecKode && (!provKode || !kotaKode)) {
                return { province: kecKode.substring(0, 2), city: kecKode.substring(0, 5), region: kecKode };
            }

            // Fallback akun lama: nama wilayah tersimpan, kode kosong.
            if (!provKode && values.province_name) {
                provKode = cariKodeByNama(provinsi, values.province_name);
            }
            if (!provKode && values.province) {
                provKode = cariKodeByNama(provinsi, values.province);
            }
            if (provKode && !kotaKode) {
                var listKota = [];
                provinsi.forEach(function (p) {
                    if (p.kode === provKode && Array.isArray(p.kota)) listKota = p.kota;
                });
                kotaKode = cariKodeByNama(listKota, values.city_name || values.city);
            }
            if (kotaKode && !kecKode) {
                var listKec = [];
                provinsi.forEach(function (p) {
                    (p.kota || []).forEach(function (k) {
                        if (k.kode === kotaKode && Array.isArray(k.kecamatan)) listKec = k.kecamatan;
                    });
                });
                kecKode = cariKodeByNama(listKec, values.district_name || values.district);
            }

            return { province: provKode, city: kotaKode, region: kecKode };
        }

        function set(values) {
            values = values || {};
            var mode = values.mode === 'luar' ? 'luar' : 'jabodetabek';
            var radio = root.querySelector('.alamat-mode[value="' + mode + '"]');
            if (radio) {
                radio.checked = true;
            }

            if (mode === 'luar') {
                if (luarProvinsi) luarProvinsi.value = values.province || '';
                if (luarKota) luarKota.value = values.city || '';
                if (luarKecamatan) luarKecamatan.value = values.district || values.region || '';
            } else {
                if (provinsiSelect) {
                    var resolved = resolveJabodetabek(values);
                    provinsiSelect.value = resolved.province || '';
                    isiKota(resolved.city || '');
                    isiKecamatan(resolved.region || '');
                }
            }

            if (jalan && typeof values.address === 'string') {
                jalan.value = values.address;
            }

            toggleMode();
        }

        var selectedProvinsi = root.dataset.selectedProvinsi || provinsiSelect.value || '';
        var selectedKota = root.dataset.selectedKota || '';
        var selectedKecamatan = root.dataset.selectedKecamatan || '';
        isiSelect(provinsiSelect, provinsi, 'Pilih Provinsi', selectedProvinsi);
        if (selectedProvinsi) {
            isiKota(selectedKota);
        }
        if (selectedKota) {
            isiKecamatan(selectedKecamatan);
        }

        modeRadios.forEach(function (radio) {
            radio.addEventListener('change', toggleMode);
        });

        provinsiSelect.addEventListener('change', function () {
            isiKota('');
            isiKecamatan('');
            toggleMode();
        });

        kotaSelect.addEventListener('change', function () {
            isiKecamatan('');
            toggleMode();
        });

        kecamatanSelect.addEventListener('change', function () {
            toggleMode();
        });

        [luarProvinsi, luarKota, luarKecamatan].forEach(function (input) {
            if (input) {
                input.addEventListener('input', updateRingkasan);
            }
        });

        function syncOrderType() {
            if (!jalan) {
                return;
            }

            var hasOrderType = orderTypeSelect || document.querySelector('input.order-type');
            if (!hasOrderType) {
                jalan.disabled = false;
                return;
            }

            var delivery = orderAktif() === 'delivery';
            jalan.disabled = !delivery;
            jalan.required = jalan.dataset.required === '1' && delivery;
        }

        orderTypes.forEach(function (radio) {
            radio.addEventListener('change', function () {
                syncOrderType();
                updateRingkasan();
            });
        });

        if (jalan) {
            jalan.dataset.required = jalan.required ? '1' : '';
        }

        root.flobizAlamat = {
            set: set,
            update: function () {
                syncOrderType();
                updateRingkasan();
            }
        };
        window.FlobizAlamat = root.flobizAlamat;

        syncOrderType();
        toggleMode();
        updateRingkasan();
    }

    document.querySelectorAll('[data-alamat-form]').forEach(init);
})();

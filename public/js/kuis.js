/**
 * Kuis Worksheet & Checker Controller
 */
window.initKuisWorksheet = function (config) {
    const sesiId = config.sesiId;
    const nomorSoal = config.nomorSoal;
    const isReadOnly = config.isReadOnly;

    const inputField = document.getElementById('input-ekspresi');
    const btnCekStep = document.getElementById('btn-cek-step');
    const btnKumpul = document.getElementById('btn-kumpul');
    const btnHint = document.getElementById('btn-hint');
    const umpanBalikBox = document.getElementById('umpan-balik-box');
    const umpanBalikTeks = document.getElementById('umpan-balik-teks');
    const gelembungAi = document.getElementById('gelembung-ai');
    const teksAi = document.getElementById('teks-ai');
    const boxPembahasan = document.getElementById('box-pembahasan');
    const isiPembahasan = document.getElementById('isi-pembahasan');
    const navigasiSelanjutnya = document.getElementById('navigasi-selanjutnya');
    const hasilKumpulan = document.getElementById('hasil-kumpulan');
    const daftarBaris = document.getElementById('daftar-baris-langkah');
    const labelInputLangkah = document.getElementById('label-input-langkah');
    const modalHintHabis = document.getElementById('modal-hint-habis');
    const ringkasanKreditHint = document.getElementById('ringkasan-kredit-hint');

    const bacaEkspresi = () => inputField
        ? inputField.getValue('ascii-math').trim().replace(/[×·]/g, '*').replace(/[÷]/g, '/').replace(/[−–—]/g, '-')
        : '';
    let ekspresiBenarTerakhir = inputField?.dataset.lastCorrect || '';
    let langkahSelesai = btnCekStep?.dataset.langkahSelesai === 'true';
    let waktuMulaiPercobaan = performance.now();
    const durasiPercobaanDetik = () => Math.max(0, Math.round((performance.now() - waktuMulaiPercobaan) / 1000));

    if (isReadOnly) {
        if (inputField) inputField.readOnly = true;
        if (btnCekStep) btnCekStep.disabled = true;
        if (btnKumpul) btnKumpul.disabled = true;
        if (btnHint) btnHint.disabled = true;
        return;
    }

    // 1. Aksi ↵ Cek Step
    if (btnCekStep) {
        btnCekStep.addEventListener('click', async function () {
            if (langkahSelesai) return;
            const ekspresi = bacaEkspresi();
            if (!ekspresi) {
                tampilkanUmpanBalik(false, 'Ketik atau klik ekspresi matematika terlebih dahulu.');
                return;
            }

            btnCekStep.disabled = true;
            btnCekStep.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memeriksa...';

            try {
                const res = await AljabarFetch.post(`/sesi/${sesiId}/soal/${nomorSoal}/cek-step`, {
                    ekspresi: ekspresi,
                    durasi_detik: durasiPercobaanDetik()
                });
                waktuMulaiPercobaan = performance.now();

                tampilkanUmpanBalik(res.benar, res.pesan);

                if (daftarBaris && res.benar) {
                    const baris = document.createElement('div');
                    baris.className = 'baris-langkah-item benar';
                    const nomor = document.createElement('span');
                    nomor.className = 'baris-nomor';
                    nomor.textContent = String(daftarBaris.querySelectorAll('.baris-langkah-item.benar:not(.dikumpulkan)').length + 1);
                    const ekspresiTeks = document.createElement('span');
                    ekspresiTeks.className = 'baris-ekspresi font-math';
                    ekspresiTeks.textContent = ekspresi;
                    const status = document.createElement('span');
                    status.className = 'baris-status-icon';
                    status.textContent = '✓';
                    baris.append(nomor, ekspresiTeks, status);
                    daftarBaris.append(baris);
                }

                if (res.benar) {
                    // Hapus pesan jawaban akhir yang salah sebelumnya setelah langkah baru benar.
                    if (hasilKumpulan) {
                        hasilKumpulan.style.display = 'none';
                        hasilKumpulan.textContent = '';
                    }
                    ekspresiBenarTerakhir = ekspresi;
                    inputField.setValue('');
                    const jumlahLangkah = Number(btnCekStep.dataset.jumlahLangkah || '0');
                    const jumlahLangkahBenar = daftarBaris
                        ? daftarBaris.querySelectorAll('.baris-langkah-item.benar:not(.dikumpulkan)').length
                        : 0;
                    langkahSelesai = Boolean(res.langkah_selesai)
                        || (jumlahLangkah > 0 && jumlahLangkahBenar >= jumlahLangkah);
                    if (labelInputLangkah && !langkahSelesai) {
                        const nomorLangkah = jumlahLangkah > 0
                            ? Math.min(jumlahLangkahBenar + 1, jumlahLangkah)
                            : jumlahLangkahBenar + 1;
                        labelInputLangkah.dataset.langkahBerikutnya = String(nomorLangkah);
                        labelInputLangkah.textContent = `Ketik langkah ${nomorLangkah} dari ${btnCekStep.dataset.jumlahLangkah}:`;
                    } else if (langkahSelesai && labelInputLangkah) {
                        labelInputLangkah.textContent = `Langkah ${jumlahLangkahBenar} dari ${jumlahLangkah} selesai. Kumpulkan jawaban akhir.`;
                    }
                }
            } catch (err) {
                tampilkanUmpanBalik(false, err.message);
            } finally {
                btnCekStep.disabled = langkahSelesai;
                btnCekStep.innerHTML = langkahSelesai
                    ? '<span>Semua langkah diperiksa</span>'
                    : '<span>↵ Cek Step</span>';
            }
        });
    }

    // 2. Aksi Bantuan Petunjuk Sokratik
    if (btnHint) {
        btnHint.addEventListener('click', async function () {
            if (btnHint.dataset.sudahDipakai === 'true') return;
            btnHint.disabled = true;
            btnHint.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memuat...';

            if (gelembungAi) gelembungAi.style.display = 'flex';
            if (teksAi) teksAi.innerHTML = '<em>Sedang menyiapkan petunjuk...</em>';

            try {
                const res = await AljabarFetch.post(`/sesi/${sesiId}/soal/${nomorSoal}/hint`, {});
                if (teksAi) {
                    teksAi.innerText = res.hint;
                }
                btnHint.dataset.sudahDipakai = 'true';
                btnHint.innerHTML = '<span><i class="fas fa-check" style="margin-right: 0.35rem;"></i> Hint digunakan</span>';
                if (ringkasanKreditHint) {
                    ringkasanKreditHint.textContent = `Sisa Hint: ${Number(res.gratis_sisa) + Number(res.berbayar_sisa)}`;
                }
            } catch (err) {
                if (err.status === 402 && err.data?.quota_habis && modalHintHabis) {
                    if (gelembungAi) gelembungAi.style.display = 'none';
                    modalHintHabis.buka?.();
                } else if (err.data?.sudah_digunakan) {
                    btnHint.dataset.sudahDipakai = 'true';
                    btnHint.innerHTML = '<span><i class="fas fa-check" style="margin-right: 0.35rem;"></i> Hint digunakan</span>';
                    tampilkanUmpanBalik(false, err.message);
                } else if (teksAi) {
                    teksAi.innerText = 'Coba baca kembali konsep pada materi di atas, lalu lanjutkan langkahmu.';
                }
            } finally {
                if (btnHint.dataset.sudahDipakai !== 'true') {
                    btnHint.disabled = false;
                    btnHint.innerHTML = '<span><i class="fas fa-circle-question" style="margin-right: 0.35rem;"></i> Petunjuk</span>';
                }
            }
        });
    }

    if (modalHintHabis) {
        // Letakkan dialog di body agar seluruh area aplikasi bisa dibuat inaktif.
        if (modalHintHabis.parentElement !== document.body) document.body.appendChild(modalHintHabis);
        const tombolPemicuHint = btnHint;
        const elemenLatar = [...document.body.children].filter(el => el !== modalHintHabis);
        let statusInertSebelumnya = [];
        const tutupModalHint = () => {
            modalHintHabis.classList.remove('terbuka');
            modalHintHabis.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('hint-modal-open');
            elemenLatar.forEach((el, i) => { el.inert = statusInertSebelumnya[i] ?? false; });
            tombolPemicuHint?.focus();
        };
        const bukaModalHint = () => {
            statusInertSebelumnya = elemenLatar.map(el => el.inert);
            elemenLatar.forEach(el => { el.inert = true; });
            modalHintHabis.classList.add('terbuka');
            modalHintHabis.setAttribute('aria-hidden', 'false');
            document.body.classList.add('hint-modal-open');
            modalHintHabis.querySelector('.hint-modal-close')?.focus();
        };
        // Dipakai ketika server menyatakan kuota Hint sudah habis.
        modalHintHabis.buka = bukaModalHint;
        modalHintHabis.querySelectorAll('[data-tutup-modal-hint]').forEach(tombol => {
            tombol.addEventListener('click', tutupModalHint);
        });
        modalHintHabis.addEventListener('click', event => {
            if (event.target === modalHintHabis) tutupModalHint();
        });
        document.addEventListener('keydown', event => {
            if (event.key === 'Escape' && modalHintHabis.classList.contains('terbuka')) tutupModalHint();
        });

        const inputPaket = document.getElementById('paket-hint-dipilih');
        const tombolLanjut = document.getElementById('lanjut-pembelian-hint');
        const formPembelian = document.getElementById('form-pembelian-hint');
        const ringkasanPaket = modalHintHabis.querySelector('.hint-modal-selection');
        modalHintHabis.querySelectorAll('[data-paket-hint]').forEach(tombol => {
            tombol.addEventListener('click', () => {
                modalHintHabis.querySelectorAll('[data-paket-hint]').forEach(item => item.classList.remove('terpilih'));
                tombol.classList.add('terpilih');
                if (inputPaket) inputPaket.value = tombol.dataset.paketHint;
                if (tombolLanjut) tombolLanjut.disabled = false;
                if (ringkasanPaket) {
                    ringkasanPaket.textContent = `${tombol.dataset.namaPaket} dipilih · ${tombol.dataset.jumlahHint} Hint · ${tombol.dataset.hargaPaket}`;
                }
            });
        });
        formPembelian?.addEventListener('submit', event => {
            if (!inputPaket?.value) {
                event.preventDefault();
                return;
            }
            if (tombolLanjut) {
                tombolLanjut.disabled = true;
                tombolLanjut.textContent = 'Membuat pesanan...';
            }
        });
    }

    // 3. Aksi Kumpulkan Jawaban
    if (btnKumpul) {
        btnKumpul.addEventListener('click', async function () {
            // Ambil ekspresi terakhir dari input atau dari baris langkah terakhir
            let ekspresiAkhir = bacaEkspresi();
            if (!ekspresiAkhir) {
                ekspresiAkhir = ekspresiBenarTerakhir;
            }

            if (!ekspresiAkhir) {
                tampilkanUmpanBalik(false, 'Tuliskan jawaban terlebih dahulu sebelum mengumpulkan.');
                return;
            }

            if (!confirm('Yakin ingin mengumpulkan jawaban soal ini?')) {
                return;
            }

            btnKumpul.disabled = true;
            btnKumpul.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengumpulkan...';

            try {
                const res = await AljabarFetch.post(`/sesi/${sesiId}/soal/${nomorSoal}/kumpul`, {
                    jawaban_akhir: ekspresiAkhir,
                    durasi_detik: durasiPercobaanDetik()
                });

                if (umpanBalikBox) umpanBalikBox.style.display = 'none';
                if (hasilKumpulan) {
                    hasilKumpulan.className = 'umpan-balik-box ' + (res.cocok ? 'benar' : 'salah');
                    hasilKumpulan.textContent = res.cocok
                        ? 'Jawaban benar! Bersiap ke soal berikutnya.'
                        : 'Jawaban salah, silakan coba lagi.';
                    hasilKumpulan.style.display = 'flex';
                }

                if (res.soal_selesai) {
                    // Tampilkan pembahasan setelah jawaban benar.
                    if (boxPembahasan && isiPembahasan) {
                        isiPembahasan.innerText = res.pembahasan || 'Pembahasan telah dicatat.';
                        boxPembahasan.style.display = 'block';
                    }

                    inputField.readOnly = true;
                    if (btnCekStep) btnCekStep.style.display = 'none';
                    btnKumpul.style.display = 'none';
                    if (btnHint) btnHint.style.display = 'none';

                    if (res.kuis_selesai) {
                        window.setTimeout(() => window.location.assign(config.hasilUrl), 1200);
                    } else if (navigasiSelanjutnya) {
                        navigasiSelanjutnya.style.display = 'flex';
                        const tautanSelanjutnya = navigasiSelanjutnya.querySelector('a');
                        if (tautanSelanjutnya) {
                            window.setTimeout(() => window.location.assign(tautanSelanjutnya.href), 1200);
                        }
                    }
                } else {
                    // Jawaban salah hanya dicatat; kolom tetap aktif untuk percobaan berikutnya.
                    btnKumpul.disabled = false;
                    btnKumpul.innerHTML = '<i class="fas fa-check-circle"></i> Coba Jawaban Lain';
                }
            } catch (err) {
                tampilkanUmpanBalik(false, err.message);
                btnKumpul.disabled = false;
                btnKumpul.innerHTML = '<i class="fas fa-check-circle"></i> Kumpulkan Jawaban';
            }
        });
    }

    function tampilkanUmpanBalik(benar, pesan) {
        if (!umpanBalikBox || !umpanBalikTeks) return;
        umpanBalikBox.style.display = 'flex';
        umpanBalikBox.className = 'umpan-balik-box ' + (benar ? 'benar' : 'salah');
        umpanBalikTeks.innerText = pesan;
    }

};

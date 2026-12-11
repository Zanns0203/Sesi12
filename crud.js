/**
 * ====================================================================
 * crud.js — Integrasi Lengkap JavaScript CRUD & Validasi
 * Sumber: SAS Modul 08 (Step 8, Step 13, Step 14, Step 15)
 * ====================================================================
 */

document.addEventListener("DOMContentLoaded", function () {

    // ================================================================
    // STEP 8: VALIDASI CLIENT-SIDE FORM MAHASISWA
    // ================================================================
    const form = document.querySelector("[data-crud-form]");

    if (form) {
        form.addEventListener("submit", function (event) {
            const nim = document.getElementById("nim");
            const nama = document.getElementById("nama");
            const prodi = document.getElementById("program_studi");
            const email = document.getElementById("email");

            let valid = true;

            // Reset pesan error dan border merah
            document.querySelectorAll(".form-error").forEach(function (el) {
                el.textContent = "";
            });
            document.querySelectorAll(".is-invalid").forEach(function (el) {
                el.classList.remove("is-invalid");
            });

            // 1. Validasi NIM tidak boleh kosong
            if (nim && nim.value.trim() === "") {
                const errNim = document.getElementById("errorNim");
                if (errNim) errNim.textContent = "NIM wajib diisi.";
                nim.classList.add("is-invalid");
                valid = false;
            }

            // 2. Validasi Nama tidak boleh kosong
            if (nama && nama.value.trim() === "") {
                const errNama = document.getElementById("errorNama");
                if (errNama) errNama.textContent = "Nama wajib diisi.";
                nama.classList.add("is-invalid");
                valid = false;
            }

            // 3. Validasi Program Studi tidak boleh kosong
            if (prodi && prodi.value.trim() === "") {
                const errProdi = document.getElementById("errorProdi");
                if (errProdi) errProdi.textContent = "Program studi wajib diisi.";
                prodi.classList.add("is-invalid");
                valid = false;
            }

            // 4. Validasi Email tidak boleh kosong & format harus valid
            if (email) {
                const emailValue = email.value.trim();
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (emailValue === "") {
                    const errEmail = document.getElementById("errorEmail");
                    if (errEmail) errEmail.textContent = "Email wajib diisi.";
                    email.classList.add("is-invalid");
                    valid = false;
                } else if (!email.checkValidity() || !emailPattern.test(emailValue)) {
                    const errEmail = document.getElementById("errorEmail");
                    if (errEmail) errEmail.textContent = "Email wajib menggunakan format yang valid (contoh: user@domain.com).";
                    email.classList.add("is-invalid");
                    valid = false;
                }
            }

            // Jika ada field yang belum valid, cegah submit & beri alert feedback
            if (!valid) {
                event.preventDefault();
                alert("Form belum valid. Periksa kembali data Anda.");
            }
        });

        // Hapus pesan error saat user mulai mengetik ulang
        const inputs = form.querySelectorAll("input");
        inputs.forEach(function (input) {
            input.addEventListener("input", function () {
                if (input.classList.contains("is-invalid")) {
                    input.classList.remove("is-invalid");
                    const parent = input.closest(".form-group") || input.parentElement;
                    const errorEl = parent.querySelector(".form-error");
                    if (errorEl) {
                        errorEl.textContent = "";
                    }
                }
            });
        });

        // Handler untuk tombol Batal / Reset
        const btnBatal = document.getElementById("btnBatal");
        if (btnBatal) {
            btnBatal.addEventListener("click", function () {
                form.reset();
                document.querySelectorAll(".form-error").forEach(function (el) {
                    el.textContent = "";
                });
                document.querySelectorAll(".is-invalid").forEach(function (el) {
                    el.classList.remove("is-invalid");
                });
            });
        }
    }

    // ================================================================
    // STEP 13: CONFIRM SEBELUM DELETE
    // ================================================================
    const deleteForms = document.querySelectorAll(".delete-form");
    if (deleteForms.length > 0) {
        deleteForms.forEach(function (deleteForm) {
            deleteForm.addEventListener("submit", function (event) {
                const yakin = confirm("Yakin ingin menghapus data ini?");
                if (!yakin) {
                    event.preventDefault();
                }
            });
        });
    }

    // ================================================================
    // STEP 14: LIVE SEARCH / FILTER DENGAN JAVASCRIPT
    // ================================================================
    const searchInput = document.getElementById("searchMahasiswa");
    const tableRows = document.querySelectorAll("#crudTable tbody tr");
    const tableInfo = document.getElementById("tableInfo");

    if (searchInput && tableRows.length > 0) {
        searchInput.addEventListener("input", function () {
            const keyword = searchInput.value.toLowerCase().trim();
            let visibleCount = 0;
            let totalCount = 0;

            tableRows.forEach(function (row) {
                // Abaikan jika row adalah baris placeholder data kosong
                if (row.querySelector("td[colspan]")) return;

                totalCount++;
                const text = row.textContent.toLowerCase();
                const match = text.includes(keyword);
                row.style.display = match ? "" : "none";
                if (match) visibleCount++;
            });

            if (tableInfo) {
                tableInfo.textContent = keyword === ""
                    ? "Menampilkan semua mahasiswa."
                    : `Menampilkan ${visibleCount} dari ${totalCount} mahasiswa.`;
            }
        });
    }

    // ================================================================
    // STEP 15: POPUP FEEDBACK ALERT DARI QUERY PARAMETER URL
    // ================================================================
    const params = new URLSearchParams(window.location.search);
    const status = params.get("status");

    if (status === "tambah") {
        alert("Data berhasil ditambahkan.");
    } else if (status === "update") {
        alert("Data berhasil diperbarui.");
    } else if (status === "hapus") {
        alert("Data berhasil dihapus.");
    }

});

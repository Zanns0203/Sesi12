document.addEventListener("DOMContentLoaded", function () {
    const API_URL = "api_mahasiswa.php";

    const form = document.getElementById("ajaxForm");
    const formTitle = document.getElementById("formTitle");
    const idInput = document.getElementById("mahasiswaId");
    const nimInput = document.getElementById("nim");
    const namaInput = document.getElementById("nama");
    const prodiInput = document.getElementById("program_studi");
    const emailInput = document.getElementById("email");
    const btnSubmit = document.getElementById("btnSubmit");
    const btnReset = document.getElementById("btnReset");
    const btnRefresh = document.getElementById("btnRefresh");
    const searchInput = document.getElementById("searchAjax");
    const tableBody = document.getElementById("ajaxTableBody");
    const tableInfo = document.getElementById("ajaxTableInfo");
    const statusBox = document.getElementById("ajaxStatus");
    const jsonOutput = document.getElementById("jsonOutput");

    function showStatus(message, isError = false) {
        statusBox.style.display = "block";
        statusBox.textContent = message;
        statusBox.style.background = isError ? "#fff1f3" : "#e8f0fe";
        statusBox.style.color = isError ? "#b91c1c" : "#183d6b";
    }

    function showJson(payload) {
        jsonOutput.textContent = JSON.stringify(payload, null, 2);
    }

    function clearErrors() {
        document.querySelectorAll(".form-error").forEach(function (el) {
            el.textContent = "";
        });
        document.querySelectorAll(".is-invalid").forEach(function (el) {
            el.classList.remove("is-invalid");
        });
    }

    function resetForm() {
        form.reset();
        idInput.value = "";
        formTitle.textContent = "Tambah Mahasiswa (AJAX)";
        btnSubmit.textContent = "Simpan via AJAX";
        clearErrors();
    }

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, "&amp;")
            .replace(/</g, "&lt;")
            .replace(/>/g, "&gt;")
            .replace(/"/g, "&quot;")
            .replace(/'/g, "&#39;");
    }

    async function loadMahasiswa(keyword = "") {
        const url = keyword.trim() !== ""
            ? `${API_URL}?q=${encodeURIComponent(keyword.trim())}`
            : API_URL;

        try {
            const response = await fetch(url);
            const result = await response.json();
            showJson(result);

            if (!response.ok || result.status !== "success") {
                throw new Error(result.message || "Gagal mengambil data.");
            }

            renderTable(result.data, keyword.trim());
        } catch (err) {
            tableBody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: #b91c1c;">${escapeHtml(err.message)}</td></tr>`;
            tableInfo.textContent = "Gagal memuat data dari API.";
        }
    }

    function renderTable(rows, keyword) {
        if (!rows || rows.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: #64748b;">Tidak ada data mahasiswa.</td></tr>`;
            tableInfo.textContent = keyword ? `Tidak ada hasil untuk "${keyword}".` : "Belum ada data mahasiswa.";
            return;
        }

        tableInfo.textContent = keyword
            ? `Menampilkan ${rows.length} hasil untuk "${keyword}".`
            : `Menampilkan ${rows.length} mahasiswa dari API.`;

        tableBody.innerHTML = rows.map(function (row, index) {
            return `
                <tr>
                    <td>${index + 1}</td>
                    <td>${escapeHtml(row.nim)}</td>
                    <td>${escapeHtml(row.nama)}</td>
                    <td>${escapeHtml(row.program_studi)}</td>
                    <td>${escapeHtml(row.email)}</td>
                    <td class="actions">
                        <button type="button" class="btn-edit" data-edit='${escapeHtml(JSON.stringify(row))}'>Edit</button>
                        <button type="button" class="btn-delete" data-delete="${row.id}">Hapus</button>
                    </td>
                </tr>
            `;
        }).join("");
    }

    function validateForm() {
        clearErrors();
        let valid = true;

        if (nimInput.value.trim() === "") {
            document.getElementById("errorNim").textContent = "NIM wajib diisi.";
            nimInput.classList.add("is-invalid");
            valid = false;
        }
        if (namaInput.value.trim() === "") {
            document.getElementById("errorNama").textContent = "Nama wajib diisi.";
            namaInput.classList.add("is-invalid");
            valid = false;
        }
        if (prodiInput.value.trim() === "") {
            document.getElementById("errorProdi").textContent = "Program studi wajib diisi.";
            prodiInput.classList.add("is-invalid");
            valid = false;
        }

        const emailVal = emailInput.value.trim();
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailVal === "") {
            document.getElementById("errorEmail").textContent = "Email wajib diisi.";
            emailInput.classList.add("is-invalid");
            valid = false;
        } else if (!emailPattern.test(emailVal)) {
            document.getElementById("errorEmail").textContent = "Format email tidak valid.";
            emailInput.classList.add("is-invalid");
            valid = false;
        }

        return valid;
    }

    form.addEventListener("submit", async function (event) {
        event.preventDefault();
        if (!validateForm()) return;

        const isEdit = idInput.value !== "";
        const method = isEdit ? "PUT" : "POST";
        const payload = {
            nim: nimInput.value.trim(),
            nama: namaInput.value.trim(),
            program_studi: prodiInput.value.trim(),
            email: emailInput.value.trim()
        };
        if (isEdit) {
            payload.id = Number(idInput.value);
        }

        try {
            const response = await fetch(API_URL, {
                method: method,
                headers: { "Content-Type": "application/json" },
                body: JSON.stringify(payload)
            });
            const result = await response.json();
            showJson(result);

            if (!response.ok || result.status !== "success") {
                showStatus(result.message || "Terjadi kesalahan.", true);
                return;
            }

            showStatus(result.message);
            resetForm();
            await loadMahasiswa(searchInput.value);
        } catch (err) {
            showStatus("Gagal terhubung ke API: " + err.message, true);
        }
    });

    tableBody.addEventListener("click", async function (event) {
        const editBtn = event.target.closest("[data-edit]");
        if (editBtn) {
            const row = JSON.parse(editBtn.getAttribute("data-edit"));
            idInput.value = row.id;
            nimInput.value = row.nim;
            namaInput.value = row.nama;
            prodiInput.value = row.program_studi;
            emailInput.value = row.email;
            formTitle.textContent = "Edit Mahasiswa (AJAX)";
            btnSubmit.textContent = "Update via AJAX";
            clearErrors();
            window.scrollTo({ top: 0, behavior: "smooth" });
            return;
        }

        const deleteBtn = event.target.closest("[data-delete]");
        if (deleteBtn) {
            const id = Number(deleteBtn.getAttribute("data-delete"));
            if (!confirm("Yakin ingin menghapus data ini via AJAX?")) return;

            try {
                const response = await fetch(`${API_URL}?id=${id}`, { method: "DELETE" });
                const result = await response.json();
                showJson(result);

                if (!response.ok || result.status !== "success") {
                    showStatus(result.message || "Gagal menghapus data.", true);
                    return;
                }

                showStatus(result.message);
                await loadMahasiswa(searchInput.value);
            } catch (err) {
                showStatus("Gagal terhubung ke API: " + err.message, true);
            }
        }
    });

    btnReset.addEventListener("click", resetForm);
    btnRefresh.addEventListener("click", function () {
        loadMahasiswa(searchInput.value);
    });

    let searchTimer = null;
    searchInput.addEventListener("input", function () {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            loadMahasiswa(searchInput.value);
        }, 250);
    });

    loadMahasiswa();
});

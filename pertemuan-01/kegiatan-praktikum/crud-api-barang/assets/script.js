const API_URL = "api/barang.php";

const form = document.getElementById("formBarang");
const tabel = document.getElementById("tabelBarang");

function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, char => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[char]);
}

// READ: Menampilkan data barang
async function tampilkanBarang() {
    try {
        const response = await fetch(API_URL);

        if (!response.ok) {
            throw new Error("Gagal mengambil data");
        }

        const data = await response.json();

        tabel.innerHTML = "";

        if (data.length === 0) {
            return;
        }

        data.forEach((barang, index) => {
            const stokNum = Number(barang.stok);
            const stokClass = stokNum <= 5
                ? "bg-danger-subtle text-danger"
                : "bg-success-subtle text-success";

            tabel.innerHTML += `
                <tr>
                    <td class="text-muted font-mono">${index + 1}</td>
                    <td class="fw-semibold">${escapeHTML(barang.nama_barang)}</td>
                    <td>
                        <span class="badge bg-secondary-subtle text-body-emphasis rounded-pill px-3 py-2 fw-medium">
                            ${escapeHTML(barang.kategori)}
                        </span>
                    </td>
                    <td class="font-mono">Rp ${Number(barang.harga).toLocaleString("id-ID")}</td>
                    <td>
                        <span class="badge ${stokClass} rounded-pill px-2.5 py-1.5 font-mono">
                            ${escapeHTML(stokNum)} Unit
                        </span>
                    </td>
                    <td class="text-end">
                        <div class="d-inline-flex gap-1">
                            <button type="button"
                                class="btn btn-sm btn-outline-primary rounded-3 px-2.5"
                                title="Edit Barang"
                                onclick="editBarang(${Number(barang.id)})">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button type="button"
                                class="btn btn-sm btn-outline-danger rounded-3 px-2.5"
                                title="Hapus Barang"
                                onclick="hapusBarang(${Number(barang.id)})">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </td>
                </tr>`;
        });

    } catch (error) {
        alert("Gagal menampilkan data: " + error.message);
    }
}

// CREATE dan UPDATE: Menyimpan data
form.addEventListener("submit", async function(event) {
    event.preventDefault();

    const id = document.getElementById("id").value;

    const data = {
        nama_barang: document.getElementById("nama_barang").value.trim(),
        kategori: document.getElementById("kategori").value.trim(),
        harga: Number(document.getElementById("harga").value),
        stok: Number(document.getElementById("stok").value)
    };

    if (!data.nama_barang || !data.kategori ||
        data.harga < 0 || data.stok < 0) {
        alert("Periksa kembali data barang!");
        return;
    }

    try {
        const response = await fetch(API_URL, {
            method: id ? "PUT" : "POST",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify(id ? { ...data, id: Number(id) } : data)
        });

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(hasil.message || "Gagal menyimpan data");
        }

        alert(hasil.message);
        resetForm();
        tampilkanBarang();

    } catch (error) {
        alert("Terjadi kesalahan: " + error.message);
    }
});

// Mengambil data untuk diedit
async function editBarang(id) {
    try {
        const response = await fetch(API_URL);
        const data = await response.json();

        const barang = data.find(item => Number(item.id) === id);

        if (!barang) {
            alert("Data tidak ditemukan");
            return;
        }

        document.getElementById("id").value = barang.id;
        document.getElementById("nama_barang").value = barang.nama_barang;
        document.getElementById("kategori").value = barang.kategori;
        document.getElementById("harga").value = barang.harga;
        document.getElementById("stok").value = barang.stok;

        window.scrollTo({ top: 0, behavior: "smooth" });

    } catch (error) {
        alert("Gagal mengambil data: " + error.message);
    }
}

// DELETE: Menghapus data
async function hapusBarang(id) {
    if (!confirm("Yakin ingin menghapus barang ini?")) {
        return;
    }

    try {
        const response = await fetch(API_URL, {
            method: "DELETE",
            headers: {
                "Content-Type": "application/json"
            },
            body: JSON.stringify({ id })
        });

        const hasil = await response.json();

        if (!response.ok || !hasil.success) {
            throw new Error(hasil.message || "Gagal menghapus data");
        }

        alert(hasil.message);
        tampilkanBarang();

    } catch (error) {
        alert("Terjadi kesalahan: " + error.message);
    }
}

// Mengosongkan form
function resetForm() {
    form.reset();
    document.getElementById("id").value = "";
}

// Menampilkan data saat halaman dibuka
tampilkanBarang();
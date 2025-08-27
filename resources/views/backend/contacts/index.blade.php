@extends('backend.dashboard')
@section('title', 'Contacts Me')
@section('favicon', asset('images/logo/logo-arya-hitam.png'))

@push('styles')
    <style>
        .table-row-dashed tbody tr {
            border-bottom: 1px dashed #e5eaee;
        }

        .table thead th {
            background: #f9f9f9;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .table tbody td {
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .modal-header {
            border-bottom: none;
        }

        #contactsTable th,
        #contactsTable td {
            padding: 0.75rem 1rem;
            /* kasih jarak antar kolom */
            vertical-align: middle;
        }

        #contactsTable td {
            max-width: 200px;
            /* batasi lebar kolom teks */
            white-space: nowrap;
            /* biar teks panjang tidak pecah ke bawah */
            overflow: hidden;
            text-overflow: ellipsis;
            /* kasih "..." kalau kepanjangan */
        }

        #contactsTable td:nth-child(6) {
            /* khusus kolom deskripsi */
            white-space: normal;
            /* deskripsi boleh multi-line */
        }
    </style>
@endpush

@section('dashboard-content')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php $breadcrumbs = [ ['name' => 'Dashboard', 'url' => route('dashboard')], ['name' => 'Contacts Me', 'url' => route('viewContact')], ]; @endphp <div class="container-fluid py-4">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb bg-light p-2 rounded shadow-sm">
                @foreach ($breadcrumbs as $breadcrumb)
                    @if ($loop->last)
                        <li class="breadcrumb-item active" aria-current="page"> <a href="{{ $breadcrumb['url'] }}">
                                {{ $breadcrumb['name'] }}</a> </li>
                    @else
                        @if (!empty($breadcrumb['url']))
                            <li class="breadcrumb-item"> <a href="{{ $breadcrumb['url'] }}"> {{ $breadcrumb['name'] }}</a>
                            </li>
                        @else
                            <li class="breadcrumb-item">{{ $breadcrumb['name'] }}</li>
                        @endif
                    @endif
                @endforeach
            </ol>
        </nav>
    </div>

    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Contact Me</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createContactModal">
                <i class="bi bi-plus-lg"></i> Create
            </button>
        </div>
        <div class="card-body">
            <!-- Search -->
            <div class="mb-3 position-relative" style="max-width: 400px;">
                <input type="text" id="contactSearch" class="form-control ps-5" placeholder="Search Contact...">
                <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-search" viewBox="0 0 16 16">
                        <path d="M11 6a5 5 0 1 1-10 0 5 5 0 0 1 10 0zm-1 0a4 4 0 1 0-8 0 4 4 0 0 0 8 0z" />
                        <path d="M10.344 10.344a6 6 0 1 0-1.414 1.414l3.85 3.85 1.414-1.414-3.85-3.85z" />
                    </svg>
                </span>
            </div>

            <div class="table-responsive" style="overflow-x:auto;">
                <table class="table align-middle table-row-dashed gy-4" id="contactsTable" style="min-width: 1000px;">
                    <thead>
                        <tr class="fw-semibold text-muted">
                            <th style="white-space: nowrap;">No</th>
                            <th style="white-space: nowrap;">Name</th>
                            <th style="white-space: nowrap;">Email</th>
                            <th style="white-space: nowrap;">Phone</th>
                            <th style="white-space: nowrap;">Company</th>
                            <th style="white-space: nowrap;">Subject</th>
                            <th class="text-end" style="white-space: nowrap;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="contactsBody">
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">No data available</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div id="pagination" class="mt-3 text-center"></div>
        </div>
    </div>


    <!-- Modal Create -->
    <div class="modal fade" id="createContactModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="createContactForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Create Contact</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Company</label>
                            <input type="text" name="company" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <textarea name="subject" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal Edit -->
    <div class="modal fade" id="editContactModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editContactForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Contact</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editId">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" id="editName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="editEmail" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Phone</label>
                            <input type="text" class="form-control" id="editPhone">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Company</label>
                            <input type="text" class="form-control" id="editCompany">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Subject</label>
                            <textarea class="form-control" id="editSubject"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Alert container -->
    <div id="alertContainer" class="alert" role="alert"
        style="display:none; position: fixed; top: 20px; right: 20px; z-index: 1055; min-width: 250px;"></div>

    {{-- Alert Delete Confirm --}}
    <div class="modal fade" id="confirmModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title" id="confirmModalTitle">Confirmation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="confirmModalBody">
                    Are you sure you want to proceed with this action?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" id="confirmModalBtn" class="btn btn-primary">Yes</button>
                </div>
            </div>
        </div>
    </div>


@endsection

@push('scripts')
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const token = localStorage.getItem('api_token');
            const tableBody = document.getElementById("contactsBody");
            const createForm = document.getElementById("createContactForm");
            const editForm = document.getElementById("editContactForm");

            function showAlert(message, type = "success") {
                const alertContainer = document.getElementById("alertContainer");
                alertContainer.className = `alert alert-${type} shadow-sm`;
                alertContainer.innerHTML = message;
                alertContainer.style.display = "block";
                setTimeout(() => {
                    alertContainer.style.display = "none";
                }, 3000);
            }

            function showConfirmModal({
                title = "Konfirmasi",
                body = "Apakah Anda yakin?",
                btnText = "Ya",
                btnClass = "btn-primary",
                onConfirm
            }) {
                const modalEl = document.getElementById("confirmModal");
                const modal = new bootstrap.Modal(modalEl);
                document.getElementById("confirmModalTitle").textContent = title;
                document.getElementById("confirmModalBody").textContent = body;

                const confirmBtn = document.getElementById("confirmModalBtn");
                confirmBtn.textContent = btnText;
                confirmBtn.className = "btn " + btnClass;
                confirmBtn.onclick = () => {
                    if (typeof onConfirm === "function") onConfirm();
                    modal.hide();
                };
                modalEl.addEventListener("keydown", function(e) {
                    if (e.key === "Enter") {
                        e.preventDefault();
                        confirmBtn.click();
                    }
                }, {
                    once: true
                });
                modal.show();
            }

            let currentPage = 1;
            const perPage = 5;

            function loadContacts(page = 1, search = "") {
                fetch(`/api/contacts?page=${page}&search=${search}`, {
                        method: "GET",
                        headers: {
                            "Accept": "application/json",
                            "Authorization": `Bearer ${token}`
                        },
                    })
                    .then(async res => {
                        if (!res.ok) throw new Error(`HTTP ${res.status}`);
                        return res.json();
                    })
                    .then(res => {
                        tableBody.innerHTML = "";
                        let contacts = Array.isArray(res.data.data) ? res.data.data : [];

                        if (contacts.length === 0) {
                            tableBody.innerHTML =
                                `<tr><td colspan="7" class="text-center text-muted py-4">Belum ada data kontak</td></tr>`;
                        } else {
                            contacts.forEach((c, index) => {
                                tableBody.insertAdjacentHTML("beforeend", `
                    <tr>
                        <td>${(page - 1) * perPage + index + 1}</td>
                        <td>${c.name ?? '-'}</td>
                        <td>${c.email ?? '-'}</td>
                        <td>${c.phone ?? '-'}</td>
                        <td>${c.company ?? '-'}</td>
                        <td>${c.subject ?? '-'}</td>
                        <td class="text-end">
                            <button class="btn btn-light btn-sm editBtn" data-id="${c.id}">Edit</button>
                            <button class="btn btn-danger btn-sm deleteBtn" data-id="${c.id}">Delete</button>
                        </td>
                    </tr>
                `);
                            });
                        }

                        // Buat tombol pagination
                        renderPagination(res.data);
                    })
                    .catch(err => {
                        console.error("Gagal load contacts:", err);
                        tableBody.innerHTML =
                            `<tr><td colspan="7" class="text-center text-danger py-4">Gagal memuat data</td></tr>`;
                    });
            }

            function renderPagination(pagination) {
                const paginationContainer = document.getElementById("pagination");
                paginationContainer.innerHTML = "";

                const current = pagination.current_page;
                const last = pagination.last_page;

                // Tombol Prev
                const prevBtn = document.createElement("button");
                prevBtn.textContent = "Prev";
                prevBtn.className = `btn btn-sm ${current === 1 ? "btn-secondary disabled" : "btn-light"} mx-1`;
                if (current > 1) prevBtn.addEventListener("click", () => loadContacts(current - 1));
                paginationContainer.appendChild(prevBtn);

                // Batas range angka (misal tampil max 5 halaman di sekitar current)
                const delta = 2; // angka kiri-kanan current
                let start = Math.max(1, current - delta);
                let end = Math.min(last, current + delta);

                // Kalau current dekat awal
                if (current <= delta + 2) {
                    start = 1;
                    end = Math.min(last, 1 + delta * 2 + 1);
                }

                // Kalau current dekat akhir
                if (current >= last - (delta + 1)) {
                    start = Math.max(1, last - (delta * 2 + 1));
                    end = last;
                }

                // Tambah halaman pertama jika tidak termasuk
                if (start > 1) {
                    addPageBtn(1);
                    if (start > 2) {
                        addDots();
                    }
                }

                // Angka di tengah
                for (let i = start; i <= end; i++) {
                    addPageBtn(i);
                }

                // Tambah halaman terakhir jika tidak termasuk
                if (end < last) {
                    if (end < last - 1) {
                        addDots();
                    }
                    addPageBtn(last);
                }

                // Tombol Next
                const nextBtn = document.createElement("button");
                nextBtn.textContent = "Next";
                nextBtn.className = `btn btn-sm ${current === last ? "btn-secondary disabled" : "btn-light"} mx-1`;
                if (current < last) nextBtn.addEventListener("click", () => loadContacts(current + 1));
                paginationContainer.appendChild(nextBtn);

                // Helper: buat tombol halaman
                function addPageBtn(page) {
                    const btn = document.createElement("button");
                    btn.textContent = page;
                    btn.className = `btn btn-sm ${page === current ? "btn-primary" : "btn-light"} mx-1`;
                    btn.addEventListener("click", () => loadContacts(page));
                    paginationContainer.appendChild(btn);
                }

                // Helper: titik-titik
                function addDots() {
                    const span = document.createElement("span");
                    span.textContent = "...";
                    span.className = "mx-1 text-muted";
                    paginationContainer.appendChild(span);
                }
            }

            function debounce(func, delay = 300) {
                let timeout;
                return function(...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), delay);
                };
            }

            const contactSearchInput = document.getElementById("contactSearch");

            contactSearchInput.addEventListener("input", debounce(function(e) {
                const searchTerm = e.target.value.trim();
                loadContacts(1, searchTerm);
            }, 300));


            loadContacts();

            createForm.addEventListener("submit", function(e) {
                e.preventDefault();
                const formData = new FormData(createForm);

                fetch("/api/contacts", {
                        method: "POST",
                        headers: {
                            "Accept": "application/json",
                            "Authorization": `Bearer ${token}`
                        },
                        body: formData,
                        credentials: "same-origin"
                    })
                    .then(res => res.json())
                    .then(data => {
                        bootstrap.Modal.getInstance(document.getElementById("createContactModal"))
                            .hide();
                        createForm.reset();
                        loadContacts();
                        showAlert(data.message ?? "Kontak berhasil ditambahkan", "success");
                    })
                    .catch(err => {
                        console.error(err);
                        showAlert("Gagal menambahkan kontak", "danger");
                    });
            });

            editForm.addEventListener("submit", function(e) {
                e.preventDefault();

                const id = document.getElementById("editId").value;
                const payload = {
                    name: document.getElementById("editName").value,
                    email: document.getElementById("editEmail").value,
                    phone: document.getElementById("editPhone").value,
                    company: document.getElementById("editCompany").value,
                    subject: document.getElementById("editSubject").value
                };

                fetch(`/api/contacts/${id}`, {
                        method: "PUT",
                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "Authorization": `Bearer ${token}`
                        },
                        body: JSON.stringify(payload),
                        credentials: "same-origin"
                    })
                    .then(res => res.json())
                    .then(data => {
                        bootstrap.Modal.getInstance(document.getElementById("editContactModal")).hide();
                        loadContacts();
                        showAlert(data.message ?? "Kontak berhasil diperbarui", "success");
                    })
                    .catch(err => {
                        console.error(err);
                        showAlert("Gagal memperbarui kontak", "danger");
                    });
            });

            tableBody.addEventListener("click", function(e) {
                if (e.target.classList.contains("deleteBtn")) {
                    const id = e.target.dataset.id;

                    showConfirmModal({
                        title: "Hapus Data?",
                        body: "Apakah Anda yakin ingin menghapus kontak ini?",
                        btnText: "Hapus",
                        btnClass: "btn-danger",
                        onConfirm: () => {
                            fetch(`/api/contacts/${id}`, {
                                    method: "DELETE",
                                    headers: {
                                        "Accept": "application/json",
                                        "Authorization": `Bearer ${token}`
                                    },
                                    credentials: "same-origin"
                                })
                                .then(res => res.json())
                                .then(data => {
                                    loadContacts();
                                    showAlert(data.message ?? "Kontak berhasil dihapus",
                                        "success");
                                })
                                .catch(err => {
                                    console.error(err);
                                    showAlert("Gagal menghapus kontak", "danger");
                                });
                        }
                    });
                }
            });

            document.addEventListener("click", function(e) {
                if (e.target.classList.contains("editBtn")) {
                    const id = e.target.dataset.id;
                    fetch(`/api/contacts/${id}`, {
                            method: "GET",
                            headers: {
                                "Accept": "application/json",
                                "Authorization": `Bearer ${token}`
                            },
                            credentials: "same-origin"
                        })
                        .then(res => res.json())
                        .then(res => {
                            const c = res.data;
                            document.getElementById("editId").value = c.id ?? '';
                            document.getElementById("editName").value = c.name ?? '';
                            document.getElementById("editEmail").value = c.email ?? '';
                            document.getElementById("editPhone").value = c.phone ?? '';
                            document.getElementById("editCompany").value = c.company ?? '';
                            document.getElementById("editSubject").value = c.subject ?? '';

                            new bootstrap.Modal(document.getElementById("editContactModal")).show();
                        })
                        .catch(err => {
                            console.error(err);
                            showAlert("Gagal memuat data kontak", "danger");
                        });
                }
            });

        });
    </script>
@endpush

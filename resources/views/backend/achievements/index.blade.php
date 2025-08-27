@extends('backend.dashboard')
@section('title', 'Achievements')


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

        #achievementsTable th,
        #achievementsTable td {
            padding: 0.75rem 1rem;
            vertical-align: middle;
        }

        #achievementsTable td {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        #achievementsTable td:nth-child(6) {
            white-space: normal;
        }
    </style>
@endpush

@section('dashboard-content')

    <head>
        <link rel="shortcut icon" href="images/logo/logo-arya-hitam.png" type="image/png">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>
    @php $breadcrumbs = [ ['name' => 'Dashboard', 'url' => route('dashboard')], ['name' => 'Achievements', 'url' => route('viewAchievement')], ]; @endphp <div class="container-fluid py-4">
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
            <h5 class="mb-0 fw-bold">List Achievements</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createAchievementModal">
                <i class="bi bi-plus-lg"></i> Create
            </button>
        </div>
        <div class="card-body">
            <!-- Search -->
            <div class="mb-3 position-relative" style="max-width: 400px;">
                <input type="text" id="achievementSearch" class="form-control ps-5" placeholder="Search Achievement...">
                <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-search" viewBox="0 0 16 16">
                        <path d="M11 6a5 5 0 1 1-10 0 5 5 0 0 1 10 0zm-1 0a4 4 0 1 0-8 0 4 4 0 0 0 8 0z" />
                        <path d="M10.344 10.344a6 6 0 1 0-1.414 1.414l3.85 3.85 1.414-1.414-3.85-3.85z" />
                    </svg>
                </span>
            </div>


            <div class="table-responsive" style="overflow-x:auto;">
                <table class="table align-middle table-row-dashed gy-4" id="achievementsTable" style="min-width: 1000px;">
                    <thead>
                        <tr class="fw-semibold text-muted">
                            <th style="white-space: nowrap;">No</th>
                            <th style="white-space: nowrap;">Name</th>
                            <th style="white-space: nowrap;">Date</th>
                            <th style="white-space: nowrap;">Image</th>
                            <th style="white-space: nowrap;">Description</th>
                            <th style="white-space: nowrap;">Tags</th>
                            <th class="text-end" style="white-space: nowrap;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="achievementsBody">
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">Load data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>


            <!-- Pagination -->
            <div id="pagination" class="mt-3 text-center"></div>
        </div>
    </div>


    <!-- Modal Create -->
    <div class="modal fade" id="createAchievementModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="createAchievementForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Create Achievement</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control" id="createImage" name="image">
                            <img id="createPreviewImage" src="" alt="Preview" class="mt-2"
                                style="max-height:100px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tags</label>
                            <input type="text" name="tags" class="form-control" required>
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
    <div class="modal fade" id="editAchievementModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editAchievementForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Achievement</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editId">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" id="editName" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" id="editDate" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image</label>
                            <input type="file" class="form-control" id="editImage" name="image">
                            <img id="editPreviewImage" src="" alt="Preview" class="mt-2"
                                style="max-height:100px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description" class="form-control" id="editDescription" rows="3" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tags</label>
                            <input type="text" name="tags" class="form-control" id="editTags" required>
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
            if (!token) {
                window.location.href = "/login";
                return;
            }
            const createForm = document.getElementById("createAchievementForm");
            const editForm = document.getElementById("editAchievementForm");
            const tableBody = document.getElementById("achievementsBody");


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

            function loadAchievements(page = 1, search = "") {
                fetch(`/api/achievements?page=${page}&search=${search}`, {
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
                        let achievements = Array.isArray(res.data.data) ? res.data.data : [];

                        if (achievements.length === 0) {
                            tableBody.innerHTML =
                                `<tr><td colspan="7" class="text-center text-muted py-4">Data Not Found</td></tr>`;
                        } else {
                            achievements.forEach((c, index) => {
                                tableBody.insertAdjacentHTML("beforeend", `
                    <tr>
                        <td>${(page - 1) * perPage + index + 1}</td>
                        <td>${c.name ?? '-'}</td>
                        <td>${c.date ?? '-'}</td>
                        <td>
                            ${c.image
                                ? `<img src="/storage/${c.image}" width="80" class="rounded shadow-sm">`
                                : '-'}
                        </td>
                        <td>${c.description ?? '-'}</td>
                        <td>${c.tags ?? '-'}</td>
                        <td class="text-end">
                            <button class="btn btn-light btn-sm editBtn" data-id="${c.id}">Edit</button>
                            <button class="btn btn-danger btn-sm deleteBtn" data-id="${c.id}">Delete</button>
                        </td>
                    </tr>
                `);
                            });
                        }

                        renderPagination(res.data);
                    })
                    .catch(err => {
                        console.error("Failed load Achievements:", err);
                        tableBody.innerHTML =
                            `<tr><td colspan="7" class="text-center text-danger py-4">Failed to load data</td></tr>`;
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
                if (current > 1) prevBtn.addEventListener("click", () => loadAchievements(current - 1));
                paginationContainer.appendChild(prevBtn);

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
                if (current < last) nextBtn.addEventListener("click", () => loadAchievements(current + 1));
                paginationContainer.appendChild(nextBtn);

                // Helper: buat tombol halaman
                function addPageBtn(page) {
                    const btn = document.createElement("button");
                    btn.textContent = page;
                    btn.className = `btn btn-sm ${page === current ? "btn-primary" : "btn-light"} mx-1`;
                    btn.addEventListener("click", () => loadAchievements(page));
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

            // Fungsi debounce supaya API tidak terpanggil terus saat mengetik
            function debounce(func, delay = 300) {
                let timeout;
                return function(...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(this, args), delay);
                };
            }

            // Ambil element search
            const achievementSearchInput = document.getElementById("achievementSearch");

            // Event input dengan debounce
            achievementSearchInput.addEventListener("input", debounce(function(e) {
                const searchTerm = e.target.value.trim();
                // Panggil loadAchievements dengan search term
                loadAchievements(1, searchTerm);
            }, 300));


            loadAchievements();

            createForm.addEventListener("submit", function(e) {
                e.preventDefault();
                const formData = new FormData(createForm);

                fetch("/api/achievements", {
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
                        bootstrap.Modal.getInstance(document.getElementById("createAchievementModal"))
                            .hide();
                        createForm.reset();
                        loadAchievements();
                        showAlert(data.message ?? "Achievement berhasil ditambahkan", "success");
                    })
                    .catch(err => {
                        console.error(err);
                        showAlert("Gagal menambahkan achievement", "danger");
                    });
            });

            tableBody.addEventListener("click", function(e) {
                if (e.target.classList.contains("deleteBtn")) {
                    const id = e.target.dataset.id;

                    showConfirmModal({
                        title: "Hapus Data?",
                        body: "Apakah Anda yakin ingin menghapus project ini?",
                        btnText: "Hapus",
                        btnClass: "btn-danger",
                        onConfirm: () => {
                            fetch(`/api/achievements/${id}`, {
                                    method: "DELETE",
                                    headers: {
                                        "Accept": "application/json",
                                        "Authorization": `Bearer ${token}`
                                    },
                                    credentials: "same-origin"
                                })
                                .then(res => res.json())
                                .then(data => {
                                    loadAchievements();
                                    showAlert(data.message ??
                                        "Achievement berhasil dihapus",
                                        "success");
                                })
                                .catch(err => {
                                    console.error(err);
                                    showAlert("Gagal menghapus achievement", "danger");
                                });
                        }
                    });
                }
            });

            editForm.addEventListener("submit", function(e) {
                e.preventDefault();

                const id = document.getElementById("editId").value;
                const formData = new FormData(editForm);

                fetch(`/api/achievements/${id}`, {
                        method: "POST", // kalau pakai Laravel resource update + file upload, biasanya pakai POST + _method=PUT
                        headers: {
                            "Accept": "application/json",
                            "Authorization": `Bearer ${token}`
                        },
                        body: formData,
                        credentials: "same-origin"
                    })
                    .then(res => res.json())
                    .then(data => {
                        bootstrap.Modal.getInstance(document.getElementById("editAchievementModal"))
                            .hide();
                        loadAchievements();
                        showAlert(data.message ?? "Achievement berhasil diperbarui", "success");
                    })
                    .catch(err => {
                        console.error(err);
                        showAlert("Gagal memperbarui achievement", "danger");
                    });
            });




            document.addEventListener("click", function(e) {
                if (e.target.classList.contains("editBtn")) {
                    const id = e.target.dataset.id;
                    fetch(`/api/achievements/${id}`, {
                            method: "GET",
                            headers: {
                                "Accept": "application/json",
                                "Authorization": `Bearer ${token}`
                            },
                            credentials: "same-origin"
                        })
                        .then(res => res.json())
                        .then(res => {
                            const c = res.data ?? res;

                            // simpan ke global biar bisa dicek di console
                            window.currentProject = c;
                            console.log("Data project:", window.currentProject);

                            // isi form
                            document.getElementById("editId").value = c.id ?? '';
                            document.getElementById("editName").value = c.name ?? '';
                            document.getElementById("editDate").value = c.date ?? '';
                            document.getElementById("editDescription").value = c.description ?? '';
                            document.getElementById("editTags").value = c.tags ?? '';

                            // reset file input
                            document.getElementById("editImage").value = '';

                            document.getElementById("editPreviewImage").src = c.image ?
                                `/storage/${c.image}` :
                                '';

                            new bootstrap.Modal(document.getElementById("editAchievementModal")).show();
                        })
                        .catch(err => {
                            console.error(err);
                            showAlert("Gagal memuat data project", "danger");
                        });

                }
            });

            function previewFile(inputId, previewId) {
                const input = document.getElementById(inputId);
                const preview = document.getElementById(previewId);

                input.addEventListener("change", function() {
                    const file = this.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            preview.src = e.target.result;
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            // Modal Create
            previewFile("createImage", "createPreviewImage");

            // Modal Edit
            previewFile("editImage", "editPreviewImage");

        });
    </script>
@endpush

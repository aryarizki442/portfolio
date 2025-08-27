@extends('backend.dashboard')
@section('title', 'Projects')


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

        #projectsTable th,
        #projectsTable td {
            padding: 0.75rem 1rem;
            vertical-align: middle;
        }

        #projectsTable td {
            max-width: 200px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        #projectsTable td:nth-child(6) {
            white-space: normal;
        }
    </style>
@endpush

@section('dashboard-content')

    <head>
        <link rel="shortcut icon" href="images/logo/logo-arya-hitam.png" type="image/png">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </head>
    @php $breadcrumbs = [ ['name' => 'Dashboard', 'url' => route('dashboard')], ['name' => 'Projects', 'url' => route('viewProject')], ]; @endphp <div class="container-fluid py-4">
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
            <h5 class="mb-0 fw-bold">List Projects</h5>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#createProjectModal">
                <i class="bi bi-plus-lg"></i> Create
            </button>
        </div>
        <div class="card-body">
            <!-- Search -->
            <div class="mb-3 position-relative" style="max-width: 400px;">
                <input type="text" id="projectSearch" class="form-control ps-5" placeholder="Search Project...">
                <span class="position-absolute top-50 start-0 translate-middle-y ms-3 text-muted">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                        class="bi bi-search" viewBox="0 0 16 16">
                        <path d="M11 6a5 5 0 1 1-10 0 5 5 0 0 1 10 0zm-1 0a4 4 0 1 0-8 0 4 4 0 0 0 8 0z" />
                        <path d="M10.344 10.344a6 6 0 1 0-1.414 1.414l3.85 3.85 1.414-1.414-3.85-3.85z" />
                    </svg>
                </span>
            </div>


            <div class="table-responsive" style="overflow-x:auto;">
                <table class="table align-middle table-row-dashed gy-4" id="projectsTable" style="min-width: 1000px;">
                    <thead>
                        <tr class="fw-semibold text-muted">
                            <th style="white-space: nowrap;">No</th>
                            <th style="white-space: nowrap;">Name</th>
                            <th style="white-space: nowrap;">URL</th>
                            <th style="white-space: nowrap;">Date</th>
                            <th style="white-space: nowrap;">Image</th>
                            <th>Description</th>
                            <th style="white-space: nowrap;">Tools</th>
                            <th class="text-end" style="white-space: nowrap;">Action</th>
                        </tr>
                    </thead>
                    <tbody id="projectsBody">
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
    <div class="modal fade" id="createProjectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <form id="createProjectForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Create Project</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">URL</label>
                            <input type="url" name="url" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" name="date" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image One</label>
                            <input type="file" class="form-control" id="createImageOne" name="image_one">
                            <img id="createPreviewImageOne" src="" alt="Preview" class="mt-2"
                                style="max-height:100px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image Two</label>
                            <input type="file" class="form-control" id="createImageTwo" name="image_two">
                            <img id="createPreviewImageTwo" src="" alt="Preview" class="mt-2"
                                style="max-height:100px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image Three</label>
                            <input type="file" class="form-control" id="createImageThree" name="image_three">
                            <img id="createPreviewImageThree" src="" alt="Preview" class="mt-2"
                                style="max-height:100px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description One</label>
                            <input type="text" name="desc_one" class="form-control">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description Two</label>
                            <textarea name="desc_two" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description Three</label>
                            <textarea name="desc_three" class="form-control"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tools</label>
                            <textarea name="tools" class="form-control"></textarea>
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
    <div class="modal fade" id="editProjectModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form id="editProjectForm">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Project</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" id="editId">
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" class="form-control" id="editName">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">URL</label>
                            <input type="text" class="form-control" id="editUrl">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Date</label>
                            <input type="date" class="form-control" id="editDate">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image One</label>
                            <input type="file" class="form-control" id="editImageOne" name="image_one">
                            <img id="editPreviewImageOne" src="" alt="Preview" class="mt-2"
                                style="max-height:100px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image Two</label>
                            <input type="file" class="form-control" id="editImageTwo" name="image_two">
                            <img id="editPreviewImageTwo" src="" alt="Preview" class="mt-2"
                                style="max-height:100px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Image Three</label>
                            <input type="file" class="form-control" id="editImageThree" name="image_three">
                            <img id="editPreviewImageThree" src="" alt="Preview" class="mt-2"
                                style="max-height:100px;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description One</label>
                            <textarea name="desc_one" class="form-control" id="editDescOne"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description Two</label>
                            <textarea name="desc_two" class="form-control" id="editDescTwo"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Description Three</label>
                            <textarea name="desc_three" class="form-control" id="editDescThree"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tools</label>
                            <textarea name="tools" class="form-control" id="editTools"></textarea>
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
            const createForm = document.getElementById("createProjectForm");
            const editForm = document.getElementById("editProjectForm");
            const tableBody = document.getElementById("projectsBody");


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
            const perPage = 10;

            function loadProjects(page = 1, search = "") {
                fetch(`/api/projects?page=${page}&search=${search}`, {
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
                        const projects = Array.isArray(res.data.data) ? res.data.data : [];

                        if (projects.length === 0) {
                            tableBody.innerHTML =
                                `<tr><td colspan="8" class="text-center text-muted py-4">Belum ada data project</td></tr>`;
                            return;
                        }

                        // Tampilkan data baru di atas, nomor urut mulai dari 1
                        projects.forEach((project, index) => {
                            tableBody.insertAdjacentHTML("afterbegin", `
                <tr>
                    <td>${projects.length - index}</td>
                    <td>${project.name ?? '-'}</td>
                    <td>${project.url ?? '-'}</td>
                    <td>${project.date ?? '-'}</td>
                    <td>
                        ${project.image_one
                            ? `<img src="/storage/${project.image_one}" width="80" class="rounded shadow-sm">`
                            : '-'}
                    </td>
                    <td>${project.desc_one ?? '-'}</td>
                    <td>${project.tools ?? '-'}</td>
                    <td class="text-end">
                        <button class="btn btn-light btn-sm editBtn" data-id="${project.id}">Edit</button>
                        <button class="btn btn-danger btn-sm deleteBtn" data-id="${project.id}">Delete</button>
                    </td>
                </tr>
            `);
                        });

                        // Render pagination
                        renderPagination(res.data);
                    })
                    .catch(err => {
                        console.error("Gagal load Projects:", err);
                        tableBody.innerHTML =
                            `<tr><td colspan="8" class="text-center text-danger py-4">Gagal memuat data</td></tr>`;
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
                if (current > 1) prevBtn.addEventListener("click", () => loadProjects(current - 1));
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
                if (current < last) nextBtn.addEventListener("click", () => loadProjects(current + 1));
                paginationContainer.appendChild(nextBtn);

                // Helper: buat tombol halaman
                function addPageBtn(page) {
                    const btn = document.createElement("button");
                    btn.textContent = page;
                    btn.className = `btn btn-sm ${page === current ? "btn-primary" : "btn-light"} mx-1`;
                    btn.addEventListener("click", () => loadProjects(page));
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
            const projectSearchInput = document.getElementById("projectSearch");

            // Event input dengan debounce
            projectSearchInput.addEventListener("input", debounce(function(e) {
                const searchTerm = e.target.value.trim();
                // Panggil loadProjects dengan search term
                loadProjects(1, searchTerm);
            }, 300));


            loadProjects();

            createForm.addEventListener("submit", function(e) {
                e.preventDefault();
                const formData = new FormData(createForm);

                fetch("/api/projects", {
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
                        bootstrap.Modal.getInstance(document.getElementById("createProjectModal"))
                            .hide();
                        createForm.reset();
                        loadProjects();
                        showAlert(data.message ?? "Project berhasil ditambahkan", "success");
                    })
                    .catch(err => {
                        console.error(err);
                        showAlert("Gagal menambahkan project", "danger");
                    });
            });

            editForm.addEventListener("submit", function(e) {
                e.preventDefault();

                const id = document.getElementById("editId").value;
                const formData = new FormData(editForm);

                fetch(`/api/projects/${id}`, {
                        method: "POST", // kalau pakai Laravel resource update + file upload, biasanya pakai POST + _method=PUT
                        headers: {
                            "Accept": "application/json",
                            "Authorization": `Bearer ${token}`,
                            "X-CSRF-TOKEN": csrfToken
                        },
                        body: formData,
                        credentials: "same-origin"
                    })
                    .then(res => res.json())
                    .then(data => {
                        bootstrap.Modal.getInstance(document.getElementById("editProjectModal")).hide();
                        loadProjects();
                        showAlert(data.message ?? "Project berhasil diperbarui", "success");
                    })
                    .catch(err => {
                        console.error(err);
                        showAlert("Gagal memperbarui project", "danger");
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
                            fetch(`/api/projects/${id}`, {
                                    method: "DELETE",
                                    headers: {
                                        "Accept": "application/json",
                                        "Authorization": `Bearer ${token}`
                                    },
                                    credentials: "same-origin"
                                })
                                .then(res => res.json())
                                .then(data => {
                                    loadProjects();
                                    showAlert(data.message ?? "Project berhasil dihapus",
                                        "success");
                                })
                                .catch(err => {
                                    console.error(err);
                                    showAlert("Gagal menghapus project", "danger");
                                });
                        }
                    });
                }
            });

            document.addEventListener("click", function(e) {
                if (e.target.classList.contains("editBtn")) {
                    const id = e.target.dataset.id;
                    fetch(`/api/projects/${id}`, {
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
                            document.getElementById("editUrl").value = c.url ?? '';
                            document.getElementById("editDate").value = c.date ?? '';
                            document.getElementById("editDescOne").value = c.desc_one ?? '';
                            document.getElementById("editDescTwo").value = c.desc_two ?? '';
                            document.getElementById("editDescThree").value = c.desc_three ?? '';
                            document.getElementById("editTools").value = c.tools ?? '';

                            // reset file input
                            document.getElementById("editImageOne").value = '';
                            document.getElementById("editImageTwo").value = '';
                            document.getElementById("editImageThree").value = '';

                            document.getElementById("editPreviewImageOne").src = c.image_one ?
                                `/storage/${c.image_one}` :
                                '';

                            document.getElementById("editPreviewImageTwo").src = c.image_two ?
                                `/storage/${c.image_two}` :
                                '';

                            document.getElementById("editPreviewImageThree").src = c.image_three ?
                                `/storage/${c.image_three}` :
                                '';

                            new bootstrap.Modal(document.getElementById("editProjectModal")).show();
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
            previewFile("createImageOne", "createPreviewImageOne");
            previewFile("createImageTwo", "createPreviewImageTwo");
            previewFile("createImageThree", "createPreviewImageThree");

            // Modal Edit
            previewFile("editImageOne", "editPreviewImageOne");
            previewFile("editImageTwo", "editPreviewImageTwo");
            previewFile("editImageThree", "editPreviewImageThree");


        });
    </script>
@endpush

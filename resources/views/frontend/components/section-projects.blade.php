@php
    use Illuminate\Support\Str;
@endphp
<style>
    /* Section Projects */
    .section-projects {
        background-image: url('{{ asset('images/bg-project.png') }}');
        background-position: center top;
        background-repeat: no-repeat;
        background-size: 100% auto;
        width: 100%;
        z-index: 10;
        margin-top: -25px;
        min-height: 700px;

    }

    .project-card {
        width: 360px;
        height: 360px;
        position: relative;
        overflow: hidden;
        border-radius: 12px;
        flex-shrink: 0;
        margin: 0 8px;
        opacity: 0;
        transform: translateY(50px) scale(0.95);
        transition:
            opacity 0.8s ease-out,
            transform 0.8s ease-out;
    }

    .project-card.animate-in {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    /* Gambar tetap memenuhi kotak */
    .project-card img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }

    /* Efek zoom saat hover */
    .project-card:hover img {
        transform: scale(1.05);
    }

    /* Gradasi atas & bawah */
    .project-card::before,
    .project-card::after {
        content: '';
        position: absolute;
        left: 0;
        width: 100%;
        height: 80px;
        z-index: 1;
        pointer-events: none;
    }

    /* Gradasi atas */
    .project-card::before {
        top: 0;
        background: linear-gradient(to bottom, #222831, rgba(34, 40, 49, 0));
    }

    /* Gradasi bawah */
    .project-card::after {
        bottom: 0;
        background: linear-gradient(to top, #222831, rgba(34, 40, 49, 0));
    }


    .project-card:hover img {
        transform: scale(1.05);
    }

    /* Overlay biru bawah yang hanya muncul saat hover */
    .project-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 100%;
        padding: 20px;
        background: linear-gradient(to top, #30475E, rgba(48, 71, 94, 0));
        color: white;
        text-align: center;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        opacity: 0;
        transition: opacity 0.4s ease;
        pointer-events: none;
        z-index: 2;
    }

    .project-card:hover .project-overlay {
        opacity: 1;
        pointer-events: auto;
    }

    /* Text style */
    .project-overlay h5 {
        font-size: 1.1rem;
        font-weight: bold;
        margin-bottom: 0.25rem;
    }

    .project-overlay p {
        font-size: 0.9rem;
        margin-bottom: 0;
        font-style: italic;
    }

    .project-overlay .highlight {
        font-weight: bold;
    }



    /* Responsive */
    @media screen and (max-width: 1280px) {
        .section-projects {
            background-image: url('{{ asset('images/bg-project.png') }}');
            background-position: center top;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            width: 100%;
            z-index: 10;
            margin-top: -25px;
            min-height: 700px;

        }

        .project-card {
            width: 300px;
            height: 300px;
        }
    }

    @media screen and (max-width: 1024px) {
        .section-projects {
            background-size: 150% 100%;
            min-height: 600px;
        }

        .project-card {
            width: 300px;
            height: 300px;
        }
    }

    @media screen and (max-width: 830px) {
        .section-projects {
            background-size: 150% auto;
            min-height: 750px;
        }

        .project-card {
            width: 300px;
            height: 300px;
        }
    }

    @media screen and (min-width: 320px) and (max-width: 800px) {
        .section-projects {
            background-size: 180% auto;
            min-height: 600px;
            margin-top: -20px;
        }

        .project-card {
            width: 260px;
            height: 260px;
        }

        .project-overlay h5 {
            font-size: 1.1rem;
        }

        .project-overlay p {
            font-size: 0.85rem;
        }
    }

    @media screen and (max-width: 576px) {
        .section-projects {
            background-size: 380% auto;
            min-height: 540px;
        }

        .project-card {
            width: 220px;
            height: 220px;
        }

        .project-overlay {
            padding: 15px;
        }

        .project-overlay h5 {
            font-size: 1rem;
        }

        .project-overlay p {
            font-size: 0.8rem;
        }
    }

    @media screen and (max-width: 425px) {

        .project-card {
            width: 220px;
            height: 220px;
        }

        .project-overlay {
            padding: 15px;
        }

        .project-overlay h5 {
            font-size: 1rem;
        }

        .project-overlay p {
            font-size: 0.8rem;
        }
    }

    @media screen and (max-width: 1024px) {
        .section-skills {
            background-size: 120% auto;
            margin-top: -80px;
        }
    }
</style>

<section id="section-projects" class="section-projects py-5 text-white">
    <div class="container text-center">
        <h2 class="mb-5 text-bold" style=" font-size: 2rem;">PROJECT</h2>

        <div class="position-relative">
            <div class="overflow-hidden" id="projectSlider" style="max-width: 1000px; margin: 0 auto;">
                <div id="cardTrack" class="d-flex flex-nowrap" style="transition: transform 0.5s ease;">
                    @forelse ($projects as $project)
                        <div class="project-card">
                            <img src="{{ asset('storage/' . $project->image_one) }}" alt="{{ $project->name }}">
                            <div class="project-overlay">
                                <h5>{{ $project->name }}</h5>
                                <p>{{ Str::limit($project->desc_one, 80, '...') }}</p>
                                <a href="javascript:void(0)" class="btn btn-light btn-detail" data-bs-toggle="modal"
                                    data-bs-target="#projectDetailModal" data-project='@json($project)'>
                                    Detail
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center w-100 py-4 text-muted">Belum ada project</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section>
<!-- Modal Project Detail -->
<div class="modal fade" id="projectDetailModal" tabindex="-1" aria-labelledby="projectDetailLabel" aria-hidden="true"
    style="margin-top: -50px;">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content text-white" style="border: 1px solid #fff;">
            <div class="modal-header">
                <h5 class="modal-title" id="projectDetailLabel">Detail Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Isi detail akan dimasukkan lewat JS -->
                <div id="modalContent">
                    <div class="text-center py-5 text-muted">Loading...</div>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
    .modal-dialog {
        margin: 0 auto;
        max-width: 900px;
        height: auto;
    }
</style>
<script>
    document.addEventListener("DOMContentLoaded", () => {
        const modalContent = document.getElementById("modalContent");
        const track = document.getElementById("cardTrack");

        // --- MODAL DENGAN EVENT DELEGATION ---
        if (track && modalContent) {
            track.addEventListener("click", (e) => {
                const btn = e.target.closest(".btn-detail");
                if (!btn) return;

                e.preventDefault();
                const projectData = btn.dataset.project;
                if (!projectData) return showError("Data project tidak ditemukan.");

                let project;
                try {
                    project = JSON.parse(projectData);
                } catch {
                    return showError("Gagal membaca data project.");
                }

                modalContent.innerHTML = buildModal(project);
                addImageHandlers(modalContent);
            });
        }

        // --- MODAL UTILITY ---
        const buildModal = (project) => {
            const safeGet = (v, f = '') => v || f;
            const safeImg = img => img ? `/storage/${img}` : '/images/placeholder.jpg';

            return `
        <div class="project-modal-content">
            <div class="project-header text-center mb-4">
                <div class="project-main-image mb-3">
                    <img src="${safeImg(project.image_one)}" class="img-fluid rounded shadow-sm main-project-image" alt="${safeGet(project.name)}" loading="lazy">
                    </div>
                    <h3 class="project-title mb-3 text-white">${safeGet(project.name)}</h3>
                    ${project.date?`<p class="project-date text-white small">${safeGet(project.date)}</p>`:''}
                    ${project.desc_one?`<p class="project-description text-white">${safeGet(project.desc_one)}</p>`:''}
                    </div>
            ${(project.image_two||project.image_three)?`
            <div class="project-gallery mb-4 row g-3">
                ${project.image_two?`<div class="col-md-6"><img src="${safeImg(project.image_two)}" class="img-fluid rounded shadow-sm gallery-image" alt="${safeGet(project.name)} - Image 2" loading="lazy">${project.desc_two?`<p class="mt-2 small text-white">${safeGet(project.desc_two)}</p>`:''}</div>`:''}
                ${project.image_three?`<div class="col-md-6"><img src="${safeImg(project.image_three)}" class="img-fluid rounded shadow-sm gallery-image" alt="${safeGet(project.name)} - Image 3" loading="lazy">${project.desc_three?`<p class="mt-2 small text-white">${safeGet(project.desc_three)}</p>`:''}</div>`:''}
            </div>`:''}
            ${project.tools?`<div class="project-tools mb-4 text-white">
                <h5 class="tools-title text-white"><i class="fas fa-tools me-2 text-white"></i>Tools & Technologies</h5>
                <div class="tools-list">${formatTools(project.tools)}</div>
            </div>`:''}
            <div class="project-actions text-center mt-4 text-white">
                ${project.url&&project.url!=='#'?`<a href="${safeGet(project.url)}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-lg me-2"><i class="fas fa-external-link-alt me-2"></i>Kunjungi Project</a>`:''}
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-2"></i>Tutup</button>
            </div>
        </div>`;
        };

        const formatTools = (tools) => {
            if (!tools || tools === '-') return '<span class="text-muted">-</span>';
            const separators = [',', '|', ';', '-'];
            let arr = [tools];
            for (const sep of separators)
                if (tools.includes(sep)) {
                    arr = tools.split(sep).map(t => t.trim()).filter(t => t);
                    break;
                }
            return arr.length > 1 ? arr.map(t => `<span class="badge bg-secondary me-1 mb-1">${t}</span>`)
                .join('') : `<p class="mb-0">${tools}</p>`;
        };

        const addImageHandlers = (container) => {
            container.querySelectorAll('img').forEach(img => {
                img.style.opacity = '0.7';
                img.addEventListener('load', () => img.style.opacity = '1');
                img.addEventListener('error', () => {
                    img.src = '/images/placeholder.jpg';
                    img.alt = 'Image not available';
                });
            });
        };

        const showError = (msg) => {
            if (!modalContent) return;
            modalContent.innerHTML = `<div class="text-center py-5">
            <div class="alert alert-warning" role="alert"><i class="fas fa-exclamation-triangle me-2"></i>${msg}</div>
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
        </div>`;
        };

        // --- AUTO SCROLL CARDS ---
        if (track) {
            const cards = [...track.children];
            cards.forEach(c => track.appendChild(c.cloneNode(true)));
            let scroll = 0;
            const step = 1;
            const auto = () => {
                scroll += step;
                if (scroll >= track.scrollWidth / 2) scroll = 0;
                track.style.transform = `translateX(-${scroll}px)`;
                requestAnimationFrame(auto);
            };
            auto();

            // Intersection Observer fade-up
            const allCards = document.querySelectorAll('.project-card');
            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    const index = Array.from(allCards).indexOf(entry.target);
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('animate-in');
                        void entry.target.offsetWidth;
                        setTimeout(() => entry.target.classList.add('animate-in'), (index %
                            cards.length) * 150);
                    } else entry.target.classList.remove('animate-in');
                });
            }, {
                threshold: 0.2
            });
            allCards.forEach(c => observer.observe(c));
        }
    });
</script>

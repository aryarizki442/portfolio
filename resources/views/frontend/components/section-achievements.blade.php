    <style>
        .achievement-section {
            position: relative;
            background-image: url('{{ asset('images/bg-skills.png') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-size: 100% 100%;
            padding: 80px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            font-family: 'Arial', sans-serif;
            z-index: 11;
            margin-top: -130px;

        }

        /* Animasi awal */
        .animate-on-scroll {
            opacity: 0;
            transform: translateY(50px);
            transition: all 0.8s ease-out;
        }

        /* Saat masuk viewport */
        .animate-on-scroll.active {
            opacity: 1;
            transform: translateY(0);
        }

        .section-title {
            color: #fff;
            font-size: 3rem;
            font-weight: bold;
            margin-bottom: 20px;
            text-align: center;
        }

        .carousel-container {
            position: relative;
            width: 100%;
            max-width: 1200px;
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .cards-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .achievement-card {
            position: absolute;
            width: 300px;
            height: 350px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 5px 5px rgba(255, 255, 255, 0.1);
            cursor: pointer;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            transform-origin: center;

        }

        .achievement-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.4);
            opacity: 0;
            transition: opacity 0.5s ease;
            z-index: 1;
        }

        .achievement-card.side::before {
            opacity: 1;
        }

        .achievement-card.center {
            z-index: 10;
            transform: scale(1.1);
            opacity: 1;
        }

        .achievement-card.left {
            transform: translateX(-350px) scale(0.9);
            opacity: 0.6;
            z-index: 5;
        }

        .achievement-card.right {
            transform: translateX(350px) scale(0.9);
            opacity: 0.6;
            z-index: 5;
        }

        .achievement-card.hidden {
            transform: translateX(-600px) scale(0.8);
            opacity: 0;
            z-index: 1;
        }

        .achievement-card.hidden.right-hidden {
            transform: translateX(600px) scale(0.8);
        }

        .card-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .achievement-card:hover .card-image {
            transform: scale(1.05);
        }

        .card-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, #000000);
            color: white;
            padding: 30px 20px 20px;
            transform: translateY(0);
            transition: transform 0.3s ease;
            z-index: 2;
        }

        .card-title {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .card-description {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .nav-button {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.1);
            /* transparan */
            backdrop-filter: blur(10px);
            /* efek glass */
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            box-shadow: 0 0 15px rgba(255, 255, 255, 0.2), 0 0 30px rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease, transform 0.4s ease;
            z-index: 20;
            opacity: 40%;
        }

        .nav-button:hover {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(255, 255, 255, 0.8);
            transform: translateY(-50%) scale(1.2) rotate(-5deg);
            box-shadow: 0 0 20px rgba(255, 255, 255, 0.5), 0 0 40px rgba(255, 255, 255, 0.3);
        }

        .nav-button.left {
            left: 20px;
        }

        .nav-button.right {
            right: 20px;
        }

        .nav-arrow {
            width: 0;
            height: 0;
            border-style: solid;
            transition: all 0.3s ease;
        }

        /* panah lebih futuristik */
        .nav-arrow.left {
            border-left: 0;
            border-right: 16px solid #fff;
            border-top: 8px solid transparent;
            border-bottom: 8px solid transparent;
            filter: drop-shadow(0 0 5px #fff);
        }

        .nav-arrow.right {
            border-left: 16px solid #fff;
            border-right: 0;
            border-top: 8px solid transparent;
            border-bottom: 8px solid transparent;
            filter: drop-shadow(0 0 5px #fff);
        }

        /* tambahan animasi hover untuk panah */
        .nav-button:hover .nav-arrow.left {
            transform: translateX(-3px);
        }

        .nav-button:hover .nav-arrow.right {
            transform: translateX(3px);
        }


        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
            padding: 20px;
        }

        .modal-overlay.active {
            opacity: 1;
            visibility: visible;
        }

        .modal-content {
            background: #000;
            border: 2px solid #000;
            border-radius: 20px;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            position: relative;
            transform: translateY(50px);
            transition: transform 0.3s ease;
        }

        .modal-overlay.active .modal-content {
            transform: translateY(0);
        }

        .modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 40px;
            height: 40px;
            background: rgba(0, 0, 0, 0.1);
            border: none;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            z-index: 10;
            color: #000;
            font-size: 1.5rem;
        }

        .modal-close:hover {
            background: rgba(0, 0, 0, 0.2);
            transform: scale(1.1);
        }

        .modal-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 20px 20px 0 0;
        }

        .modal-body {
            padding: 30px;
        }

        .modal-title {
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 15px;
            color: #fff;
        }

        .modal-description {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #fff;
            margin-bottom: 20px;
        }

        .modal-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .modal-tag {
            background: #fff;
            color: #000;
            padding: 8px 15px;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 500;
        }

        .modal-header-image {
            position: relative;
        }

        .modal-title-overlay {
            position: absolute;
            bottom: 20px;
            left: 20px;
            right: 20px;
            color: #fff;
            background-color: hsla(0, 0%, 0%, 0.547);
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 2rem;
            font-weight: 700;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.6);
            margin: 0;
        }

        @media (max-width: 768px) {
            .carousel-container {
                height: 350px;
            }

            .achievement-card {
                width: 250px;
                height: 300px;
            }

            .achievement-card.left {
                transform: translateX(-280px) scale(0.8);
            }

            .achievement-card.right {
                transform: translateX(280px) scale(0.8);
            }

            .section-title {
                font-size: 2.5rem;
            }

            .nav-button {
                width: 50px;
                height: 50px;
            }



        }
    </style>
    <section id="section-achievement">
        <div class="achievement-section">
            <h2 class="section-title mb-5 animate-on-scroll" style="font-size: 2rem;">My Achievements</h2>
            <div class="carousel-container animate-on-scroll">
                <div class="nav-button left" onclick="previousCard()">
                    <div class="nav-arrow left"></div>
                </div>

                <div class="cards-wrapper">
                    @foreach ($achievements as $index => $achievement)
                        <div class="achievement-card animate-on-scroll {{ $index === 0 ? 'center' : ($index === 1 ? 'right' : 'hidden right-hidden') }}"
                            onclick="openModal({{ $index }})">
                            <img src="{{ asset('storage/' . $achievement->image) }}" alt="{{ $achievement->name }}"
                                class="card-image">
                            <div class="card-overlay">
                                <h3 class="card-title">{{ $achievement->name }}</h3>
                                <p class="card-description">{{ $achievement->date }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="nav-button right" onclick="nextCard()">
                    <div class="nav-arrow right"></div>
                </div>
            </div>
        </div>
    </section>


    <div class="modal-overlay" onclick="closeModal(event)">
        <div class="modal-content" onclick="event.stopPropagation()">
            <button class="modal-close" onclick="closeModal()">&times;</button>

            <div class="modal-header-image">
                <img id="modal-image" src="" alt="" class="modal-image">
                <h3 id="modal-title" class="modal-title-overlay"></h3>
            </div>

            <div class="modal-body">
                <p id="modal-description" class="modal-description"></p>
                <div id="modal-tags" class="modal-tags"></div>
            </div>
        </div>
    </div>


    <script>
        let currentIndex = 0;
        const cards = document.querySelectorAll('.achievement-card');
        const totalCards = cards.length;

        // Inject data dari backend
        const achievements = @json($achievements);

        function updateCardPositions() {
            cards.forEach((card, index) => {
                card.classList.remove('center', 'left', 'right', 'hidden', 'right-hidden', 'side');

                if (index === currentIndex) {
                    card.classList.add('center');
                } else if (index === (currentIndex - 1 + totalCards) % totalCards) {
                    card.classList.add('left', 'side');
                } else if (index === (currentIndex + 1) % totalCards) {
                    card.classList.add('right', 'side');
                } else {
                    card.classList.add('hidden');
                    if (index > currentIndex || (currentIndex > totalCards - 2 && index < 2)) {
                        card.classList.add('right-hidden');
                    }
                }
            });
        }

        function nextCard() {
            currentIndex = (currentIndex + 1) % totalCards;
            updateCardPositions();
        }

        function previousCard() {
            currentIndex = (currentIndex - 1 + totalCards) % totalCards;
            updateCardPositions();
        }

        function openModal(index) {
            const achievement = achievements[index]; // ambil data dari backend
            const modal = document.querySelector('.modal-overlay');

            document.getElementById('modal-image').src = `/storage/${achievement.image}`;
            document.getElementById('modal-title').textContent = achievement.name;
            document.getElementById('modal-description').textContent = achievement.description;

            const tagsContainer = document.getElementById('modal-tags');
            tagsContainer.innerHTML = '';

            if (achievement.tags) {
                achievement.tags.split(',').forEach(tag => { // anggap tags disimpan "tag1,tag2,tag3"
                    const tagElement = document.createElement('span');
                    tagElement.className = 'modal-tag';
                    tagElement.textContent = tag.trim();
                    tagsContainer.appendChild(tagElement);
                });
            }

            modal.classList.add('active');
        }

        function closeModal(event) {
            if (event && event.target !== event.currentTarget && !event.target.classList.contains('modal-close')) {
                return;
            }
            document.querySelector('.modal-overlay').classList.remove('active');
        }

        // Initialize card positions
        updateCardPositions();

        // Keyboard navigation
        document.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') {
                previousCard();
            } else if (e.key === 'ArrowRight') {
                nextCard();
            } else if (e.key === 'Escape') {
                closeModal();
            }
        });
    </script>

    <script>
        // Observer untuk animasi scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add("active");
                } else {
                    // Reset animasi kalau keluar dari viewport
                    entry.target.classList.remove("active");
                }
            });
        }, {
            threshold: 0.2
        }); // 20% visible baru aktif

        // Target semua elemen dengan class .animate-on-scroll
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });
    </script>

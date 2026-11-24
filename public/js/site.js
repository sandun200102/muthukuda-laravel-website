const motion = matchMedia('(prefers-reduced-motion: reduce)');

function setupHeader() {
    const header = document.querySelector('.site-header');
    const toggle = header.querySelector('.mobile-toggle');
    const menu = document.getElementById('mobile-menu');

    function setMenu(open) {
        menu.hidden = !open;
        toggle.setAttribute('aria-expanded', String(open));
        toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
        toggle.querySelector('[data-menu-open]').hidden = open;
        toggle.querySelector('[data-menu-close]').hidden = !open;
    }

    function syncScroll() {
        const scrolled = window.scrollY > 40;
        header.classList.toggle('solid-header', scrolled);
        header.classList.toggle('scrolled', scrolled);
    }

    toggle.addEventListener('click', () => setMenu(menu.hidden));
    header.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !menu.hidden) {
            setMenu(false);
            toggle.focus();
        }
    });
    menu.addEventListener('click', event => {
        if (event.target.closest('a')) setMenu(false);
    });
    window.addEventListener('scroll', syncScroll, { passive: true });
    syncScroll();
}

function setupReveals() {
    if (!('IntersectionObserver' in window)) return;
    const observer = new IntersectionObserver(entries => {
        for (const entry of entries) {
            if (!entry.isIntersecting) continue;
            entry.target.classList.add('is-visible');
            observer.unobserve(entry.target);
        }
    }, { threshold: 0.12 });

    document.documentElement.classList.add('reveal-enabled');
    document.querySelectorAll('.scroll-reveal').forEach(element => observer.observe(element));
}

function setupHero(video) {
    function sync() {
        if (motion.matches) video.pause();
        else video.play().catch(() => {});
    }

    motion.addEventListener('change', sync);
    sync();
}

function setupStory(slideshow) {
    const images = Array.from(slideshow.querySelectorAll('img'));
    let current = 0;
    let timer;

    function sync() {
        clearInterval(timer);
        if (motion.matches) return;
        timer = setInterval(() => {
            images[current].classList.remove('is-current');
            current = (current + 1) % images.length;
            images[current].classList.add('is-current');
        }, 1000);
    }

    motion.addEventListener('change', sync);
    sync();
}

function setupShowcase(section) {
    const frame = section.querySelector('.room-showcase-frame');
    const slides = Array.from(section.querySelector('.room-showcase-track').children);
    const indicator = section.querySelector('.room-showcase-indicator span');
    const previous = section.querySelector('[data-showcase-step="-1"]');
    const next = section.querySelector('[data-showcase-step="1"]');
    const lastIndex = slides.length - 1;
    let activeIndex = 0;
    let pendingFrame = 0;

    function update() {
        pendingFrame = 0;
        const travel = section.offsetHeight - frame.offsetHeight;
        const distance = -section.getBoundingClientRect().top;
        const progress = travel > 0 ? Math.max(0, Math.min(1, distance / travel)) : 0;
        const position = progress * lastIndex;
        activeIndex = Math.round(position);
        const visiblePosition = motion.matches ? activeIndex : position;

        slides.forEach((slide, index) => {
            const offset = Math.max(0, Math.min(1, index - visiblePosition));
            slide.style.transform = `translateY(${offset * 100}%)`;
        });
        indicator.style.top = `${activeIndex * 100 / slides.length}%`;
        previous.disabled = activeIndex === 0;
        next.disabled = activeIndex === lastIndex;
    }

    function scheduleUpdate() {
        if (!pendingFrame) pendingFrame = requestAnimationFrame(update);
    }

    function goToImage(step) {
        const travel = section.offsetHeight - frame.offsetHeight;
        const start = window.scrollY + section.getBoundingClientRect().top;
        window.scrollTo({
            top: start + travel * (activeIndex + step) / lastIndex,
            behavior: motion.matches ? 'instant' : 'smooth',
        });
    }

    previous.addEventListener('click', () => goToImage(-1));
    next.addEventListener('click', () => goToImage(1));
    window.addEventListener('scroll', scheduleUpdate, { passive: true });
    window.addEventListener('resize', scheduleUpdate);
    motion.addEventListener('change', scheduleUpdate);
    update();
}

function setupProjects(section) {
    const cards = Array.from(section.querySelectorAll('[data-project-status]'));
    const filters = section.querySelectorAll('[data-filter]');
    const count = section.querySelector('[role="status"]');
    const dialog = section.querySelector('dialog');
    const title = dialog.querySelector('h2');
    const photo = dialog.querySelector('img');
    const position = dialog.querySelector('[aria-live]');
    let images = [];
    let index = 0;

    function showPhoto(step) {
        index = (index + step + images.length) % images.length;
        photo.src = images[index];
        photo.alt = `${title.textContent}, photograph ${index + 1}`;
        position.textContent = `${index + 1} / ${images.length}`;
    }

    filters.forEach(button => button.addEventListener('click', () => {
        const filter = button.dataset.filter;
        filters.forEach(option => option.setAttribute('aria-pressed', String(option === button)));
        const visible = cards.filter(card => {
            card.hidden = filter !== 'All' && card.dataset.projectStatus !== filter;
            return !card.hidden;
        });
        count.textContent = `${visible.length} projects`;
    }));

    cards.forEach(card => {
        const button = card.querySelector('.project-open');
        button.addEventListener('click', () => {
            images = JSON.parse(button.dataset.images);
            index = 0;
            title.textContent = button.querySelector('.project-name').textContent;
            dialog.querySelector('.section-label').textContent = card.dataset.projectStatus;
            showPhoto(0);
            dialog.showModal();
        });
    });

    dialog.querySelectorAll('[data-gallery-step]').forEach(button => {
        button.addEventListener('click', () => showPhoto(Number(button.dataset.galleryStep)));
    });
    dialog.addEventListener('keydown', event => {
        if (event.key === 'ArrowLeft') showPhoto(-1);
        if (event.key === 'ArrowRight') showPhoto(1);
    });
}

function setupReviews(carousel) {
    const slides = Array.from(carousel.querySelectorAll('.review-slide'));
    const playback = carousel.querySelector('.review-playback button');
    const position = carousel.querySelector('.review-playback span');
    const live = carousel.querySelector('[aria-live]');
    let autoplay = !motion.matches;
    let hovered = false;
    let index = 0;
    let timer;

    function schedule() {
        clearTimeout(timer);
        live.setAttribute('aria-live', autoplay && !hovered ? 'off' : 'polite');
        playback.textContent = autoplay ? 'Pause reviews' : 'Play reviews';
        if (autoplay && !hovered) timer = setTimeout(() => showReview(1), 2000);
    }

    function showReview(step) {
        slides[index].hidden = true;
        index = (index + step + slides.length) % slides.length;
        slides[index].hidden = false;
        position.textContent = `${index + 1} / ${slides.length}`;
        schedule();
    }

    carousel.querySelectorAll('[data-review-step]').forEach(button => {
        button.addEventListener('click', () => showReview(Number(button.dataset.reviewStep)));
    });
    playback.addEventListener('click', () => {
        autoplay = !autoplay;
        schedule();
    });
    carousel.addEventListener('mouseenter', () => {
        hovered = true;
        schedule();
    });
    carousel.addEventListener('mouseleave', () => {
        hovered = false;
        schedule();
    });
    schedule();
}

function setupQuote(form) {
    form.addEventListener('submit', event => {
        event.preventDefault();
        const values = new FormData(form);
        const subject = 'Project enquiry: ' + values.get('service');
        const body = [
            'Hello Muthukuda Constructions,',
            '',
            values.get('message').trim(),
            '',
            'Name: ' + values.get('name').trim(),
            'Email: ' + values.get('email').trim(),
        ];
        const phone = values.get('phone').trim();
        const projectLocation = values.get('location').trim();
        if (phone) body.push('Phone: ' + phone);
        if (projectLocation) body.push('Project location: ' + projectLocation);

        location.href = 'mailto:' + form.dataset.recipient
            + '?subject=' + encodeURIComponent(subject)
            + '&body=' + encodeURIComponent(body.join('\r\n'));
    });
    form.querySelector('button[type="submit"]').disabled = false;
}

setupHeader();
setupReveals();
document.querySelectorAll('.hero-video').forEach(setupHero);
document.querySelectorAll('.story-slideshow').forEach(setupStory);
document.querySelectorAll('.room-showcase').forEach(setupShowcase);
document.querySelectorAll('[data-projects]').forEach(setupProjects);
document.querySelectorAll('[data-reviews]').forEach(setupReviews);
document.querySelectorAll('.construction-form').forEach(setupQuote);

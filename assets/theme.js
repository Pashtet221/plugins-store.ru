(() => {
    const show = (name, trigger) => {
        const dialog = document.getElementById('overlay-' + name);
        if (!dialog) return;
        document.querySelectorAll('dialog[open]').forEach((item) => {
            if (item !== dialog) item.close();
        });
        if (dialog.open) return;
        if (dialog === mega) {
            const header = trigger.closest('.site-header');
            if (header) dialog.style.setProperty('--mega-top', Math.round(header.getBoundingClientRect().bottom + 8) + 'px');
            trigger.setAttribute('aria-expanded', 'true');
            megaTrigger = trigger;
        }
        dialog.showModal();
    };

    const mega = document.getElementById('overlay-mega');
    let megaTrigger;
    if (mega) {
        const tabs = [...mega.querySelectorAll('[data-mega-choice]')];
        const panels = [...mega.querySelectorAll('[data-mega-panel]')];
        const select = (tab) => {
            tabs.forEach((item) => {
                item.setAttribute('aria-selected', String(item === tab));
                item.tabIndex = item === tab ? 0 : -1;
            });
            panels.forEach((panel) => { panel.hidden = panel.dataset.megaPanel !== tab.dataset.megaChoice; });
        };
        tabs.forEach((tab, index) => {
            tab.addEventListener('pointerenter', (event) => {
                if (event.pointerType === 'mouse') select(tab);
            });
            tab.addEventListener('click', () => select(tab));
            tab.addEventListener('keydown', (event) => {
                const destinations = {
                    ArrowDown: (index + 1) % tabs.length,
                    ArrowUp: (index + tabs.length - 1) % tabs.length,
                    Home: 0,
                    End: tabs.length - 1,
                };
                if (!Object.hasOwn(destinations, event.key)) return;

                event.preventDefault();
                const next = tabs[destinations[event.key]];
                select(next);
                next.focus();
            });
        });
        mega.addEventListener('close', () => {
            megaTrigger?.setAttribute('aria-expanded', 'false');
            select(tabs[0]);
        });
    }

    const mobileNav = document.getElementById('overlay-mobile-nav');
    matchMedia('(max-width: 767px)').addEventListener('change', (event) => {
        if (!event.matches) mobileNav?.close();
    });

    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-open], [data-close]');
        if (trigger) {
            event.preventDefault();
            if (trigger.hasAttribute('data-close')) trigger.closest('dialog')?.close();
            else show(trigger.dataset.open, trigger);
        } else if (event.target.closest('[data-nav-anchor]')) {
            event.target.closest('dialog')?.close();
        } else if (event.target.matches('dialog')) {
            const { left, right, top, bottom } = event.target.getBoundingClientRect();
            if (event.clientX < left || event.clientX > right || event.clientY < top || event.clientY > bottom) {
                event.target.close();
            }
        }

        const copy = event.target.closest('[data-copy-key][data-key]');
        if (copy && navigator.clipboard) {
            navigator.clipboard.writeText(copy.dataset.key).then(() => {
                copy.querySelector('.text').textContent = 'Ключ скопирован';
            }).catch(() => {});
        }
        const option = event.target.closest('[data-filter]');
        if (option) {
            const container = option.closest('.scene');
            const selected = option.dataset.filter;
            const cards = [...container.querySelectorAll('[data-category]')];
            cards.forEach((card) => {
                card.hidden = selected !== 'Все' && card.dataset.category !== selected;
            });
            const shown = cards.filter((card) => !card.hidden);
            shown.forEach((card, index) => {
                card.style.setProperty('--catalog-left', (index % 3) * 408 + 'px');
                card.style.setProperty('--catalog-top', 59 + Math.floor(index / 3) * 371 + 'px');
            });
            container.querySelectorAll('button[data-filter]').forEach((button) =>
                button.setAttribute('aria-pressed', String(button.dataset.filter === selected)));
            const count = container.querySelector('[data-count]');
            if (count) count.textContent = 'Найдено: ' + shown.length;
            if (option.dataset.jump) container.querySelector('[data-grid]')?.scrollIntoView();
        }
    });

    const brandToggle = document.querySelector('.brand-motion-toggle');
    brandToggle?.addEventListener('click', () => {
        const paused = brandToggle.getAttribute('aria-pressed') !== 'true';
        brandToggle.setAttribute('aria-pressed', String(paused));
        document.getElementById('home-brand-track').toggleAttribute('data-paused', paused);
    });

    const slides = document.getElementById('home-catalog-cards');
    if (slides) {
        const catalog = slides.closest('.home-catalog');
        const tabs = [...catalog.querySelectorAll('[data-home-platform]')];
        const cards = [...slides.children];
        const empty = catalog.querySelector('.home-catalog-empty');
        const controls = catalog.querySelector('.catalog-slide-controls');
        const [previous, next] = controls.querySelectorAll('[data-slide]');
        const updateControls = () => {
            controls.hidden = slides.scrollWidth - slides.clientWidth <= 1;
            previous.disabled = slides.scrollLeft <= 1;
            next.disabled = slides.scrollLeft + slides.clientWidth >= slides.scrollWidth - 1;
        };
        tabs.forEach((tab) => tab.addEventListener('click', (event) => {
            if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

            event.preventDefault();
            tabs.forEach((item) => item.removeAttribute('aria-current'));
            tab.setAttribute('aria-current', 'true');
            const platform = tab.dataset.homePlatform;
            cards.forEach((card) => {
                card.hidden = platform !== '' && !card.dataset.homePlatforms.split(' ').includes(platform);
            });
            empty.hidden = cards.some((card) => !card.hidden);
            slides.hidden = !empty.hidden;
            slides.scrollLeft = 0;
            updateControls();
        }));
        [previous, next].forEach((button) => button.addEventListener('click', () => {
            const [first, second] = cards.filter((card) => !card.hidden);
            if (!second) return;
            const step = second.offsetLeft - first.offsetLeft;
            const behavior = matchMedia('(prefers-reduced-motion: reduce)').matches ? 'instant' : 'smooth';
            slides.scrollBy({ left: Number(button.dataset.slide) * step, behavior });
        }));
        slides.addEventListener('scroll', updateControls, { passive: true });
        new ResizeObserver(updateControls).observe(slides);
        updateControls();
    }

    const toc = document.querySelector('.post-toc');
    if (toc) {
        const headings = [...document.querySelectorAll('.post-body h2, .post-body h3')]
            .filter((heading) => heading.textContent.trim());
        if (headings.length > 1) {
            const list = toc.querySelector('ul');
            headings.forEach((heading, index) => {
                if (!heading.id) {
                    let id = 'post-section-' + (index + 1);
                    while (document.getElementById(id)) id += '-heading';
                    heading.id = id;
                }
                const item = document.createElement('li');
                const link = document.createElement('a');
                link.href = '#' + encodeURIComponent(heading.id);
                link.textContent = heading.textContent.trim();
                item.append(link);
                list.append(item);
            });
            toc.hidden = false;
        }
    }

    const catalogFilters = document.querySelector('[data-catalog-filters]');
    if (catalogFilters) {
        const catalog = catalogFilters.closest('.plugin-catalog');
        const grid = catalog.querySelector('.plugin-catalog-grid');
        const count = catalog.querySelector('[data-catalog-count]');
        const comparison = catalog.querySelector('#catalog-comparison');
        const compareLink = catalog.querySelector('.plugin-catalog-action-secondary');
        const filterLinks = [...catalogFilters.querySelectorAll('[data-catalog-filter]')];
        const entries = [...catalog.querySelectorAll('[data-catalog-categories]')].map((element) => ({
            element,
            categories: JSON.parse(element.dataset.catalogCategories),
        }));

        const updateCatalog = (category) => {
            filterLinks.forEach((link) => {
                if (link.dataset.catalogFilter === category) link.setAttribute('aria-current', 'true');
                else link.removeAttribute('aria-current');
            });
            entries.forEach(({ element, categories }) => {
                element.hidden = category !== '' && !categories.includes(category);
            });
            count.textContent = grid.querySelectorAll('.plugin-catalog-card:not([hidden])').length;
            if (comparison) {
                comparison.hidden = comparison.querySelectorAll('tbody tr:not([hidden])').length < 2;
                compareLink.hidden = comparison.hidden;
            }
        };

        catalogFilters.addEventListener('click', (event) => {
            const link = event.target.closest('[data-catalog-filter]');
            if (!link || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;

            event.preventDefault();
            if (link.getAttribute('aria-current') === 'true') return;
            updateCatalog(link.dataset.catalogFilter);
            history.pushState(null, '', link.href);
        });
        window.addEventListener('popstate', () => {
            const category = new URLSearchParams(location.search).get('filter');
            const selected = filterLinks.find((link) => link.dataset.catalogFilter === category);
            updateCatalog(selected?.dataset.catalogFilter ?? '');
        });
    }

    const initialFilter = new URLSearchParams(location.search).get('filter');
    if (initialFilter) {
        [...document.querySelectorAll('button[data-filter]')]
            .find((item) => item.dataset.filter === initialFilter)?.click();
    }
    document.querySelectorAll('.attachment input').forEach((input) => {
        input.addEventListener('change', () => {
            const label = input.closest('.attachment').querySelector('.text');
            if (label) label.textContent = input.files[0]?.name || 'Прикрепить файл';
        });
    });
})();

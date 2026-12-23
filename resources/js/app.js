import Alpine from 'alpinejs';
import collapse from '@alpinejs/collapse';
import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Swiper from 'swiper';
import { Autoplay, EffectFade, Pagination } from 'swiper/modules';
import PhotoSwipeLightbox from 'photoswipe/lightbox';
import { createIcons, ArrowRight, ArrowUp, Calendar, Camera, Check, ChevronDown, ChevronRight, Clock, Download, ExternalLink, Eye, Film, GripVertical, Image, LayoutDashboard, LogOut, Mail, MapPin, Menu, MessageSquare, Phone, Play, Plus, Search, Settings, Star, Trash, Users, Video, X } from 'lucide';

import 'swiper/css';
import 'swiper/css/effect-fade';
import 'swiper/css/pagination';
import 'photoswipe/style.css';
import 'lenis/dist/lenis.css';

window.Alpine = Alpine;
Alpine.plugin(collapse);
Alpine.start();

const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const icons = { ArrowRight, ArrowUp, Calendar, Camera, Check, ChevronDown, ChevronRight, Clock, Download, ExternalLink, Eye, Film, GripVertical, Image, LayoutDashboard, LogOut, Mail, MapPin, Menu, MessageSquare, Phone, Play, Plus, Search, Settings, Star, Trash, Users, Video, X };

const refreshIcons = (root = document) => {
    createIcons({ icons, root });
};

refreshIcons();

if (document.body.dataset.smooth === 'true' && !reducedMotion) {
    const lenis = new Lenis({ lerp: 0.09, smoothWheel: true });
    lenis.on('scroll', ScrollTrigger.update);
    gsap.registerPlugin(ScrollTrigger);
    gsap.ticker.add((time) => lenis.raf(time * 1000));
    gsap.ticker.lagSmoothing(0);

    gsap.utils.toArray('[data-reveal]').forEach((element) => {
        gsap.from(element, {
            y: 28,
            opacity: 0,
            duration: 0.9,
            ease: 'power2.out',
            scrollTrigger: { trigger: element, start: 'top 86%' },
        });
    });

    gsap.from('[data-hero-reveal]', {
        y: 24,
        opacity: 0,
        duration: 1,
        stagger: 0.12,
        delay: 0.15,
        ease: 'power2.out',
    });

    if (window.innerWidth > 900) {
        gsap.utils.toArray('[data-parallax]').forEach((element) => {
            gsap.to(element, {
                yPercent: 8,
                ease: 'none',
                scrollTrigger: { trigger: element, start: 'top bottom', end: 'bottom top', scrub: true },
            });
        });
    }
}

const hero = document.querySelector('[data-hero-swiper]');

if (hero) {
    const write = (slide) => {
        if (!slide) return;
        const map = {
            eyebrow: '[data-hero-eyebrow]',
            heading: '[data-hero-heading]',
            description: '[data-hero-description]',
        };
        Object.entries(map).forEach(([key, selector]) => {
            const node = document.querySelector(selector);
            if (node && slide.dataset[key]) node.textContent = slide.dataset[key];
        });
        const primary = document.querySelector('[data-hero-primary]');
        const secondary = document.querySelector('[data-hero-secondary]');
        if (primary && slide.dataset.primaryUrl) {
            primary.textContent = slide.dataset.primaryLabel || primary.textContent;
            primary.setAttribute('href', slide.dataset.primaryUrl);
        }
        if (secondary && slide.dataset.secondaryUrl) {
            secondary.textContent = slide.dataset.secondaryLabel || secondary.textContent;
            secondary.setAttribute('href', slide.dataset.secondaryUrl);
        }
    };

    const swiper = new Swiper(hero, {
        modules: [Autoplay, EffectFade, Pagination],
        effect: 'fade',
        fadeEffect: { crossFade: true },
        loop: hero.querySelectorAll('.swiper-slide').length > 1,
        speed: reducedMotion ? 0 : 900,
        autoplay: reducedMotion ? false : { delay: 5200, disableOnInteraction: false },
        pagination: { el: '[data-hero-pagination]', clickable: true },
    });

    swiper.on('slideChange', () => write(swiper.slides[swiper.activeIndex]));
    write(swiper.slides[swiper.activeIndex]);
}

document.querySelectorAll('[data-testimonial-swiper]').forEach((element) => {
    new Swiper(element, {
        modules: [Autoplay, Pagination],
        speed: reducedMotion ? 0 : 700,
        autoplay: reducedMotion ? false : { delay: 6400, disableOnInteraction: false },
        pagination: { el: element.querySelector('[data-testimonial-pagination]'), clickable: true },
        slidesPerView: 1,
        spaceBetween: 24,
    });
});

let lightbox;

const mountLightbox = () => {
    const gallery = document.querySelector('[data-lightbox]');
    if (!gallery || lightbox) return;
    lightbox = new PhotoSwipeLightbox({
        gallery,
        children: 'a.lightbox',
        pswpModule: () => import('photoswipe'),
    });
    lightbox.init();
};

mountLightbox();

const loadMore = async (button, replace = false) => {
    const target = document.querySelector(button.dataset.target);
    if (!target) return;
    button.disabled = true;
    button.dataset.label ??= button.textContent;
    button.textContent = 'Loading';
    const response = await fetch(button.dataset.url, {
        headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    });
    const data = await response.json();
    if (replace) target.innerHTML = data.html;
    else target.insertAdjacentHTML('beforeend', data.html);
    refreshIcons(target);
    if (data.next_page) {
        const next = new URL(button.dataset.url, window.location.origin);
        next.searchParams.set('page', data.next_page);
        button.dataset.url = next.toString();
        button.disabled = false;
        button.textContent = button.dataset.label;
        button.classList.remove('hidden');
    } else if (replace) {
        button.classList.add('hidden');
    } else {
        button.remove();
    }
};

document.addEventListener('click', (event) => {
    const more = event.target.closest('[data-load-more]');
    if (more) {
        event.preventDefault();
        loadMore(more, false);
    }

    const filter = event.target.closest('[data-portfolio-filter]');
    if (filter) {
        event.preventDefault();
        document.querySelectorAll('[data-portfolio-filter]').forEach((item) => item.classList.remove('text-gold'));
        filter.classList.add('text-gold');
        const button = document.querySelector('[data-portfolio-more]');
        if (!button) return;
        const url = new URL(button.dataset.endpoint, window.location.origin);
        const slug = filter.dataset.portfolioFilter;
        if (slug) url.searchParams.set('collection', slug);
        url.searchParams.set('page', '1');
        button.dataset.url = url.toString();
        const page = new URL(window.location.href);
        if (slug) page.searchParams.set('collection', slug);
        else page.searchParams.delete('collection');
        history.pushState({}, '', page);
        loadMore(button, true);
    }

    const opener = event.target.closest('[data-video-open]');
    if (opener) {
        event.preventDefault();
        openVideo(opener);
    }

    if (event.target.closest('[data-video-close]')) closeVideo();
});

const modal = () => document.querySelector('[data-video-modal]');

const openVideo = (trigger) => {
    const dialog = modal();
    const frame = dialog?.querySelector('[data-video-frame]');
    if (!dialog || !frame) return;
    const provider = trigger.dataset.provider;
    frame.innerHTML = '';
    if (provider === 'youtube') {
        frame.innerHTML = `<iframe class="h-full w-full" src="https://www.youtube-nocookie.com/embed/${trigger.dataset.embed}?autoplay=1" title="Film" allow="autoplay; encrypted-media" allowfullscreen></iframe>`;
    } else if (provider === 'vimeo') {
        frame.innerHTML = `<iframe class="h-full w-full" src="https://player.vimeo.com/video/${trigger.dataset.embed}?autoplay=1" title="Film" allow="autoplay; fullscreen" allowfullscreen></iframe>`;
    } else if (trigger.dataset.src) {
        frame.innerHTML = `<video class="h-full w-full" controls autoplay playsinline src="${trigger.dataset.src}"></video>`;
    }
    dialog.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
};

const closeVideo = () => {
    const dialog = modal();
    if (!dialog) return;
    const frame = dialog.querySelector('[data-video-frame]');
    if (frame) frame.innerHTML = '';
    dialog.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
};

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeVideo();
});

document.querySelectorAll('[data-sortable]').forEach((list) => {
    let dragged = null;
    list.querySelectorAll('[draggable="true"]').forEach((row) => {
        row.addEventListener('dragstart', () => { dragged = row; row.classList.add('opacity-40'); });
        row.addEventListener('dragend', async () => {
            row.classList.remove('opacity-40');
            const ids = [...list.querySelectorAll('[data-id]')].map((item) => item.dataset.id);
            await fetch(list.dataset.sortable, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    Accept: 'application/json',
                },
                body: JSON.stringify({ ids }),
            });
        });
        row.addEventListener('dragover', (dragEvent) => {
            dragEvent.preventDefault();
            if (!dragged || dragged === row) return;
            const rect = row.getBoundingClientRect();
            const after = dragEvent.clientY > rect.top + rect.height / 2;
            list.insertBefore(dragged, after ? row.nextSibling : row);
        });
    });
});

const dropzone = document.querySelector('[data-dropzone]');
if (dropzone) {
    const input = dropzone.querySelector('input[type="file"]');
    const label = dropzone.querySelector('[data-dropzone-label]');
    const editor = dropzone.querySelector('[data-image-editor]');
    const imageList = dropzone.querySelector('[data-image-list]');
    const editorCount = dropzone.querySelector('[data-editor-count]');
    const cropModal = document.querySelector('[data-crop-modal]');
    const cropImage = cropModal?.querySelector('[data-crop-image]');
    const cropStage = cropModal?.querySelector('[data-crop-stage]');
    const cropSelection = cropModal?.querySelector('[data-crop-selection]');
    let files = [];
    let previewUrls = [];
    let cropIndex = null;
    let cropRect = null;
    let cropStart = null;

    const syncInput = () => {
        const transfer = new DataTransfer();
        files.forEach((file) => transfer.items.add(file));
        input.files = transfer.files;
        if (label) {
            label.textContent = files.length ? `${files.length} file${files.length > 1 ? 's' : ''} selected` : 'Drop photographs here, or browse';
        }
    };

    const canvasFile = (canvas, source) => new Promise((resolve, reject) => {
        const type = ['image/jpeg', 'image/png', 'image/webp'].includes(source.type) ? source.type : 'image/jpeg';
        canvas.toBlob((blob) => {
            if (!blob) {
                reject(new Error('The photograph could not be edited.'));
                return;
            }

            resolve(new File([blob], source.name, { type, lastModified: Date.now() }));
        }, type, 0.92);
    });

    const formatFileSize = (bytes) => `${(bytes / (1024 * 1024)).toFixed(1)} MB`;

    const renderEditor = () => {
        previewUrls.forEach((url) => URL.revokeObjectURL(url));
        previewUrls = [];
        imageList.replaceChildren();
        editor.classList.toggle('hidden', files.length === 0);
        editorCount.textContent = files.length ? `${files.length} ready to upload` : '';

        files.forEach((file, index) => {
            const url = URL.createObjectURL(file);
            previewUrls.push(url);

            const card = document.createElement('article');
            card.className = 'overflow-hidden border border-beige bg-ivory';

            const image = document.createElement('img');
            image.src = url;
            image.alt = '';
            image.className = 'aspect-[4/3] w-full bg-beige object-cover';

            const details = document.createElement('div');
            details.className = 'space-y-3 p-3';

            const name = document.createElement('p');
            name.className = 'truncate text-xs font-semibold';
            name.textContent = file.name;

            const size = document.createElement('p');
            size.className = 'text-[0.68rem] text-muted';
            size.textContent = formatFileSize(file.size);

            const actions = document.createElement('div');
            actions.className = 'grid grid-cols-4 gap-1';

            [
                ['Crop', 'crop'],
                ['↶', 'rotate-left'],
                ['↷', 'rotate-right'],
                ['Delete', 'delete'],
            ].forEach(([text, action]) => {
                const button = document.createElement('button');
                button.type = 'button';
                button.dataset.imageAction = action;
                button.dataset.imageIndex = index;
                button.className = action === 'delete'
                    ? 'border border-red-200 px-1 py-2 text-[0.65rem] font-semibold text-red-700 transition hover:bg-red-50'
                    : 'border border-beige px-1 py-2 text-[0.65rem] font-semibold transition hover:border-gold hover:text-gold';
                button.textContent = text;
                button.setAttribute('aria-label', action === 'rotate-left' ? 'Rotate left' : action === 'rotate-right' ? 'Rotate right' : text);
                actions.append(button);
            });

            details.append(name, size, actions);
            card.append(image, details);
            imageList.append(card);
        });
    };

    const setFiles = (selectedFiles) => {
        const selectedImages = [...selectedFiles].filter((file) => file.type.startsWith('image/'));
        files = input.multiple ? selectedImages : selectedImages.slice(0, 1);
        syncInput();
        renderEditor();
    };

    const rotateFile = async (index, degrees, button) => {
        button.disabled = true;
        const source = files[index];
        const bitmap = await createImageBitmap(source);
        const canvas = document.createElement('canvas');
        const swapsSides = Math.abs(degrees) === 90;
        canvas.width = swapsSides ? bitmap.height : bitmap.width;
        canvas.height = swapsSides ? bitmap.width : bitmap.height;
        const context = canvas.getContext('2d');
        context.translate(canvas.width / 2, canvas.height / 2);
        context.rotate(degrees * Math.PI / 180);
        context.drawImage(bitmap, -bitmap.width / 2, -bitmap.height / 2);
        bitmap.close();
        files[index] = await canvasFile(canvas, source);
        syncInput();
        renderEditor();
    };

    const updateCropSelection = () => {
        if (!cropRect) {
            cropSelection.classList.add('hidden');
            return;
        }

        cropSelection.classList.remove('hidden');
        cropSelection.style.left = `${cropRect.x}px`;
        cropSelection.style.top = `${cropRect.y}px`;
        cropSelection.style.width = `${cropRect.width}px`;
        cropSelection.style.height = `${cropRect.height}px`;
    };

    const openCrop = (index) => {
        cropIndex = index;
        cropRect = null;
        cropImage.src = URL.createObjectURL(files[index]);
        cropModal.classList.remove('hidden');
        cropModal.classList.add('flex');
        document.body.classList.add('overflow-hidden');
        cropImage.onload = () => {
            const bounds = cropImage.getBoundingClientRect();
            cropRect = {
                x: bounds.width * 0.08,
                y: bounds.height * 0.08,
                width: bounds.width * 0.84,
                height: bounds.height * 0.84,
            };
            updateCropSelection();
        };
    };

    const closeCrop = () => {
        if (cropImage.src) URL.revokeObjectURL(cropImage.src);
        cropImage.removeAttribute('src');
        cropModal.classList.add('hidden');
        cropModal.classList.remove('flex');
        document.body.classList.remove('overflow-hidden');
        cropIndex = null;
        cropRect = null;
    };

    const loadExistingFile = async () => {
        if (files.length) return files[0];
        if (!dropzone.dataset.existingSource) return null;

        const response = await fetch(dropzone.dataset.existingSource, {
            headers: { Accept: 'image/*' },
        });

        if (!response.ok) {
            throw new Error('The current photograph could not be loaded.');
        }

        const blob = await response.blob();
        const fileName = dropzone.dataset.existingName || 'photograph.jpg';
        const extension = fileName.split('.').pop()?.toLowerCase();
        const type = extension === 'png' ? 'image/png' : extension === 'webp' ? 'image/webp' : 'image/jpeg';
        files = [new File([blob], fileName, { type, lastModified: Date.now() })];
        syncInput();
        renderEditor();

        return files[0];
    };

    dropzone.querySelectorAll('[data-edit-current]').forEach((button) => {
        button.addEventListener('click', async () => {
            button.disabled = true;

            try {
                const file = await loadExistingFile();
                if (!file) return;

                if (button.dataset.editCurrent === 'crop') {
                    openCrop(0);
                } else {
                    await rotateFile(0, button.dataset.editCurrent === 'rotate-left' ? -90 : 90, button);
                }
            } catch (error) {
                window.alert(error.message);
            } finally {
                button.disabled = false;
            }
        });
    });

    imageList?.addEventListener('click', async (event) => {
        const button = event.target.closest('[data-image-action]');
        if (!button) return;
        const index = Number(button.dataset.imageIndex);

        if (button.dataset.imageAction === 'delete') {
            files.splice(index, 1);
            syncInput();
            renderEditor();
            return;
        }

        if (button.dataset.imageAction === 'crop') {
            openCrop(index);
            return;
        }

        try {
            await rotateFile(index, button.dataset.imageAction === 'rotate-left' ? -90 : 90, button);
        } catch {
            button.disabled = false;
        }
    });

    cropStage?.addEventListener('pointerdown', (event) => {
        const bounds = cropImage.getBoundingClientRect();
        cropStart = {
            x: Math.max(0, Math.min(event.clientX - bounds.left, bounds.width)),
            y: Math.max(0, Math.min(event.clientY - bounds.top, bounds.height)),
        };
        cropStage.setPointerCapture(event.pointerId);
        cropRect = { x: cropStart.x, y: cropStart.y, width: 0, height: 0 };
        updateCropSelection();
    });

    cropStage?.addEventListener('pointermove', (event) => {
        if (!cropStart) return;
        const bounds = cropImage.getBoundingClientRect();
        const x = Math.max(0, Math.min(event.clientX - bounds.left, bounds.width));
        const y = Math.max(0, Math.min(event.clientY - bounds.top, bounds.height));
        cropRect = {
            x: Math.min(cropStart.x, x),
            y: Math.min(cropStart.y, y),
            width: Math.abs(x - cropStart.x),
            height: Math.abs(y - cropStart.y),
        };
        updateCropSelection();
    });

    cropStage?.addEventListener('pointerup', () => {
        cropStart = null;
    });

    cropModal?.querySelector('[data-crop-reset]')?.addEventListener('click', () => {
        const bounds = cropImage.getBoundingClientRect();
        cropRect = { x: 0, y: 0, width: bounds.width, height: bounds.height };
        updateCropSelection();
    });
    cropModal?.querySelector('[data-crop-close]')?.addEventListener('click', closeCrop);
    cropModal?.addEventListener('click', (event) => {
        if (event.target === cropModal) closeCrop();
    });
    cropModal?.querySelector('[data-crop-apply]')?.addEventListener('click', async (event) => {
        if (cropIndex === null || !cropRect || cropRect.width < 8 || cropRect.height < 8) return;
        const button = event.currentTarget;
        button.disabled = true;

        try {
            const source = files[cropIndex];
            const bitmap = await createImageBitmap(source);
            const bounds = cropImage.getBoundingClientRect();
            const sourceX = Math.round(cropRect.x * bitmap.width / bounds.width);
            const sourceY = Math.round(cropRect.y * bitmap.height / bounds.height);
            const sourceWidth = Math.max(1, Math.round(cropRect.width * bitmap.width / bounds.width));
            const sourceHeight = Math.max(1, Math.round(cropRect.height * bitmap.height / bounds.height));
            const canvas = document.createElement('canvas');
            canvas.width = sourceWidth;
            canvas.height = sourceHeight;
            canvas.getContext('2d').drawImage(bitmap, sourceX, sourceY, sourceWidth, sourceHeight, 0, 0, sourceWidth, sourceHeight);
            bitmap.close();
            files[cropIndex] = await canvasFile(canvas, source);
            syncInput();
            renderEditor();
            closeCrop();
        } finally {
            button.disabled = false;
        }
    });

    ['dragenter', 'dragover'].forEach((name) => dropzone.addEventListener(name, (dragEvent) => {
        dragEvent.preventDefault();
        dropzone.classList.add('border-gold');
    }));
    ['dragleave', 'drop'].forEach((name) => dropzone.addEventListener(name, (dragEvent) => {
        dragEvent.preventDefault();
        dropzone.classList.remove('border-gold');
    }));
    dropzone.addEventListener('drop', (dragEvent) => setFiles(dragEvent.dataTransfer.files));
    input?.addEventListener('change', () => setFiles(input.files));

    const form = dropzone.closest('form');
    const progress = document.querySelector('[data-upload-progress]');
    form?.addEventListener('submit', async (submitEvent) => {
        if (!input?.files?.length || !progress || form.dataset.enhanced === 'off') return;
        submitEvent.preventDefault();

        if (form.dataset.uploading === 'true') return;

        const maxUploadBytes = Number(input.dataset.maxUploadBytes || 0);
        const oversizedFile = files.find((file) => maxUploadBytes > 0 && file.size > maxUploadBytes);

        if (oversizedFile) {
            const maxUploadMb = Math.floor(maxUploadBytes / (1024 * 1024));
            progress.classList.remove('hidden');
            progress.querySelector('[data-upload-label]').textContent = `${oversizedFile.name} is larger than ${maxUploadMb} MB.`;
            return;
        }

        form.dataset.uploading = 'true';
        const originalTitle = new FormData(form).get('title');
        const submitButton = form.querySelector('button[type="submit"]');
        submitButton?.setAttribute('disabled', 'disabled');
        progress.classList.remove('hidden');

        const upload = (file, index) => new Promise((resolve, reject) => {
            const data = new FormData(form);
            data.delete('files[]');
            data.set('title', files.length > 1 ? `${originalTitle} ${index + 1}` : originalTitle);
            data.append('files[]', file);

            const request = new XMLHttpRequest();
            request.open(form.method, form.action);
            request.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            request.setRequestHeader('Accept', 'application/json');
            request.upload.onprogress = (progressEvent) => {
                if (!progressEvent.lengthComputable) return;
                const percent = Math.round(((index + (progressEvent.loaded / progressEvent.total)) / files.length) * 100);
                progress.querySelector('[data-upload-bar]').style.width = `${percent}%`;
                progress.querySelector('[data-upload-label]').textContent = `${percent}% uploaded (${index + 1} of ${files.length})`;
            };
            request.onload = () => {
                if (request.status >= 200 && request.status < 400) {
                    resolve();
                    return;
                }

                let message = request.status === 413
                    ? 'This photograph is larger than the server upload limit.'
                    : 'Upload could not be saved.';

                try {
                    const body = JSON.parse(request.responseText || '{}');
                    message = Object.values(body.errors || {}).flat()[0] || body.message || message;
                } catch {
                    if (request.status === 419) {
                        message = 'Your session expired. Refresh the page and try again.';
                    }
                }

                reject(new Error(message));
            };
            request.onerror = () => reject(new Error('The upload connection was interrupted. Try again.'));
            request.send(data);
        });

        try {
            for (const [index, file] of files.entries()) {
                await upload(file, index);
            }

            window.location = form.dataset.redirect || window.location.href;
        } catch (error) {
            progress.querySelector('[data-upload-label]').textContent = error.message;
            form.dataset.uploading = 'false';
            submitButton?.removeAttribute('disabled');
        }
    });
}

const top = document.querySelector('[data-back-to-top]');
if (top) {
    window.addEventListener('scroll', () => {
        top.classList.toggle('opacity-0', window.scrollY < 500);
        top.classList.toggle('pointer-events-none', window.scrollY < 500);
    }, { passive: true });
    top.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' }));
}

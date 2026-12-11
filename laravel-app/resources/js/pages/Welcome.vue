<script setup lang="ts">
import { computed, ref } from 'vue';
import { FormKit } from '@formkit/vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

type Project = {
    id: number;
    title: string;
    description: string;
    category: string;
    project_url: string | null;
    image: string | null;
};

defineProps<{ projects: Project[] }>();

const contactForm = useForm({ name: '', email: '', message: '' });
const contactName = computed({ get: () => contactForm.name, set: (value: string) => { contactForm.name = value; } });
const contactEmail = computed({ get: () => contactForm.email, set: (value: string) => { contactForm.email = value; } });
const contactMessage = computed({ get: () => contactForm.message, set: (value: string) => { contactForm.message = value; } });
const contactErrors = computed(() => Object.entries(contactForm.errors).map(([field, message]) => ({ field, message })));
const contactProcessing = computed(() => contactForm.processing);
const contactSuccess = ref('');

function sendContactMessage(): void {
    contactSuccess.value = '';
    contactForm.post('/contact', {
        preserveScroll: true,
        onSuccess: () => {
            contactForm.reset();
            contactSuccess.value = 'Thanks for reaching out. Your message has been sent.';
        },
    });
}

function projectImageUrl(image: string | null): string | null {
    if (!image) return null;
    return image.startsWith('projects/') ? `/storage/${image}` : `/${image}`;
}
</script>

<template>
    <Head title="Cyril A. Ranoco | Portfolio" />
    <div class="portfolio-site">
        <nav class="navbar" aria-label="Main navigation">
            <a href="#home" class="logo">cai.dev</a>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li><li><a href="#about">About</a></li><li><a href="#skills">Skills</a></li><li><a href="#projects">Projects</a></li><li><a href="#experience">Experience</a></li><li><a href="#contact">Contact</a></li>
            </ul>
            <Link v-if="$page.props.auth.user?.is_portfolio_owner" href="/manage/projects" class="owner-link">Manage</Link>
            <Link v-else-if="!$page.props.auth.user" href="/login" class="owner-link">Owner sign in</Link>
        </nav>

        <main class="main-container">
            <section id="home" class="hero-section">
                <div class="hero-image-wrapper"><div class="photo-glow"><img src="/images/profile.jpg" alt="Cyril A. Ranoco" class="profile-photo"></div><div class="availability-badge"><span class="sparkle">✦</span> Open to opportunities</div></div>
                <div class="hero-text"><p class="greeting">Hello, I'm</p><h1 class="full-name">Cyril A. Ranoco</h1><p class="tagline">“Made with curiosity, shaped with intent.”</p><div class="cta-group"><a href="#about" class="btn btn-primary">A little about me <span class="btn-icon">↓</span></a><a href="#projects" class="btn btn-secondary">View projects <span class="arrow">→</span></a></div></div>
            </section>

            <section id="about" class="about-section"><div class="about-container">
                <div class="about-photo-col"><div class="about-photo-card"><img src="/images/me.jpeg" alt="Cyril A. Ranoco" class="about-photo-img"></div><div class="about-photo-tag"><span class="tag-dot"></span><span>Butuan City, PH</span></div></div>
                <div class="about-content-col"><p class="about-eyebrow">About</p><h2 class="about-heading">A little about me</h2><p class="about-para">I'm Cyril, a 21-year-old fourth-year Information Systems student at Caraga State University. I'm passionate about web development, UI/UX design, and creating clean, meaningful digital experiences.</p><p class="about-para">I enjoy turning ideas into functional and visually engaging projects while exploring new technologies, design concepts, and creative ways to build for the web. Most of the work you'll find here reflects my creativity, projects, and growth as an aspiring web developer and designer.</p>
                    <div class="about-stats"><div class="stat-item"><span class="stat-value">4th</span><span class="stat-label">Year Level</span></div><div class="stat-item"><span class="stat-value">BSIS</span><span class="stat-label">Program</span></div><div class="stat-item"><span class="stat-value">2026</span><span class="stat-label">Graduating</span></div></div>
                    <div class="about-now"><span class="now-label">Currently</span><div class="now-pills"><span class="now-pill">☕ Drinking iced latte</span><span class="now-pill">📚 Learning React</span><span class="now-pill">🎨 Exploring Figma</span></div></div>
                </div>
            </div></section>

            <section id="skills" class="skills-section"><div class="skills-header"><p class="skills-eyebrow">What I work with</p><h2 class="skills-heading">Skills <span class="skills-accent">&amp;</span> Tools</h2></div>
                <div class="skills-simple-grid"><div v-for="skill in [{ name: 'HTML', category: 'Markup' }, { name: 'CSS', category: 'Styling' }, { name: 'JavaScript', category: 'Logic' }, { name: 'React', category: 'Framework' }, { name: 'Git & GitHub', category: 'Version Control' }, { name: 'Figma', category: 'UI Design' }, { name: 'Graphic Design', category: 'Visual / Creative' }]" :key="skill.name" class="skill-simple-item"><div class="skill-simple-icon"><span aria-hidden="true">✦</span></div><div class="skill-simple-text"><span class="skill-simple-name">{{ skill.name }}</span><span class="skill-simple-cat">{{ skill.category }}</span></div></div></div>
                <p class="skills-footer">Always learning · Currently exploring <span>TypeScript</span> &amp; <span>Next.js</span></p>
            </section>

            <section id="projects" class="projects-section"><div class="section-header"><p class="experience-eyebrow">Selected work</p><h2 class="section-title">Featured Projects</h2><p class="project-intro">A few things I've designed and built. New work appears here as I add it.</p></div>
                <div v-if="projects.length" class="project-cards"><article v-for="project in projects" :key="project.id" class="project-card"><img v-if="projectImageUrl(project.image)" :src="projectImageUrl(project.image) ?? ''" :alt="project.title" class="project-card-img" loading="lazy"><div v-else class="project-card-placeholder"><span>✦</span></div><div class="project-card-body"><p class="project-category">{{ project.category }}</p><h3 class="project-card-title">{{ project.title }}</h3><p class="project-card-desc">{{ project.description }}</p><a v-if="project.project_url" :href="project.project_url" class="btn btn-primary project-card-btn" target="_blank" rel="noopener noreferrer">View project <span class="arrow">↗</span></a><a v-else-if="project.title === 'BCWD Online Portal'" href="#bcwd-modal" class="btn btn-primary project-card-btn">View project <span class="arrow">→</span></a><a v-else-if="project.title === 'Graphic Design Collection'" href="#design-modal" class="btn btn-primary project-card-btn">View collection <span class="arrow">→</span></a></div></article></div>
                <p v-else class="empty-projects">Projects are being added. Please check back soon.</p>
            </section>

            <section id="experience" class="experience-section"><div class="section-header"><p class="experience-eyebrow">Background</p><h2 class="section-title">Education &amp; Experience</h2></div><div class="table-wrapper"><table class="experience-table"><caption class="visually-hidden">My education, training, and project experience</caption><thead><tr><th scope="col">Year</th><th scope="col">Title / Program</th><th scope="col">Institution / Organization</th><th scope="col">Location</th><th scope="col">Type</th></tr></thead><tbody>
                <tr><td>2022–2026</td><td>BS in Information Systems</td><td>Caraga State University</td><td>Butuan City, PH</td><td><span class="type-badge">Education</span></td></tr><tr><td>2020–2022</td><td>Senior High School — STEM Strand</td><td>Butuan City Comprehensive National High School</td><td>Butuan City, PH</td><td><span class="type-badge">Education</span></td></tr><tr><td>2016–2020</td><td>Junior High School</td><td>Butuan City Comprehensive National High School</td><td>Butuan City, PH</td><td><span class="type-badge">Education</span></td></tr><tr><td>2010–2016</td><td>Elementary</td><td>Sta. Cruz Elementary School</td><td>Butuan City, PH</td><td><span class="type-badge">Education</span></td></tr><tr><td>2025</td><td>UI/UX Design — BCWD Online Portal</td><td>Academic Project · Caraga State University</td><td>Butuan City, PH</td><td><span class="type-badge">Experience</span></td></tr><tr><td>2025</td><td>Graphic Design Collection — Branding &amp; Posters</td><td>Freelance / Personal Portfolio</td><td>Remote</td><td><span class="type-badge">Experience</span></td></tr><tr><td>2024</td><td>Web Development Fundamentals</td><td>Online Certification · freeCodeCamp</td><td>Online</td><td><span class="type-badge">Certification</span></td></tr>
            </tbody></table></div></section>

            <section id="contact" class="contact-section"><div class="section-header contact-header"><p class="contact-eyebrow">Contact</p><h2 class="section-title contact-title">Let's work together ✨</h2><p class="contact-intro">Have a project in mind, want to collaborate, or just want to say hi? I'd love to hear from you.</p></div><div class="contact-grid"><a class="contact-card" href="mailto:cyrilranoco@gmail.com"><div class="contact-icon">✉</div><div class="contact-card-body"><p class="contact-label">Email</p><p class="contact-value">cyrilranoco@gmail.com</p></div></a><div class="contact-card"><div class="contact-icon">⌖</div><div class="contact-card-body"><p class="contact-label">Location</p><p class="contact-value">Butuan City, PH</p></div><div class="contact-actions"><span class="status-dot"></span><span class="status-text">Available</span></div></div></div><div class="contact-form-wrap"><h3 class="contact-form-title">Send me a message</h3><p class="contact-form-note">Your message will be sent privately to the portfolio owner.</p><p v-if="contactSuccess" class="contact-success" role="status">{{ contactSuccess }}</p><FormKit type="form" :actions="false" @submit="sendContactMessage"><div class="contact-form-grid"><FormKit v-model="contactName" name="name" label="Your name" placeholder="Name" validation="required|length:1,100"/><FormKit v-model="contactEmail" name="email" type="email" label="Your email" placeholder="you@example.com" validation="required|email|length:1,254"/><div class="contact-form-full"><FormKit v-model="contactMessage" name="message" type="textarea" label="Message" placeholder="Write your message here..." :rows="5" validation="required|length:10,3000"/></div></div><div v-if="contactErrors.length" class="contact-errors" role="alert"><p v-for="error in contactErrors" :key="error.field">{{ error.message }}</p></div><button type="submit" class="btn btn-primary contact-submit" :disabled="contactProcessing">{{ contactProcessing ? 'Sending…' : 'Send message' }}</button></FormKit></div></section>
        </main>

        <div id="bcwd-modal" class="modal"><a href="#projects" class="modal-backdrop" aria-label="Close project gallery"></a><div class="modal-content"><a href="#projects" class="modal-close" aria-label="Close">✕</a><div class="gallery-header"><p class="gallery-eyebrow">UI/UX Design Project</p><h2 class="gallery-title">BCWD Online Portal</h2><p class="gallery-subtitle">A redesign for the Butuan City Water District, from sign in through news, service information, and e-bill registration.</p></div><div class="gallery-grid"><div v-for="screen in [{ image: 'bcwd-login.webp', label: 'Login' }, { image: 'bcwd-homepage.webp', label: 'Homepage' }, { image: 'bcwd-news.webp', label: 'News & Updates' }, { image: 'bcwd-announcement.webp', label: 'Announcements' }, { image: 'bcwd-registration.webp', label: 'Registration' }, { image: 'bcwd-history.webp', label: 'History' }]" :key="screen.image" class="gallery-item"><img :src="`/images/${screen.image}`" :alt="`BCWD ${screen.label} screen`" loading="lazy"><p class="gallery-caption">{{ screen.label }}</p></div></div><div class="gallery-tags"><span>Figma</span><span>UI/UX</span><span>Prototyping</span><span>Wireframing</span><span>User Research</span></div></div></div>

        <div id="design-modal" class="modal"><a href="#projects" class="modal-backdrop" aria-label="Close design gallery"></a><div class="modal-content"><a href="#projects" class="modal-close" aria-label="Close">✕</a><div class="gallery-header"><p class="gallery-eyebrow">Visual Design Collection</p><h2 class="gallery-title">Graphic Design Collection</h2><p class="gallery-subtitle">Cosmetic brand layouts, food and beverage posters, and editorial pieces exploring typography, color, and composition.</p></div><div class="gallery-grid"><div v-for="art in [{ image: 'blush.png', label: 'Blush — Cosmetic Brand' }, { image: 'rhode.png', label: 'Rhode' }, { image: 'eyeshadow.png', label: 'Eyeshadow' }, { image: 'design1.jpg', label: 'Design 1' }, { image: 'design2.jpg', label: 'Design 2' }, { image: 'c1.jpg', label: 'Creative 1' }, { image: 'c2.jpg', label: 'Creative 2' }, { image: 'f1.jpg', label: 'Feature 1' }, { image: 'f2.jpg', label: 'Feature 2' }]" :key="art.image" class="gallery-item"><img :src="`/images/${art.image}`" :alt="art.label" loading="lazy"><p class="gallery-caption">{{ art.label }}</p></div></div><div class="gallery-tags"><span>Photoshop</span><span>Illustrator</span><span>Branding</span><span>Poster</span><span>Editorial</span></div></div></div>

        <footer class="footer"><p>© 2026 · All rights reserved</p></footer>
    </div>
</template>

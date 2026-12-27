<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ config('portfolio.bio') }}">
    <title>{{ config('portfolio.name') }} — {{ config('portfolio.role') }}</title>

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
</head>
<body>
    <div class="scroll-progress" data-scroll-progress aria-hidden="true"></div>
    <div class="cursor-glow" data-cursor-glow aria-hidden="true"></div>
    <a class="skip-link" href="#main-content">Skip to content</a>

    <header class="site-header" data-header>
        <div class="container nav-wrap">
            <a class="brand" href="#home" aria-label="{{ config('portfolio.name') }} home">
                <span class="brand-mark">P</span>
                <span>{{ config('portfolio.name') }}</span>
            </a>

            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" data-menu-toggle>
                <span class="sr-only">Toggle navigation</span>
                <span></span><span></span>
            </button>

            <nav class="primary-nav" id="primary-nav" aria-label="Primary navigation" data-nav>
                <a href="#about">About</a>
                <a href="#work">Work</a>
                <a href="#experience">Experience</a>
                <a href="#contact">Contact</a>
            </nav>

            <button class="theme-toggle" type="button" aria-label="Toggle color theme" data-theme-toggle>
                <svg class="sun-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.64 5.64l1.42 1.42M16.94 16.94l1.42 1.42M18.36 5.64l-1.42 1.42M7.06 16.94l-1.42 1.42M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z"/>
                </svg>
                <svg class="moon-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M20.4 15.2A8.5 8.5 0 0 1 8.8 3.6 8.5 8.5 0 1 0 20.4 15.2Z"/>
                </svg>
            </button>
        </div>
    </header>

    <main id="main-content">
        <section class="hero section" id="home">
            <div class="container hero-grid">
                <div class="hero-copy reveal">
                    <p class="eyebrow"><span></span> {{ config('portfolio.availability') }}</p>
                    <h1>Hi, I'm <span>{{ config('portfolio.name') }}</span></h1>
                    <p class="hero-role">{{ config('portfolio.role') }}</p>
                    <p class="hero-intro">{{ config('portfolio.summary') }}</p>
                    <div class="hero-actions">
                        <a class="button button-primary" href="#work">View my projects <span aria-hidden="true">↘</span></a>
                        <a class="button button-secondary" href="#contact">Contact me</a>
                    </div>
                </div>

                <div class="hero-visual reveal">
                    <div class="portrait-card" data-portrait>
                        <div class="portrait-grid"></div>
                        <img class="portrait-photo" src="{{ asset('images/vishal-profile.jpg') }}" alt="{{ config('portfolio.name') }}">
                        <span class="portrait-shine"></span>
                    </div>
                </div>
            </div>

            <div class="container hero-footer reveal">
                <p>Scroll to explore</p>
                <span></span>
                <p>{{ config('portfolio.location') }}</p>
            </div>
        </section>

        <section class="section about" id="about">
            <div class="container">
                <div class="section-heading reveal">
                    <p class="section-index">01 / About</p>
                    <h2>Backend development<br><em>built around real products.</em></h2>
                </div>

                <div class="about-grid">
                    <div class="about-copy reveal">
                        <p class="lead">{{ config('portfolio.bio') }}</p>
                        <p>I work across the full backend lifecycle—from understanding the requirement and designing the database to building APIs, integrating services, testing, and supporting the application in production.</p>
                        <a class="text-link" href="#contact">Get in touch <span aria-hidden="true">→</span></a>
                    </div>

                    <div class="skills-panel reveal">
                        <p>Technical skills</p>
                        <div class="skill-list">
                            @foreach (config('portfolio.skills') as $skill)
                                <span>{{ $skill }}</span>
                            @endforeach
                        </div>
                        <div class="education">
                            <p>Education</p>
                            <strong>{{ config('portfolio.education.degree') }}</strong>
                            <span>{{ config('portfolio.education.institution') }}</span>
                            <span>{{ config('portfolio.education.period') }} · {{ config('portfolio.education.grade') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section work" id="work">
            <div class="container">
                <div class="section-heading split reveal">
                    <div>
                        <p class="section-index">02 / Selected work</p>
                        <h2>Selected<br><em>backend projects.</em></h2>
                    </div>
                    <p>A selection of applications I have built, covering support, AI, server management, team workflows, and customer billing.</p>
                </div>

                <div class="project-grid">
                    @foreach (config('portfolio.projects') as $project)
                        <article class="project-card reveal">
                            <div class="project-meta">
                                <p>{{ $project['category'] }}</p>
                                <h3>{{ $project['title'] }}</h3>
                                <p>{{ $project['description'] }}</p>
                                <div class="tag-list">
                                    @foreach ($project['tags'] as $tag)
                                        <span>{{ $tag }}</span>
                                    @endforeach
                                </div>
                                @if (! empty($project['link']))
                                    <a class="text-link" href="{{ $project['link'] }}" target="_blank" rel="noopener noreferrer">
                                        View on GitHub <span aria-hidden="true">↗</span>
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section experience" id="experience">
            <div class="container experience-grid">
                <div class="section-heading reveal">
                    <p class="section-index">03 / Experience</p>
                    <h2>My professional<br><em>journey.</em></h2>
                </div>

                <div class="timeline reveal">
                    @foreach (config('portfolio.experience') as $position)
                        <article>
                            <div><span>{{ $position['period'] }}</span></div>
                            <h3>{{ $position['role'] }}</h3>
                            <p>{{ $position['company'] }} · {{ $position['description'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="section contact" id="contact">
            <div class="container contact-card reveal">
                <div>
                    <p class="section-index">04 / Contact</p>
                    <h2>Get in touch<br><em>and connect.</em></h2>
                </div>
                <div class="contact-actions">
                    <a href="mailto:{{ config('portfolio.email') }}">
                        <span>Email</span>
                        {{ config('portfolio.email') }}
                    </a>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', config('portfolio.phone')) }}">
                        <span>Phone</span>
                        {{ config('portfolio.phone') }}
                    </a>
                    <a href="{{ config('portfolio.linkedin') }}" target="_blank" rel="noopener noreferrer">
                        <span>LinkedIn</span>
                        <svg class="linkedin-icon" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.45 20.45h-3.56v-5.57c0-1.33-.03-3.04-1.85-3.04-1.85 0-2.14 1.45-2.14 2.94v5.67H9.34V9h3.41v1.56h.05c.48-.9 1.64-1.85 3.37-1.85 3.6 0 4.27 2.37 4.27 5.46v6.28ZM5.32 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12Zm1.78 13.02H3.54V9h3.56v11.45ZM22.22 0H1.77C.79 0 0 .77 0 1.73v20.54C0 23.23.79 24 1.77 24h20.45c.98 0 1.78-.77 1.78-1.73V1.73C24 .77 23.2 0 22.22 0Z"/>
                        </svg>
                        <span class="social-link-label">Open LinkedIn profile <b aria-hidden="true">↗</b></span>
                    </a>
                </div>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container">
            <p>© <span data-year></span> {{ config('portfolio.name') }}</p>
            <p>Built with Laravel and care.</p>
            <a href="#home">Back to top ↑</a>
        </div>
    </footer>
</body>
</html>

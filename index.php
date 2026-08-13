<?php
$heroLogos = [
    '/assets/images/intro/logo1a.png',
    '/assets/images/intro/logo1b.png',
    '/assets/images/intro/logo1c.png',
    '/assets/images/intro/logo2a.png',
    '/assets/images/intro/logo2b.png',
    '/assets/images/intro/logo2c.png',
];

$teasers = [
    'Some worlds are discovered. Others are remembered.',
    'Every image hides the beginning of another story.',
    'Reality is only one possible setting.',
    'Some doors open only when a story begins.',
    'There are worlds that exist only while someone is dreaming.',
    'A single scene can be the entrance to somewhere impossible.',
];

$socials = [
    [
        'label' => 'X / Twitter',
        'handle' => '@yumegatari_cz',
        'url' => 'https://x.com/yumegatari_cz',
        'mark' => 'X',
    ],
    // Add future accounts here, for example:
    // ['label' => 'Bluesky', 'handle' => '@yumegatari.example', 'url' => 'https://bsky.app/...', 'mark' => 'B'],
];

$hero = $heroLogos[array_rand($heroLogos)];
$teaser = $teasers[array_rand($teasers)];

$galleryDir = __DIR__ . '/gallery';
$galleryItems = [];

if (is_dir($galleryDir)) {
    foreach (new DirectoryIterator($galleryDir) as $file) {
        if ($file->isDot() || !$file->isFile()) {
            continue;
        }

        $extension = strtolower($file->getExtension());
        if (!in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'gif', 'avif'], true)) {
            continue;
        }

        $galleryItems[] = [
            'name' => $file->getFilename(),
            'mtime' => $file->getMTime(),
        ];
    }
}

usort($galleryItems, static fn (array $a, array $b): int => $b['mtime'] <=> $a['mtime']);

function galleryUrl(string $filename): string
{
    return '/gallery/' . rawurlencode($filename);
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0b0713">
    <meta name="description" content="Yumegatari — illustrated stories, visual novels, science fiction, mystery and journeys into worlds that should not exist.">
    <title>Yumegatari — Stories from worlds that should not exist</title>
    <link rel="icon" href="/favicon.ico" sizes="any">
    <link rel="stylesheet" href="/assets/css/placeholder.css?v=1">
</head>
<body>
<header class="site-header" data-header>
    <a class="brand" href="#top" aria-label="Yumegatari home">
        <span class="brand-mark" aria-hidden="true">夢</span>
        <span>Yumegatari</span>
    </a>
    <nav class="site-nav" aria-label="Main navigation">
        <a href="#stories">Stories</a>
        <a href="#gallery">Gallery</a>
        <a href="#follow">Follow</a>
    </nav>
</header>

<main id="top">
    <section class="hero" style="--hero-image: url('<?= htmlspecialchars($hero, ENT_QUOTES, 'UTF-8') ?>');">
        <div class="hero-backdrop" aria-hidden="true"></div>
        <div class="hero-shade" aria-hidden="true"></div>
        <div class="hero-content">
            <p class="eyebrow">YUMEGATARI</p>
            <h1>Stories from worlds<br>that should not exist.</h1>
            <p class="hero-lead">A small storytelling project combining original stories, anime-inspired characters, science fiction, mystery and illustrated adventures.</p>
            <p class="hero-teaser"><?= htmlspecialchars($teaser, ENT_QUOTES, 'UTF-8') ?></p>
            <div class="hero-actions">
                <a class="button button-primary" href="#stories">Discover the project</a>
                <a class="button button-ghost" href="#gallery">View gallery</a>
            </div>
        </div>
        <a class="scroll-cue" href="#stories" aria-label="Continue to stories"><span></span></a>
    </section>

    <section class="section section-stories" id="stories">
        <div class="section-heading">
            <p class="section-kicker">Stories</p>
            <h2>The first journey is already taking shape.</h2>
        </div>
        <div class="story-teaser">
            <div class="story-symbol" aria-hidden="true">夢</div>
            <div>
                <p class="story-status">The first illustrated story is currently in preparation.</p>
                <p>Something between a visual novel, an illustrated story and a journey into worlds that were never meant to exist.</p>
                <p class="muted">More will be revealed soon.</p>
            </div>
        </div>
    </section>

    <section class="section section-gallery" id="gallery">
        <div class="section-heading section-heading-wide">
            <div>
                <p class="section-kicker">Gallery</p>
                <h2>Fragments from worlds in progress.</h2>
            </div>
            <?php if ($galleryItems): ?>
                <p class="section-note">New images appear here as the project grows.</p>
            <?php endif; ?>
        </div>

        <?php if ($galleryItems): ?>
            <div class="gallery-grid">
                <?php foreach ($galleryItems as $index => $item): ?>
                    <?php $url = galleryUrl($item['name']); ?>
                    <button class="gallery-item" type="button" data-gallery-open="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>" aria-label="Open gallery image <?= $index + 1 ?>">
                        <img src="<?= htmlspecialchars($url, ENT_QUOTES, 'UTF-8') ?>" alt="Yumegatari gallery artwork" loading="lazy" decoding="async">
                    </button>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="gallery-empty">
                <span aria-hidden="true">✦</span>
                <p>The first glimpses will appear here soon.</p>
            </div>
        <?php endif; ?>
    </section>

    <section class="section section-meta">
        <div class="meta-card">
            <p class="section-kicker">Languages</p>
            <h2>Stories are planned in</h2>
            <div class="languages" aria-label="Planned languages">
                <span><span class="flag" aria-hidden="true">🇨🇿</span> Czech</span>
                <span><span class="flag" aria-hidden="true">🇬🇧</span> English</span>
                <span><span class="flag" aria-hidden="true">🇯🇵</span> 日本語</span>
            </div>
        </div>

        <div class="meta-card" id="follow">
            <p class="section-kicker">Follow</p>
            <h2>Follow the journey</h2>
            <p>New artwork, experiments and glimpses from the worlds of Yumegatari.</p>
            <div class="social-links">
                <?php foreach ($socials as $social): ?>
                    <a class="social-link" href="<?= htmlspecialchars($social['url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer">
                        <span class="social-mark" aria-hidden="true"><?= htmlspecialchars($social['mark'], ENT_QUOTES, 'UTF-8') ?></span>
                        <span>
                            <strong><?= htmlspecialchars($social['label'], ENT_QUOTES, 'UTF-8') ?></strong>
                            <small><?= htmlspecialchars($social['handle'], ENT_QUOTES, 'UTF-8') ?></small>
                        </span>
                        <span class="social-arrow" aria-hidden="true">↗</span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <span class="footer-mark" aria-hidden="true">夢</span>
    <div>
        <strong>Yumegatari</strong>
        <p>Dreams, stories and worlds in progress.</p>
    </div>
    <span class="copyright">© <?= date('Y') ?></span>
</footer>

<div class="lightbox" data-lightbox hidden>
    <button class="lightbox-close" type="button" data-lightbox-close aria-label="Close image">×</button>
    <button class="lightbox-backdrop" type="button" data-lightbox-close aria-label="Close image"></button>
    <figure class="lightbox-content">
        <img src="" alt="Yumegatari gallery artwork" data-lightbox-image>
    </figure>
</div>

<script src="/assets/js/placeholder.js?v=1" defer></script>
</body>
</html>

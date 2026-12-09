<?php
$data = $args['data'];
$file = $data['file'];
?>

<section data-module="legal_text"<?php if (!$file): ?> class="legal_text--no-media"<?php endif; ?>>
    <div class="legal-info">
        <?php if ($data['illustration']): ?>
            <img class="illustration" src="<?= esc_url($data['illustration']['src']) ?>" alt="<?= esc_attr($data['illustration']['alt']) ?>">
        <?php endif; ?>
        <h1 class="title"><?= esc_html($data['title']) ?></h1>
        <?php if (!empty($data['lead'])): ?>
            <p class="lead"><?= esc_html($data['lead']) ?></p>
        <?php endif; ?>
        <div class="text">
            <?= wpautop($data['rich_text']) ?>
        </div>
    </div>
    <?php if ($file): ?>
        <div class="media">
            <?php if (str_starts_with($file['type'], 'video/')): ?>
                <video controls preload="metadata">
                    <source
                        src="<?= esc_url(set_url_scheme($file['src'])) ?>"
                        type="<?= esc_attr($file['type']) ?>"
                    >
                    Dein Browser unterstützt dieses Videoformat nicht.
                </video>
            <?php else: ?>
                <img
                    src="<?= esc_url(set_url_scheme($file['src'])) ?>"
                    alt="<?= esc_attr($file['alt']) ?>"
                >
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>

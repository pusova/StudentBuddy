<?php

/** @var \App\Models\Post $post */
/** @var Framework\Support\LinkGenerator $link */
?>

<div class="app-container">
    <main class="app-main">
        <h1 class="form-main-title"><?= $post->getId() ? 'Upraviť príspevok' : 'Nový príspevok' ?></h1>

        <?php if (!empty($errors)) : ?>
            <div style="background:#fee2e2; color:#991b1b; padding:12px 16px; border-radius:6px; margin-bottom:16px;">
                <ul style="margin-left:18px;">
                    <?php foreach ($errors as $error) : ?>
                        <li><?= e($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <?php
            $datePlannedTs = $post->getDatePlanned() ? strtotime($post->getDatePlanned()) : false;
            $datePlannedValue = $datePlannedTs ? date('Y-m-d\TH:i', $datePlannedTs) : '';
        ?>
        

        <form method="post" action="<?= $link->url('post.save') ?>" class="post-form">

            <!-- Skryté ID pre rozlíšenie editácie -->
            <input type="hidden" name="id" value="<?= $post->getId() ?>">

            <!-- Kategória -->
            <?php $categories = \App\Models\Category::getAll(null, [], 'id ASC'); ?>
            <div class="form-group">
                <label for="category_id" class="form-label">Kategória</label>
                <select class="form-input" name="category_id" id="category_id" required>
                    <?php foreach ($categories as $cat) : ?>
                        <option value="<?= (int) $cat->getId() ?>" <?= $post->getCategoryId() === (int) $cat->getId() ? 'selected' : '' ?>>
                            <?= e($cat->getDisplayLabel()) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <!-- Nadpis / Názov -->
            <div class="form-group">
                <label for="title" class="form-label">Názov príspevku</label>
                <input type="text" class="form-input" name="title" id="title" maxlength="150" value="<?= e($post->getTitle()) ?>" required>
            </div>

            <!-- Popis -->
            <div class="form-group">
                <label for="description" class="form-label">Popis</label>
                <textarea class="form-input form-textarea" name="description" id="description" rows="4" required><?= e($post->getDescription()) ?></textarea>
            </div>

            <!-- Lokalita -->
            <div class="form-group">
                <label for="location" class="form-label">Lokalita</label>
                <input type="text" class="form-input" name="location" id="location" maxlength="100" value="<?= e($post->getLocation()) ?>" required>
            </div>

            <!-- Plánovaný dátum a čas -->
            <div class="form-group">
                <label for="date_planned" class="form-label">Plánovaný dátum a čas</label>
                <input type="datetime-local" class="form-input" name="date_planned" id="date_planned" value="<?= e($datePlannedValue) ?>" required>
            </div>

            <!-- Kapacita / Voľné miesta -->
            <div class="form-group">
                <label for="capacity" class="form-label">Kapacita (voľné miesta)</label>
                <input type="number" min="0" step="1" class="form-input" name="capacity" id="capacity" value="<?= e($post->getCapacity()) ?>">
            </div>

            <!-- Cesta k fotke / Placeholder -->
            <div class="form-group">
                <label for="photo_path" class="form-label">URL obrázka (nepovinné)</label>
                <input type="text" class="form-input" name="photo_path" id="photo_path" value="<?= e($post->getPhotoPath()) ?>">
            </div>

            <!-- Cena -->
            <div class="form-group">
                <label for="price" class="form-label">Cena (nepovinné)</label>
                <input type="number" min="0" step="0.01" class="form-input" name="price" id="price" value="<?= e($post->getPrice()) ?>">
            </div>

            <button type="submit" class="form-submit-btn">Uložiť príspevok</button>
        </form>
    </main>
</div>
<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\User $profileUser */
/** @var string[] $errors */
/** @var bool $success */

use App\Models\User;

?>

<div class="app-container">
    <main class="app-main">
        <h1 class="form-main-title">Môj profil</h1>

        <form method="post" action="<?= $link->url('profile.save') ?>" enctype="multipart/form-data" class="post-form">
            <?php if (!empty($success)) : ?>
                <div class="alert alert-success">
                    Profil bol úspešne uložený.
                </div>
            <?php endif; ?>

            <?php if (!empty($errors)) : ?>
                <div class="alert alert-error">
                    <ul>
                        <?php foreach ($errors as $error) : ?>
                            <li><?= e($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="form-group profile-pic-row">
                <div class="user-avatar user-avatar-lg">
                    <?php if ($profileUser->getProfilePicPath()) : ?>
                        <img src="<?= e($profileUser->getProfilePicPath()) ?>" alt="Profilovka" class="avatar-img">
                    <?php else : ?>
                        <?= e($profileUser->getInitials()) ?>
                    <?php endif; ?>
                </div>
                <div class="flex-1">
                    <label for="profile_pic" class="form-label">Profilová fotka (1:1)</label>
                    <div class="file-input-row">
                        <input type="file" name="profile_pic" id="profile_pic" accept="image/*"
                               data-ratio="1" data-ratio-label="1:1 (štvorec)" class="form-input">
                        <button type="button" class="btn-clear-file is-hidden" title="Zrušiť výber súboru">×</button>
                    </div>
                    <?php if ($profileUser->getProfilePicPath()) : ?>
                        <label class="checkbox-inline">
                            <input type="checkbox" name="remove_profile_pic" value="1">
                            Odstrániť aktuálnu profilovku
                        </label>
                    <?php endif; ?>
                </div>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">E-mail</label>
                <input type="email" id="email" class="form-input" value="<?= e($profileUser->getEmail()) ?>" disabled>
            </div>

            <div class="form-group">
                <label for="name" class="form-label">Meno</label>
                <input type="text" name="name" id="name" class="form-input" maxlength="100" value="<?= e($profileUser->getName()) ?>" required>
            </div>

            <div class="form-group">
                <label for="surname" class="form-label">Priezvisko</label>
                <input type="text" name="surname" id="surname" class="form-input" maxlength="100" value="<?= e($profileUser->getSurname()) ?>" required>
            </div>

            <div class="form-group">
                <label for="faculty" class="form-label">Fakulta (nepovinné)</label>
                <select name="faculty" id="faculty" class="form-input">
                    <option value="" <?= !$profileUser->getFaculty() ? 'selected' : '' ?>></option>
                    <?php foreach (User::FACULTIES as $fac) : ?>
                        <option value="<?= e($fac) ?>" <?= $profileUser->getFaculty() === $fac ? 'selected' : '' ?>>
                            <?= e($fac) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="dorm" class="form-label">Internát (nepovinné)</label>
                <select name="dorm" id="dorm" class="form-input">
                    <option value="" <?= !$profileUser->getDorm() ? 'selected' : '' ?>></option>
                    <?php foreach (User::DORMS as $dormOption) : ?>
                        <option value="<?= e($dormOption) ?>" <?= $profileUser->getDorm() === $dormOption ? 'selected' : '' ?>>
                            <?= e($dormOption) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="gender" class="form-label">Pohlavie (nepovinné)</label>
                <select name="gender" id="gender" class="form-input">
                    <option value="" <?= !$profileUser->getGender() ? 'selected' : '' ?>></option>
                    <?php foreach (User::GENDERS as $genderOption) : ?>
                        <option value="<?= e($genderOption) ?>" <?= $profileUser->getGender() === $genderOption ? 'selected' : '' ?>>
                            <?= e($genderOption) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="socials" class="form-label">Kontakt / Sociálne siete (napr. IG: @meno)</label>
                <input type="text" name="socials" id="socials" class="form-input" value="<?= e($profileUser->getSocials()) ?>">
            </div>

            <div class="form-group">
                <label for="new_password" class="form-label">Nové heslo (vyplň len ak ho chceš zmeniť, min. 6 znakov)</label>
                <input type="password" name="new_password" id="new_password" class="form-input" minlength="6">
            </div>

            <button type="submit" class="form-submit-btn">Uložiť profil</button>
        </form>
    </main>
</div>
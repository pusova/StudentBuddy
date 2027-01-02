<?php

/** @var \Framework\Support\LinkGenerator $link */
/** @var \App\Models\Report[] $reports */
/** @var \App\Models\User[] $users */
/** @var int $postsCount */
/** @var int $currentAdminId */
?>

<div class="app-container">
    <main class="app-main">
        <section class="hero-section">
            <h2>Admin panel</h2>
            <p>Správa nahlásených príspevkov a používateľských účtov.</p>
        </section>

        <div class="admin-stats">
            <div class="admin-stat-card">
                <span class="admin-stat-num"><?= count($reports) ?></span>
                <span class="admin-stat-label">Nahlásenia</span>
            </div>
            <div class="admin-stat-card">
                <span class="admin-stat-num"><?= (int) $postsCount ?></span>
                <span class="admin-stat-label">Príspevky</span>
            </div>
            <div class="admin-stat-card">
                <span class="admin-stat-num"><?= count($users) ?></span>
                <span class="admin-stat-label">Používatelia</span>
            </div>
        </div>

        <section class="admin-section">
            <h3 class="section-subtitle">Nahlásené príspevky</h3>
            <?php if (!empty($reports)) : ?>
                <div class="admin-table-wrap">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nahlásil</th>
                                <th>Príspevok</th>
                                <th>Dôvod</th>
                                <th>Stav</th>
                                <th>Akcie</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reports as $report) : ?>
                                <?php
                                $reporter = $report->reporter();
                                $rPost = $report->reportedPost();
                                ?>
                                <tr>
                                    <td>#<?= (int) $report->getId() ?></td>
                                    <td><?= e($reporter ? $reporter->getShortName() : ('User #' . $report->getUserId())) ?></td>
                                    <td>
                                        <?php if ($rPost) : ?>
                                            <a href="<?= $link->url('post.detail', ['id' => $rPost->getId()]) ?>">
                                                <?= e($rPost->getTitle()) ?>
                                            </a>
                                        <?php else : ?>
                                            <span>Príspevok odstránený</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($report->getReason()) ?></td>
                                    <td><span class="tag"><?= e($report->getStatus() ?? 'pending') ?></span></td>
                                    <td class="admin-actions-cell">
                                        <?php if ($rPost) : ?>
                                            <form method="post" action="<?= $link->url('admin.deleteReportedPost') ?>">
                                                <input type="hidden" name="report_id" value="<?= (int) $report->getId() ?>">
                                                <button type="submit" class="filter-button text-danger"
                                                        onclick="return confirm('Naozaj zmazať nahlásený príspevok?');">
                                                    Zmazať príspevok
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                        <?php if ($report->getStatus() === 'pending') : ?>
                                            <form method="post" action="<?= $link->url('admin.dismissReport') ?>">
                                                <input type="hidden" name="id" value="<?= (int) $report->getId() ?>">
                                                <button type="submit" class="filter-button">Zamietnuť</button>
                                            </form>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else : ?>
                <p class="empty-msg">Žiadne nahlásenia.</p>
            <?php endif; ?>
        </section>

        <section class="admin-section">
            <h3 class="section-subtitle">Používatelia</h3>
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Meno</th>
                            <th>E-mail</th>
                            <th>Fakulta</th>
                            <th>Rola</th>
                            <th>Akcie</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($users as $u) : ?>
                            <tr>
                                <td>#<?= (int) $u->getId() ?></td>
                                <td>
                                    <a href="<?= $link->url('profile.show', ['id' => $u->getId()]) ?>">
                                        <?= e($u->getFullName()) ?>
                                    </a>
                                </td>
                                <td><?= e($u->getEmail()) ?></td>
                                <td><?= e($u->getFaculty() ?? '-') ?></td>
                                <td><span class="tag"><?= e($u->getRole()) ?></span></td>
                                <td class="admin-actions-cell">
                                    <?php if ((int) $u->getId() !== $currentAdminId) : ?>
                                        <form method="post" action="<?= $link->url('admin.toggleRole') ?>">
                                            <input type="hidden" name="id" value="<?= (int) $u->getId() ?>">
                                            <button type="submit" class="filter-button">
                                                <?= $u->isAdmin() ? 'Zmeniť na user' : 'Urobiť admina' ?>
                                            </button>
                                        </form>
                                        <form method="post" action="<?= $link->url('admin.deleteUser') ?>">
                                            <input type="hidden" name="id" value="<?= (int) $u->getId() ?>">
                                            <button type="submit" class="filter-button text-danger"
                                                    onclick="return confirm('Naozaj zmazať tohto používateľa aj s jeho príspevkami?');">
                                                Zmazať
                                            </button>
                                        </form>
                                    <?php else : ?>
                                        <span class="empty-msg">Aktuálny účet</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</div>
<?php
use CodeIgniter\Pager\PagerRenderer;

/**
 * @var PagerRenderer $pager
 */
$pager->setSurroundCount(2);
?>

<nav aria-label="<?= lang('Pager.pageNavigation') ?>">
    <ul class="pagination pagination-sm justify-content-center m-0">
        <?php if ($pager->hasPrevious()) : ?>
            <li class="page-item">
                <a class="page-link rounded-circle"
                    href="<?= $pager->getPrevious() ?>"
                    aria-label="<?= lang('Pager.previous') ?>"
                    style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                    <span aria-hidden="true">&lt;</span>
                </a>
            </li>
        <?php endif ?>

        <?php foreach ($pager->links() as $link) : ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                <a class="page-link rounded-circle"
                    href="<?= $link['uri'] ?>"
                    style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach ?>

        <?php if ($pager->hasNext()) : ?>
            <li class="page-item">
                <a class="page-link rounded-circle"
                    href="<?= $pager->getNext() ?>"
                    aria-label="<?= lang('Pager.next') ?>"
                    style="width: 34px; height: 34px; display: inline-flex; align-items: center; justify-content: center; font-size: 0.9rem;">
                    <span aria-hidden="true">&gt;</span>
                </a>
            </li>
        <?php endif ?>
    </ul>
</nav>


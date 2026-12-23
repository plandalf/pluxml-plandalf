<?php

use PlxPlandalfTools\Markup;

defined('PLX_ADMIN') or exit;
$field = function ($kinds, $key, $label, $values = null, $initial = '') {
    echo '<div data-for="' . $kinds . '" style="margin:0 0 .8em"><label style="display:block">' . $this->t($label) . '<br>';
    if ($values) {
        echo '<select data-field="' . $key . '">';
        foreach ($values as $id => $_) {
            echo '<option value="' . $id . '">' . $this->t($id ?: 'default') . '</option>';
        }
        echo '</select>';
    } else {
        echo '<input type="text" style="width:100%;max-width:36em" data-field="' . $key . '" value="' . plxUtils::strCheck($initial) . '">';
    }
    echo '</label></div>';
};
?>
<details id="plx-plandalf">
<summary>Plandalf</summary>
<?php
$field('checkout embed timer', 'type', 'type', ['checkout'=>1,'embed'=>1,'timer'=>1]);
foreach (['checkout','embed','timer'] as $kind) {
    echo '<p data-for="' . $kind . '">' . $this->t('desc_' . $kind) . '</p>';
}
$field('checkout embed', 'link', 'link');
$field('timer', 'timer', 'slug');
$field('checkout', 'label', 'label', null, $this->getLang('buy'));
$field('checkout', 'frame', 'open', Markup::OPEN);
$field('timer', 'frame', 'show', Markup::SHOW);
$field('checkout', 'size', 'size', Markup::SIZE);
$field('checkout', 'align', 'align', Markup::ALIGN);
$field('checkout', 'class', 'class', null, 'plandalf-buy');
echo '<small data-for="checkout">' . $this->t('optional') . '</small>';
$field('checkout', 'timer', 'slug');
echo '<p data-for="checkout timer">' . $this->t('help') . '</p>';
$field('checkout embed', 'mode', 'mode', [''=>''] + Markup::MODES);
?>
<p data-for="checkout embed"><?= $this->t('hint') ?></p>
<button type="button"><?= $this->t('insert') ?></button>
<p role="alert" hidden><?= $this->t('invalid') ?></p>
</details>
<script src="<?= plxUtils::strCheck(PLX_PLUGINS) ?>plxPlandalf/editor.js"></script>

<?php

use PlxPlandalfTools\Markup;

defined('PLX_ADMIN') or exit;
$plxAdmin->checkProfil(PROFIL_ADMIN);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_string($_POST['token'] ?? null) || !isset($_SESSION['formtoken'][$_POST['token']])) {
        exit('Invalid token');
    }
    plxToken::validateFormToken($_POST);
    $host = is_string($_POST['host'] ?? null) ? strtolower(trim($_POST['host'])) : '';
    $mode = $_POST['mode'] ?? '';
    if (Markup::host($host) && is_string($mode) && isset(Markup::MODES[$mode])) {
        $plxPlugin->setParam('host', $host, 'string');
        $plxPlugin->setParam('mode', $mode, 'string');
        $plxPlugin->setParam('always', (int) isset($_POST['always']), 'numeric');
        $plxPlugin->saveParams();
    } else {
        echo $plxPlugin->t('error');
    }
}
?>
<form method="post">
    <?= plxToken::getTokenPostMethod() ?>
    <label><?= $plxPlugin->t('host') ?><br>
        <input required size="40" name="host" value="<?= plxUtils::strCheck($plxPlugin->getParam('host') ?: 'admin.plandalf.dev') ?>">
    </label>
    <p><?= $plxPlugin->t('help') ?></p>
    <label><?= $plxPlugin->t('mode') ?><br>
        <select name="mode">
        <?php foreach (Markup::MODES as $id => $_): ?>
            <option value="<?= $id ?>" <?= $plxPlugin->getParam('mode') === $id ? 'selected' : '' ?>><?= $plxPlugin->t($id) ?></option>
        <?php endforeach ?>
        </select>
    </label>
    <p><?= $plxPlugin->t('hint') ?></p>
    <label><input type="checkbox" name="always" <?= $plxPlugin->getParam('always') ? 'checked' : '' ?>> <?= $plxPlugin->t('always') ?></label>
    <button type="submit"><?= $plxPlugin->t('save') ?></button>
</form>

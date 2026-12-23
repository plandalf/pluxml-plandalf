<?php

use PlxPlandalfTools\Markup;

defined('PLX_ROOT') or exit;
require_once __DIR__ . '/Markup.php';

class plxPlandalf extends plxPlugin
{
    public function __construct($lang = '')
    {
        parent::__construct($lang);
        $this->setConfigProfil(PROFIL_ADMIN);
        $this->addHook('IndexEnd', 'finish');
        $this->addHook('AdminArticleContent', 'editor');
        $this->addHook('AdminStatic', 'editor');
    }

    public function finish()
    {
        echo '<?php $output = $plxMotor->plxPlugins->aPlugins["plxPlandalf"]->renderPage($output); ?>';
    }

    public function renderPage(string $html): string
    {
        $host = $this->getParam('host') ?: 'admin.plandalf.dev';
        return Markup::page($html, $host, $this->getParam('mode'), (bool) $this->getParam('always'), false);
    }

    public function t(string $key): string
    {
        return plxUtils::strCheck($this->getLang($key));
    }

    public function editor()
    {
        // PluXml evaluates hook output. Keep all form values outside the generated PHP.
        echo '<?php $plxAdmin->plxPlugins->aPlugins["plxPlandalf"]->builder(); ?>';
    }

    public function builder(): void
    {
        include __DIR__ . '/builder.php';
    }
}

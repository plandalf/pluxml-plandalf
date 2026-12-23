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
        $this->addHook('plxMotorParseArticle', 'article');
        $this->addHook('plxShowStaticContent', 'staticPage');
        $this->addHook('IndexEnd', 'finish');
        $this->addHook('AdminArticleContent', 'editor');
        $this->addHook('AdminStatic', 'editor');
    }

    // Only articles and static pages can hold tags. Never expand comments or other visitor text.
    public function article()
    {
        // The administration and feeds use subclasses and must keep the original text.
        echo '<?php if (get_class($this) === "plxMotor") { foreach (["chapo", "content"] as $plandalfKey) {'
            . ' $art[$plandalfKey] = $this->plxPlugins->aPlugins["plxPlandalf"]->expand((string) $art[$plandalfKey]); } } ?>';
    }

    public function staticPage()
    {
        echo '<?php $output = $this->plxMotor->plxPlugins->aPlugins["plxPlandalf"]->expand($output); ?>';
    }

    public function finish()
    {
        echo '<?php $output = $plxMotor->plxPlugins->aPlugins["plxPlandalf"]->renderPage($output); ?>';
    }

    private function host(): string
    {
        return $this->getParam('host') ?: 'admin.plandalf.dev';
    }

    public function expand(string $html): string
    {
        return Markup::expand($html, (string) $this->getParam('mode'), false, Markup::host($this->host()));
    }

    public function renderPage(string $html): string
    {
        return Markup::script($html, $this->host(), (bool) $this->getParam('always'));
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

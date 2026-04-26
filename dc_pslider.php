<?php

if (!defined('_PS_VERSION_')) {
    exit;
}

class Dc_pslider extends Module
{
    const CONFIG_SLIDES = 'DC_PSLIDER_SLIDES';
    const CONFIG_NAV_BG = 'DC_PSLIDER_NAV_BG';
    const CONFIG_NAV_COLOR = 'DC_PSLIDER_NAV_COLOR';
    const CONFIG_NAV_BG_HOVER = 'DC_PSLIDER_NAV_BG_HOVER';
    const CONFIG_NAV_COLOR_HOVER = 'DC_PSLIDER_NAV_COLOR_HOVER';
    const CONFIG_SPEED = 'DC_PSLIDER_SPEED';

    public function __construct()
    {
        $this->name = 'dc_pslider';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'Design Cart';
        $this->author_uri = 'https://www.designcart.pl';
        $this->need_instance = 0;
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Design Cart pSlider', 'dc_pslider');
        $this->description = $this->l('Slider obrazów z osobnymi wersjami dla desktop, tablet i mobile.', 'dc_pslider');
        $this->ps_versions_compliancy = ['min' => '1.7.0.0', 'max' => _PS_VERSION_];
    }

    public function install()
    {
        return parent::install()
            && $this->registerHook('displayHome')
            && Configuration::updateValue(self::CONFIG_SLIDES, json_encode([]))
            && Configuration::updateValue(self::CONFIG_NAV_BG, '#000000')
            && Configuration::updateValue(self::CONFIG_NAV_COLOR, '#ffffff')
            && Configuration::updateValue(self::CONFIG_NAV_BG_HOVER, '#ffffff')
            && Configuration::updateValue(self::CONFIG_NAV_COLOR_HOVER, '#000000')
            && Configuration::updateValue(self::CONFIG_SPEED, 5000);
    }

    public function uninstall()
    {
        return Configuration::deleteByName(self::CONFIG_SLIDES)
            && Configuration::deleteByName(self::CONFIG_NAV_BG)
            && Configuration::deleteByName(self::CONFIG_NAV_COLOR)
            && Configuration::deleteByName(self::CONFIG_NAV_BG_HOVER)
            && Configuration::deleteByName(self::CONFIG_NAV_COLOR_HOVER)
            && Configuration::deleteByName(self::CONFIG_SPEED)
            && parent::uninstall();
    }

    public function getContent()
    {
        $output = '';

        // DC Filemanager API – identycznie jak w innych modułach (wywołanie przez AdminModules).
        if (Tools::getValue('filemanager')) {
            if (!headers_sent()) {
                header('Content-Type: application/json; charset=utf-8');
            }
            include _PS_MODULE_DIR_ . $this->name . '/filemanager/api.php';
            exit;
        }

        if (Tools::isSubmit('submitDcPslider')) {
            $slidesJson = Tools::getValue(self::CONFIG_SLIDES);
            $navBg = Tools::getValue(self::CONFIG_NAV_BG);
            $navColor = Tools::getValue(self::CONFIG_NAV_COLOR);
            $navBgHover = Tools::getValue(self::CONFIG_NAV_BG_HOVER);
            $navColorHover = Tools::getValue(self::CONFIG_NAV_COLOR_HOVER);
            $speed = (int) Tools::getValue(self::CONFIG_SPEED);

            Configuration::updateValue(self::CONFIG_SLIDES, $slidesJson);
            Configuration::updateValue(self::CONFIG_NAV_BG, $navBg);
            Configuration::updateValue(self::CONFIG_NAV_COLOR, $navColor);
            Configuration::updateValue(self::CONFIG_NAV_BG_HOVER, $navBgHover);
            Configuration::updateValue(self::CONFIG_NAV_COLOR_HOVER, $navColorHover);
            Configuration::updateValue(self::CONFIG_SPEED, $speed);

            $output .= $this->displayConfirmation($this->l('Zaktualizowano ustawienia.'));
        }

        // Nasz filemanager (modal + wybór obrazka)
        $this->context->controller->addJS($this->_path.'filemanager/js/dc-filemanager.js');
        $this->context->controller->addCSS($this->_path.'filemanager/css/dc-filemanager.css');

        $this->context->controller->addJS($this->_path.'views/js/admin.js');
        $this->context->controller->addCSS($this->_path.'views/css/admin.css');

        $baseLink = $this->context->link->getBaseLink();
        $configureUrl = $this->context->link->getAdminLink('AdminModules', true, [], [
            'configure' => $this->name,
            'tab_module' => $this->tab,
            'module_name' => $this->name,
        ]);
        $employeeId = (int) $this->context->employee->id;
        $fmToken = hash_hmac('sha256', 'dc_pslider_filemanager|' . $employeeId, _COOKIE_KEY_);
        $dcFilemanagerApi = $configureUrl
            . (strpos($configureUrl, '?') !== false ? '&' : '?')
            . 'filemanager=1&fm_token=' . rawurlencode($fmToken);
        $dcFilemanagerBase = rtrim($baseLink, '/') . '/img/dc_filemenager/';

        $slides = Configuration::get(self::CONFIG_SLIDES);
        if (empty($slides)) {
            $slides = '[]';
        }

        $this->context->smarty->assign([
            'module_dir' => $this->_path,
            'form_action' => $configureUrl,
            'slides_json' => $slides,
            'nav_bg' => Configuration::get(self::CONFIG_NAV_BG),
            'nav_color' => Configuration::get(self::CONFIG_NAV_COLOR),
            'nav_bg_hover' => Configuration::get(self::CONFIG_NAV_BG_HOVER),
            'nav_color_hover' => Configuration::get(self::CONFIG_NAV_COLOR_HOVER),
            'speed' => Configuration::get(self::CONFIG_SPEED),
            'dc_filemanager_api_url' => $dcFilemanagerApi,
            'dc_filemanager_base_url' => $dcFilemanagerBase,
        ]);

        return $output.$this->display(__FILE__, 'views/templates/admin/configure.tpl');
    }

    public function hookDisplayHome($params){
        global $dc_modules_loaded_assets;

        if (empty($dc_modules_loaded_assets['owl-carousel'])) {
            $this->context->controller->registerStylesheet(
                'owl-carousel-css',
                'modules/' . $this->name . '/views/css/owl.carousel.min.css',
                ['media' => 'all', 'priority' => 150]
            );
            $this->context->controller->registerJavascript(
                'owl-carousel',
                'modules/' . $this->name . '/views/js/owl.carousel.min.js',
                ['position' => 'bottom', 'priority' => 150]
            );
            $dc_modules_loaded_assets['owl-carousel'] = true;
        }

        $this->context->controller->registerStylesheet(
            'module-dc-pslider',
            $this->_path.'views/css/front.css',
            ['media' => 'all', 'priority' => 151]
        );

        $slidesJson = Configuration::get(self::CONFIG_SLIDES);
        $slides = json_decode($slidesJson, true);
        if (!is_array($slides)) {
            $slides = [];
        }

        $this->context->smarty->assign([
            'dc_pslider_slides' => $slides,
            'dc_pslider_nav_bg' => Configuration::get(self::CONFIG_NAV_BG),
            'dc_pslider_nav_color' => Configuration::get(self::CONFIG_NAV_COLOR),
            'dc_pslider_nav_bg_hover' => Configuration::get(self::CONFIG_NAV_BG_HOVER),
            'dc_pslider_nav_color_hover' => Configuration::get(self::CONFIG_NAV_COLOR_HOVER),
            'dc_pslider_speed' => (int) Configuration::get(self::CONFIG_SPEED),
        ]);

        return $this->fetch('module:dc_pslider/views/templates/hook/dc_pslider.tpl');
    }
}


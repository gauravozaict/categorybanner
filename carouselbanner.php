<?php
/**
* 2007-2026 PrestaShop
*
* NOTICE OF LICENSE
*
* This source file is subject to the Academic Free License (AFL 3.0)
* that is bundled with this package in the file LICENSE.txt.
* It is also available through the world-wide-web at this URL:
* http://opensource.org/licenses/afl-3.0.php
* If you did not receive a copy of the license and are unable to
* obtain it through the world-wide-web, please send an email
* to license@prestashop.com so we can send you a copy immediately.
*
* DISCLAIMER
*
* Do not edit or add to this file if you wish to upgrade PrestaShop to newer
* versions in the future. If you wish to customize PrestaShop for your
* needs please refer to http://www.prestashop.com for more information.
*
*  @author    PrestaShop SA <contact@prestashop.com>
*  @copyright 2007-2026 PrestaShop SA
*  @license   http://opensource.org/licenses/afl-3.0.php  Academic Free License (AFL 3.0)
*  International Registered Trademark & Property of PrestaShop SA
*/


if(!defined('_PS_VERSION_')){
    exit;
}

class CarouselBanner extends Module{
    private const TABLE_BANNER = 'carouselbanner_banner';
    // private const TABLE_BANNER_LANG = 'carouselbanner_banner_lang';
    private const TABLE_BANNER_CATEGORY = 'carouselbanner_banner_category';
    private const TABLE_BANNER_IMAGE = 'carouselbanner_banner_image';

    public function __construct()
    {
        $this->name = 'carouselbanner';
        $this->tab = 'front_office_features';
        $this->version = '1.0.0';
        $this->author = 'ICT';
        $this->need_instance = 0;
        $this->ps_versions_compliancy = array('min' => '8.0', 'max' => _PS_VERSION_);
        $this->bootstrap = true;

        parent::__construct();

        $this->displayName = $this->l('Carousel Banner');
        $this->description = $this->l('Promotional banner carousel with category-based targeting.');

        $this->confirmUninstall = $this->l('Are you sure you want to uninstall?');

    }

    public function install()
    {
        $sqlResult = include(dirname(__FILE__).'/sql/install.php');
        if ($sqlResult === false) {
            return false;
        }

        return parent::install()
            && $this->registerHook('displayTop')
            && $this->registerHook('displayHeader');
    }

    public function uninstall()
    {
        $sqlResult = include(dirname(__FILE__).'/sql/uninstall.php');
        if ($sqlResult === false) {
            return false;
        }

        return parent::uninstall();
    }

    public function getContent()
    {
        if (Tools::isSubmit('submit' . $this->name)) {
            return $this->postProcessForm();
        }

        return $this->displayForm();
    }

   
    public function displayForm()
    {
        $languages = $this->context->controller->getLanguages();
        $defaultLangId = (int) Configuration::get('PS_LANG_DEFAULT');

        // Pre-fill form values after submit (if validation fails, user won't lose input)
        $fields_value = [];
        foreach ($languages as $language) {
            $idLang = (int) $language['id_lang'];

            $fields_value['title'][$idLang] = Tools::getValue('title_' . $idLang, '');
            $fields_value['description'][$idLang] = Tools::getValue('description_' . $idLang, '');
            $fields_value['cta_text'][$idLang] = Tools::getValue('cta_text_' . $idLang, '');
        }
        $fields_value['cta_link'] = Tools::getValue('cta_link', '');
        $fields_value['start_date'] = Tools::getValue('start_date', '');
        $fields_value['end_date'] = Tools::getValue('end_date', '');

        $fields_value['categoryBox'] = Tools::getValue('categoryBox', []);

        $helper = new HelperForm();
        $helper->show_toolbar = false;
        $helper->table = 'carouselbanner_banner';
        $helper->identifier = 'id';
        $helper->module = $this;
        $helper->default_form_language = $defaultLangId;
        $helper->allow_employee_form_lang = (int) Configuration::get('PS_BO_ALLOW_EMPLOYEE_FORM_LANG') ?: 0;
        $helper->token = Tools::getAdminTokenLite('AdminModules');
        $helper->currentIndex = $this->context->link->getAdminLink('AdminModules', false, [], ['configure' => $this->name]);
        $helper->submit_action = 'submit' . $this->name;

        $helper->languages = $languages;
        $helper->tpl_vars = [
            'fields_value' => $fields_value,
            'languages' => $languages,
            'id_language' => $defaultLangId,
        ];

        $treeRoot = (int) Category::getTopCategory();

        $fields_form = [
            'form' => [
                'legend' => [
                    'title' => $this->l('Promotional Banner'),
                    'icon' => 'icon-cogs',
                ],
                'input' => [
                    [
                        'type' => 'text',
                        'label' => $this->l('Title'),
                        'name' => 'title',
                        'lang' => true,
                        'required' => true,
                    ],
                    [
                        'type' => 'textarea',
                        'label' => $this->l('Description'),
                        'name' => 'description',
                        'lang' => true,
                        'autoload_rte' => true,
                    ],
                    [
                        'type' => 'text',
                        'label' => $this->l('CTA Text'),
                        'name' => 'cta_text',
                        'lang' => true,
                    ],
                    [
                        'type' => 'text',
                        'label' => $this->l('CTA Link'),
                        'name' => 'cta_link',
                    ],
                    [
                        'type' => 'categories',
                        'label' => $this->l('Select categories'),
                        'name' => 'categoryBox',
                        'tree' => [
                            'id' => 'categoryBox',
                            'use_search' => false,
                            'use_checkbox' => true,
                            'selected_categories' => Tools::getValue('categoryBox', []),
                            'root_category' => $treeRoot,
                        ],
                    ],
                    [
                        'type' => 'datetime',
                        'label' => $this->l('Start Date'),
                        'name' => 'start_date',
                    ],
                    [
                        'type' => 'datetime',
                        'label' => $this->l('End Date'),
                        'name' => 'end_date',
                    ],
                    [
                        'type' => 'file',
                        'label' => $this->l('Banner images (carousel slides)'),
                        'name' => 'banner_images',
                        'multiple' => true,
                    ],
                ],
                'submit' => [
                    'title' => $this->l('Save Banner'),
                    'class' => 'btn btn-default pull-right',
                ],
            ],
        ];

        $helper->fields_value = $helper->tpl_vars['fields_value'];

        return $helper->generateForm([$fields_form]);
    }

    private function postProcessForm()
    {
        $languages = $this->context->controller->getLanguages();
        $defaultLangId = (int) Configuration::get('PS_LANG_DEFAULT');

        $errors = [];

        // Get ONLY default language values
        $title = (string) Tools::getValue('title_' . $defaultLangId);
        $description = (string) Tools::getValue('description_' . $defaultLangId);
        $ctaText = (string) Tools::getValue('cta_text_' . $defaultLangId);

        if (trim($title) === '') {
            $errors[] = $this->l('Title is required.');
        }

        $title = Tools::purifyHTML($title);
        $description = Tools::purifyHTML($description);
        $ctaText = Tools::purifyHTML($ctaText);

        $ctaLink = trim((string) Tools::getValue('cta_link'));

        if ($ctaLink !== '' && Tools::strlen($ctaLink) > 255) {
            $errors[] = $this->l('CTA Link is too long.');
        }

        // Fix date format
        $startDate = Tools::getValue('start_date');
        $endDate = Tools::getValue('end_date');

        $startDate = !empty($startDate) ? date('Y-m-d H:i:s', strtotime($startDate)) : null;
        $endDate = !empty($endDate) ? date('Y-m-d H:i:s', strtotime($endDate)) : null;

        // Categories
        $selectedCategories = Tools::getValue('categoryBox', []);
        if (!is_array($selectedCategories)) {
            $selectedCategories = [];
        }

        if (empty($selectedCategories)) {
            $errors[] = $this->l('Please select at least one category.');
        }

        if (!empty($errors)) {
            return $this->displayError(implode('<br/>', $errors));
        }

        $db = Db::getInstance();

        // INSERT MAIN BANNER (NO LANG 
        $insertData = [
            'title' => pSQL($title),
            'description' => pSQL($description, true),
            'cta_text' => pSQL($ctaText),
            'cta_link' => pSQL($ctaLink),
            'active' => 1,
            'start_date' => $startDate,
            'end_date' => $endDate,
            'position' => 0,
            'date_add' => date('Y-m-d H:i:s'),
            'date_upd' => date('Y-m-d H:i:s'),
        ];

        if (!$db->insert('carouselbanner_banner', $insertData)) {
            return $this->displayError($this->l('Database error while creating banner.'));
        }

        $idBanner = (int) $db->Insert_ID();

        if ($idBanner <= 0) {
            return $this->displayError($this->l('Invalid banner ID.'));
        }

        // FIX CATEGORY OBJECT ERROR
        foreach ($selectedCategories as $category) {

            $idCategory = is_object($category) ? (int)$category->id : (int)$category;

            $db->insert('carouselbanner_banner_category', [
                'id_banner' => $idBanner,
                'id_category' => $idCategory,
            ]);
        }

        // IMAGE UPLOAD (unchanged but safe)
        $imageRows = [];
        $uploadedImages = null;

        if (!empty($_FILES) && isset($_FILES['banner_images'])) {

            $savePath = _PS_IMG_DIR_ . 'carouselbanner/';

            if (!is_dir($savePath)) {
                mkdir($savePath, 0755, true);
            }

            $uploader = new Uploader('banner_images');
            $uploader->setAcceptTypes(['jpg', 'jpeg', 'png', 'webp', 'gif']);
            $uploader->setSavePath($savePath);

            $uploadedImages = $uploader->process();
        }

        if (is_array($uploadedImages) && !empty($uploadedImages)) {
            $pos = 0;

            foreach ($uploadedImages as $file) {

                if (!is_array($file)) {
                    continue;
                }

                if ((int)$file['error'] !== 0) {
                    continue;
                }

                if (empty($file['save_path'])) {
                    continue;
                }

                $imageRows[] = [
                    'id_banner' => $idBanner,
                    'image' => basename($file['save_path']),
                    'position' => $pos++,
                ];
            }
        }

        if (!empty($imageRows)) {
            $db->insert('carouselbanner_banner_image', $imageRows);
        }

        return $this->displayConfirmation(
            $this->l('Banner saved. Images: ') . count($imageRows)
        );
    }

    /**
     * Retrieve banners for the frontend.
     * Filter rules:
     * - Banner must be linked to the given category with bc.active = 1
     * - Banner must be inside its scheduling window (start_date/end_date)
     *
     * @param int $idCategory Category id from the current page context
     *
     * @return array<int, array<string, mixed>>
     */
    public function getBannersByCategory(int $idCategory): array
    {
        $idCategory = (int) $idCategory;
        if ($idCategory <= 0) {
            return [];
        }

        $now = date('Y-m-d H:i:s');

        $sql = 'SELECT b.id_banner, b.title, b.description, b.cta_text, b.cta_link,
                    b.start_date, b.end_date
                FROM `' . _DB_PREFIX_ . self::TABLE_BANNER . '` b
                INNER JOIN `' . _DB_PREFIX_ . self::TABLE_BANNER_CATEGORY . '` bc
                    ON bc.id_banner = b.id_banner
                AND bc.id_category = ' . (int) $idCategory . '
                WHERE b.active = 1
                AND (b.start_date IS NULL OR b.start_date <= \'' . pSQL($now) . '\')
                AND (b.end_date IS NULL OR b.end_date >= \'' . pSQL($now) . '\')
                ORDER BY b.id_banner DESC';

        $rows = Db::getInstance()->executeS($sql);

        if (empty($rows)) {
            return [];
        }

        $bannerIds = array_map(fn($row) => (int)$row['id_banner'], $rows);
        $slides = $this->getSlidesByBannerIds($bannerIds);

        foreach ($rows as &$banner) {
            $idBanner = (int) $banner['id_banner'];
            $banner['slides'] = $slides[$idBanner] ?? [];
        }

        return $rows;
    }

    /**
     * Fetch slides (images) for multiple banners.
     *
     * @param array<int> $bannerIds
     *
     * @return array<int, array<int, array{image: string, position: int, image_url: string}>>
     */
    private function getSlidesByBannerIds(array $bannerIds): array
    {
        $bannerIds = array_values(array_filter(array_map('intval', $bannerIds)));
        if (empty($bannerIds)) {
            return [];
        }

        $in = implode(',', $bannerIds);
        $sql = 'SELECT id_banner, image, position
                FROM `' . _DB_PREFIX_ . self::TABLE_BANNER_IMAGE . '`
                WHERE id_banner IN (' . $in . ')
                ORDER BY id_banner ASC, position ASC';

        $rows = Db::getInstance()->executeS($sql);

        $slidesByBanner = [];
        foreach ($rows as $row) {
            $idBanner = (int) $row['id_banner'];
            $filename = (string) $row['image'];
            $slidesByBanner[$idBanner][] = [
                'image' => $filename,
                'position' => (int) $row['position'],
                'image_url' => $this->context->shop->getBaseURL(true) . 'img/carouselbanner/' . $filename,
            ];
        }

        return $slidesByBanner;
    }

    public function hookDisplayHeader()
    {
        $this->context->controller->registerStylesheet(
            'carouselbanner-css',
            'modules/' . $this->name . '/views/css/style.css',
            [
                'media' => 'all',
                'priority' => 150,
            ]
        );

        $this->context->controller->registerJavascript(
            'carouselbanner-js',
            'modules/' . $this->name . '/views/js/script.js',
            [
                'position' => 'bottom',
                'priority' => 150,
            ]
        );
    }

    /**
     * Hook module into the frontend.
     *
     * We use `displayTop` because it is called on many front controllers.
     * The module will show nothing when there is no current `id_category`.
     *
     * @return string HTML content for the hook
     */
    public function hookDisplayTop($params)
    {
        // Get current category
        $idCategory = $this->getCurrentCategoryId();
        if (!$idCategory) {
            return '';
        }

        // Fetch banners
        $banners = $this->getBannersByCategory((int) $idCategory);
        if (empty($banners)) {
            return '';
        }

        // Flatten slides
        $slides = [];
        foreach ($banners as $banner) {
            foreach (($banner['slides'] ?? []) as $slide) {
                $slides[] = [
                    'image_url' => (string) ($slide['image_url'] ?? ''),
                    'image_alt' => (string) ($banner['title'] ?? ''),
                    'title' => (string) ($banner['title'] ?? ''),
                    'description' => (string) ($banner['description'] ?? ''),
                    'cta_text' => (string) ($banner['cta_text'] ?? ''),
                    'cta_link' => (string) ($banner['cta_link'] ?? ''),
                ];
            }
        }

        if (empty($slides)) {
            return '';
        }

        // Assign data to Smarty
        $this->context->smarty->assign([
            'slides' => $slides,
        ]);

        // Load template
        return $this->display(__FILE__, 'views/templates/hook/displayTop.tpl');
    }

    /**
     * category detection for the frontend.
     * For now, we rely on the request `id_category`.
     */
    private function getCurrentCategoryId(): int
    {
        $idCategory = (int) Tools::getValue('id_category');
        if ($idCategory > 0) {
            return $idCategory;
        }

        // If we're on a product page, infer category from product default category.
        $idProduct = (int) Tools::getValue('id_product');
        if ($idProduct > 0) {
            $sql = 'SELECT product_shop.`id_category_default`
                    FROM `' . _DB_PREFIX_ . 'product_shop` product_shop
                    WHERE product_shop.`id_product` = ' . (int) $idProduct . '
                    LIMIT 1';

            if (Shop::isFeatureActive() && (int) $this->context->shop->id) {
                $sql = 'SELECT product_shop.`id_category_default`
                        FROM `' . _DB_PREFIX_ . 'product_shop` product_shop
                        WHERE product_shop.`id_product` = ' . (int) $idProduct . '
                          AND product_shop.`id_shop` = ' . (int) $this->context->shop->id . '
                        LIMIT 1';
            }

            $inferred = (int) Db::getInstance()->getValue($sql);
            if ($inferred > 0) {
                return $inferred;
            }
        }

        return 0;
    }

}
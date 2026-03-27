<?php

class AdminCarouselBannerController extends ModuleAdminController
{
    public function __construct()
    {
        $this->table = 'carouselbanner_banner';
        $this->identifier = 'id_banner';
        $this->bootstrap = true;
        $this->lang = false;

        parent::__construct();

        // LIST VIEW
        $this->fields_list = [
            'id_banner' => [
                'title' => 'ID',
                'class' => 'fixed-width-xs'
            ],
            'title' => [
                'title' => 'Title',
            ],
            'active' => [
                'title' => 'Status',
                'type' => 'bool',
                'active' => 'status',
                'orderby' => false
            ],
            'start_date' => [
                'title' => 'Start Date',
                'type' => 'datetime'
            ],
            'end_date' => [
                'title' => 'End Date',
                'type' => 'datetime'
            ],
        ];

        // ACTION BUTTONS
        $this->addRowAction('edit');
        $this->addRowAction('delete');
    }

    // FORM (ADD / EDIT)
    public function renderForm()
    {
        $this->fields_form = [
            'legend' => [
                'title' => 'Banner',
                'icon' => 'icon-cogs'
            ],
            'input' => [
                [
                    'type' => 'text',
                    'label' => 'Title',
                    'name' => 'title',
                    'required' => true
                ],
                [
                    'type' => 'textarea',
                    'label' => 'Description',
                    'name' => 'description',
                    'autoload_rte' => true
                ],
                [
                    'type' => 'text',
                    'label' => 'CTA Text',
                    'name' => 'cta_text'
                ],
                [
                    'type' => 'text',
                    'label' => 'CTA Link',
                    'name' => 'cta_link'
                ],
                [
                    'type' => 'switch',
                    'label' => 'Active',
                    'name' => 'active',
                    'values' => [
                        ['id' => 'on', 'value' => 1, 'label' => 'Yes'],
                        ['id' => 'off', 'value' => 0, 'label' => 'No'],
                    ]
                ],
                [
                    'type' => 'datetime',
                    'label' => 'Start Date',
                    'name' => 'start_date'
                ],
                [
                    'type' => 'datetime',
                    'label' => 'End Date',
                    'name' => 'end_date'
                ],
            ],
            'submit' => [
                'title' => 'Save',
            ]
        ];

        return parent::renderForm();
    }

    // AUTO SET DATES
    public function processAdd()
    {
        $_POST['date_add'] = date('Y-m-d H:i:s');
        $_POST['date_upd'] = date('Y-m-d H:i:s');

        return parent::processAdd();
    }

    public function processUpdate()
    {
        $_POST['date_upd'] = date('Y-m-d H:i:s');

        return parent::processUpdate();
    }

    // TOGGLE ACTIVE
    public function processStatus()
    {
        $id = (int) Tools::getValue('id_banner');

        Db::getInstance()->execute(
            'UPDATE `'._DB_PREFIX_.'carouselbanner_banner`
             SET active = NOT active
             WHERE id_banner = '.(int)$id
        );

        Tools::redirectAdmin(self::$currentIndex.'&token='.$this->token);
    }
}
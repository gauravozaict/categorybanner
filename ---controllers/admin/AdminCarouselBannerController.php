<?php

class AdminCarouselBannerController extends ModuleAdminController
{
    public function __construct()
    {
        $this->table = 'carouselbanner_banner';
        $this->className = 'CarouselBanner'; // dummy (not required model)
        $this->lang = false;

        $this->bootstrap = true;

        parent::__construct();

        // LIST FIELDS
        $this->fields_list = [
            'id_banner' => [
                'title' => 'ID',
                'class' => 'fixed-width-xs'
            ],
            'title' => [
                'title' => 'Title'
            ],
            'active' => [
                'title' => 'Status',
                'active' => 'status',
                'type' => 'bool',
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

    // Toggle active/inactive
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
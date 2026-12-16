<?php

declare(strict_types=1);

use Zencart\Traits\ObserverManager;

class zcObserverJapaneseAdminMods extends base
{
    use ObserverManager;

    function __construct()
    {
        $this->attach($this, [
            // admin/customers.php
            'NOTIFY_ADMIN_CUSTOMERS_CUSTOMER_UPDATE',
            'NOTIFY_ADMIN_CUSTOMERS_B4_ADDRESS_UPDATE',
            'NOTIFY_ADMIN_CUSTOMERS_CUSTOMER_EDIT',
            // admin/orders.php
            'NOTIFY_ADMIN_ORDERS_ADDRESS_FOOTERS',
        ]);
    }

    function notify_admin_customers_customers_update(&$class, $eventID, $paramsArray, &$sql_data_array): void
    {
        $customers_firstname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['customers_firstname_kana'] ?? ''));
        $customers_lastname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['customers_lastname_kana'] ?? ''));

        $sql_data_array[] = ['fieldName' => 'customers_firstname_kana', 'value' => $customers_firstname_kana, 'type' => 'stringIgnoreNull'];
        $sql_data_array[] = ['fieldName' => 'customers_lastname_kana', 'value' => $customers_lastname_kana, 'type' => 'stringIgnoreNull'];
    }

    function notify_admin_customers_b4_address_update(&$class, $eventID, $paramsArray, &$sql_data_array): void
    {
        $customers_firstname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['customers_firstname_kana'] ?? ''));
        $customers_lastname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['customers_lastname_kana'] ?? ''));
        $entry_telephone = zen_db_prepare_input($_POST['entry_telephone'] ?? '');
        $entry_fax = zen_db_prepare_input($_POST['entry_fax'] ?? '');

        $sql_data_array[] = ['fieldName' => 'entry_firstname_kana', 'value' => $customers_firstname_kana, 'type' => 'stringIgnoreNull'];
        $sql_data_array[] = ['fieldName' => 'entry_lastname_kana', 'value' => $customers_lastname_kana, 'type' => 'stringIgnoreNull'];
        $sql_data_array[] = ['fieldName' => 'entry_telephone', 'value' => $entry_telephone, 'type' => 'stringIgnoreNull'];
        $sql_data_array[] = ['fieldName' => 'entry_fax', 'value' => $entry_fax, 'type' => 'stringIgnoreNull'];
    }

    function notify_admin_customers_customer_edit(&$class, $eventID, $paramsArray, &$new_fields): void
    {
        $new_fields = [
            [
                'label' => ENTRY_TELEPHONE_NUMBER,
                'fieldname' => 'customers_telephone',
                'input' => zen_draw_input_field(
                        'customers_telephone',
                        htmlspecialchars(
                            (string)$paramsArray->customers_telephone,
                            ENT_COMPAT,
                            CHARSET,
                            true
                        ),
                        zen_set_field_length(
                            TABLE_CUSTOMERS,
                            'customers_telephone',
                            15
                        ) . ' class="form-control" id="customers_telephone" minlength="' . zen_config('ENTRY_TELEPHONE_MIN_LENGTH') . '"',
                        true
                    ),
            ],
        ];
        if (zen_config('ACCOUNT_FAX_NUMBER') == 'true') {
            $new_fields[] = [
                    'label' => ENTRY_FAX_NUMBER,
                    'fieldname' => 'customers_fax',
                    'input' => zen_draw_input_field(
                'customers_fax',
                htmlspecialchars(
                    (string)$paramsArray->customers_fax,
                    ENT_COMPAT,
                    CHARSET,
                    true
                ),
                zen_set_field_length(
                    TABLE_CUSTOMERS,
                    'customers_fax',
                    15
                ) . ' class="form-control" id="customers_fax"'
            ),
            ];
        }
    }

    function notify_admin_orders_address_footers(&$class, $eventID, $add_type, &$add_footer_suffix, &$order_data): void
    {
        switch ($add_type) {
            case 'customer':
                $add_footer_suffix = !empty($order_data['name_kana']) ? [ENTRY_NAME_KANA => $order_data['name_kana']] : '';
                break;
            case 'delivery':
                $add_footer_suffix = [];
                if (!empty($order_data['name_kana'])) $add_footer_suffix[ENTRY_NAME_KANA] = $order_data['name_kana'];
                if (!empty($order_data['telephone'])) $add_footer_suffix[ENTRY_TELEPHONE_NUMBER] = $order_data['telephone'];
                if (!empty($order_data['fax']) && $order_data['fax'] != $order_data['telephone']) $add_footer_suffix[ENTRY_FAX_NUMBER] = $order_data['fax'];
                if (!empty($order_data['timespec'])) $add_footer_suffix[TEXT_TIME_SPECIFY] = $order_data['timespec'];
                break;
            case 'billing':
                $add_footer_suffix = [];
                if (!empty($order_data['name_kana'])) $add_footer_suffix[ENTRY_NAME_KANA] = $order_data['name_kana'];
                if (!empty($order_data['telephone'])) $add_footer_suffix[ENTRY_TELEPHONE_NUMBER] = $order_data['telephone'];
                if (!empty($order_data['fax']) && $order_data['fax'] != $order_data['telephone']) $add_footer_suffix[ENTRY_FAX_NUMBER] = $order_data['fax'];
                break;
        }
    }
}

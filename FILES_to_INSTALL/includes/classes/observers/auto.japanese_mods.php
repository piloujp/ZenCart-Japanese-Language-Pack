<?php

declare(strict_types=1);

use Zencart\Traits\ObserverManager;

class zcObserverJapaneseMods extends base
{
    use ObserverManager;

    function __construct()
    {
        $this->attach($this, [
            // includes/classes/Customers.php
            'NOTIFY_MODULE_CREATE_ACCOUNT_ADDED_CUSTOMER_RECORD',
            'NOTIFY_MODULE_CREATE_ACCOUNT_ADDED_ADDRESS_BOOK_RECORD',
//            'NOTIFY_CUSTOMER_AFTER_RECORD_DELETED',
            // includes/classes/order.php
            'NOTIFY_ORDER_CART_ADDRESS_OVERRIDES',
            'NOTIFY_ORDER_DURING_CREATE_ADDED_ORDER_HEADER',
            'NOTIFY_ORDER_INVOICE_CONTENT_READY_TO_SEND',
            // includes/functions/functions_addresses.php
//            'NOTIFY_END_ZEN_ADDRESS_FORMAT',
//            'NOTIFY_ZEN_ADDRESS_LABEL',
            // includes/modules/pages/account_edit/header_php.php
            'NOTIFY_HEADER_ACCOUNT_EDIT_VERIFY_COMPLETE',
            'NOTIFY_HEADER_ACCOUNT_EDIT_UPDATES_COMPLETE',
            // includes/modules/pages/address_book_process/header_php.php
            'NOTIFY_ADDRESS_BOOK_PROCESS_VALIDATION',
            'NOTIFY_MODULE_ADDRESS_BOOK_UPDATED_ADDRESS_BOOK_RECORD',
            'NOTIFY_MODULE_ADDRESS_BOOK_UPDATED_CUSTOMER_RECORD',
            'NOTIFY_MODULE_ADDRESS_BOOK_ADDED_ADDRESS_BOOK_RECORD',
            'NOTIFY_MODULE_ADDRESS_BOOK_UPDATED_PRIMARY_CUSTOMER_RECORD',
            // includes/modules/checkout_new_address.php
            'NOTIFY_MODULE_CHECKOUT_NEW_ADDRESS_VALIDATION',
            'NOTIFY_MODULE_CHECKOUT_ADDED_ADDRESS_BOOK_RECORD',
            // includes/modules/create_account.php
            'NOTIFY_CREATE_ACCOUNT_VALIDATION_CHECK',
        ]);
    }

    function notify_module_create_account_added_customer_record(&$class, $eventID, $paramsArray = []): void
    {
        global $db;

        $firstname_kana = $_POST['firstname_kana'] ? zen_db_prepare_input(zen_sanitize_string($_POST['firstname_kana'])) : 'No first kana';
        $lastname_kana = $_POST['lastname_kana'] ? zen_db_prepare_input(zen_sanitize_string($_POST['lastname_kana'])) : 'No last kana';
        $sql_data_array = [
            ['fieldName' => 'customers_firstname_kana', 'value' => $firstname_kana, 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'customers_lastname_kana', 'value' => $lastname_kana, 'type' => 'stringIgnoreNull'],
        ];
        $where_clause = "customers_id = " . $paramsArray['customer_id'];
        $db->perform(TABLE_CUSTOMERS, $sql_data_array, 'update', $where_clause);
    }

    function notify_module_create_account_added_address_book_record(&$class, $eventID, $paramsArray = []): void
    {
        global $db;

        $firstname_kana = $_POST['firstname_kana'] ? zen_db_prepare_input(zen_sanitize_string($_POST['firstname_kana'])) : '';
        $lastname_kana = $_POST['lastname_kana'] ? zen_db_prepare_input(zen_sanitize_string($_POST['lastname_kana'])) : '';
        $telephone = $_POST['telephone'] ? zen_db_prepare_input(zen_sanitize_string($_POST['telephone'])) : '';
        $fax = $_POST['fax'] ? zen_db_prepare_input(zen_sanitize_string($_POST['fax'])) : '';
        $sql_data_array = [
            ['fieldName' => 'entry_firstname_kana', 'value' => $firstname_kana, 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'entry_lastname_kana', 'value' => $lastname_kana, 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'entry_telephone', 'value' => $telephone, 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'entry_fax', 'value' => $fax, 'type' => 'stringIgnoreNull'],
        ];
        $where_clause = "address_book_id = " . $paramsArray['address_id'];
        $db->perform(TABLE_ADDRESS_BOOK, $sql_data_array, 'update', $where_clause);
    }
/*
    function notify_customer_after_record_deleted(&$class, $eventID, $cust_id = 0): void
    {
        global $db;

        if ($forget_only) { // No access to this variable
            $where_clause = "customers_id = " . (int)$cust_id;
            $sql_data_array = [
                ['fieldName' => 'customers_firstname_kana', 'value' => '', 'type' => 'stringIgnoreNull'],
                ['fieldName' => 'customers_lastname_kana', 'value' => '', 'type' => 'stringIgnoreNull'],
            ];
            $db->perform(TABLE_CUSTOMERS, $sql_data_array, 'update', $where_clause);
            $sql_data_array = [
                ['fieldName' => 'entry_firstname_kana', 'value' => '', 'type' => 'stringIgnoreNull'],
                ['fieldName' => 'entry_lastname_kana', 'value' => '', 'type' => 'stringIgnoreNull'],
                ['fieldName' => 'entry_telephone', 'value' => '', 'type' => 'stringIgnoreNull'],
                ['fieldName' => 'entry_fax', 'value' => '', 'type' => 'stringIgnoreNull'],
            ];
            $db->perform(TABLE_ADDRESS_BOOK, $sql_data_array, 'update', $where_clause);
        }
    }
*/
    function notify_order_cart_address_overrides(&$class, $eventID, $addresses = [], &$customer_address_override = [], &$delivery_address_override = [], &$billing_address_override = []): void
    {
        global $customer;

        $customer_address_override = $addresses['customer'];
        $customer_address_override['fax'] = $customer->getData('customers_fax');
        $delivery_address_override = $addresses['delivery'];
        $delivery_address_override['timespec'] = isset($_SESSION['shipping']['timespec']) ? $_SESSION['shipping']['timespec'] : '';
    }

    function notify_order_during_create_added_order_header(&$class, $eventID, $paramsArray = []): void
    {
        global $db;
        $japan_id = zen_country_iso_to_id('JP');

        $sendto = (!empty($_SESSION['sendto']) ? (int)$_SESSION['sendto'] : (int)$_SESSION['customer_default_address_id']);
        $billto = (!empty($_SESSION['billto']) ? (int)$_SESSION['billto'] : (int)$_SESSION['customer_default_address_id']);
        $customer_address_query = "SELECT entry_firstname, entry_lastname, entry_state, entry_country_id, entry_zone_id, entry_telephone, entry_fax, entry_firstname_kana, entry_lastname_kana
                                    FROM " . TABLE_ADDRESS_BOOK . "
                                    WHERE customers_id = " . (!empty($_SESSION['customer_id']) ? (int)$_SESSION['customer_id'] : 0) . "
                                    AND address_book_id = '" . (int)$_SESSION['customer_default_address_id'] . "'
                                    ";
        $customer_address = $db->Execute($customer_address_query);

        if ($_SESSION['customer_default_address_id'] != $sendto) {
            $shipping_address_query = "SELECT entry_firstname, entry_lastname, entry_state, entry_country_id, entry_zone_id, entry_telephone, entry_fax, entry_firstname_kana, entry_lastname_kana
                                       FROM " . TABLE_ADDRESS_BOOK . "
                                       WHERE customers_id = " . (!empty($_SESSION['customer_id']) ? (int)$_SESSION['customer_id'] : 0) . "
                                       AND address_book_id = " . $sendto
                                       ;
            $shipping_address = $db->Execute($shipping_address_query);
        } else {
            $shipping_address = $customer_address;
        }

        if ($_SESSION['customer_default_address_id'] != $billto) {
            $billing_address_query = "SELECT entry_firstname, entry_lastname, entry_state, entry_country_id, entry_zone_id, entry_telephone, entry_fax, entry_firstname_kana, entry_lastname_kana
                                       FROM " . TABLE_ADDRESS_BOOK . "
                                       WHERE customers_id = " . (!empty($_SESSION['customer_id']) ? (int)$_SESSION['customer_id'] : 0) . "
                                       AND address_book_id = " . $billto
                                       ;
            $billing_address = $db->Execute($billing_address_query);
        } else {
            $billing_address = $customer_address;
        }

        $sql_data_array = [
            ['fieldName' => 'customers_name', 'value'  => ($customer_address->fields['entry_country_id'] == $japan_id ? $customer_address->fields['entry_lastname'] . ' ' . $customer_address->fields['entry_firstname'] : $customer_address->fields['entry_firstname'] . ' ' . $customer_address->fields['entry_lastname']), 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'delivery_name', 'value'  => ($shipping_address->fields['entry_country_id'] == $japan_id ? $shipping_address->fields['entry_lastname'] . ' ' . $shipping_address->fields['entry_firstname'] : $shipping_address->fields['entry_firstname'] . ' ' . $shipping_address->fields['entry_lastname']), 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'billing_name', 'value'  => ($billing_address->fields['entry_country_id'] == $japan_id ? $billing_address->fields['entry_lastname'] . ' ' . $billing_address->fields['entry_firstname'] : $billing_address->fields['entry_firstname'] . ' ' . $shipping_address->fields['entry_lastname']), 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'customers_fax', 'value' => $customer_address->fields['entry_fax'], 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'customers_name_kana', 'value' => $customer_address->fields['entry_lastname_kana'] . ' ' . $customer_address->fields['entry_firstname_kana'], 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'delivery_telephone', 'value' => $shipping_address->fields['entry_telephone'], 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'delivery_fax', 'value' => $shipping_address->fields['entry_fax'], 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'delivery_name_kana', 'value' => $shipping_address->fields['entry_lastname_kana'] . ' ' . $shipping_address->fields['entry_firstname_kana'], 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'billing_telephone', 'value' => $billing_address->fields['entry_telephone'], 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'billing_fax', 'value' => $billing_address->fields['entry_fax'], 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'billing_name_kana', 'value' => $billing_address->fields['entry_lastname_kana'] . ' ' . $billing_address->fields['entry_firstname_kana'], 'type' => 'stringIgnoreNull'],
            ['fieldName' => 'delivery_timespec', 'value' => isset($_SESSION['shipping']['timespec']) ? $_SESSION['shipping']['timespec'] : '', 'type' => 'stringIgnoreNull'],
        ];
        $db->perform(TABLE_ORDERS, $sql_data_array, 'update', "orders_id = '" . (int)$paramsArray['orders_id'] . "'");
    }

    function notify_order_invoice_content_ready_to_send(&$class, $eventID, $paramsArray, &$order_text_email, &$order_html_email): void
    {
        $japan_id = zen_country_iso_to_id('JP');
        if ($_SESSION['customer_country_id'] == $japan_id || $_SESSION['language'] === 'japanese') {
            $customerGreet = EMAIL_TEXT_HEADER . "\n\n" . $paramsArray['html_email']['EMAIL_LAST_NAME'] . ' ' . $paramsArray['html_email']['EMAIL_FIRST_NAME'] . EMAIL_GREET;
            $secondLineEnd = strlen(EMAIL_TEXT_HEADER . EMAIL_TEXT_FROM . zen_config('STORE_NAME') . "\n\n");
            $ThirdLineEnd = strpos($order_text_email, "\n\n", $secondLineEnd);
            $order_text_email = substr_replace($order_text_email, $customerGreet, 0, $ThirdLineEnd);
        }
        $order_html_email['EMAIL_GREET'] = EMAIL_GREET;
        $order_html_email['TEXT_TIME_SPECIFY'] = (!empty($_SESSION['shipping']['timespec'])) ? TEXT_TIME_SPECIFY : '';
        $order_html_email['TIMESPEC'] = (!empty($_SESSION['shipping']['timespec'])) ? $_SESSION['shipping']['timespec'] : '';
        if (!empty($_SESSION['shipping']['timespec'])) {
            $delivAdd = zen_address_label($_SESSION['customer_id'], $_SESSION['sendto'], false, '', "\n") . "\n";
            $addStart = strpos($order_text_email, $delivAdd);
            $addTimespec = $delivAdd . "\n" . TEXT_TIME_SPECIFY . $_SESSION['shipping']['timespec'] . "\n\n";
            $order_text_email = substr_replace($order_text_email, $addTimespec, $addStart, strlen($delivAdd));
        }
    }
/*
    function notify_end_zen_address_format(&$class, $eventID, $paramsArray, &$address_out): void
    {
        $address['$telephone'] = !empty($incoming['telephone']) ? zen_output_string_protected($incoming['telephone']) : '';
        $address['$fax'] = !empty($incoming['fax']) ? zen_output_string_protected($incoming['fax']) : '';
        $address['$salutation'] = !empty($incoming['salutation']) ? zen_output_string_protected($incoming['salutation']) : (!empty($incoming['firstname']) || !empty($incoming['lastname']) || !empty($incoming['name']) ? ADDRESS_SALUTATION : '');
        $address_out = str_replace(array_keys($address), array_values($address), $address_out);
    }

    function notify_zen_address_label(&$class, $eventID, $paramsArray, $customers_id, $address_id, &$addrFields): void
    {
        global $db;

        $sql = "SELECT entry_firstname AS firstname, entry_lastname AS lastname,
                       entry_company AS company, entry_street_address AS street_address,
                       entry_suburb AS suburb, entry_city AS city, entry_postcode AS postcode,
                       entry_state AS state, entry_zone_id AS zone_id,
                       entry_country_id AS country_id, entry_telephone AS telephone, entry_fax AS fax
                FROM " . TABLE_ADDRESS_BOOK . "
                WHERE customers_id = " . (int)$customers_id . "
                AND address_book_id = " . (int)$address_id;

        $newAddress = $db->Execute($sql);
        $addrFields = $newAddress->fields;
    }
*/
    function notify_header_account_edit_verify_complete(&$class, $eventID): void
    {
        global $messageStack;

        if ($_SESSION['language'] === 'japanese') {
            $firstname_kana = zen_db_prepare_input($_POST['firstname_kana']);
            if (mb_strlen($firstname_kana) < zen_config('ENTRY_FIRST_NAME_MIN_LENGTH')) {
                //$error = true; // No access to this variable
                $messageStack->add('account_edit', ENTRY_FIRST_NAME_KANA_ERROR);
            }
            $lastname_kana = zen_db_prepare_input($_POST['lastname_kana']);
            if (mb_strlen($lastname_kana) < zen_config('ENTRY_LAST_NAME_MIN_LENGTH')) {
                //$error = true;
                $messageStack->add('account_edit', ENTRY_LAST_NAME_KANA_ERROR);
            }
        }
    }

    function notify_header_account_edit_updates_complete(&$class, $eventID): void
    {
        global $customer;

        if ($_SESSION['language'] === 'japanese') {
            $firstname_kana = zen_db_prepare_input($_POST['firstname_kana']?? 'Name');
            $lastname_kana = zen_db_prepare_input($_POST['lastname_kana']);
            $sql_data_array_cust[] = ['fieldName'=>'customers_firstname_kana', 'value' => $firstname_kana, 'type' => 'stringIgnoreNull'];
            $sql_data_array_cust[] = ['fieldName'=>'customers_lastname_kana', 'value' => $lastname_kana, 'type' => 'stringIgnoreNull'];
            $customer->update($sql_data_array_cust);
            $sql_data_array_add[] = ['fieldName'=>'entry_firstname_kana', 'value' => $firstname_kana, 'type' => 'stringIgnoreNull'];
            $sql_data_array_add[] = ['fieldName'=>'entry_lastname_kana', 'value' => $lastname_kana, 'type' => 'stringIgnoreNull'];
            $customer->updatePrimaryAddress($sql_data_array_add);
        }
    }

    function notify_address_book_process_validation(&$class, $eventID, $paramsArray, &$error): void
    {
        global $messageStack;

        if ($_SESSION['language'] === 'japanese') {
            $firstname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['firstname_kana']));
            if (mb_strlen($firstname_kana) < zen_config('ENTRY_FIRST_NAME_MIN_LENGTH')) {
                $error = true;
                $messageStack->add('addressbook', ENTRY_FIRST_NAME_KANA_ERROR);
            }
            $lastname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['lastname_kana']));
            if (mb_strlen($lastname_kana) < zen_config('ENTRY_LAST_NAME_MIN_LENGTH')) {
                $error = true;
                $messageStack->add('addressbook', ENTRY_LAST_NAME_KANA_ERROR);
            }
        }
        $entry_telephone = zen_db_prepare_input($_POST['entry_telephone']);
        if (strlen($entry_telephone) < zen_config('ENTRY_TELEPHONE_MIN_LENGTH')) {
            $error = true;
            $messageStack->add('addressbook', ENTRY_TELEPHONE_NUMBER_ERROR);
        }
    }

    function notify_module_address_book_updated_address_book_record(&$class, $eventID, $paramsArray): void
    {
        global $db;
        $sql_data_array = [];

        if ($_SESSION['language'] === 'japanese') {
            $firstname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['firstname_kana']));
            $lastname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['lastname_kana']));
            $sql_data_array = [
                ['fieldName'=>'entry_firstname_kana', 'value'=>$firstname_kana, 'type'=>'stringIgnoreNull'],
                ['fieldName'=>'entry_lastname_kana', 'value'=>$lastname_kana, 'type'=>'stringIgnoreNull'],
                ];
        }
        $entry_telephone = zen_db_prepare_input($_POST['entry_telephone']);
        $sql_data_array[] = ['fieldName'=>'entry_telephone', 'value'=>$entry_telephone, 'type'=>'stringIgnoreNull'];
        if (ACCOUNT_FAX_NUMBER == 'true') {
            $entry_fax = zen_db_prepare_input($_POST['entry_fax']);
            $sql_data_array[] = ['fieldName'=>'entry_fax', 'value'=>$entry_fax, 'type'=>'stringIgnoreNull'];
        }

        $where_clause = "customers_id = :customersID AND address_book_id = :address_book_id";
        $where_clause = $db->bindVars($where_clause, ':customersID', $paramsArray['customers_id'], 'integer');
        $where_clause = $db->bindVars($where_clause, ':address_book_id', $paramsArray['address_book_id'], 'integer');
        $db->perform(TABLE_ADDRESS_BOOK, $sql_data_array, 'update', $where_clause);
    }

    function notify_module_address_book_updated_customer_record(&$class, $eventID, $paramsArray): void
    {
        global $db;

        if ($_SESSION['language'] === 'japanese') {
            $firstname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['firstname_kana']));
            $lastname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['lastname_kana']));
            $sql_data_array = [
                ['fieldName' => 'customers_firstname_kana', 'value' => $firstname_kana, 'type' => 'stringIgnoreNull'],
                ['fieldName' => 'customers_lastname_kana', 'value' => $lastname_kana, 'type' => 'stringIgnoreNull'],
            ];
        } else {
            $sql_data_array = [];
        }
        $entry_telephone = zen_db_prepare_input($_POST['entry_telephone']);
        $sql_data_array[] = ['fieldName' => 'customers_telephone', 'value' => $entry_telephone, 'type' => 'stringIgnoreNull'];
        if (ACCOUNT_FAX_NUMBER == 'true') {
            $entry_fax = zen_db_prepare_input($_POST['entry_fax']);
            $sql_data_array[] = ['fieldName' => 'customers_fax', 'value' => $entry_fax, 'type' => 'stringIgnoreNull'];
        }
        $where_clause = "customers_id = :customersID";
        $where_clause = $db->bindVars($where_clause, ':customersID', $paramsArray['customers_id'], 'integer');
        $db->perform(TABLE_CUSTOMERS, $sql_data_array, 'update', $where_clause);
    }

    function notify_module_address_book_added_address_book_record(&$class, $eventID, $paramsArray): void
    {
        global $db;
        $sql_data_array = [];

        if ($_SESSION['language'] === 'japanese') {
            $firstname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['firstname_kana']));
            $lastname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['lastname_kana']));
            $sql_data_array = [
                ['fieldName'=>'entry_firstname_kana', 'value'=>$firstname_kana, 'type'=>'stringIgnoreNull'],
                ['fieldName'=>'entry_lastname_kana', 'value'=>$lastname_kana, 'type'=>'stringIgnoreNull'],
                ];
        }
        $entry_telephone = zen_db_prepare_input($_POST['entry_telephone']);
        $sql_data_array[] = ['fieldName'=>'entry_telephone', 'value'=>$entry_telephone, 'type'=>'stringIgnoreNull'];
        if (ACCOUNT_FAX_NUMBER == 'true') {
            $entry_fax = zen_db_prepare_input($_POST['entry_fax']);
            $sql_data_array[] = ['fieldName'=>'entry_fax', 'value'=>$entry_fax, 'type'=>'stringIgnoreNull'];
        }

        $where_clause = "customers_id = :customersID AND address_book_id = :address_book_id";
        $where_clause = $db->bindVars($where_clause, ':customersID', $_SESSION['customer_id'], 'integer');
        $where_clause = $db->bindVars($where_clause, ':address_book_id', $paramsArray['address_id'], 'integer');
        $db->perform(TABLE_ADDRESS_BOOK, $sql_data_array, 'update', $where_clause);
    }

    function notify_module_address_book_updated_primary_customer_record(&$class, $eventID, $paramsArray): void
    {
        global $db;

        if ($_SESSION['language'] === 'japanese') {
            $firstname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['firstname_kana']));
            $lastname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['lastname_kana']));
            $sql_data_array = [
                ['fieldName' => 'customers_firstname_kana', 'value' => $firstname_kana, 'type' => 'stringIgnoreNull'],
                ['fieldName' => 'customers_lastname_kana', 'value' => $lastname_kana, 'type' => 'stringIgnoreNull'],
            ];
        } else {
            $sql_data_array = [];
        }
        $entry_telephone = zen_db_prepare_input($_POST['entry_telephone']);
        $sql_data_array[] = ['fieldName' => 'customers_telephone', 'value' => $entry_telephone, 'type' => 'stringIgnoreNull'];
        if (ACCOUNT_FAX_NUMBER == 'true') {
            $entry_fax = zen_db_prepare_input($_POST['entry_fax']);
            $sql_data_array[] = ['fieldName' => 'customers_fax', 'value' => $entry_fax, 'type' => 'stringIgnoreNull'];
        }
        $where_clause = "customers_id = :customersID";
        $where_clause = $db->bindVars($where_clause, ':customersID', $paramsArray['customers_id'], 'integer');
        $db->perform(TABLE_CUSTOMERS, $sql_data_array, 'update', $where_clause);
    }

    function notify_module_checkout_new_address_validation(&$class, $eventID, $paramsArray, &$error): void
    {
        global $messageStack;

        if ($_SESSION['language'] === 'japanese') {
            $firstname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['firstname_kana']));
            if (mb_strlen($firstname_kana) < zen_config('ENTRY_FIRST_NAME_MIN_LENGTH')) {
                $error = true;
                $messageStack->add('checkout_address', ENTRY_FIRST_NAME_KANA_ERROR);
            }
            $lastname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['lastname_kana']));
            if (mb_strlen($lastname_kana) < zen_config('ENTRY_LAST_NAME_MIN_LENGTH')) {
                $error = true;
                $messageStack->add('checkout_address', ENTRY_LAST_NAME_KANA_ERROR);
            }
        }
        $telephone = zen_db_prepare_input($_POST['telephone']);
        if (strlen($telephone) < zen_config('ENTRY_TELEPHONE_MIN_LENGTH')) {
            $error = true;
            $messageStack->add('checkout_address', ENTRY_TELEPHONE_NUMBER_ERROR);
        }
    }

    function notify_module_checkout_added_address_book_record(&$class, $eventID, $paramsArray): void
    {
        global $db;
        $sql_data_array = [];

        if ($_SESSION['language'] === 'japanese') {
            $firstname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['firstname_kana']));
            $lastname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['lastname_kana']));
            $sql_data_array = [
                ['fieldName'=>'entry_firstname_kana', 'value'=>$firstname_kana, 'type'=>'stringIgnoreNull'],
                ['fieldName'=>'entry_lastname_kana', 'value'=>$lastname_kana, 'type'=>'stringIgnoreNull'],
                ];
        }
        $telephone = zen_db_prepare_input($_POST['telephone']);
        $sql_data_array[] = ['fieldName'=>'entry_telephone', 'value'=>$telephone, 'type'=>'stringIgnoreNull'];
        if (ACCOUNT_FAX_NUMBER == 'true') {
            $fax = zen_db_prepare_input($_POST['fax']);
            $sql_data_array[] = ['fieldName'=>'entry_fax', 'value'=>$fax, 'type'=>'stringIgnoreNull'];
        }

        $where_clause = "address_book_id = :address_book_id";
        $where_clause = $db->bindVars($where_clause, ':address_book_id', $paramsArray['address_id'], 'integer');
        $db->perform(TABLE_ADDRESS_BOOK, $sql_data_array, 'update', $where_clause);
    }

    function notify_create_account_validation_check(&$class, $eventID, $paramsArray, &$error): void
    {
        global $messageStack;

        if ($_SESSION['language'] === 'japanese') {
            $firstname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['firstname_kana']));
            if (mb_strlen($firstname_kana) < zen_config('ENTRY_FIRST_NAME_MIN_LENGTH')) {
                $error = true;
                $messageStack->add('create_account', ENTRY_FIRST_NAME_KANA_ERROR);
            }
            $lastname_kana = zen_db_prepare_input(zen_sanitize_string($_POST['lastname_kana']));
            if (mb_strlen($lastname_kana) < zen_config('ENTRY_LAST_NAME_MIN_LENGTH')) {
                $error = true;
                $messageStack->add('create_account', ENTRY_LAST_NAME_KANA_ERROR);
            }
        }
        $field_length_checks = [
            [TABLE_CUSTOMERS, 'customers_firstname_kana', $firstname_kana, ENTRY_FIRST_NAME_KANA],
            [TABLE_CUSTOMERS, 'customers_lastname_kana', $lastname_kana, ENTRY_LAST_NAME_KANA],
            [TABLE_ADDRESS_BOOK, 'entry_firstname_kana', $firstname_kana, ENTRY_FIRST_NAME_KANA],
            [TABLE_ADDRESS_BOOK, 'entry_lastname_kana', $lastname_kana, ENTRY_LAST_NAME_KANA],
            [TABLE_ADDRESS_BOOK, 'entry_telephone', zen_db_prepare_input($_POST['telephone']), ENTRY_TELEPHONE_NUMBER],
            [TABLE_ADDRESS_BOOK, 'entry_fax', zen_db_prepare_input($_POST['fax'] ?? ''), ENTRY_FAX_NUMBER],
        ];
        foreach (zen_get_field_length_violations($field_length_checks) as [$field_label, $max_length]) {
            $error = true;
            $messageStack->add('create_account', sprintf(ENTRY_FIELD_TOO_LONG_ERROR, rtrim($field_label, ':'), $max_length));
        }
    }
}

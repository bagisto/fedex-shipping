<?php

return [
    [
        'key' => 'sales.carriers.fedex',
        'name' => 'fedex::app.admin.system.fedex',
        'info' => 'fedex::app.admin.system.fedex-info',
        'sort' => 3,
        'fields' => [
            [
                'name' => 'active',
                'title' => 'fedex::app.admin.system.status',
                'type' => 'boolean',
                'info' => 'Product\'s height, width and length should not be empty on active.',
                'default' => false,
                'validation' => 'required',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'title',
                'title' => 'fedex::app.admin.system.title',
                'type' => 'text',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1',
                'channel_based' => true,
                'locale_based' => true,
            ], [
                'name' => 'description',
                'title' => 'fedex::app.admin.system.description',
                'type' => 'textarea',
                'channel_based' => true,
                'locale_based' => true,
            ], [
                'name' => 'account_id',
                'title' => 'fedex::app.admin.system.account-id',
                'type' => 'text',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1|numeric',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'client_id',
                'title' => 'fedex::app.admin.system.client-id',
                'type' => 'text',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'client_secret',
                'title' => 'fedex::app.admin.system.client-secret',
                'type' => 'text',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'track_client_id',
                'title' => 'fedex::app.admin.system.track-client-id',
                'type' => 'text',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'track_client_secret',
                'title' => 'fedex::app.admin.system.track-client-secret',
                'type' => 'text',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'email',
                'title' => 'fedex::app.admin.system.email',
                'type' => 'text',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1|email',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'shipper_name',
                'title' => 'fedex::app.admin.system.shipper-name',
                'type' => 'text',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'phone_extension',
                'title' => 'fedex::app.admin.system.phone-extension',
                'type' => 'text',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'phone_number',
                'title' => 'fedex::app.admin.system.phone-number',
                'type' => 'number',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'sandbox_mode',
                'title' => 'fedex::app.admin.system.mode',
                'type' => 'select',
                'options' => [
                    [
                        'title' => 'fedex::app.admin.system.development',
                        'value' => 1,
                    ], [
                        'title' => 'fedex::app.admin.system.live',
                        'value' => 0,
                    ],
                ],
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'packaging_type',
                'title' => 'fedex::app.admin.system.packaging-type',
                'type' => 'select',
                'options' => [
                    [
                        'title' => 'fedex::app.admin.system.your-package',
                        'value' => 'YOUR_PACKAGING',
                    ], [
                        'title' => 'fedex::app.admin.system.fedex-envelope',
                        'value' => 'FEDEX_ENVELOPE',
                    ], [
                        'title' => 'fedex::app.admin.system.fedex-pak',
                        'value' => 'FEDEX_PAK',
                    ], [
                        'title' => 'fedex::app.admin.system.fedex-box',
                        'value' => 'FEDEX_BOX',
                    ], [
                        'title' => 'fedex::app.admin.system.fedex-tube',
                        'value' => 'FEDEX_TUBE',
                    ], [
                        'title' => 'fedex::app.admin.system.fedex-10kg-box',
                        'value' => 'FEDEX_10KG_BOX',
                    ], [
                        'title' => 'fedex::app.admin.system.fedex-25kg-box',
                        'value' => 'FEDEX_25KG_BOX',
                    ],
                ],
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'dropoff_type',
                'title' => 'fedex::app.admin.system.dropoff-type',
                'type' => 'select',
                'options' => [
                    [
                        'title' => 'fedex::app.admin.system.contact-fedex-to-schedule',
                        'value' => 'CONTACT_FEDEX_TO_SCHEDULE',
                    ], [
                        'title' => 'fedex::app.admin.system.dropoff-at-fedex-location',
                        'value' => 'DROPOFF_AT_FEDEX_LOCATION',
                    ], [
                        'title' => 'fedex::app.admin.system.use-schedule-pickup',
                        'value' => 'USE_SCHEDULED_PICKUP',
                    ], [
                        'title' => 'fedex::app.admin.system.on-call',
                        'value' => 'ON_CALL',
                    ], [
                        'title' => 'fedex::app.admin.system.package-return-program',
                        'value' => 'PACKAGE_RETURN_PROGRAM',
                    ], [
                        'title' => 'fedex::app.admin.system.regular-stop',
                        'value' => 'REGULAR_STOP',
                    ], [
                        'title' => 'fedex::app.admin.system.tag',
                        'value' => 'TAG',
                    ],
                ],
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'weight_unit',
                'title' => 'fedex::app.admin.system.weight-unit',
                'type' => 'select',
                'options' => [
                    [
                        'title' => 'fedex::app.admin.system.pounds',
                        'value' => 'LB',
                    ], [
                        'title' => 'fedex::app.admin.system.kilograms',
                        'value' => 'KG',
                    ],
                ],
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'services',
                'title' => 'fedex::app.admin.system.services',
                'type' => 'multiselect',
                'options' => [
                    [
                        'title' => 'fedex::app.admin.system.europe-first-priority',
                        'value' => 'EUROPE_FIRST_INTERNATIONAL_PRIORITY',
                    ], [
                        'title' => 'fedex::app.admin.system.1-day-freight',
                        'value' => 'FEDEX_1_DAY_FREIGHT',
                    ], [
                        'title' => 'fedex::app.admin.system.2-day-freight',
                        'value' => 'FEDEX_2_DAY_FREIGHT',
                    ], [
                        'title' => 'fedex::app.admin.system.2-day',
                        'value' => 'FEDEX_2_DAY',
                    ], [
                        'title' => 'fedex::app.admin.system.2-day-am',
                        'value' => 'FEDEX_2_DAY_AM',
                    ], [
                        'title' => 'fedex::app.admin.system.3-day-freight',
                        'value' => 'FEDEX_3_DAY_FREIGHT',
                    ], [
                        'title' => 'fedex::app.admin.system.express-saver',
                        'value' => 'FEDEX_EXPRESS_SAVER',
                    ], [
                        'title' => 'fedex::app.admin.system.ground',
                        'value' => 'FEDEX_GROUND',
                    ], [
                        'title' => 'fedex::app.admin.system.first-overnight',
                        'value' => 'FIRST_OVERNIGHT',
                    ], [
                        'title' => 'fedex::app.admin.system.ground-home-delivery',
                        'value' => 'GROUND_HOME_DELIVERY',
                    ], [
                        'title' => 'fedex::app.admin.system.international-economy',
                        'value' => 'INTERNATIONAL_ECONOMY',
                    ], [
                        'title' => 'fedex::app.admin.system.international-economy-freight',
                        'value' => 'INTERNATIONAL_ECONOMY_FREIGHT',
                    ], [
                        'title' => 'fedex::app.admin.system.international-first',
                        'value' => 'INTERNATIONAL_FIRST',
                    ], [
                        'title' => 'fedex::app.admin.system.international-ground',
                        'value' => 'INTERNATIONAL_GROUND',
                    ], [
                        'title' => 'fedex::app.admin.system.international-priority',
                        'value' => 'INTERNATIONAL_PRIORITY',
                    ], [
                        'title' => 'fedex::app.admin.system.international-priority-freight',
                        'value' => 'INTERNATIONAL_PRIORITY_FREIGHT',
                    ], [
                        'title' => 'fedex::app.admin.system.priority-overnight',
                        'value' => 'PRIORITY_OVERNIGHT',
                    ], [
                        'title' => 'fedex::app.admin.system.smart-post',
                        'value' => 'SMART_POST',
                    ], [
                        'title' => 'fedex::app.admin.system.standard-overnight',
                        'value' => 'STANDARD_OVERNIGHT',
                    ], [
                        'title' => 'fedex::app.admin.system.freight',
                        'value' => 'FEDEX_FREIGHT',
                    ], [
                        'title' => 'fedex::app.admin.system.national-freight',
                        'value' => 'FEDEX_NATIONAL_FREIGHT',
                    ], [
                        'title' => 'fedex::app.admin.system.fedex-international-connect-plus',
                        'value' => 'FEDEX_INTERNATIONAL_CONNECT_PLUS',
                    ], [
                        'title' => 'fedex::app.admin.system.fedex-international-priority',
                        'value' => 'FEDEX_INTERNATIONAL_PRIORITY',
                    ], [
                        'title' => 'fedex::app.admin.system.fedex-international-priority-express',
                        'value' => 'FEDEX_INTERNATIONAL_PRIORITY_EXPRESS',
                    ], [
                        'title' => 'fedex::app.admin.system.hold-at-location',
                        'value' => 'HOLD_AT_LOCATION',
                    ], [
                        'title' => 'fedex::app.admin.system.electronic-signature-service',
                        'value' => 'ELECTRONIC_SIGNATURE_SERVICE',
                    ],
                ],
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'additional_services',
                'title' => 'fedex::app.admin.system.additional-services',
                'type' => 'text',
                'info' => 'https://developer.fedex.com/api/en-in/guides/api-reference.html#servicetypes',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'box_dimensions_length',
                'title' => 'fedex::app.admin.system.box-length',
                'type' => 'text',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'box_dimensions_width',
                'title' => 'fedex::app.admin.system.box-width',
                'type' => 'text',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'box_dimensions_height',
                'title' => 'fedex::app.admin.system.box-height',
                'type' => 'text',
                'depends' => 'active:1',
                'validation' => 'required_if:active,1',
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'length_class',
                'title' => 'fedex::app.admin.system.length-class',
                'type' => 'select',
                'validation' => 'required',
                'options' => [
                    [
                        'title' => 'fedex::app.admin.system.inches',
                        'value' => 'IN',
                    ], [
                        'title' => 'fedex::app.admin.system.centimeter',
                        'value' => 'CM',
                    ],
                ],
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'pickup_package_location',
                'title' => 'fedex::app.admin.system.pickup-package-location',
                'type' => 'select',
                'validation' => 'required',
                'options' => [
                    [
                        'title' => 'fedex::app.admin.system.front',
                        'value' => 'FRONT',
                    ], [
                        'title' => 'fedex::app.admin.system.none',
                        'value' => 'NONE',
                    ], [
                        'title' => 'fedex::app.admin.system.rear',
                        'value' => 'REAR',
                    ], [
                        'title' => 'fedex::app.admin.system.side',
                        'value' => 'SIDE',
                    ],
                ],
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'pickup_building_type',
                'title' => 'fedex::app.admin.system.pickup-building-type',
                'type' => 'select',
                'validation' => 'required',
                'options' => [
                    [
                        'title' => 'fedex::app.admin.system.apartment',
                        'value' => 'APARTMENT',
                    ], [
                        'title' => 'fedex::app.admin.system.building',
                        'value' => 'BUILDING',
                    ], [
                        'title' => 'fedex::app.admin.system.department',
                        'value' => 'DEPARTMENT',
                    ], [
                        'title' => 'fedex::app.admin.system.floor',
                        'value' => 'FLOOR',
                    ], [
                        'title' => 'fedex::app.admin.system.room',
                        'value' => 'ROOM',
                    ], [
                        'title' => 'fedex::app.admin.system.suite',
                        'value' => 'SUITE',
                    ],
                ],
                'channel_based' => true,
                'locale_based' => false,
            ], [
                'name' => 'delivery_instructions',
                'title' => 'fedex::app.admin.system.delivery-instructions',
                'type' => 'textarea',
                'channel_based' => true,
                'locale_based' => false,
            ],
        ],
    ],
];

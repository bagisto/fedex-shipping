<x-admin::layouts>
    <x-slot:title>
        @lang('admin::app.sales.shipments.view.title', ['shipment_id' => $shipment->id])
    </x-slot>

    @php
        $order = $shipment->order;
         
        $isFedexShipment = app(config('carriers')['fedex']['class'])->getMethod() == \Illuminate\Support\Str::before($order->shipping_method, '_');
    @endphp
    
    <v-shipment/>

    @pushOnce('scripts')
        <script
            type="text/x-template"
            id="v-shipment-template"
        >

    <div class="grid">
        <div class="flex items-center justify-between gap-4 max-sm:flex-wrap">
            <p class="text-xl font-bold leading-6 text-gray-800 dark:text-white">
                @lang('admin::app.sales.shipments.view.title', ['shipment_id' => $shipment->id])
            </p>

            <div class="flex items-center gap-x-2.5">
                @if (session()->has('shipmentResponse.label'))
                    @php
                        $labels = session()->get('shipmentResponse.label') ?? [];
                        $firstLabel = is_array($labels) && count($labels) > 0 ? $labels[0] : null;
                    @endphp
                    @if ($firstLabel)
                        <a
                            href="{{ data_get($firstLabel, 'url') }}"
                            target="_blank"
                            class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800"
                        >
                            <span class="icon-printer text-2xl"></span>
                            Download Shipment Label
                        </a>
                    @endif
                @endif

                <!-- Back Button -->
                <a
                    href="{{ route('admin.sales.shipments.index') }}"
                    class="transparent-button hover:bg-gray-200 dark:text-white dark:hover:bg-gray-800"
                >
                    @lang('admin::app.account.edit.back-btn')
                </a>
            </div>
        </div>
    </div>

    <div class="mt-3 flex gap-1.5">
                <!-- Fedex Pickup Button -->
                @if ($isFedexShipment)
                    @php
                        $pickUp = app(\Webkul\FedExShipping\Repositories\FedexPickupRepository::class)->latestPickUpRequestAfterCancelByShipmentId($shipment->id);
                    @endphp

                    @include('fedex::admin.sales.shipments.pickup.button')
                @endif
            </div>

            <!-- body content -->
    <div class="mt-3.5 flex gap-2.5 max-xl:flex-wrap">
        <!-- Left sub-component -->
        <div class="flex flex-col flex-1 gap-2 max-xl:flex-auto">
            <!-- General -->
            <div class="bg-white rounded box-shadow dark:bg-gray-900">
                <p class="p-4 mb-4 text-base font-semibold text-gray-800 dark:text-white">
                    @lang('admin::app.sales.shipments.view.ordered-items') ({{count($shipment->items)}})
                </p>

                <div class="grid">
                    <!-- Shipment Items -->
                    @foreach ($shipment->items as $index => $item)
                        <div class="flex justify-between gap-2.5 px-4 py-6">
                            <div class="flex gap-2.5">
                                <!-- Image -->
                                @if ($item->product?->base_image_url)
                                    <img
                                        class="relative h-[60px] max-h-[60px] w-full max-w-[60px] rounded"
                                        src="{{ $item->product->base_image_url }}"
                                    >
                                @else
                                    <div class="relative h-[60px] max-h-[60px] w-full max-w-[60px] rounded border border-dashed border-gray-300 dark:border-gray-800 dark:mix-blend-exclusion dark:invert">
                                        <img src="{{ bagisto_asset('images/product-placeholders/front.svg') }}">

                                        <p class="absolute bottom-1.5 w-full text-center text-[6px] font-semibold text-gray-400">
                                            @lang('admin::app.sales.invoices.view.product-image')
                                        </p>
                                    </div>
                                @endif

                                <div class="grid place-content-start gap-1.5">
                                    <p
                                        class="text-base font-semibold text-gray-800 break-all dark:text-white"
                                        v-pre
                                    >
                                        {{ $item->name }}
                                    </p>

                                    <div class="flex flex-col place-items-start gap-1.5">
                                        @if (isset($item->additional['attributes']))
                                            @foreach ($item->additional['attributes'] as $attribute)
                                                <p
                                                    class="text-gray-600 dark:text-gray-300"
                                                    v-pre
                                                >
                                                    @if (
                                                        ! isset($attribute['attribute_type'])
                                                        || $attribute['attribute_type'] !== 'file'
                                                    )
                                                        {{ $attribute['attribute_name'] }} : {{ $attribute['option_label'] }}
                                                    @else
                                                        {{ $attribute['attribute_name'] }} :

                                                        <a
                                                            href="{{ Storage::url($attribute['option_label']) }}"
                                                            class="text-blue-600 hover:underline"
                                                            download="{{ File::basename($attribute['option_label']) }}"
                                                        >
                                                            {{ File::basename($attribute['option_label']) }}
                                                        </a>
                                                    @endif
                                                </p>
                                            @endforeach
                                        @endif

                                        <p class="text-gray-600 dark:text-gray-300">
                                            @lang('admin::app.sales.shipments.view.sku', ['sku' =>  $item->sku ])
                                        </p>

                                        <p class="text-gray-600 dark:text-gray-300">
                                            @lang('admin::app.sales.shipments.view.qty', ['qty' =>  $item->qty ])
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if ($index < count($shipment->items) - 1)
                            <span class="block w-full border-b dark:border-gray-800"></span>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Right sub-component -->
        <div class="flex w-[360px] max-w-full flex-col gap-2 max-sm:w-full">
            <!-- component 1 -->
            <x-admin::accordion>
                <x-slot:header>
                    <p class="p-2.5 text-base font-semibold text-gray-600 dark:text-gray-300">
                        @lang('admin::app.sales.shipments.view.customer')
                    </p>
                </x-slot>

                <x-slot:content v-pre>
                    <div class="flex flex-col pb-4">
                        <!-- Customer Full Name -->
                        <p 
                            class="font-semibold text-gray-800 dark:text-white"
                            v-text="'{{ $shipment->order->customer_full_name }}'"
                        >
                        </p>

                        <!-- Customer Email -->
                        <p class="text-gray-600 dark:text-gray-300">
                            @lang('admin::app.sales.shipments.view.email', ['email' =>  $shipment->order->customer_email ])
                        </p>
                    </div>

                    <span class="block w-full border-b dark:border-gray-800"></span>

                    @if ($order->billing_address || $order->shipping_address)
                        <!-- Billing Address -->
                        @if ($order->billing_address)
                            <div class="flex items-center justify-between">
                                <p class="py-4 text-base font-semibold text-gray-600 dark:text-gray-300">
                                    @lang('admin::app.sales.shipments.view.billing-address')
                                </p>
                            </div>

                            @include ('admin::sales.address', ['address' => $order->billing_address])

                        @endif

                        <!-- Shipping Address -->
                        @if ($order->shipping_address)
                            <span class="block w-full mt-4 border-b dark:border-gray-800"></span>

                            <div class="flex items-center justify-between">
                                <p class="py-4 text-base font-semibold text-gray-600 dark:text-gray-300">
                                    @lang('admin::app.sales.shipments.view.shipping-address')
                                </p>
                            </div>

                            @include ('admin::sales.address', ['address' => $order->shipping_address])

                        @endif
                    @endif
                </x-slot>
            </x-admin::accordion>

            <!-- component 2 -->
            <x-admin::accordion>
                <x-slot:header>
                    <p class="p-2.5 text-base font-semibold text-gray-600 dark:text-gray-300">
                        @lang('admin::app.sales.shipments.view.order-information')
                    </p>
                </x-slot>

                <x-slot:content>
                    <div class="flex justify-start w-full gap-5">
                        <div class="flex flex-col gap-y-1.5">
                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.sales.shipments.view.order-id')
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.sales.shipments.view.order-date')
                           </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.sales.shipments.view.order-status')
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.sales.shipments.view.channel')
                            </p>
                        </div>

                        <div class="flex flex-col gap-y-1.5">
                            <!-- Order Id -->
                            <p class="font-semibold text-blue-600">
                                <a href="{{ route('admin.sales.orders.view', $order->id) }}">
                                    #{{ $order->increment_id }}
                                </a>
                            </p>

                            <!-- Order Date -->
                            <p class="text-gray-600 dark:text-gray-300">
                                {{ core()->formatDate($order->created_at) }}
                            </p>

                            <!-- Order Status -->
                            <p class="text-gray-600 dark:text-gray-300">
                                {{ $order->status_label }}
                            </p>

                            <!-- Order Channel -->
                            <p 
                                class="text-gray-600 dark:text-gray-300"
                                v-pre
                            >
                                {{ $order->channel_name }}
                            </p>
                        </div>
                    </div>
                </x-slot>
            </x-admin::accordion>

            <!-- Component 3 -->
            <x-admin::accordion>
                <x-slot:header>
                    <p class="p-2.5 text-base font-semibold text-gray-600 dark:text-gray-300">
                        @lang('admin::app.sales.shipments.view.payment-and-shipping')
                    </p>
                </x-slot>

                <x-slot:content>
                    <div class="pb-4">
                        <!-- Payment method -->
                        <p class="font-semibold text-gray-800 dark:text-white">
                            {{ core()->getConfigData('sales.payment_methods.' . $order->payment->method . '.title') }}
                        </p>

                        <p class="text-gray-600 dark:text-gray-300">
                            @lang('admin::app.sales.shipments.view.payment-method')
                        </p>

                        <!-- Currency Code -->
                        <p class="pt-4 font-semibold text-gray-800 dark:text-white">
                            {{ $order->order_currency_code }}
                        </p>

                        <p class="text-gray-600 dark:text-gray-300">
                            @lang('admin::app.sales.shipments.view.currency')
                        </p>
                    </div>

                    <!-- Horizontal Line -->
                    <span class="block w-full border-b dark:border-gray-800"></span>

                    <div class="pt-4">
                        <!-- Shipping Method -->
                        <p
                            class="font-semibold text-gray-800 dark:text-white"
                            v-pre
                        >
                            {{ $order->shipping_title }}
                        </p>

                        <p class="text-gray-600 dark:text-gray-300">
                            @lang('admin::app.sales.shipments.view.shipping-method')
                        </p>

                        <!-- Inventory Source -->
                        <p class="pt-4 font-semibold text-gray-800 dark:text-white">
                            {{ core()->formatBasePrice($order->base_shipping_amount) }}
                        </p>

                        <p class="text-gray-600 dark:text-gray-300">
                            @lang('admin::app.sales.shipments.view.shipping-price')
                        </p>

                        @if (
                            $shipment->inventory_source
                            || $shipment->inventory_source_name
                        )
                            <p
                                class="pt-4 font-semibold text-gray-800 dark:text-white"
                                v-pre
                            >
                                {{ $shipment->inventory_source ? $shipment->inventory_source->name : $shipment->inventory_source_name }}
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.sales.shipments.view.inventory-source')
                            </p>
                        @endif

                        @if ($shipment->carrier_title)
                            <p
                                class="pt-4 font-semibold text-gray-800 dark:text-white"
                                v-pre
                            >
                                {{ $shipment->carrier_title }}
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.sales.shipments.view.carrier-title')
                            </p>
                        @endif

                        @if ($shipment->track_number)
                            <p
                                class="pt-4 font-semibold text-gray-800 dark:text-white"
                                v-pre
                            >
                                @php
                                    $shippingMethod = app(\Illuminate\Support\Facades\Config::get('carriers')[\Illuminate\Support\Str::before($shipment->order->shipping_method, '_')]['class']);
                                @endphp

                                @if ($shippingMethod && method_exists($shippingMethod, 'returnTrackUrl'))
                                    <a
                                        href="{{ $shippingMethod->returnTrackUrl($shipment->track_number) }}"
                                        class="text-blue-600 hover:underline"
                                        target="_blank"
                                    >
                                        {{ $shipment->track_number }}
                                    </a>
                                @else
                                    {{ $shipment->track_number }}
                                @endif
                            </p>

                            <p class="text-gray-600 dark:text-gray-300">
                                @lang('admin::app.sales.shipments.view.tracking-number')
                            </p>
                        @endif

                        @if ($shipment->fedex_shipment_labels)
                            @php
                                $labels = json_decode($shipment->fedex_shipment_labels, true);
                            @endphp
                            
                            @if (is_array($labels) && count($labels) > 0)
                                <div class="pt-4 flex flex-col gap-1">
                                    @foreach($labels as $index => $label)
                                        <p class="font-semibold text-blue-600">
                                            @if(data_get($label, 'encodedLabel'))
                                                <a href="data:application/pdf;base64,{{ data_get($label, 'encodedLabel') }}" download="fedex-label-{{ $shipment->id }}-{{ $index + 1 }}.pdf" class="hover:underline">
                                                    Download Label {{ count($labels) > 1 ? '#' . ($index + 1) : '' }} 
                                                    ({{ data_get($label, 'contentType', 'PDF') }})
                                                </a>
                                            @else
                                                <a href="{{ data_get($label, 'url') }}" target="_blank" class="hover:underline">
                                                    Download Label {{ count($labels) > 1 ? '#' . ($index + 1) : '' }} 
                                                    ({{ data_get($label, 'contentType', 'PDF') }})
                                                </a>
                                            @endif
                                        </p>
                                    @endforeach
                                </div>
                                <p class="text-gray-600 dark:text-gray-300">
                                    Shipping Label
                                </p>
                            @endif
                        @endif

                        @if (!! $pickUp)
                            @php
                                $pickupDetails = json_decode($pickUp->additional_details, true) ?? [];
                                $pickupConfCode = $pickUp->pickup_confirmation_code;
                                $pickupDate = $pickupDetails['scheduledDate'] ?? null;
                                $pickupTime = $pickupDetails['scheduledTime'] ?? null;
                                $pickupLocation = $pickupDetails['output']['location'] ?? null;
                            @endphp

                            <p class="pt-4 font-semibold text-gray-800 dark:text-white" v-pre>
                                {{ $pickupConfCode }}
                                @if($pickupLocation)
                                    ({{ $pickupLocation }})
                                @endif
                            </p>
                            <p class="text-gray-600 dark:text-gray-300">
                                Pickup Confirmation
                            </p>

                            @if ($pickupDate || $pickupTime)
                                <p class="pt-4 font-semibold text-gray-800 dark:text-white" v-pre>
                                    {{ $pickupDate ?? 'N/A' }} 
                                    @if($pickupTime)
                                        at {{ $pickupTime }}
                                    @endif
                                </p>
                                <p class="text-gray-600 dark:text-gray-300">
                                    Pickup Scheduled Time
                                </p>
                            @endif
                        @endif
                    </div>
                </x-slot>
            </x-admin::accordion>
        </div>
    </div>

            <!-- All shipping methods models -->
            
            <!-- Fedex Shipping Method-->
            @if ($isFedexShipment)
                @if (!! $pickUp)
                    @include('fedex::admin.sales.shipments.pickup.cancel')
                @else
                    @include('fedex::admin.sales.shipments.pickup.index')
                @endif
            @endif
        </script>

        <script type="module">
            app.component('v-shipment', {
                template: '#v-shipment-template',

                data() {
                    return {
                        isPickUpOrdering: false,

                        isCancelPickUpOrdering: false,

                        countries: @json(core()->countries()),

                        states: @json(core()->groupedStatesByCountries()),

                        isCheckedDefaultAddress: false,
                    }
                },

                methods: {
                    fedexPickUpOrder(params, { resetForm, setErrors }) {
                        this.isPickUpOrdering = true;
                        
                        params['order_id'] = "{{ $order->id }}";

                        params['shipment_id'] = "{{ $shipment->id }}";

                        // Convert boolean to 0, 1
                        params['default_address'] = + this.isCheckedDefaultAddress;

                        this.$axios.post("{{ route('admin.shipping_fedex.pickup.order') }}", params)
                        .then((response) => {
                            resetForm();

                            this.$refs.fedexPickModal.close();

                            if (response.data.status == 301) {
                                window.location.href = response.data.redirect;

                                return;
                            }

                            this.$emitter.emit('add-flash', { type: 'success', message: response.data.message });
                        })
                        .catch(error => {
                            this.$emitter.emit('add-flash', { type: 'error', message: error.response.data.message });
                        })
                        .then(() => {
                            this.isPickUpOrdering = false;
                        })
                    },

                    cancelFedexPickUpOrder(params, { resetForm, setErrors }) {
                        this.isCancelPickUpOrdering = true;
                        
                        params['order_id'] = "{{ $order->id }}";

                        params['shipment_id'] = "{{ $shipment->id }}";

                        this.$axios.post("{{ route('admin.shipping_fedex.pickup.cancel_order') }}", params)
                        .then((response) => {
                            resetForm();

                            this.$refs.cancelFedexPickUpModal.close();

                            if (response.data.status == 301) {
                                window.location.href = response.data.redirect;

                                return;
                            }

                            this.$emitter.emit('add-flash', { type: 'success', message: response.data.message });
                        })
                        .catch(error => {
                            this.$emitter.emit('add-flash', { type: 'error', message: error.response.data.message });
                        })
                        .then(() => {
                            this.isCancelPickUpOrdering = false;
                        })
                    },
                }
            });
        </script>
    @endPushOnce
</x-admin::layouts>

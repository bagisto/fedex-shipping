<!-- Fedex Modal Form -->
<x-admin::form
    v-slot="{ meta, errors, handleSubmit }"
    as="div"
    ref="cancelPickupForm"
>
    <form
        @submit="handleSubmit($event, cancelFedexPickUpOrder)"
        ref="cancelFedexPickForm"
    >
        <!-- Fedex Cancel Pickup Modal -->
        <x-admin::modal ref="cancelFedexPickUpModal">
            <!-- Modal Header -->
            <x-slot:header>
                <p class="text-lg font-bold text-gray-800 dark:text-white">
                    <span>
                        @lang('fedex::app.admin.sales.shipment.pickup.cancel.cancel-pickup-request')
                    </span>
                </p>
            </x-slot>

            <!-- Modal Content -->
            <x-slot:content>
                 <!-- Street Address -->
                 <x-admin::form.control-group class="!mb-4">
                    <x-admin::form.control-group.label class="!mt-0">
                        @lang('fedex::app.admin.sales.shipment.pickup.cancel.remarks')
                    </x-admin::form.control-group.label>

                    <x-admin::form.control-group.control
                        type="textarea"
                        name="remarks"
                        ::rules="{max:40}"
                        label="{{ trans('fedex::app.admin.sales.shipment.pickup.cancel.remarks') }}"
                        placeholder="{{ trans('fedex::app.admin.sales.shipment.pickup.cancel.remarks-place') }}"
                    >
                    </x-admin::form.control-group.control>

                    <x-admin::form.control-group.error control-name="remarks" />
                </x-admin::form.control-group>
            </x-slot>

            <!-- Modal Footer -->
            <x-slot:footer>
                <div class="flex items-center gap-x-2.5">
                    <x-fedex::admin.button
                        class="primary-button flex-auto max-w-none py-3 px-11 rounded-2xl"
                        title="{{ trans('fedex::app.admin.sales.shipment.pickup.cancel.save') }}"
                        ::loading="isCancelPickUpOrdering"
                        ::disabled="isCancelPickUpOrdering"
                    />
                </div>
            </x-slot>
        </x-admin::modal>
    </form>
</x-admin::form>

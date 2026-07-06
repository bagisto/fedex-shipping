<!-- Fedex Modal Form -->
<x-admin::form
    v-slot="{ meta, errors, handleSubmit }"
    as="div"
    ref="fedexForm"
>
    <form
        @submit="handleSubmit($event, fedexPickUpOrder)"
        ref="fedexPickForm"
    >
        <!-- Fedex Pickup Modal -->
        <x-admin::modal
            ref="fedexPickModal"
        >
            <!-- Modal Header -->
            <x-slot:header>
                <p class="text-lg font-bold text-gray-800 dark:text-white">
                    <span>
                        @lang('fedex::app.admin.sales.shipment.pickup.index.pickup-request')
                    </span>
                </p>
            </x-slot>

            <!-- Modal Content -->
            <x-slot:content>
                <div style="max-height: 30rem !important;overflow-y:auto">
                    <!-- DateTime -->
                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('fedex::app.admin.sales.shipment.pickup.index.select-pickup-datetime')
                        </x-admin::form.control-group.label>

                        <v-field
                            :name="'datetime'"
                            v-slot="{ field }"
                            label="{{ trans('fedex::app.admin.sales.shipment.pickup.index.datetime') }}"
                            :rules="'required'"
                        >
                            <x-admin::flat-picker.datetime ::allow-input="false">
                                <input
                                    :name="'datetime'"
                                    v-bind="field"
                                    :class="[errors['datetime'] ? 'border border-red-500' : '']"
                                    class="min-h-10 flex w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                                >
                            </x-admin::flat-picker.datetime>
                        </v-field>

                        <x-admin::form.control-group.error control-name="datetime" />
                    </x-admin::form.control-group>

                    <!-- Time -->
                    <x-admin::form.control-group>
                        <x-admin::form.control-group.label class="required">
                            @lang('fedex::app.admin.sales.shipment.pickup.index.select-close-time')
                        </x-admin::form.control-group.label>

                        <v-field
                            :name="'time'"
                            v-slot="{ field }"
                            label="{{ trans('fedex::app.admin.sales.shipment.pickup.index.time') }}"
                            :rules="'required'"
                        >
                            <x-fedex::admin.flat-picker.time>
                                <input
                                    :name="'time'"
                                    v-bind="field"
                                    :class="[errors['time'] ? 'border border-red-500' : '']"
                                    class="min-h-10 flex w-full rounded-md border px-3 py-2 text-sm text-gray-600 transition-all hover:border-gray-400 focus:border-gray-400 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:border-gray-400 dark:focus:border-gray-400"
                                >
                            </x-fedex::admin.flat-picker.time>
                        </v-field>

                        <x-admin::form.control-group.error control-name="time" />
                    </x-admin::form.control-group>

                    <!-- Default Address -->
                    <x-admin::form.control-group class="flex items-center gap-2">
                        <input
                            name="default_address"
                            type="checkbox"
                            class="hidden peer"
                            v-model="isCheckedDefaultAddress"
                            id="default_address"
                        />

                        <label
                            for="default_address"
                            class="icon-uncheckbox text-2xl rounded-md cursor-pointer peer-checked:icon-checked peer-checked:text-blue-600"
                        >
                        </label>

                        <label
                            for="default_address"
                            class="text-sm text-gray-800 dark:text-gray-800 font-medium cursor-pointer"
                        >
                            Inventory Source - {{ $shipment->inventory_source ? $shipment->inventory_source->name : $shipment->inventory_source_name }}
                        </label>
                        <x-admin::form.control-group.error control-name="default_address" />
                    </x-admin::form.control-group>

                    <template v-if="! isCheckedDefaultAddress">
                        <!-- Country -->
                        <x-admin::form.control-group class="!mb-4">
                            <x-admin::form.control-group.label class="required !mt-0">
                                @lang('fedex::app.admin.sales.shipment.pickup.index.country')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="select"
                                name="country"
                                v-model="selectedCountry"
                                rules="required"
                                label="{{ trans('fedex::app.admin.sales.shipment.pickup.index.country') }}"
                                placeholder="{{ trans('fedex::app.admin.sales.shipment.pickup.index.country') }}"
                            >
                                <option value="">
                                    @lang('fedex::app.admin.sales.shipment.pickup.index.select-country')
                                </option>

                                <option
                                    v-for="country in countries"
                                    :value="country.code"
                                    v-text="country.name"
                                >
                                </option>
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="country" />
                        </x-admin::form.control-group>

                        <!-- State -->
                        
                        <x-admin::form.control-group class="!mb-4">
                            <x-admin::form.control-group.label class="required !mt-0">
                                @lang('fedex::app.admin.sales.shipment.pickup.index.state')
                            </x-admin::form.control-group.label>

                            <template v-if="!! states[selectedCountry]">
                                <x-admin::form.control-group.control
                                    type="select"
                                    name="state"
                                    rules="required"
                                    label="{{ trans('fedex::app.admin.sales.shipment.pickup.index.state') }}"
                                    placeholder="{{ trans('fedex::app.admin.sales.shipment.pickup.index.state') }}"
                                >
                                    <option
                                        v-for='(state, index) in states[selectedCountry]'
                                        :value="state.code"
                                        v-text="state.default_name"
                                    >
                                    </option>
                                </x-admin::form.control-group.control>
                            </template>

                            <template v-else>
                                <x-admin::form.control-group.control
                                    type="text"
                                    name="state"
                                    rules="required"
                                    label="{{ trans('fedex::app.admin.sales.shipment.pickup.index.state') }}"
                                    placeholder="{{ trans('fedex::app.admin.sales.shipment.pickup.index.state') }}"
                                />
                            </template>

                            <x-admin::form.control-group.error control-name="state" />
                        </x-admin::form.control-group>

                        <!-- City -->
                        <x-admin::form.control-group class="!mb-4">
                            <x-admin::form.control-group.label class="required !mt-0">
                                @lang('fedex::app.admin.sales.shipment.pickup.index.city')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="text"
                                name="city"
                                rules="required"
                                label="{{ trans('fedex::app.admin.sales.shipment.pickup.index.city') }}"
                                placeholder="{{ trans('fedex::app.admin.sales.shipment.pickup.index.city') }}"
                            >
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="city" />
                        </x-admin::form.control-group>

                        <!-- Zip Code -->
                        <x-admin::form.control-group class="!mb-4">
                            <x-admin::form.control-group.label class="required !mt-0">
                                @lang('fedex::app.admin.sales.shipment.pickup.index.zip-code')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="number"
                                name="zip_code"
                                rules="required"
                                label="{{ trans('fedex::app.admin.sales.shipment.pickup.index.zip-code') }}"
                                placeholder="{{ trans('fedex::app.admin.sales.shipment.pickup.index.zip-code') }}"
                            >
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="zip_code" />
                        </x-admin::form.control-group>

                        <!-- Street Address -->
                        <x-admin::form.control-group class="!mb-4">
                            <x-admin::form.control-group.label class="required !mt-0">
                                @lang('fedex::app.admin.sales.shipment.pickup.index.street-address')
                            </x-admin::form.control-group.label>

                            <x-admin::form.control-group.control
                                type="textarea"
                                name="street_address"
                                rules="required"
                                label="{{ trans('fedex::app.admin.sales.shipment.pickup.index.street-address') }}"
                                placeholder="{{ trans('fedex::app.admin.sales.shipment.pickup.index.street-address') }}"
                            >
                            </x-admin::form.control-group.control>

                            <x-admin::form.control-group.error control-name="street_address" />
                        </x-admin::form.control-group>
                    </template>

                    <x-admin::form.control-group class="!mb-4">
                        <x-admin::form.control-group.label class="!mt-0">
                            @lang('fedex::app.admin.sales.shipment.pickup.index.remarks')
                        </x-admin::form.control-group.label>

                        <x-admin::form.control-group.control
                            type="textarea"
                            name="remarks"
                            ::rules="{max:60}"
                            label="{{ trans('fedex::app.admin.sales.shipment.pickup.index.remarks') }}"
                            placeholder="{{ trans('fedex::app.admin.sales.shipment.pickup.index.remarks-place') }}"
                        >
                        </x-admin::form.control-group.control>

                        <x-admin::form.control-group.error control-name="remarks" />
                    </x-admin::form.control-group>
                </div>
            </x-slot>

            <!-- Modal Footer -->
            <x-slot:footer>
                <div class="flex items-center gap-x-2.5">
                    <x-fedex::admin.button
                        class="primary-button flex-auto max-w-none py-3 px-11 rounded-2xl"
                        title="{{ trans('fedex::app.admin.sales.shipment.pickup.index.save') }}"
                        ::loading="isPickUpOrdering"
                        ::disabled="isPickUpOrdering"
                    />
                </div>
            </x-slot>
        </x-admin::modal>
    </form>
</x-admin::form>
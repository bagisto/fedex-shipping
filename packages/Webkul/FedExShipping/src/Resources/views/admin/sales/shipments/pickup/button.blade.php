@if (!!! $pickUp)
    <div
        class="inline-flex w-full max-w-max cursor-pointer items-center justify-between gap-x-2 px-1 py-1.5 text-center font-semibold text-gray-600 transition-all hover:rounded-md hover:bg-gray-200 dark:text-gray-300 dark:hover:bg-gray-800"
        @click="$refs.fedexPickModal.open()"
    >
        <span
            class="icon-ship text-2xl"
            role="presentation"
            tabindex="0"
        >
        </span>

        <button
            class="select-none"
        >
            @lang('fedex::app.admin.sales.shipment.pickup.button.pickup')
        </button>
    </div>
@else
    <div
        class="inline-flex w-full max-w-max cursor-pointer items-center justify-between gap-x-2 px-1 py-1.5 text-center font-semibold text-red-600 transition-all hover:rounded-md hover:bg-gray-200 dark:text-red-300 dark:hover:bg-gray-800"
        @click="$refs.cancelFedexPickUpModal.open();"
    >
        <span
            class="icon-ship text-2xl"
            role="presentation"
            tabindex="0"
            style="color:rgb(220 38 38 / var(--tw-text-opacity))"
        >
        </span>
        
        <button
            class="select-none"
        >
            @lang('fedex::app.admin.sales.shipment.pickup.button.cancel')
        </button>
    </div>
@endif
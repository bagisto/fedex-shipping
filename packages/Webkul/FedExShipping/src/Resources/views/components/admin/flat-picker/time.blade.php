<v-time-picker {{ $attributes }}>
    {{ $slot }}
</v-time-picker>

@pushOnce('scripts')
    <script type="text/x-template" id="v-time-picker-template">
        <span class="w-full relative inline-block">
            <slot></slot>

            <i class="icon-calendar text-2xl text-gray-400 absolute ltr:right-2 rtl:left-2 top-1/2 -translate-y-1/2 pointer-events-none"></i>
        </span>
    </script>

    <script type="module">
        app.component('v-time-picker', {
            template: '#v-time-picker-template',

            props: {
                allowInput: {
                    type: Boolean,

                    default: false,

                    value: String,
                },
            },

            data: function() {
                return {
                    timepicker: null
                };
            },

            mounted: function() {
                let options = this.setOptions();

                this.activate(options);
            },

            methods: {
                setOptions: function() {
                    let self = this;

                    return {
                        altInput: true,
                        allowInput: this.allowInput,
                        dateFormat: "H:i",
                        enableTime: true,
                        noCalendar: true,
                        time_24hr: false,
                        disableMobile: true, /* This property used for rendering flatpicker time in mobile viewport also*/
                        onChange: function(selectedDates, timeStr, instance) {
                            self.$emit("onChange", timeStr);
                        }
                    };
                },

                activate: function(options) {
                    let element = this.$el.getElementsByTagName("input")[0];

                    this.timepicker = new Flatpickr(element, options);
                },

                clear: function() {
                    this.timepicker.clear();
                }
            }
        });
    </script>
@endPushOnce

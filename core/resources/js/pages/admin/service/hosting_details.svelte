<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import seo  from '@/js/components/seo.svelte';
    import { format_date, permit, date_picker, get_amount, billing_cycle, nl2br } from '@/js/stores/helpers';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import { onMount } from "svelte";
    import { default as jq } from 'jquery';
    import SlimSelect from 'slim-select'


    $: title = $page.props.title;
    $: hosting = $page.props.hosting;
    $: statuses = $page.props.statuses;
    $: product = $page.props.product;
    $: users = $page.props.users;
    $: has_account = $page.props.has_account;
    $: account_summary = $page?.props?.account_summary || {};
    $: product_dropdown = $page.props.product_dropdown;
    $: server_group = $page.props.server_group;


    $: form = useForm({
        id: hosting.id,
        reg_date: format_date(hosting.reg_date),
        termination_date: format_date(hosting.termination_date),
        next_due_date: format_date(hosting.next_due_date),
        next_invoice_date: format_date(hosting.next_invoice_date),
        domain: hosting.domain,
        server_id: hosting.server_id,

        dedicated_ip: hosting.dedicated_ip,
        assigned_ips: hosting.assigned_ips,
        billing_cycle: hosting.billing_cycle,
        username: hosting.username,
        password: hosting.password,

        status: hosting.status,
        user_id: hosting.user_id,
        invoice: hosting.invoice.toString(),
        first_payment_amount: get_amount(hosting.first_payment_amount),
        recurring_amount: get_amount(hosting.recurring_amount),
        change_product_id: hosting.change_product_id,

        config_options: hosting.hosting_configs?.reduce((acc, cfg) => {
            acc[cfg.option_id] = cfg.select_id ?? '';
            return acc;
        }, {}) || {},

        //reg_period: domain.reg_period,

        ns1: hosting.ns1,
        ns2: hosting.ns2,

        delete_cancel_request: hosting.delete_cancel_request,

        admin_notes: hosting.admin_notes
    })

    function submit(e) {
        e.preventDefault()
        // Convert invoice back to number for backend
        const formData = {
            ...$form.data(),
            invoice: parseInt($form.invoice)
        };
        $form.transform(() => formData).post(route('admin.order.hosting.update'),{
            preserveScroll: true,
        });
    }


    $: module_form = useForm({
        id: hosting.id,
        hosting_id: hosting.id,
        module_type: '',
        suspend_reason: '',
        suspend_email: '',
        unsuspend_email: ''
    })

    function module_submit(e) {
        e.preventDefault()
        $module_form.post(route('admin.module.command'),{
            preserveScroll: true,
            onSuccess: () => {
                jq('#module')[0].close();
            }
        });
    }


    $: login_form = useForm({
        hosting_id: hosting.id,
    })

    function login(e) {
        e.preventDefault()
        $login_form.post(route('admin.module.login.hosting'),{
            preserveScroll: true,
            replace: true,
            preserveState: false,
            preserveUrl: false,
        });
    }

    let reg, exp, due, inv;

    onMount(() => {
        date_picker(reg, v => $form.reg_date = v);
        date_picker(exp, v => $form.termination_date = v);
        date_picker(due, v => $form.next_due_date = v);
        date_picker(inv, v => $form.next_invoice_date = v);

        "use strict";

        jq('.module_modal').on('click', function () {
            var modal = jq('#module');
            var module_name = jq(this).text();
            var module_type = jq(this).data('type');

            if (module_type == 4) {
                modal.find('.module_name').addClass('text-red-600');
            }else{
                modal.find('.module_name').addClass('text-blue-600');
            }

            if (module_type == 2) {
                jq('.suspend_area').removeClass('hidden');
            } else {
                jq('.suspend_area').addClass('hidden');
            }

            if (module_type == 3) {
                jq('.unsuspend_area').removeClass('hidden');
            } else {
                jq('.unsuspend_area').addClass('hidden');
            }

            modal.find('.module_name').text(module_name);
            modal.find('input[name=module_type]').val(jq(this).data('module'));
            $module_form.module_type = jq(this).data('module');
        });

        jq('.generate_password').on('click', function() {
            var password = generate_password(15);
            jq('#password').val(password);
        });

        function generate_password(passwordLength) {
                var numberChars = "0123456789";
                var upperChars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
                var lowerChars = "abcdefghijklmnopqrstuvwxyz";
                var specialChars = "!$%";
                var allChars = numberChars + upperChars + lowerChars + specialChars;
                var randPasswordArray = Array(passwordLength);

                randPasswordArray[0] = numberChars;
                randPasswordArray[1] = upperChars;
                randPasswordArray[2] = lowerChars;
                randPasswordArray[3] = specialChars;
                randPasswordArray = randPasswordArray.fill(allChars, 4);

                return shuffle_array(randPasswordArray.map(function(x) {
                    return x[Math.floor(Math.random() * x.length)]
                }
            )).join('');
        }

        function shuffle_array(array) {
            for (var i = array.length - 1; i > 0; i--) {
                var j = Math.floor(Math.random() * (i + 1));
                var temp = array[i];
                array[i] = array[j];
                array[j] = temp;
            }
            return array;
        }
        
        jq('.change_product_id').on('change', function () {
            const productId = jq(this).val();
            if (!productId) return false;

            window.location.href = route('admin.change.order.hosting.product', [hosting.id, productId]);
        });

        jq(`.change_product_id option[value=${product.id}]`).prop('selected', true);

        jq('select[name=billing_cycle]').on('change', function () {
            let value = jq('select[name=billing_cycle] option:selected').data('data');
            const cycle = jq(this).val();
            if (cycle == 0) value = 'monthly';
            showSelect(value, product, cycle);
        }).trigger('change');

        for (let i = 0; i < hosting.hosting_configs.length; i++) {
            const selectName = hosting.hosting_configs[i].configurable_group_option_id;
            const selectOption = hosting.hosting_configs[i].configurable_group_sub_option_id;
            jq(`select[name='config_options[${selectName}]'] option[value=${selectOption}]`)
                .prop('selected', true);
        }

        if ($page.props.session.login_url) window.open($page.props.session.login_url, '_blank');

        function showSelect(value, product, cycle = null) {
            try {
                let getColumn = value;
                let getFeeColumn = `${value}_setup_fee`;

                jq('.options').each(function (_, data) {
                    const options = jq(data).find('option');

                    options.each(function (_, dropdown) {
                        const el = jq(dropdown);

                        if (el.data('price')) {
                            const priceForThisItem = el.data('price');
                            const mainText = el.data('text');
                            let display = cycle == 0 ? 'One Time' : pricing(0, null, getColumn, cycle);
                            if (cycle == 0) getColumn = 'monthly';

                            let optionSetupFee = '';
                            if (priceForThisItem[getFeeColumn] > 0) {
                                optionSetupFee = ` + ${gs.cur_sym}${getAmount(priceForThisItem[getFeeColumn])} ${gs.cur_text} Setup Fee`;
                            }

                            const dropdownText = `${gs.cur_sym}${getAmount(priceForThisItem[getColumn])} ${gs.cur_text} ${display} ${optionSetupFee}`;
                            el.text(`${mainText} ${dropdownText}`);
                        }
                    });
                });
            } catch (err) {
                console.error(err);
            }
        }

        function pricing(price, type, column, cycle = null) {
            try {
                if (!price) {
                    column = column.replaceAll('_', ' ');
                    if (cycle == 0) column = 'One Time';
                    return column.replaceAll(/(?:^|\s)\S/g, w => w.toUpperCase());
                }

                const priceData = product.price || {};
                if (!type) {
                    const priceVal = priceData[column] || 0;
                    const feeVal = priceData[`${column}_setup_fee`] || 0;
                    return getAmount(parseFloat(priceVal) + parseFloat(feeVal));
                }

                let amount = 0;
                if (type === 'price') amount = priceData[column];
                else amount = priceData[`${column}_setup_fee`];

                return getAmount(amount);
            } catch (err) {
                console.error(err);
            }
        }

        function getAmount(num, length = 2) {
            return parseFloat(num || 0).toFixed(length);
        }

        new SlimSelect({
            select: '.slim',
            settings: {
                contentPosition: 'fixed',
                contentLocation: jq('#extra')[0],
                searchText: 'No user found',
                searchPlaceholder: 'Search users...'
            }
        });
    })


</script>

<svelte:component this={ seo } title={ title }></svelte:component>

<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(title) }">
        {#if permit('admin.orders.details', $page)}
            <a href="{ route('admin.orders.details', hosting.order_id) }" use:inertia={{ prefetch: true }} class="text-green-700 border border-green-700 hover:bg-green-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                <svg class="w-3.5 h-3.5 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                    <path d="M8 16L16.7201 15.2733C19.4486 15.046 20.0611 14.45 20.3635 11.7289L21 6" stroke-linecap="round"></path>
                    <path d="M6 6H22" stroke-linecap="round"></path>
                    <circle cx="6" cy="20" r="2" ></circle>
                    <circle cx="17" cy="20" r="2" ></circle>
                    <path d="M8 20L15 20" stroke-linecap="round"></path>
                    <path d="M2 2H2.966C3.91068 2 4.73414 2.62459 4.96326 3.51493L7.93852 15.0765C8.08887 15.6608 7.9602 16.2797 7.58824 16.7616L6.63213 18" stroke-linecap="round"></path>
                </svg>
                { t('Order') }
            </a>
        {/if}

        {#if permit('admin.invoices.hosting.all', $page)}
            <a href="{ route('admin.invoices.hosting.all', hosting.id) }" use:inertia={{ prefetch: true }} class="text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                <svg class="w-3.5 h-3.5 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M4 18.6458V8.05426C4 5.20025 4 3.77325 4.87868 2.88663C5.75736 2 7.17157 2 10 2H14C16.8284 2 18.2426 2 19.1213 2.88663C20 3.77325 20 5.20025 20 8.05426V18.6458C20 20.1575 20 20.9133 19.538 21.2108C18.7831 21.6971 17.6161 20.6774 17.0291 20.3073C16.5441 20.0014 16.3017 19.8485 16.0325 19.8397C15.7417 19.8301 15.4949 19.9768 14.9709 20.3073L13.06 21.5124C12.5445 21.8374 12.2868 22 12 22C11.7132 22 11.4555 21.8374 10.94 21.5124L9.02913 20.3073C8.54415 20.0014 8.30166 19.8485 8.03253 19.8397C7.74172 19.8301 7.49493 19.9768 6.97087 20.3073C6.38395 20.6774 5.21687 21.6971 4.46195 21.2108C4 20.9133 4 20.1575 4 18.6458Z" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M11 11H8" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M14 7L8 7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                { t('Invoices') }
            </a>
        {/if}

        {#if permit('admin.module.login.hosting', $page)}
            {#if product.server_group_id}
            <button onclick={login} disabled={!has_account} type="button" class="text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                <svg class="w-3.5 h-3.5 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                    <path d="M3.00006 7.63576C4.6208 4.29965 8.04185 2 12 2C17.5229 2 22 6.47715 22 12C22 17.5228 17.5229 22 12 22C8.04185 22 4.6208 19.7004 3.00006 16.3642" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M11 8C11 8 15 10.946 15 12C15 13.0541 11 16 11 16M14.5 12H2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                { t('Login to ' + (server_group?.get_type ?? 'Control Panel')) }
            </button>
            {/if}
        {/if}

        <button command="show-modal" commandfor="extra" type="button" class="text-indigo-700 border border-indigo-700 hover:bg-indigo-800 focus:outline-none  font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
            <svg class="w-4 h-4 me-2 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M11.992 12H12.001" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M11.9842 16H11.9932" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M11.9998 8H12.0088" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M2.48438 12C2.48438 7.52166 2.48438 5.28249 3.87562 3.89124C5.26686 2.5 7.50603 2.5 11.9844 2.5C16.4627 2.5 18.7019 2.5 20.0931 3.89124C21.4844 5.28249 21.4844 7.52166 21.4844 12C21.4844 16.4783 21.4844 18.7175 20.0931 20.1088C18.7019 21.5 16.4627 21.5 11.9844 21.5C7.50603 21.5 5.26686 21.5 3.87562 20.1088C2.48438 18.7175 2.48438 16.4783 2.48438 12Z" ></path>
            </svg>
            { t('Extra') }
        </button>
    </svelte:component>

    <div class="grid grid-cols-12">
        {#if $page.props.response}
            <div class="col-span-12 bg-red-50 border border-red-200 rounded p-4">
                <p>{@html $page.props.response.metadata.output.raw}</p>
            </div>
        {/if}
    </div>


    {#if product.server_group_id}
        <div class="bg-white border border-gray-200 rounded mb-8">
            <div class="relative px-8" data-hs-scroll-nav="">
                <nav class="hs-scroll-nav-body flex  flex-nowrap gap-x-5 overflow-x-auto snap-x snap-mandatory">
                    <button command="show-modal" commandfor="module" type="button" data-module="1" data-type="1" class="snap-start module_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full">
                        <svg class="w-3 h-3 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                            <path d="M2.5 6C2.5 4.45956 2.5 3.68934 2.84673 3.12353C3.04074 2.80693 3.30693 2.54074 3.62353 2.34673C4.18934 2 4.95956 2 6.5 2C8.04044 2 8.81066 2 9.37647 2.34673C9.69307 2.54074 9.95926 2.80693 10.1533 3.12353C10.5 3.68934 10.5 4.45956 10.5 6C10.5 7.54044 10.5 8.31066 10.1533 8.87647C9.95926 9.19307 9.69307 9.45926 9.37647 9.65327C8.81066 10 8.04044 10 6.5 10C4.95956 10 4.18934 10 3.62353 9.65327C3.30693 9.45926 3.04074 9.19307 2.84673 8.87647C2.5 8.31066 2.5 7.54044 2.5 6Z" />
                            <path d="M3.78166 14.7817C4.82852 13.7348 5.35195 13.2114 5.9721 13.0625C6.3191 12.9792 6.6809 12.9792 7.0279 13.0625C7.64805 13.2114 8.17148 13.7348 9.21834 14.7817C10.2652 15.8285 10.7886 16.3519 10.9375 16.9721C11.0208 17.3191 11.0208 17.6809 10.9375 18.0279C10.7886 18.6481 10.2652 19.1715 9.21834 20.2183C8.17148 21.2652 7.64805 21.7886 7.02791 21.9375C6.6809 22.0208 6.3191 22.0208 5.9721 21.9375C5.35195 21.7886 4.82852 21.2652 3.78166 20.2183C2.7348 19.1715 2.21137 18.6481 2.06248 18.0279C1.97917 17.6809 1.97917 17.3191 2.06248 16.9721C2.21137 16.3519 2.7348 15.8285 3.78166 14.7817Z" />
                            <path d="M14 18C14 16.4596 14 15.6893 14.3467 15.1235C14.5407 14.8069 14.8069 14.5407 15.1235 14.3467C15.6893 14 16.4596 14 18 14C19.5404 14 20.3107 14 20.8765 14.3467C21.1931 14.5407 21.4593 14.8069 21.6533 15.1235C22 15.6893 22 16.4596 22 18C22 19.5404 22 20.3107 21.6533 20.8765C21.4593 21.1931 21.1931 21.4593 20.8765 21.6533C20.3107 22 19.5404 22 18 22C16.4596 22 15.6893 22 15.1235 21.6533C14.8069 21.4593 14.5407 21.1931 14.3467 20.8765C14 20.3107 14 19.5404 14 18Z" />
                            <path d="M18 2V10M22 6L14 6" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        { t('Create') }
                    </button>

                    {#if !hosting.suspend_reason}
                        <button command="show-modal" commandfor="module" type="button" data-module="2" data-type="2" class="snap-start module_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full whitespace-nowrap">
                            <svg class="w-3 h-3 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                <circle cx="12" cy="12" r="10" />
                                <path d="M9.5 9L9.5 15M14.5 9V15" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            { t('Suspend') }
                        </button>
                    {:else}
                        <button command="show-modal" commandfor="module" type="button" data-module="3" data-type="3" class="snap-start module_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full whitespace-nowrap">
                            <svg class="w-3 h-3 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M4 18.6458V8.05426C4 5.20025 4 3.77325 4.87868 2.88663C5.75736 2 7.17157 2 10 2H14C16.8284 2 18.2426 2 19.1213 2.88663C20 3.77325 20 5.20025 20 8.05426V18.6458C20 20.1575 20 20.9133 19.538 21.2108C18.7831 21.6971 17.6161 20.6774 17.0291 20.3073C16.5441 20.0014 16.3017 19.8485 16.0325 19.8397C15.7417 19.8301 15.4949 19.9768 14.9709 20.3073L13.06 21.5124C12.5445 21.8374 12.2868 22 12 22C11.7132 22 11.4555 21.8374 10.94 21.5124L9.02913 20.3073C8.54415 20.0014 8.30166 19.8485 8.03253 19.8397C7.74172 19.8301 7.49493 19.9768 6.97087 20.3073C6.38395 20.6774 5.21687 21.6971 4.46195 21.2108C4 20.9133 4 20.1575 4 18.6458Z" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M11 11H8" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M14 7L8 7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            { t('Unsuspend') }
                        </button>
                    {/if}

                    <button command="show-modal" commandfor="module" type="button" data-module="4" data-type="4" class="snap-start module_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full whitespace-nowrap">
                        <svg class="w-3 h-3 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                            <path d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M14.9994 15L9 9M9.00064 15L15 9" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        { t('Terminate') }
                    </button>

                    <button command="show-modal" commandfor="module" type="button" data-module="5" data-type="5" class="snap-start module_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full whitespace-nowrap">
                        <svg class="w-3 h-3 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M10.5 6.75C10.5 4.67893 8.82107 3 6.75 3C4.67893 3 3 4.67893 3 6.75C3 8.82107 4.67893 10.5 6.75 10.5C8.82107 10.5 10.5 8.82107 10.5 6.75Z" />
                            <path d="M21 17.25C21 15.1789 19.3211 13.5 17.25 13.5C15.1789 13.5 13.5 15.1789 13.5 17.25C13.5 19.3211 15.1789 21 17.25 21C19.3211 21 21 19.3211 21 17.25Z" />
                            <path d="M10.5 17.25C10.5 15.1789 8.82107 13.5 6.75 13.5C4.67893 13.5 3 15.1789 3 17.25C3 19.3211 4.67893 21 6.75 21C8.82107 21 10.5 19.3211 10.5 17.25Z" />
                            <path d="M20.6887 3.93395L20.0661 3.31132C19.651 2.89623 18.978 2.89623 18.5629 3.31131L15.2141 6.66008C14.769 7.10522 14.4656 7.67217 14.3421 8.28947L14 10L15.7105 9.65789C16.3278 9.53443 16.8948 9.23101 17.3399 8.78587L20.6887 5.43711C21.1038 5.02202 21.1038 4.34903 20.6887 3.93395Z" stroke-linejoin="round" />
                        </svg>
                        { t('Change Package') }
                    </button>

                    <button command="show-modal" commandfor="module" type="button" data-module="6" data-type="6" class="snap-start module_modal my-3 h-8 col-span-6 sm:col-span-3 text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center justify-center w-full whitespace-nowrap">
                        <svg class="w-3.5 h-3.5 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M19.5433 10.5L22 11C21.497 5.94668 17.2229 2 12.0247 2C6.48823 2 1.99999 6.47715 1.99999 12C1.99999 17.5228 6.48823 22 12.0247 22C16.1355 22 19.6684 19.5318 21.2153 16" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M10.3371 10.88C9.25713 10.88 8.71713 11.66 8.59713 12.14C8.47713 12.62 8.47713 14.36 8.54913 15.08C8.78913 15.98 9.38913 16.352 9.97713 16.472C10.5171 16.52 12.7971 16.502 13.4571 16.502C14.4171 16.52 15.1371 16.16 15.4371 15.08C15.4971 14.72 15.5571 12.74 15.4071 12.14C15.0891 11.18 14.2971 10.88 13.6971 10.88H10.3371Z" stroke-linecap="round" />
                            <path d="M10.25 10.4585C10.25 10.3985 10.2582 10.0531 10.2596 9.61854C10.2609 9.22145 10.226 8.83854 10.4156 8.48814C11.126 7.07454 13.166 7.21854 13.67 8.65854C13.7573 8.89562 13.7626 9.27146 13.76 9.61854C13.7567 10.062 13.766 10.4585 13.766 10.4585" stroke-linecap="round" />
                        </svg>
                        { t('Change Password') }
                    </button>

                </nav>

                <button type="button" class="hs-scroll-nav-prev hs-scroll-nav-disabled:opacity-50 hs-scroll-nav-disabled:pointer-events-none absolute inset-y-0 start-0 w-8 inline-flex justify-center items-center text-gray-800 hover:bg-gray-800/10 focus:outline-hidden focus:bg-gray-800/10 rounded-s-lg">
                    <span class="text-2xl" aria-hidden="true">
                        <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6"></path>
                        </svg>
                    </span>
                    <span class="sr-only">Previous</span>
                </button>
                <button type="button" class="hs-scroll-nav-next hs-scroll-nav-disabled:opacity-50 hs-scroll-nav-disabled:pointer-events-none absolute inset-y-0 end-0 w-8 inline-flex justify-center items-center text-gray-800 hover:bg-gray-800/10 focus:outline-hidden focus:bg-gray-800/10 rounded-e-lg">
                    <span class="sr-only">Next</span>
                    <span class="text-2xl" aria-hidden="true">
                        <svg class="shrink-0 size-5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6"></path>
                        </svg>
                    </span>
                </button>
            </div>
        </div>
    {/if}


    <div class="grid grid-cols-12">
        {#if hosting.suspend_reason}
            <div class="col-span-12 text-center mb-5 bg-yellow-50 border border-yellow-200 rounded p-4">
                <div class="text-yellow-700">
                    <h6>{ t('Account Suspended') }</h6>
                    <small>{ hosting.suspend_date }</small>
                </div>
                <p class="text-yellow-600">{ hosting.suspend_reason }</p>
            </div>
        {/if}
    </div>


    <div class="grid grid-cols-12 gap-4">
        <div class="col-span-12 { product.server_group_id ? 'md:col-span-8' : 'md:col-span-12' }">
            <div class="bg-white border border-gray-200 rounded  p-4">
                <form onsubmit="{ submit }">
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div class="">
                            <label for="reg_date" class="block mb-1.5 text-sm font-medium text-gray-700">{ t('Registration Date') }</label>
                            <input type="text" bind:this={reg} bind:value={$form.reg_date} id="reg_date" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                        </div>
                        <div class="">
                            <label for="next_due_date" class="block mb-1.5 text-sm font-medium text-gray-700">{ t('Next Due Date') }</label>
                            <input type="text" bind:this={due} bind:value={$form.next_due_date} id="next_due_date" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                        </div>
                        <div class="">
                            <label for="next_invoice_date" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Next Invoice Date') }</label>
                            <input type="text" bind:this={inv} bind:value={$form.next_invoice_date} id="next_invoice_date" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                        </div>
                        <div class="">
                            <label for="termination_date" class="block mb-1.5 text-sm font-medium text-gray-700">{ t('Termination Date') }</label>
                            <input type="text" bind:this={exp} bind:value={$form.termination_date} id="termination_date" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                        </div>
                        <div class="">
                            <label for="first_payment_amount" class="block mb-1.5 text-sm font-semibold text-gray-600">{ t('First Payment Amount') }</label>
                            <div class="flex rounded-md">
                                <input type="number" bind:value={$form.first_payment_amount} id="first_payment_amount" step="any" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-s-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 invoice-item" required />
                                <span class="px-4 inline-flex items-center min-w-fit rounded-e-md border border-s-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_text }</span>
                            </div>
                        </div>
                        <div class="">
                            <label for="recurring_amount" class="block mb-1.5 text-sm font-semibold text-gray-600">{ t('Recurring Amount') }</label>
                            <div class="flex rounded-md">
                                <input type="number" bind:value={$form.recurring_amount} id="recurring_amount"  step="any" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-s-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 invoice-item" required />
                                <span class="px-4 inline-flex items-center min-w-fit rounded-e-md border border-s-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_text }</span>
                            </div>
                        </div>
                        <div class="">
                            <label for="change_product_id" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Product/Service') }</label>
                            <select name="change_product_id" bind:value={$form.change_product_id} id="change_product_id" class="w-full change_product_id border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" >
                                {@html product_dropdown}
                            </select>
                        </div>
                        <div class="">
                            <label for="server_id" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Server') }</label>
                            <select bind:value={$form.server_id} id="server_id" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" >
                                {#if product.server_group}
                                    <option value="">{ t('Select One') }</option>
                                    {#each product.server_group.servers as server}
                                        <option value={server.id}>
                                            {server.hostname} - {server.name}
                                        </option>
                                    {/each}
                                {:else}
                                    <option value="">{ t('N/A') }</option>
                                {/if}
                            </select>
                        </div>
                        <div class="">
                            <label for="domain" class="block mb-1.5 text-sm font-medium text-gray-600">{ t(product.product_type == 3 ? 'Hostname' : 'Domain') }</label>
                            <input type="text" bind:value={$form.domain} id="domain" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                        </div>
                        <div class="">
                            <label for="dedicated_ip" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Dedicated IP') }</label>
                            <input type="text" id="dedicated_ip" bind:value={$form.dedicated_ip} class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                        </div>

                        {#if product.product_type == 3}
                            <div class="">
                                <label for="assigned_ips" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Assigned IPs') }</label>
                                <textarea id="assigned_ips" bind:value={$form.assigned_ips} rows="1" class="border border-gray-300 block p-2.5 w-full text-sm font-medium text-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>
                            <div class="">
                                <label for="ns1" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Nameserver 1') }</label>
                                <input type="text" id="ns1" bind:value={$form.ns1} class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                            </div>
                            <div class="">
                                <label for="ns2" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Nameserver 2') }</label>
                                <input type="text" id="ns2" bind:value={$form.ns2} class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                            </div>
                        {/if}

                            
                        <div class="">
                            <label for="username" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Username') }</label>
                            <input type="text" id="username" bind:value={$form.username} class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                        </div>
                        <div class="">
                            <label for="password" class="flex items-center mb-1.5 text-sm font-medium text-gray-600">
                                { t('Password') }
                                <span class="text-green-600 flex items-center ml-2 text-xs cursor-pointer generate_password">
                                    <svg class="size-3 fill-none stroke-current stroke-[1.5] mr-0.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                        <path d="M20 11H22C21.497 5.94668 17.2229 2 12.0247 2C6.48823 2 2 6.47715 2 12C2 17.5228 6.48823 22 12.0247 22C16.1355 22 19.6684 19.5318 21.2154 16" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M14.25 10.9824V9.1905C14.25 7.98072 13.2426 7 12 7C10.7574 7 9.75 7.98072 9.75 9.1905V10.9824M12 17C10.067 17 8.5 15.4744 8.5 13.5926C8.5 11.7107 10.067 10.1851 12 10.1851C13.933 10.1851 15.5 11.7107 15.5 13.5926C15.5 15.4744 13.933 17 12 17Z" stroke-linecap="round" />
                                    </svg>
                                    { t('New') }
                                </span>
                            </label>
                            <input type="text" id="password" bind:value={$form.password} class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" autocomplete="off" />
                        </div>
                        <div class="">
                            <label for="status" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Status') }</label>
                            <select bind:value={$form.status} id="status" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" >
                                <option value="">{ t('Select One') }</option>
                                {#each Object.entries(statuses) as [key, value]}
                                    <option value={ +key }>{ value }</option>
                                {/each}
                            </select>
                        </div>
                        <div class="">
                            <label for="billing_cycle" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Billing Cycle') }</label>
                            <select name="billing_cycle" bind:value={$form.billing_cycle} id="billing_cycle" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" >
                                <option value="">{ t('Select One') }</option>
                                {#each billing_cycle() as cycle}
                                    <option value={cycle.index} data-data={cycle.billing_cycle}>
                                        {cycle.show_text}
                                    </option>
                                {/each}
                            </select>
                        </div>

                        {#each product.get_configs as config}
                            {#each config.group.active_options as option}
                                <div class="">
                                    <label for="billing_cycle" class="block mb-1.5 text-sm font-medium text-gray-600">{ t(option.name) }</label>
                                    <select bind:value={form.config_options[option.id]} class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" >
                                        <option value="">{ t('Select One') }</option>
                                        {#if option.active_sub_options.length > 0}
                                            {#each option.active_sub_options as sub_option}
                                                <option value={sub_option.id} data-price={sub_option.get_only_price}  data-text={sub_option.name} >
                                                    { t(sub_option.name) }
                                                </option>
                                            {/each}
                                        {:else}
                                            <option value="">{ t('N/A') }</option>
                                        {/if}
                                    </select>
                                </div>
                            {/each}
                        {/each}

                        <div class="">
                            <label for="admin_notes" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Description') }</label>
                            <textarea id="admin_notes" bind:value={$form.admin_notes} rows="1" class="border border-gray-300 block p-2.5 w-full text-sm font-medium text-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>

                        {#if hosting.cancel_request}
                            <div class="col-span-full">
                                <label for="delete_cancel_request" class="block mb-2 text-sm font-semibold text-gray-500">
                                    {#if permit('admin.cancel.requests', $page)}
                                        <a href="{ route('admin.cancel.requests', { id: hosting.cancel_request.id }) }" class="text-red-500">{t('Reason for Cancellation Request')}</a>
                                    {:else}
                                        <a href="javascript:void(0)" class="text-red-500">{t('Reason for Cancellation Request')}</a>
                                    {/if}
                                    <small>({hosting.cancel_request.type_name || hosting.cancel_request.type})</small>
                                </label>
                                <input type="text" bind:value={ $form.delete_cancel_request } id="delete_cancel_request" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                                <label for="delete_cancel_request">{t('Delete Cancellation Request')}</label>

                                <p class="text-red-500" innerHTML={nl2br(hosting.cancel_request.reason)}></p>
                            </div>
                        {/if}

                        

                        {#if permit('admin.order.hosting.update', $page)}
                            <div class="col-span-full mt-2">
                                <button type="submit" disabled={$form.processing} class="col-span-full mt-3 inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-3 text-sm font-semibold text-white hover:bg-blue-500">
                                    {#if $form.processing}
                                        <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                        </svg>
                                        { t('Loading') }...
                                    {:else}
                                        { t('Submit') }
                                    {/if}
                                </button>
                            </div>
                        {/if}
                    </div>
                </form>
            </div>
        </div>
        
        {#if product.server_group_id}
            <div class="col-span-12 md:col-span-4">
                <ul class="flex flex-col divide-y divide-neutral-200 bg-white rounded px-4 py-1">
                    {#if Object.keys(account_summary || {}).length > 0}
                        {#each Object.entries(account_summary) as [key, value]}
                            <li class="inline-flex items-center justify-between gap-x-2 py-3 px-2 text-sm font-medium text-gray-800">
                                <span class="font-semibold">{ key }</span>
                                <span class="{value ? 'font-bold' : ''}">{ value ?? 'N/A' }</span>
                            </li>
                        {/each}
                    {:else}
                        <li class="inline-flex items-center justify-center gap-x-2 py-3 px-2 text-sm font-medium text-gray-800">
                            <span class="font-semibold">{ t('No Data') }</span>
                        </li>
                    {/if}
                </ul>
            </div>
        {/if}
    </div>


    <el-dialog>
        <dialog id="module" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <!-- svelte-ignore component_name_lowercase -->
                    <form onsubmit={module_submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-start sm:mt-0 sm:ml-4">
                                    <h3 id="dialog-title" class="text-base font-semibold text-gray-700">{ t('Confirm Module Command') }</h3>
                                    <div class="mt-2">
                                        <p id="dialog-body" class="text-sm text-gray-400">{ t('Are you sure you want to run the') } <span class="module_name text-blue-600 font-medium"></span> { t('function') }?</p>
                                    </div>
                                    <div class="w-full my-3 suspend_area">
                                        <label for="suspend_reason" class="block mb-2 text-sm font-semibold text-gray-500">{ t('Reason') }<span class="text-red-500">*</span></label>
                                        <textarea id="suspend_reason" bind:value={$module_form.suspend_reason} maxlength="255" rows="4" class="bg-gray-50 border border-gray-300 block p-2.5 w-full text-sm font-medium text-gray-600  rounded-lg focus:ring-blue-500 focus:border-blue-500"></textarea>
                                    </div>
                                    <div class="flex items-center mt-2 md:mt-0 suspend_area">
                                        <input type="checkbox" id="suspend" bind:checked={$module_form.suspend_email} class="h-4 w-4 text-blue-600 border-gray-300 rounded"/>
                                        <label for="suspend" class="ml-2 font-semibold text-gray-500 text-sm">{ t('Send Suspension Email') } </label>
                                    </div>
                                    <div class="flex items-center mt-2 md:mt-0 unsuspend_area">
                                        <input type="checkbox" id="unsuspend" bind:checked={$module_form.unsuspend_email} class="h-4 w-4 text-blue-600 border-gray-300 rounded"/>
                                        <label for="unsuspend" class="ml-2 font-semibold text-gray-500 text-sm">{ t('Send Unsuspension Email') } </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$module_form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $module_form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-3 h-3 me-1 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                {/if}
                                { t('Yes') }
                            </button>
                            <button type="button" command="close" commandfor="confirm" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

    <el-dialog>
        <dialog id="extra" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full min-w-[350px] sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <form onsubmit={submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-2 text-start sm:mt-0 sm:ml-4 flex-1 h-">
                                    <h3 id="dialog-title" class="text-lg font-semibold text-gray-700">{ t('Extra') }</h3>
                                    <div class="max-h-[70vh] sm:max-h-[65vh] overflow-x-hidden overflow-y-auto">
                                        <div class="w-full mt-3">
                                            <label for="user_id" class="block mb-2 text-sm font-medium text-gray-500">Owner</label>
                                            <select id="user_id" bind:value={$form.user_id} style="background-color: #f9fafb; border: 1px solid #d1d5db; color: #4b5563; font-size: 0.875rem; border-radius: 0.5rem; width: 100%; padding: 0.625rem;" class="slim" required>
                                                {#each users as user}
                                                    <option style="font-size: 0.875rem; color: #4b5563; background-color: #f9fafb;" value="{ user.id }">{ user.email }</option>
                                                {/each}
                                            </select>
                                        </div>
                                        <div class="w-full mt-3">
                                            <label for="invoice" class="block mb-2 text-sm font-medium text-gray-500">Invoice</label>
                                            <select id="invoice" bind:value={$form.invoice} class="bg-gray-50 border border-gray-300 text-gray-600 placeholder:text-gray-400 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                                                <option value="0">Allow</option>
                                                <option value="1">Disallow</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Loading') }...
                                {:else}
                                    { t('Submit') }
                                {/if}
                            </button>
                            <button type="button" command="close" commandfor="extra" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>
</svelte:component>

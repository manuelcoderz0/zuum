<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import { permit, showAmount } from '@/js/stores/helpers.js';
    import { page, useForm, inertia } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import { default as jq } from 'jquery';
    import { onMount } from 'svelte';
    import SlimSelect from 'slim-select'
    import 'slim-select/styles'

    onMount(() => {

        "use strict"
        jq('.bal-btn').click(function() {
            var act = jq(this).data('act');
            $balance_form.act = act;
            if (act == 'add') {
                jq('.type').text('Add');
            } else {
                jq('.type').text('Subtract');
            }
        });


        new SlimSelect({
            select: '.slim',
            settings: {
                searchText: 'No results found',
                searchPlaceholder: 'Search or add new...'
            },
            events: {
                addable: function (value) { return value },
            }
        });

        // Set initial dial code on page load
        const initialDialCode = jq('select[name=country_code] :selected').data('mobile_code');
        if (initialDialCode) {
            jq('.mobile-code').text(`+${initialDialCode}`);
        }

        // Update dial code when country changes
        jq(document).on('change', 'select[name=country_code]', function () {
            const dialCode = jq(this).find(':selected').data('mobile_code');
            jq('.mobile-code').text(`+${dialCode}`);
        });
    });


    $: title = $page.props.title;
    $: user  = $page.props.user;
    $: balance = $page.props.balance;
    $: countries = $page.props.countries;
    $: total_deposit = $page.props.total_deposit;

    //$: console.log(balance);

    $: form = useForm({
        reason: '',
    })

    $: balance_form = useForm({
        act: '',
        amount: '',
        remark: '',
    })

    $: details_form = useForm({
        firstname: user.firstname,
        lastname: user.lastname,
        email: user.email,
        mobile: user.mobile,
        country_code: user.country_code,
        ev: user.ev,
        sv: user.sv,
    })


    function submit(e) {
        e.preventDefault()
        $form.post( route('admin.users.status', user.id), {
            preserveScroll: true,
            onSuccess: () => {
                $form.reset();
                jq('#status')[0].close();
            },
        });
    }

    function balance_submit(e) {
        e.preventDefault()
        $balance_form.post( route('admin.users.add.sub.balance', user.id), {
            preserveScroll: true,
            onSuccess: () => {
                $balance_form.reset();
                jq('#balance')[0].close();
            },
        });
    }

    function details_submit(e) {
        e.preventDefault()
        $details_form.post( route('admin.users.update', [user.id]), {
            preserveScroll: true,
        });
    }

</script>


<style>
    @media (min-width: 640px) {
        .sm\:col-span-2 {
            grid-column: span 2 / span 2;
        }
    }
   
</style>


<svelte:head>
    <title>{ title }</title>
</svelte:head>


<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(title) }">
        <a href="{ route('admin.users.login', user.id) }" target="_blank" class="text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-3 py-2 text-sm text-center hover:text-white inline-flex items-center">
            <svg class="w-4 h-4 me-2 stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                <path d="M3.00006 7.63576C4.6208 4.29965 8.04185 2 12 2C17.5229 2 22 6.47715 22 12C22 17.5228 17.5229 22 12 22C8.04185 22 4.6208 19.7004 3.00006 16.3642" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M11 8C11 8 15 10.946 15 12C15 13.0541 11 16 11 16M14.5 12H2" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            { t('Login as User') }
        </a>
    </svelte:component>


    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 gap-5">
        <div class="flex w-full">
            <div class="bg-indigo-800 w-[80%] rounded-l p-5">
                <h6 class="text-white font-medium">{ t('Balance') }</h6>
                <h4 class="text-white text-xl font-bold">{ showAmount(balance) }</h4>
            </div>
            <div class="bg-indigo-600 w-[20%] rounded-r flex items-center justify-center text-white">
                <svg class="size-6 stroke-2 stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                    <path d="M3 8.5H15C17.8284 8.5 19.2426 8.5 20.1213 9.37868C21 10.2574 21 11.6716 21 14.5V15.5C21 18.3284 21 19.7426 20.1213 20.6213C19.2426 21.5 17.8284 21.5 15 21.5H9C6.17157 21.5 4.75736 21.5 3.87868 20.6213C3 19.7426 3 18.3284 3 15.5V8.5Z" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M15 8.49833V4.1103C15 3.22096 14.279 2.5 13.3897 2.5C13.1336 2.5 12.8812 2.56108 12.6534 2.67818L3.7623 7.24927C3.29424 7.48991 3 7.97203 3 8.49833"  stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M17.5 15.5C17.7761 15.5 18 15.2761 18 15C18 14.7239 17.7761 14.5 17.5 14.5M17.5 15.5C17.2239 15.5 17 15.2761 17 15C17 14.7239 17.2239 14.5 17.5 14.5M17.5 15.5V14.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
        </div>
        <div class="flex w-full">
            <div class="bg-green-800 w-[80%] rounded-l p-5">
                <h6 class="text-white font-medium">{ t('Payments') }</h6>
                <h4 class="text-white text-xl font-bold">{ showAmount(total_deposit) }</h4>
            </div>
            <div class="bg-green-600 w-[20%] rounded-r flex items-center justify-center text-white">
                <svg class="size-6 stroke-2 stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M3.3457 16.1976L16.1747 3.36866M18.6316 11.0556L16.4321 13.2551M14.5549 15.1099L13.5762 16.0886" stroke-linecap="round"></path>
                    <path d="M3.17467 16.1411C1.60844 14.5749 1.60844 12.0355 3.17467 10.4693L10.4693 3.17467C12.0355 1.60844 14.5749 1.60844 16.1411 3.17467L20.8253 7.85891C22.3916 9.42514 22.3916 11.9645 20.8253 13.5307L13.5307 20.8253C11.9645 22.3916 9.42514 22.3916 7.85891 20.8253L3.17467 16.1411Z"></path>
                    <path d="M4 22H20" stroke-linecap="round"></path>
                </svg>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-3 mt-8">
        {#if permit('admin.users.add.sub.balance', $page)}
            <div class="flex-grow">
                <button command="show-modal" commandfor="balance" type="button" data-act="add" class="px-3 py-2 w-full text-sm font-medium text-center inline-flex justify-center items-center text-white bg-green-600 rounded hover:bg-green-700 transform hover:translate-y-[-2px] focus:outline-none bal-btn">
                    <svg class="size-4 me-1 stroke-2 stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                        <path d="M12 8V16M16 12H8" stroke-linecap="round" stroke-linejoin="round" />
                        <circle cx="12" cy="12" r="10" />
                    </svg>
                    { t('Balance') }
                </button>
            </div>
            <div class="grow">
                <button command="show-modal" commandfor="balance" type="button" data-act="sub" class="px-3 py-2 w-full text-sm font-medium text-center inline-flex justify-center items-center text-white bg-red-600 rounded hover:bg-red-700 transform hover:translate-y-[-2px] focus:outline-none bal-btn">
                    <svg class="size-4 me-1 stroke-2 stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                        <path d="M16 12H8" stroke-linecap="round" stroke-linejoin="round"></path>
                        <circle cx="12" cy="12" r="10" ></circle>
                    </svg>
                    { t('Balance') }
                </button>
            </div>
        {/if}

        {#if permit('admin.users.notification.log', $page)}
            <div class="flex-grow">
                <a href="{ route('admin.report.login.history') }?search={ user.username }" use:inertia={{ prefetch: true }}  class="px-3 py-2 w-full text-sm font-medium text-center inline-flex justify-center items-center text-white bg-blue-600 rounded hover:bg-blue-700 transform hover:translate-y-[-2px] focus:outline-none">
                    <svg class="size-4 me-1 stroke-2 stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                        <path d="M12 5.5L21 5.5" stroke-linecap="round" />
                        <path d="M12 12L21 12" stroke-linecap="round" />
                        <path d="M12 18.5L21 18.5" stroke-linecap="round" />
                        <path d="M8 5.5H3M4.04167 8L6.95833 3M6.95833 8L4.04167 3" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M8 18.5H3M4.04167 21L6.95833 16M6.95833 21L4.04167 16" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    { t('Logins') }
                </a>
            </div>
        {/if}


        {#if permit('admin.users.notification.log', $page)}
            <div class="flex-grow">
                <a href="{ route('admin.users.notification.log', user.id) }" use:inertia={{ prefetch: true }} class="px-3 py-2 w-full text-sm font-medium text-center inline-flex justify-center items-center text-white bg-gray-600 rounded hover:bg-gray-700 transform hover:translate-y-[-2px] focus:outline-none">
                    <svg class="size-4 me-1 stroke-2 stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                        <path d="M19 18V9.5C19 5.63401 15.866 2.5 12 2.5C8.13401 2.5 5 5.63401 5 9.5V18" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M20.5 18H3.5" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M13.5 20C13.5 20.8284 12.8284 21.5 12 21.5M10.5 20C10.5 20.8284 11.1716 21.5 12 21.5M12 21.5V20" stroke-linejoin="round" />
                    </svg>
                    { t('Notifications') }
                </a>
            </div>
        {/if}

        {#if user.status === 1}
            <div class="flex-grow">
                <button command="show-modal" commandfor="status" type="button" class="px-3 py-2 w-full text-sm font-medium text-center inline-flex justify-center items-center text-white bg-yellow-600 rounded hover:bg-yellow-700 transform hover:translate-y-[-2px] focus:outline-none">
                    <svg class="size-4 me-1 stroke-2 stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"  fill="none">
                        <path d="M14.5 8C14.5 5.23858 12.2614 3 9.5 3C6.73858 3 4.5 5.23858 4.5 8C4.5 10.7614 6.73858 13 9.5 13C12.2614 13 14.5 10.7614 14.5 8Z"  stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M2.5 20C2.5 16.134 5.63401 13 9.5 13C10.5736 13 11.5907 13.2417 12.5 13.6736" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M15.55 15.05L20.45 19.95M21.5 17.5C21.5 15.567 19.933 14 18 14C16.067 14 14.5 15.567 14.5 17.5C14.5 19.433 16.067 21 18 21C19.933 21 21.5 19.433 21.5 17.5Z"  stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                    { t('Ban User') }
                </button>
            </div>
        {:else}
            <div class="flex-grow">
                <button command="show-modal" commandfor="status" type="button" class="px-3 py-2 w-full text-sm font-medium text-center inline-flex justify-center items-center text-white bg-green-600 rounded hover:bg-green-700 transform hover:translate-y-[-2px] focus:outline-none">
                    <svg class="size-4 me-1 stroke-2 stroke-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                        <path d="M15 8C15 5.23858 12.7614 3 10 3C7.23858 3 5 5.23858 5 8C5 10.7614 7.23858 13 10 13C12.7614 13 15 10.7614 15 8Z" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M3 20C3 16.134 6.13401 13 10 13C11.9587 13 13.7295 13.8045 15 15.101"  stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M13 18.5C13 18.5 14.3485 19.0067 15 21C15 21 18.1765 16 21 15" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    { t('Unban User') }
                </button>
            </div>
        {/if}
    </div>

    <div class="bg-white rounded-md mt-8">
        <div class="border-b border-gray-200 p-3">
            <h4 class="font-semibold text-lg">{ t('Information of') } { user.fullname }</h4>
        </div>
        <form onsubmit={details_submit} action="">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 gap-4 p-3">
                <div class="">
                    <label for="firstname" class="block mb-2 text-sm font-medium text-gray-500">{ t('First Name') }</label>
                    <input type="text" bind:value={$details_form.firstname} id="firstname" class="bg-gray-50 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                </div>

                <div class="">
                    <label for="lastname" class="block mb-2 text-sm font-medium text-gray-500">{ t('Last Name') }</label>
                    <input type="text" bind:value={$details_form.lastname} id="lastname" class="bg-gray-50 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                </div>

                <div class="">
                    <label for="email" class="block mb-2 text-sm font-medium text-gray-500">{ t('Email') }</label>
                    <input type="email" bind:value={$details_form.email} id="email" class="bg-gray-50 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                </div>

                <div class="">
                    <label for="mobile" class="block mb-2 text-sm font-medium text-gray-500">{ t('Mobile Number') }</label>
                    <div class="flex">
                        <span class="inline-flex items-center px-3 text-sm text-gray-600 bg-gray-200 border rounded-e-0 border-gray-300 font-medium border-e-0 rounded-s-md mobile-code">
                            +{ user.dial_code }
                        </span>
                        <input type="number" bind:value={$details_form.mobile} id="mobile" class="rounded-none rounded-e-lg bg-gray-50 border border-gray-300 font-medium text-gray-600 block flex-1 min-w-0 w-full text-sm p-2.5 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>


                <div class="relative w-full col-span-1 sm:col-span-2">
                    <label for="country" class="block mb-2 text-sm font-medium text-gray-500">{ t('Country') }</label>
                    <!-- Choices.js-enhanced select -->
                    <select name="country_code" id="country" bind:value={$details_form.country_code} style="background-color: #f9fafb; border: 1px solid #d1d5db; font-weight: 500; color: #4b5563; font-size: 0.875rem; border-radius: 0.5rem; padding: 0.625rem;" class="slim" required>
                        {#each countries as country}
                            <option style="font-size: 0.875rem; font-color: #4b5563;" value={country.code} data-mobile_code={country.dial_code}>{country.country}</option>
                        {/each}
                    </select>
                </div>
         

                <div>
                    <label for="ev" class="block mb-2 text-sm font-medium text-gray-500">{ t('Email Verification') }</label>
                    <label class="inline-block w-full cursor-pointer">
                        <input type="checkbox" id="ev" class="peer hidden" bind:checked={$details_form.ev} />
                        <div class="px-4 py-2 text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                            <span class="enable">Unverified</span>
                            <span class="disable hidden">Verified</span>
                        </div>
                    </label>
                </div>

                <div>
                    <label for="sv" class="block mb-2 text-sm font-medium text-gray-500">{ t('Mobile Verification') }</label>
                    <label class="inline-block w-full cursor-pointer">
                        <input type="checkbox" id="sv" class="peer hidden" bind:checked={$details_form.sv} />
                        <div class="px-4 py-2 text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                            <span class="enable">Unverified</span>
                            <span class="disable hidden">Verified</span>
                        </div>
                    </label>
                </div>

                <div class="col-span-1 sm:col-span-2 mt-2">
                    <button type="submit" disabled={$details_form.processing} class="px-5 py-2.5 w-full text-sm font-medium text-white inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-blue-800 rounded-lg text-center">
                        {#if $details_form.processing}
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
            </div>
        </form>
    </div>

    <el-dialog>
        <dialog id="balance" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full min-w-[350px] sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <form onsubmit={balance_submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>

                                <div class="mt-2 text-start sm:mt-0 sm:ml-4 flex-1">         
                                    <h3 id="dialog-title" class="text-base font-semibold text-gray-700"><span class="type"></span> <span>{ t('Balance') }</span> </h3>                                       
                                    <input type="hidden" bind:value={$balance_form.act}>
                                    <div class="w-full mt-3">
                                        <label for="amount" class="block mb-2 text-sm font-medium text-gray-500">{ t('Amount') }</label>
                                        <input type="number" step="any" bind:value={$balance_form.amount} id="amount" class="bg-gray-50 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" placeholder="{ t('Please provide positive amount') }" required />
                                    </div>
                                    
                                    <div class="w-full mt-3">
                                        <label for="remark" class="block mb-2 text-sm font-medium text-gray-500">{ t('Remark') }</label>
                                        <textarea id="remark" bind:value={$balance_form.remark} rows="4" class="bg-gray-50 border border-gray-300 block p-2.5 w-full text-sm font-medium text-gray-600  rounded-lg focus:ring-blue-500 focus:border-blue-500" placeholder="{ t('Remark') }" required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$balance_form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $balance_form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Loading') }...
                                {:else}
                                    { t('Continue') }
                                {/if}
                            </button>
                            <button type="button" command="close" commandfor="balance" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">{ t('Cancel') }</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

    <el-dialog>
        <dialog id="status" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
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
                                <div class="mt-2 text-start sm:mt-0 sm:ml-4 flex-1">
                                    {#if user.status === 1}
                                        <h3 id="dialog-title" class="text-base font-semibold text-gray-700">{ t('Ban User') }</h3>
                                        <div class="mt-2">
                                            <p id="dialog-body" class="text-sm text-gray-400">{ t('If you ban this user he/she won\'t able to access his/her dashboard.') }</p>
                                        </div>
                                        <div class="w-full mt-3">
                                            <label for="reason" class="block mb-2 text-sm font-medium text-gray-500">{ t('Reason') }</label>
                                            <textarea id="reason" bind:value={$form.reason} rows="4" class="bg-gray-50 border border-gray-300 block p-2.5 w-full text-sm font-medium text-gray-600  rounded-lg focus:ring-blue-500 focus:border-blue-500" required></textarea>
                                        </div>
                                    {:else}
                                        <h3 id="dialog-title" class="text-base font-semibold text-gray-700">{ t('Unban User') }</h3>
                                        <div class="mt-2">
                                            <h6 class="text-sm font-semibold text-gray-400">{ t('Are you sure to unban this user?') }</h6>
                                            <p id="dialog-body" class="text-sm text-gray-400 mt-2">{ t('Ban reason was:') } { user.ban_reason }</p>
                                        </div>
                                    {/if}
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
                                    { t('Continue') }
                                {/if}
                            </button>
                            <button type="button" command="close" commandfor="status" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">{ t('Cancel') }</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

</svelte:component>

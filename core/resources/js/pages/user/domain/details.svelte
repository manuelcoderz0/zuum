<script>
    import layout  from '@/js/pages/layouts/master.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { showAmount } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { DateTime as dt } from 'luxon';
    import { default as jq } from 'jquery';

    $: page_title = $page.props.page_title;
    $: domain = $page.props.domain;
    $: register = $page.props.register;
    $: renew_pricing = $page.props.renew_pricing;

    $: invoice_overdue = $page.props.invoice_overdue;

    //$: console.log(register);

    $: nsform = useForm({
        domain_id: domain.id,
        ns1: domain.ns1,
        ns2: domain.ns2,
        ns3: domain.ns3,
        ns4: domain.ns4
    })

    $: renew_form = useForm({
        domain_id: domain.id,
        renew_year: ''
    })

    function submit(e) {
        e.preventDefault()
        $nsform.post( route('user.domain.nameserver.update'), {
            preserveScroll: true,
        })
    }

    function renew_submit(e) {
        e.preventDefault()
        $renew_form.post( route('shopping.cart.domain.renew'), {
            preserveScroll: true,
        })
    }


    $: epp_form = useForm({ domain_id: domain.id })
    function epp_submit(e) {
        e.preventDefault()
        $epp_form.post( route('user.domain.epp.get'), {
            preserveScroll: true,
            onSuccess: () => {
                jq('#epp')[0].close();
            },
            onError: () => {
                jq('#epp')[0].close();
            }
        })
    }

    $: lock_form = useForm({ domain_id: domain.id })
    function lock_submit(e) {
        e.preventDefault()
        $lock_form.post( route('user.domain.registrarlock.update'), {
            preserveScroll: true,
            onSuccess: () => {
                jq('#lock')[0].close();
            },
            onError: () => {
                jq('#lock')[0].close();
            }
        })
    }
</script>



<svelte:component this={layout}>
    <section class="bg-gradient-to-r from-[#2B3EB8] to-[#4855DC] py-8 lg:py-10">
        <div class="mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20 relative">   
            <h2 class="text-2xl md:text-3xl font-semibold text-white tracking-wider">{ page_title }</h2>
            <div class="bg-white rounded-t rounded-b-none absolute bottom-[-32px] lg:bottom-[-40px] right-[60px] lg:right-[80px] hidden md:block">
                <span class="w-0 h-0 border-t-0 border-b-[34px] border-l-[60px] border-b-white border-l-transparent absolute left-[-58px] bottom-[-4px]"></span>
                <ul class="text-sm text-gray-600 bg-transparent py-1 px-6 relative flex flex-wrap items-center list-style-none mb-0 rounded border-t-2 border-white">
                    <li class="text-[#4855DC] inline-block relative pe-6 last:pe-0 last-of-type:before:hidden before:absolute before:top-1/2 before:end-3 before:-translate-y-1/2 before:size-1 before:bg-gray-300 before:rounded-full">
                        <a href="{ route('user.home') }" use:inertia={{ prefetch: true }}> { t('Dashboard') }</a>       
                    </li>
                    <li class="inline-block relative pe-6 last:pe-0 last-of-type:before:hidden before:absolute before:top-1/2 before:end-3 before:-translate-y-1/2 before:size-1 before:bg-gray-300 before:rounded-full">
                        { page_title }     
                    </li>
                </ul>
            </div>
        </div>
    </section>


    <section class="bg-white py-12 lg:py-16">
        <div class="xl:flex mx-auto max-w-[85rem] px-6 sm:px-6 md:px-15 lg:px-20 gap-8">
            <div class="hidden xl:block w-[260px] shadow bg-gray-100 rounded-lg p-6 sticky top-[25px] md:top-[100px] self-start h-max">
                <h2 class="text-lg font-medium mb-4">{ t('Actions') }</h2>
                <ul class="space-y-2 text-sm">
                    <li class="">
                        <a href="{ route('register.domain') }" use:inertia={{ prefetch: true }} class="text-gray-600 w-full bg-white p-2 rounded-lg hover:bg-gray-200 flex items-center">
                            <svg class="size-4 stroke-current stroke-[1.5] fill-none mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10"  />
                                <path d="M8 12C8 18 12 22 12 22C12 22 16 18 16 12C16 6 12 2 12 2C12 2 8 6 8 12Z" stroke-linejoin="round" />
                                <path d="M21 15H3" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M21 9H3" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            { t('Register Domain') }
                        </a>
                    </li>
                    <li class="">
                        <a href="#" class="text-gray-600 w-full bg-white p-2 rounded-lg hover:bg-gray-200 flex items-center">
                            <svg class="size-4 stroke-current stroke-[1.5] fill-none mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" />
                                <path d="M13.6314 12.525C14.1397 13.1552 15.1725 13.9359 14.9886 14.3065M14.9886 14.3065C15.091 14.6845 14.0911 15.4315 13.6292 16.0014M14.9886 14.3065C12.9059 14.3518 11.6315 14.0999 10.4014 12.875C9.12028 11.5993 8.90953 10.2054 9.01322 7.99683" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            { t('Transfer Domain') }
                        </a>
                    </li>
                    <li class="">
                        <a href="#" class="text-gray-600 w-full bg-white p-2 rounded-lg hover:bg-gray-200 flex items-center">
                            <svg class="size-4 stroke-current stroke-[1.5] fill-none mr-1.5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M8 16L16.7201 15.2733C19.4486 15.046 20.0611 14.45 20.3635 11.7289L21 6" stroke-linecap="round" />
                                <path d="M6 6H22"  stroke-linecap="round" />
                                <circle cx="6" cy="20" r="2" />
                                <circle cx="17" cy="20" r="2"  />
                                <path d="M8 20L15 20"  stroke-linecap="round" />
                                <path d="M2 2H2.966C3.91068 2 4.73414 2.62459 4.96326 3.51493L7.93852 15.0765C8.08887 15.6608 7.9602 16.2797 7.58824 16.7616L6.63213 18" stroke-linecap="round" />
                            </svg>
                            { t('View Cart') }
                        </a>
                    </li>
                </ul>
            </div>


            <div class="xl:flex-1">
                {#if invoice_overdue}
                    <div class="bg-gray-100 border border-red-400 text-sm text-gray-600 rounded-lg p-4 mb-5" role="alert" tabindex="-1" aria-labelledby="hs-link-on-right-label">
                        <div class="flex items-center ">
                            <div class="shrink-0">
                                <svg class="shrink-0 size-4 mt-0.5 stroke-red-400" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <path d="M12 16v-4"></path>
                                    <path d="M12 8h.01"></path>
                                </svg>
                            </div>
                            <div class="flex-1 flex items-cecnter justify-between ms-2">
                                <p id="hs-link-on-right-label" class="text-sm">
                                    You have an overdue invoice.
                                </p>
                                <p class="text-sm mt-0 md:ms-6">
                                    <a href="{ route('user.invoice.view', invoice_overdue.id) }" use:inertia={{ prefetch: true }}  class="text-white bg-red-400 p-1.5 rounded-md hover:bg-red-500 focus:outline-hidden focus:text-gray-500 font-medium whitespace-nowrap">
                                        Details
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                {/if}
                
                <div class="bg-gray-100 rounded-lg p-6">
                    {#if domain.status !== 1}
                        <div class="bg-yellow-50 border border-yellow-200 text-sm text-yellow-800 rounded-lg p-4 mb-4" role="alert" tabindex="-1" aria-labelledby="hs-with-description-label">
                            <div class="flex">
                                <div class="shrink-0">
                                    <svg class="shrink-0 size-4 mt-0.5" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"></path>
                                        <path d="M12 9v4"></path>
                                        <path d="M12 17h.01"></path>
                                    </svg>
                                </div>
                                <div class="ms-4">
                                    <h3 id="hs-with-description-label" class="text-sm font-semibold text-yellow-800">
                                        { t('Domain not active') }
                                    </h3>
                                    <div class="mt-1 text-sm text-yellow-700">
                                        { t('This domain is not currently active. Domains cannot be managed unless active') }
                                    </div>
                                </div>
                            </div>
                        </div>
                    {/if}

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <h6 class="text-base font-medium mb-1">{ t('Domain Name') }</h6>
                            <span class="text-blue-600 text-sm"><a href="http://{ domain.domain }" target="_blank">{ domain.domain }</a></span>
                        </div>
                        <div>
                            <h6 class="text-base font-medium mb-1">{ t('Registration Date') }</h6>
                            <span class="text-gray-600 text-sm">{ domain.reg_date ? dt.fromISO(domain.reg_date).toFormat('dd LLL yyyy hh:mm a') : 'N/A' }</span>
                        </div>
                        <div>
                            <h6 class="text-base font-medium mb-1">{ t('Next Due Date') }</h6>
                            <span class="text-gray-600 text-sm">{ domain.next_due_date ? dt.fromISO(domain.next_due_date).toFormat('dd LLL yyyy hh:mm a') : 'N/A' }</span>
                        </div>
                        <div>
                            <h6 class="text-base font-medium mb-1">{ t('Status') }</h6>
                            <span class="text-gray-600 text-sm">{ @html domain.show_status }</span>
                        </div>
                        <div>
                            <h6 class="text-base font-medium mb-1">{ t('First Payment Amount') }</h6>
                            <span class="text-gray-600 text-sm">{ showAmount(domain.first_payment_amount) }</span>
                        </div>
                        <div>
                            <h6 class="text-base font-medium mb-1">{ t('Recurring Amount') }</h6>
                            <span class="text-gray-600 text-sm">
                                { showAmount(domain.recurring_amount) } { domain.reg_period } { t('Year/s') }
                                {#if domain.id_protection}
                                    { t('with ID Protection') }
                                {/if}
                            </span>
                        </div>
                    </div>

                    {#if domain.status == 1}
                        <h6 class="text-base font-medium pt-8 mb-2.5">{ t('What would you like to do today') }</h6>
                        <div class="flex flex-col text-left">
                            <span class="mb-2 text-sm text-blue-600 font-medium cursor-pointer">
                                <button command="show-modal" commandfor="nameservers" type="button" class=" text-left cursor-pointer">{ t('Change the nameservers your domain points to') }</button>
                            </span>
                            <span class="mb-2 text-sm text-blue-600 font-medium">
                                <a class="" href="{ register ? route('user.domain.contact', domain.id) : 'javascript:void(0)' }" use:inertia={{ prefetch: true }}>
                                    { t('Update the WHOIS contact information for your domain') }
                                </a>
                            </span>
                            <span class="mb-2 text-sm text-blue-600 font-medium cursor-pointer">
                                <button command="show-modal" commandfor="epp" type="button" class=" text-left cursor-pointer">{ t('Get Auth/EPP Code') }</button>
                            </span>
                            <span class="mb-2 text-sm text-blue-600 font-medium cursor-pointer">
                                <button command="show-modal" commandfor="lock" type="button" class=" text-left cursor-pointer">{ t('Update Registrar Lock') }</button>
                            </span>
                            <span class="text-sm text-blue-600 font-medium">
                                <button command="show-modal" commandfor="renew" type="button" class=" text-left cursor-pointer">{ t('Renew Your Domain') }</button>
                            </span>
                        </div>
                    {/if}
                </div>
            </div>
        </div>
    </section>



    <el-dialog>
        <dialog id="nameservers" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <!-- svelte-ignore a11y-no-noninteractive-tabindex -->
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
                                    <h3 id="dialog-title" class="text-lg font-semibold text-gray-700">{ t('Change Nameservers') }</h3>
                                    <p class="text-gray-400 text-sm mb-3">{ t('You can change where your domain points to here. Please be aware changes can take up to 24 hours to propagate') }</p>
                                    <div class="mb-3">
                                        <label for="ns1" class="block text-sm font-medium mb-2">{ t('Nameserver 1') }</label>
                                        <input type="text" bind:value={ $nsform.ns1 } id="ns1" class="py-2.5 sm:py-3 px-4 block w-full bg-gray-50 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="ns1.example.com" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="ns2" class="block text-sm font-medium mb-2">{ t('Nameserver 2') }</label>
                                        <input type="text" bind:value={ $nsform.ns2 } id="ns2" class="py-2.5 sm:py-3 px-4 block w-full bg-gray-50 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="ns2.example.com" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="ns3" class="block text-sm font-medium mb-2">{ t('Nameserver 3') }</label>
                                        <input type="text" bind:value={ $nsform.ns3 } id="ns3" class="py-2.5 sm:py-3 px-4 block w-full bg-gray-50 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="ns3.example.com">
                                    </div>
                                    <div class="mb-3">
                                        <label for="ns4" class="block text-sm font-medium mb-2">{ t('Nameserver 4') }</label>
                                        <input type="text" bind:value={ $nsform.ns4 } id="ns4" class="py-2.5 sm:py-3 px-4 block w-full bg-gray-50 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="ns4.example.com">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$nsform.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $nsform.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Saving') }...
                                {:else}
                                    { t('Submit') }
                                {/if}
                            </button>
                            <button type="button" command="close" commandfor="nameservers" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

    <el-dialog>
        <dialog id="epp" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <!-- svelte-ignore a11y-no-noninteractive-tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full min-w-[350px] sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <form onsubmit={epp_submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-2 text-start sm:mt-0 sm:ml-4 flex-1">
                                    <h3 id="dialog-title" class="text-lg font-semibold text-gray-700">
                                        { t('Auth/Epp Code') } 
                                    </h3>
                                    <p class="text-gray-400 text-sm mb-3">{ t('You can get your Epp Code if you want to transfer your domain. If you don\'t see the code below, check your email.') }</p>
                                    {#if domain.auth_code}
                                        <div class="mb-3">
                                            <label for="epp" class="block text-sm font-medium mb-2">{ t('Code') }</label>
                                            <input type="text" value="{ domain.auth_code }" id="epp" class="py-2.5 sm:py-3 px-4 block w-full bg-gray-50 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" readonly/>
                                        </div>
                                    {/if}
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$epp_form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $epp_form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Fetching') }...
                                {:else}
                                    { t('Get Code') }
                                {/if}
                            </button>
                            <button type="button" command="close" commandfor="epp" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

    <el-dialog>
        <dialog id="lock" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <!-- svelte-ignore a11y-no-noninteractive-tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full min-w-[350px] sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <form onsubmit={lock_submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-2 text-start sm:mt-0 sm:ml-4 flex-1">
                                    <h3 id="dialog-title" class="text-lg font-semibold text-gray-700">
                                        { t('Registrar Lock') } 
                                    </h3>
                                    <p class="text-gray-400 text-sm mb-3">{ t('Enable registrar lock to secure and protect against unauthorised transfer of your domain.') }</p>
                                   
                                    <div class="mb-3">
                                        <label for="lock" class="block mb-2 text-sm font-medium">{ t('Status') }</label>
                                        <label class="inline-block w-full cursor-pointer">
                                            <input type="checkbox" id="lock" class="peer hidden" bind:checked={ domain.registrar_lock } />
                                            <div class="px-4 py-2 text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                                <span class="enable">Disabled</span>
                                                <span class="disable hidden">Enabled</span>
                                            </div>
                                        </label>
                                    </div>
                                   
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$lock_form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $lock_form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Saving') }...
                                {:else}
                                    { t('Submit') }
                                {/if}
                            </button>
                            <button type="button" command="close" commandfor="lock" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

    <el-dialog>
        <dialog id="renew" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <!-- svelte-ignore a11y-no-noninteractive-tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full min-w-[350px] sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <form onsubmit={renew_submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-2 text-start sm:mt-0 sm:ml-4 flex-1">
                                    <h3 id="dialog-title" class="text-lg font-semibold text-gray-700">
                                        { t('Domain Renewal') } 
                                        <small class="text-sm">
                                            (<a href="http://{ domain.domain }" class="text-blue-600">{ domain.domain }</a>)
                                        </small>
                                    </h3>
                                    <p class="text-gray-400 text-sm mb-3">{ t('Expiry Date') }: { dt.fromISO(domain.expiry_date).toFormat('dd LLL yyyy hh:mm a') }</p>
                                    <div class="mb-3">
                                        <label for="renew_year" class="block text-sm font-medium mb-2">{ t('Nameserver 1') }</label>
                                        <select bind:value={ $renew_form.renew_year } id="renew_year" class="py-2.5 sm:py-3 px-4 block w-full bg-gray-50 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" required>
                                            {#if Object.keys(renew_pricing).length > 0}
                                                {#each Object.entries(renew_pricing) as [year, data]}
                                                    <option value={year}>
                                                        {year} Year/s @ {showAmount(data.renew)}
                                                    </option>
                                                {/each}
                                            {:else}
                                                <option>N/A</option>
                                            {/if}
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$renew_form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $renew_form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Saving') }...
                                {:else}
                                    { t('Submit') }
                                {/if}
                            </button>
                            <button type="button" command="close" commandfor="renew" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>
</svelte:component>
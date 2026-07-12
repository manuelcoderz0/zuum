<script>
    import layout  from '@/js/pages/layouts/app.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { showAmount, billing_cycle, nl2br } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';

    $: page_title = $page.props.page_title;
    $: carts = $page.props.carts;
    $: applied_coupon = $page.props.applied_coupon;

    $: subtotal = carts.reduce((sum, cart) => sum + Math.round(cart.total * 100) / 100, 0);
    $: discount = carts.reduce((sum, cart) => sum + Math.round(cart.discount * 100) / 100, 0);
    $: after_discount = carts.reduce((sum, cart) => sum + Math.round(cart.after_discount * 100) / 100, 0);

    //$: console.log(carts);

    $: checkout = useForm();
    function create_checkout(e) {
        e.preventDefault()
        $checkout.post(route('user.invoice.create'), {
            preserveScroll: true,
        })
    }

    $: remove_coupon = useForm();
    function rem_submit(e) {
        e.preventDefault()
        $remove_coupon.post(route('shopping.cart.coupon.remove'), {
            preserveScroll: true,
        })
    }


    $: add_coupon = useForm({
        coupon_code: ''
    })

    function add_submit(e) {
        e.preventDefault()
        $add_coupon.post(route('shopping.cart.coupon'), {
            preserveScroll: true,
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
            <div class="hidden xl:block w-[260px] shadow bg-gray-100 rounded-lg p-6 sticky xl:top-[100px] self-start h-max">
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
                <h4 class="text-lg mb-3">{ t('Review & Checkout') }</h4>
                
                <div class="grid grid-cols-1">
                    <div class="flex flex-col">
                        <div class="-my-2 -mx-4 sm:-mx-6 lg:-mx-8 overflow-x-auto">
                            <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                                <div class="overflow-hidden shadow ring-opacity-5 md:rounded-lg">
                                    <table class="min-w-full divide-y divide-gray-300">
                                        <thead class="bg-gray-100">
                                            <tr>
                                                <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-700 sm:pl-6 min-w-[250px] md:min-w-[300px]">{ t('Product/Options') }</th>
                                                <th scope="col" class="px-3 py-3.5 text-end text-sm font-semibold text-gray-700">{ t('Price/Cycle') }</th>
                                                <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                                    <span class="sr-only">{ t('Action') }</span>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200 bg-white">
                                            {#each carts as cart}
                                                <tr>
                                                    {#if cart.product_id && !cart.domain_setup_id && !cart.domain_id}
                                                        <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-600 sm:w-auto sm:pl-6 sm:max-w-none">
                                                            <span class="font-bold flex items-center">
                                                                { cart.product.name }
                                                                <a href="" class="flex items-center text-xs text-red-600 ms-2">
                                                                    <svg class="size-3 stroke-red-600 stroke-[2.5] me-0.5 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                                                        <path d="M8.17151 19.8284L19.8284 8.17157C20.3736 7.62632 20.6462 7.3537 20.792 7.0596C21.0693 6.50005 21.0693 5.8431 20.792 5.28354C20.6462 4.98945 20.3736 4.71682 19.8284 4.17157C19.2831 3.62632 19.0105 3.3537 18.7164 3.20796C18.1568 2.93068 17.4999 2.93068 16.9403 3.20796C16.6462 3.3537 16.3736 3.62632 15.8284 4.17157L4.17151 15.8284C3.59345 16.4064 3.30442 16.6955 3.15218 17.063C2.99994 17.4305 2.99994 17.8393 2.99994 18.6568V20.9999H5.34308C6.16059 20.9999 6.56934 20.9999 6.93688 20.8477C7.30442 20.6955 7.59345 20.4064 8.17151 19.8284Z" stroke-linecap="round" stroke-linejoin="round" />
                                                                        <path d="M12 21H18" stroke-linecap="round" stroke-linejoin="round" />
                                                                        <path d="M14.5 5.5L18.5 9.5" stroke-linecap="round" stroke-linejoin="round" />
                                                                    </svg>
                                                                    { t('Edit') }
                                                                </a>
                                                            </span> 
                                                            <span class="block">{ cart.product.service_category.name }</span>
                                                            <span class="block text-blue-600 text-xs">{ cart.domain }</span>

                                                            <dl class="hidden font-normal">
                                                                <dt class="sr-only sm:hidden">{ t('Date') }</dt>
                                                                <dd class="sm:hidden text-gray-600 mt-1 truncate"> dvzv/srgs </dd>
                                                            </dl>
                                                        </td>
                                                        
                                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600 text-end relative ">
                                                            <span>{ showAmount(cart.price) }</span>
                                                            <span class="block text-xs">{ billing_cycle(cart.billing_cycle, true)?.show_text }</span>
                                                            <span class="block text-xs">{ showAmount(cart.setup_fee) } { t('Setup Fee') }</span>
                                                        </td>

                                                    
                                                        <td class="relative whitespace-nowrap text-gray-600 py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                            <a href="{ route('shopping.cart.remove', cart.id) }" use:inertia class="p-1 text-xs font-medium text-center inline-flex items-center rounded-full hover:bg-red-200">
                                                                <svg class="size-3.5 stroke-red-600 stroke-[2.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                                                    <path d="M19.5 5.5L19.0982 12.0062M4.5 5.5L5.10461 15.5248C5.25945 18.0922 5.33688 19.3759 5.97868 20.299C6.296 20.7554 6.7048 21.1407 7.17905 21.4302C7.85035 21.84 8.68108 21.9631 10 22"  stroke-linecap="round" />
                                                                    <path d="M20 15L13 21.9995M20 22L13 15.0005" stroke-linecap="round" stroke-linejoin="round" />
                                                                    <path d="M3 5.5H21M16.0557 5.5L15.3731 4.09173C14.9196 3.15626 14.6928 2.68852 14.3017 2.39681C14.215 2.3321 14.1231 2.27454 14.027 2.2247C13.5939 2 13.0741 2 12.0345 2C10.9688 2 10.436 2 9.99568 2.23412C9.8981 2.28601 9.80498 2.3459 9.71729 2.41317C9.32164 2.7167 9.10063 3.20155 8.65861 4.17126L8.05292 5.5" stroke-linecap="round" />
                                                                </svg>
                                                            </a>
                                                        </td>
                                                    {:else}
                                                        
                                                        <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-600 sm:w-auto sm:pl-6 sm:max-w-none">
                                                            {#if cart.type == 4}
                                                                <span class="font-bold flex items-center">
                                                                    { t('Domain Renew') }
                                                                    <a href="{ route('user.domain.details', cart.domain_id) }" use:inertia class="flex items-center text-xs text-red-600 ms-2">
                                                                        <svg class="size-3 stroke-red-600 stroke-[2.5] me-0.5 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                                                            <path d="M8.17151 19.8284L19.8284 8.17157C20.3736 7.62632 20.6462 7.3537 20.792 7.0596C21.0693 6.50005 21.0693 5.8431 20.792 5.28354C20.6462 4.98945 20.3736 4.71682 19.8284 4.17157C19.2831 3.62632 19.0105 3.3537 18.7164 3.20796C18.1568 2.93068 17.4999 2.93068 16.9403 3.20796C16.6462 3.3537 16.3736 3.62632 15.8284 4.17157L4.17151 15.8284C3.59345 16.4064 3.30442 16.6955 3.15218 17.063C2.99994 17.4305 2.99994 17.8393 2.99994 18.6568V20.9999H5.34308C6.16059 20.9999 6.56934 20.9999 6.93688 20.8477C7.30442 20.6955 7.59345 20.4064 8.17151 19.8284Z" stroke-linecap="round" stroke-linejoin="round" />
                                                                            <path d="M12 21H18" stroke-linecap="round" stroke-linejoin="round" />
                                                                            <path d="M14.5 5.5L18.5 9.5" stroke-linecap="round" stroke-linejoin="round" />
                                                                        </svg>
                                                                        { t('Edit') }
                                                                    </a>
                                                                </span>
                                                            {:else if cart.type == 5}
                                                                <span class="font-bold flex items-center">
                                                                    { t('Domain Transfer') }
                                                                    <a href="{ route('user.domain.details', cart.domain_id) }" use:inertia class="flex items-center text-xs text-red-600 ms-2">
                                                                        <svg class="size-3 stroke-red-600 stroke-[2.5] me-0.5 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                                                            <path d="M8.17151 19.8284L19.8284 8.17157C20.3736 7.62632 20.6462 7.3537 20.792 7.0596C21.0693 6.50005 21.0693 5.8431 20.792 5.28354C20.6462 4.98945 20.3736 4.71682 19.8284 4.17157C19.2831 3.62632 19.0105 3.3537 18.7164 3.20796C18.1568 2.93068 17.4999 2.93068 16.9403 3.20796C16.6462 3.3537 16.3736 3.62632 15.8284 4.17157L4.17151 15.8284C3.59345 16.4064 3.30442 16.6955 3.15218 17.063C2.99994 17.4305 2.99994 17.8393 2.99994 18.6568V20.9999H5.34308C6.16059 20.9999 6.56934 20.9999 6.93688 20.8477C7.30442 20.6955 7.59345 20.4064 8.17151 19.8284Z" stroke-linecap="round" stroke-linejoin="round" />
                                                                            <path d="M12 21H18" stroke-linecap="round" stroke-linejoin="round" />
                                                                            <path d="M14.5 5.5L18.5 9.5" stroke-linecap="round" stroke-linejoin="round" />
                                                                        </svg>
                                                                        { t('Edit') }
                                                                    </a>
                                                                </span>
                                                            {:else}
                                                                <span class="font-bold flex items-center">
                                                                    { t('Domain Registration') }
                                                                    <a href="{ route('shopping.cart.config.domain', cart.id) }" use:inertia class="flex items-center text-xs text-red-600 ms-2">
                                                                        <svg class="size-3 stroke-red-600 stroke-[2.5] me-0.5 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                                                            <path d="M8.17151 19.8284L19.8284 8.17157C20.3736 7.62632 20.6462 7.3537 20.792 7.0596C21.0693 6.50005 21.0693 5.8431 20.792 5.28354C20.6462 4.98945 20.3736 4.71682 19.8284 4.17157C19.2831 3.62632 19.0105 3.3537 18.7164 3.20796C18.1568 2.93068 17.4999 2.93068 16.9403 3.20796C16.6462 3.3537 16.3736 3.62632 15.8284 4.17157L4.17151 15.8284C3.59345 16.4064 3.30442 16.6955 3.15218 17.063C2.99994 17.4305 2.99994 17.8393 2.99994 18.6568V20.9999H5.34308C6.16059 20.9999 6.56934 20.9999 6.93688 20.8477C7.30442 20.6955 7.59345 20.4064 8.17151 19.8284Z" stroke-linecap="round" stroke-linejoin="round" />
                                                                            <path d="M12 21H18" stroke-linecap="round" stroke-linejoin="round" />
                                                                            <path d="M14.5 5.5L18.5 9.5" stroke-linecap="round" stroke-linejoin="round" />
                                                                        </svg>
                                                                        { t('Edit') }
                                                                    </a>
                                                                </span>
                                                            {/if}
                                                            <span class="block">
                                                                { cart.domain } - { cart.reg_period } { t('Year') }
                                                                { cart.id_protection ? ` (${ t('with ID Protection') })` : '' }
                                                            </span>
                                                        </td>
                                                        
                                                        <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-600 text-end relative ">
                                                            <span>{ showAmount(cart.price) }</span>
                                                            {#if cart.id_protection}
                                                                <span class="block text-xs">{ showAmount(cart.setup_fee) } { t('ID Protection') }</span>
                                                            {/if}
                                                        </td>

                                                    
                                                        <td class="relative whitespace-nowrap text-gray-600 py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                                            <a href="{ route('shopping.cart.remove', cart.id) }" use:inertia class="p-1 text-xs font-medium text-center inline-flex items-center rounded-full hover:bg-red-200">
                                                                <svg class="size-3.5 stroke-red-600 stroke-[2.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                                                    <path d="M19.5 5.5L19.0982 12.0062M4.5 5.5L5.10461 15.5248C5.25945 18.0922 5.33688 19.3759 5.97868 20.299C6.296 20.7554 6.7048 21.1407 7.17905 21.4302C7.85035 21.84 8.68108 21.9631 10 22"  stroke-linecap="round" />
                                                                    <path d="M20 15L13 21.9995M20 22L13 15.0005" stroke-linecap="round" stroke-linejoin="round" />
                                                                    <path d="M3 5.5H21M16.0557 5.5L15.3731 4.09173C14.9196 3.15626 14.6928 2.68852 14.3017 2.39681C14.215 2.3321 14.1231 2.27454 14.027 2.2247C13.5939 2 13.0741 2 12.0345 2C10.9688 2 10.436 2 9.99568 2.23412C9.8981 2.28601 9.80498 2.3459 9.71729 2.41317C9.32164 2.7167 9.10063 3.20155 8.65861 4.17126L8.05292 5.5" stroke-linecap="round" />
                                                                </svg>
                                                            </a>
                                                        </td>
                                                    {/if}
                                                </tr>
                                            {:else}
                                                <tr>
                                                    <td colspan="3" class="text-center py-4 text-sm text-gray-500">
                                                        { t('Nothing in cart yet.') }
                                                    </td>
                                                </tr>
                                            {/each}
                                        </tbody>
                                    </table>

                                    {#if carts.length > 0}
                                        <div class="py-3.5 px-5.5">
                                            <a href="{ route('shopping.cart.empty') }" use:inertia class="px-2 py-1 text-xs font-medium text-center inline-flex items-center text-white rounded focus:outline-none bg-red-600 hover:bg-red-700 focus:ring-red-800">
                                                <svg class="size-3 stroke-current stroke-[2.5] fill-none mr-1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                                    <path d="M19.5 5.5L18.8803 15.5251C18.7219 18.0864 18.6428 19.3671 18.0008 20.2879C17.6833 20.7431 17.2747 21.1273 16.8007 21.416C15.8421 22 14.559 22 11.9927 22C9.42312 22 8.1383 22 7.17905 21.4149C6.7048 21.1257 6.296 20.7408 5.97868 20.2848C5.33688 19.3626 5.25945 18.0801 5.10461 15.5152L4.5 5.5" stroke-linecap="round" />
                                                    <path d="M3 5.5H21M16.0557 5.5L15.3731 4.09173C14.9196 3.15626 14.6928 2.68852 14.3017 2.39681C14.215 2.3321 14.1231 2.27454 14.027 2.2247C13.5939 2 13.0741 2 12.0345 2C10.9688 2 10.436 2 9.99568 2.23412C9.8981 2.28601 9.80498 2.3459 9.71729 2.41317C9.32164 2.7167 9.10063 3.20155 8.65861 4.17126L8.05292 5.5" stroke-linecap="round" />
                                                    <path d="M9.5 16.5L9.5 10.5" stroke-linecap="round" />
                                                    <path d="M14.5 16.5L14.5 10.5" stroke-linecap="round" />
                                                </svg>
                                                { t('Empty Cart') }
                                            </a>
                                        </div>
                                    {/if}
                                </div>
                            </div>                  
                        </div>
                    </div>
                </div>

                {#if carts.length > 0}
                    <div class="my-8 bg-gray-100 rounded-lg">
                        <div class="p-6">
                            <p class="text-sm text-semibold text-gray-600">{ t('Apply Coupon Code') }</p>
                            {#if applied_coupon}
                                <form onsubmit="{ rem_submit }">
                                    <div class="mt-2.5 flex flex-col items-center gap-2 sm:flex-row sm:gap-3 bg-white rounded-lg p-2">
                                        <div class="w-full">
                                            <input type="text" class="py-2.5 sm:py-3 px-4 block w-full border-transparent rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" value="{ showAmount(applied_coupon.coupon_discount, 0, true, false, false) } % Discount" readonly>
                                        </div>
                                        <button type="submit" disabled={$remove_coupon.processing} class="w-full sm:w-auto whitespace-nowrap p-3 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-yellow-600 text-white hover:bg-yellow-700 focus:outline-hidden focus:bg-yellow-700 disabled:opacity-50 disabled:pointer-events-none">
                                            {#if $remove_coupon.processing}
                                                <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-3 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                                </svg>
                                                { t('Removing') }...
                                            {:else}
                                                { t('Remove Code') }
                                            {/if}
                                        </button>
                                    </div>
                                </form>
                            {:else}
                                <form onsubmit="{add_submit}">
                                    <div class="mt-2.5 flex flex-col items-center gap-2 sm:flex-row sm:gap-3 bg-white rounded-lg p-2">
                                        <div class="w-full">
                                            <input type="text" bind:value="{$add_coupon.coupon_code}" class="py-2.5 sm:py-3 px-4 block w-full border-transparent rounded-lg sm:text-sm focus:border-blue-500 focus:ring-blue-500 disabled:opacity-50 disabled:pointer-events-none" placeholder="Enter coupon code if you have one" required>
                                        </div>
                                        <button type="submit" disabled={$add_coupon.processing} class="w-full sm:w-auto whitespace-nowrap p-3 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 focus:outline-hidden focus:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none">
                                            {#if $add_coupon.processing}
                                                <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-3 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                                </svg>
                                                { t('Validating') }...
                                            {:else}
                                                { t('Validate Code') }
                                            {/if}
                                        </button>
                                    </div>
                                </form>
                            {/if}
                        </div>
                    </div>
                {/if}
            </div>



            <div class="w-full xl:w-[260px] shadow bg-gray-100 rounded-lg p-6 xl:sticky xl:top-[100px] self-start h-max mt-10 xl:mt-0">
               
                <h3 class="text-lg text-center">{ t('Order Summary') }</h3>

                <ul class="flex flex-col divide-y divide-gray-200 mt-2">
                    <li class="inline-flecx flex-col gap-x-2 py-3 text-sm font-medium text-gray-800 hidden">
                        <b>egsgse</b>
                        <span class="block italic">segesge</span>
                    </li>
                    <li class="inline-flex justify-between items-center gap-x-2 py-3 text-sm font-medium text-gray-800">
                        <span>{ t('Subtotal') }</span>
                        <span>{ showAmount(subtotal) }</span>
                    </li>
                    {#if applied_coupon}
                        <li class="inline-flex justify-between items-center gap-x-2 py-3 text-sm font-medium text-gray-800">
                            <span>{ applied_coupon.coupon_type == 0 ? showAmount(applied_coupon.coupon_discount, 0, true, false, false) + '%' : showAmount(discount) } { t('Discount') }</span>
                            <span>{ showAmount(discount) }</span>
                        </li>
                    {/if}
                    <li class="inline-flex justify-between items-center gap-x-2 py-3 text-sm font-semibold text-gray-800">
                        <span>{ t('Total') }</span>
                        <span>{ showAmount(after_discount) }</span>
                    </li>
                </ul>

                {#if carts.length > 0}
                    <form onsubmit={create_checkout}>
                        <button type="submit" onsubmit="{ create_checkout }" disabled={$checkout.processing} class="cursor-pointer mt-2.5 w-full py-2.5 sm:py-3 px-4 inline-flex justify-center items-center gap-x-2 text-sm font-medium rounded-md border border-transparent bg-[#4855DC] text-white hover:bg-[#4855DC]/80 focus:outline-hidden focus:bg-[#4855DC]/80 disabled:opacity-50 disabled:pointer-events-none">
                            {#if $checkout.processing}
                                <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-3 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                    <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                </svg>
                                { t('Checking') }...
                            {:else}
                                { t('Checkout') }
                                <svg class="size-5 stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                    <path d="M18.5 12L4.99997 12" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M13 18C13 18 19 13.5811 19 12C19 10.4188 13 6 13 6" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            {/if}
                        </button>
                    </form>
                {/if}
            </div>

        </div>
    </section>

</svelte:component>
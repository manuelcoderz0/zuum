<script>
    export let open = false;
    import { siteLogo, siteFavicon, getImage, active, permit } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { inertia, page } from '@inertiajs/svelte';

    import { createEventDispatcher } from 'svelte';
    const dispatch = createEventDispatcher();

    function close_sidebar() {
        open = false;
        dispatch("close");
    }
    //console.log($page.url);
</script>

<div class="w-[250px] fixed top-0 left-0 z-[999] h-full bg-[#071251] border-r border-gray-700 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out" class:translate-x-0={open}>
    <!-- Close Button (mobile only) -->
    <button aria-hidden="true" class="absolute top-0 -right-8 w-[35px] h-[35px] bg-[#4634ff] text-white lg:hidden" on:click={close_sidebar} class:hidden={!open}>
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
            <path d="M18 6L6.00081 17.9992M17.9992 18L6 6.00085" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </button>

    <div class="relative z-11111 flex flex-col justify-between h-screen">
        <div class="flex flex-wrap items-center text-center flex-shrink-0 px-3 py-4">
            <a href="{ route('admin.dashboard') }" use:inertia={{ prefetch: true }} class="w-[90%]">
                <!-- svelte-ignore a11y_img_redundant_alt -->
                <img src="{ siteLogo('dark') }" alt="image" class="w-full max-h-[75px]">
            </a>
        </div>
        <div class="overflow-y-auto flex-1">
            <ul class="flex flex-col">
                <li class="mt-4 mx-3">
                    <a href="{ route('admin.dashboard') }" use:inertia={{ prefetch: true }} use:active={'admin.dashboard'}  class="flex flex-wrap gap-2 items-center text-gray-300 px-2 py-2 rounded-md hover:bg-[#4634ff] transition-all duration-300 ease-out">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 11.9896V14.5C3 17.7998 3 19.4497 4.02513 20.4749C5.05025 21.5 6.70017 21.5 10 21.5H14C17.2998 21.5 18.9497 21.5 19.9749 20.4749C21 19.4497 21 17.7998 21 14.5V11.9896C21 10.3083 21 9.46773 20.6441 8.74005C20.2882 8.01237 19.6247 7.49628 18.2976 6.46411L16.2976 4.90855C14.2331 3.30285 13.2009 2.5 12 2.5C10.7991 2.5 9.76689 3.30285 7.70242 4.90855L5.70241 6.46411C4.37533 7.49628 3.71179 8.01237 3.3559 8.74005C3 9.46773 3 10.3083 3 11.9896Z" />
                            <path d="M15 21.5V16.5C15 15.0858 15 14.3787 14.5607 13.9393C14.1213 13.5 13.4142 13.5 12 13.5C10.5858 13.5 9.87868 13.5 9.43934 13.9393C9 14.3787 9 15.0858 9 16.5V21.5" />
                        </svg>
                        { t('Dashboard') }
                    </a>
                </li>

                <li class="mt-2 mx-3">
                    <details class="group text-gray-300">
                        <summary class="flex cursor-pointer items-center justify-between px-2 py-2 rounded-md hover:bg-[#4634ff] transition list-none">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 fill-none stroke-current stroke-[1.5]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                    <path d="M13 11C13 8.79086 11.2091 7 9 7C6.79086 7 5 8.79086 5 11C5 13.2091 6.79086 15 9 15C11.2091 15 13 13.2091 13 11Z" ></path>
                                    <path d="M11.0386 7.55773C11.0131 7.37547 11 7.18927 11 7C11 4.79086 12.7909 3 15 3C17.2091 3 19 4.79086 19 7C19 9.20914 17.2091 11 15 11C14.2554 11 13.5584 10.7966 12.9614 10.4423" ></path>
                                    <path d="M15 21C15 17.6863 12.3137 15 9 15C5.68629 15 3 17.6863 3 21" ></path>
                                    <path d="M21 17C21 13.6863 18.3137 11 15 11" ></path>
                                </svg>
                                { t('Manage Staff') }
                            </span>
                            <!-- Arrow -->
                            <svg class="w-4 h-4 transition-transform group-open:rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" >
                                <path d="M18 9.00005C18 9.00005 13.5811 15 12 15C10.4188 15 6 9 6 9" />
                            </svg>
                        </summary>

                        <!-- Submenu -->
                        <div class="ml-2 mt-2 flex flex-col space-y-1">
                            <a href="{ route('admin.staff.index') }" use:inertia={{ prefetch: true }} use:active={'admin.staff.index'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('All Staff') }
                            </a>
                            <a href="{ route('admin.roles.index') }" use:inertia={{ prefetch: true }} class:bg-[#4634ff]={ route().current() === 'admin.roles.index' } class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Roles') }
                            </a>
                        </div>
                    </details>
                </li>

                <li class="mt-2 mx-3">
                    <details class="group text-gray-300">
                        <summary class="flex cursor-pointer items-center justify-between px-2 py-2 rounded-md hover:bg-[#4634ff] transition list-none">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M15.5 11C15.5 9.067 13.933 7.5 12 7.5C10.067 7.5 8.5 9.067 8.5 11C8.5 12.933 10.067 14.5 12 14.5C13.933 14.5 15.5 12.933 15.5 11Z" />
                                    <path d="M15.4827 11.3499C15.8047 11.4475 16.1462 11.5 16.5 11.5C18.433 11.5 20 9.933 20 8C20 6.067 18.433 4.5 16.5 4.5C14.6851 4.5 13.1928 5.8814 13.0173 7.65013" />
                                    <path d="M10.9827 7.65013C10.8072 5.8814 9.31492 4.5 7.5 4.5C5.567 4.5 4 6.067 4 8C4 9.933 5.567 11.5 7.5 11.5C7.85381 11.5 8.19535 11.4475 8.51727 11.3499"/>
                                    <path d="M22 16.5C22 13.7386 19.5376 11.5 16.5 11.5"/>
                                    <path d="M17.5 19.5C17.5 16.7386 15.0376 14.5 12 14.5C8.96243 14.5 6.5 16.7386 6.5 19.5"/>
                                    <path d="M7.5 11.5C4.46243 11.5 2 13.7386 2 16.5" />
                                </svg>
                                { t('Manage Users') }
                            </span>
                            <!-- Arrow -->
                            <svg class="w-4 h-4 transition-transform group-open:rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" >
                                <path d="M18 9.00005C18 9.00005 13.5811 15 12 15C10.4188 15 6 9 6 9" />
                            </svg>
                        </summary>

                        <!-- Submenu -->
                        <div class="ml-2 mt-2 flex flex-col space-y-1">
                            <a href="{ route('admin.users.active') }" use:inertia={{ prefetch: true }} use:active={'admin.users.active'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Active Users') }
                            </a>
                            <a href="{ route('admin.users.banned') }" use:inertia={{ prefetch: true }} use:active={'admin.users.banned'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Banned Users') }
                            </a>
                            <a href="{ route('admin.users.email.unverified') }" use:inertia={{ prefetch: true }} use:active={'admin.users.email.unverified'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Email Unverified') }
                            </a>
                            <a href="{ route('admin.users.mobile.unverified') }" use:inertia={{ prefetch: true }} use:active={'admin.users.mobile.unverified'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Mobile Unverified') }
                            </a>
                            <a href="{ route('admin.users.all') }" use:inertia={{ prefetch: true }} use:active={'admin.users.all'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('All Users') }
                            </a>
                        </div>
                    </details>
                </li>

                
                <li class="mt-2 mx-3">
                    <details class="group text-gray-300">
                        <summary class="flex cursor-pointer items-center justify-between px-2 py-2 rounded-md hover:bg-[#4634ff] transition list-none">
                            <span class="flex items-center gap-2">
                                <svg class="size-5 stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-width="1.5">
                                    <path d="M2 12C2 8.46252 2 6.69377 3.0528 5.5129C3.22119 5.32403 3.40678 5.14935 3.60746 4.99087C4.86213 4 6.74142 4 10.5 4H13.5C17.2586 4 19.1379 4 20.3925 4.99087C20.5932 5.14935 20.7788 5.32403 20.9472 5.5129C22 6.69377 22 8.46252 22 12C22 15.5375 22 17.3062 20.9472 18.4871C20.7788 18.676 20.5932 18.8506 20.3925 19.0091C19.1379 20 17.2586 20 13.5 20H10.5C6.74142 20 4.86213 20 3.60746 19.0091C3.40678 18.8506 3.22119 18.676 3.0528 18.4871C2 17.3062 2 15.5375 2 12Z" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M10 16H11.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M14.5 16L18 16" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M2 9H22"  />
                                </svg>
                                { t('Payments') }
                            </span>
                            <!-- Arrow -->
                            <svg class="w-4 h-4 transition-transform group-open:rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" >
                                <path d="M18 9.00005C18 9.00005 13.5811 15 12 15C10.4188 15 6 9 6 9" />
                            </svg>
                        </summary>

                        <!-- Submenu -->
                        <div class="ml-2 mt-2 flex flex-col space-y-1">
                            <a href="{ route('admin.deposit.pending') }" use:inertia={{ prefetch: true }} use:active={'admin.deposit.pending'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Pending Payments') }
                            </a>
                            <a href="{ route('admin.deposit.approved') }" use:inertia={{ prefetch: true }} use:active={'admin.deposit.approved'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Approved Payments') }
                            </a>
                            <a href="{ route('admin.deposit.successful') }" use:inertia={{ prefetch: true }} use:active={'admin.deposit.successful'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Successful Payments') }
                            </a>
                            <a href="{ route('admin.deposit.rejected') }" use:inertia={{ prefetch: true }} use:active={'admin.deposit.rejected'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Rejected Payments') }
                            </a>
                            <a href="{ route('admin.deposit.initiated') }" use:inertia={{ prefetch: true }} use:active={'admin.deposit.initiated'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Initiated Payments') }
                            </a>
                            <a href="{ route('admin.deposit.list') }" use:inertia={{ prefetch: true }} use:active={'admin.deposit.list'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('All Payments') }
                            </a>
                        </div>
                    </details>
                </li>


                <li class="mt-2 mx-3">
                    <details class="group text-gray-300">
                        <summary class="flex cursor-pointer items-center justify-between px-2 py-2 rounded-md hover:bg-[#4634ff] transition list-none">
                            <span class="flex items-center gap-2">
                                <svg class="size-5 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" stroke-linecap="round">
                                    <path d="M8 16L16.7201 15.2733C19.4486 15.046 20.0611 14.45 20.3635 11.7289L21 6" ></path>
                                    <path d="M6 6H22" ></path>
                                    <circle cx="6" cy="20" r="2" ></circle>
                                    <circle cx="17" cy="20" r="2" ></circle>
                                    <path d="M8 20L15 20" ></path>
                                    <path d="M2 2H2.966C3.91068 2 4.73414 2.62459 4.96326 3.51493L7.93852 15.0765C8.08887 15.6608 7.9602 16.2797 7.58824 16.7616L6.63213 18" ></path>
                                </svg>
                                { t('Orders') }
                            </span>
                            <!-- Arrow -->
                            <svg class="w-4 h-4 transition-transform group-open:rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" >
                                <path d="M18 9.00005C18 9.00005 13.5811 15 12 15C10.4188 15 6 9 6 9" />
                            </svg>
                        </summary>

                        <!-- Submenu -->
                        <div class="ml-2 mt-2 flex flex-col space-y-1">
                            <a href="{ route('admin.orders.active') }" use:inertia={{ prefetch: true }} use:active={'admin.orders.active'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Active Orders') }
                            </a>
                            <a href="{ route('admin.orders.pending') }" use:inertia={{ prefetch: true }} use:active={'admin.orders.pending'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Pending Orders') }
                            </a>
                            <a href="{ route('admin.orders.cancelled') }" use:inertia={{ prefetch: true }} use:active={'admin.orders.cancelled'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Cancelled Orders') }
                            </a>
                            <a href="{ route('admin.orders') }" use:inertia={{ prefetch: true }} use:active={'admin.orders'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('All Orders') }
                            </a>
                        </div>
                    </details>
                </li>


                <li class="mt-2 mx-3">
                    <details class="group text-gray-300">
                        <summary class="flex cursor-pointer items-center justify-between px-2 py-2 rounded-md hover:bg-[#4634ff] transition list-none">
                            <span class="flex items-center gap-2">
                                <svg class="size-5 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                    <path d="M4 18.6458V8.05426C4 5.20025 4 3.77325 4.87868 2.88663C5.75736 2 7.17157 2 10 2H14C16.8284 2 18.2426 2 19.1213 2.88663C20 3.77325 20 5.20025 20 8.05426V18.6458C20 20.1575 20 20.9133 19.538 21.2108C18.7831 21.6971 17.6161 20.6774 17.0291 20.3073C16.5441 20.0014 16.3017 19.8485 16.0325 19.8397C15.7417 19.8301 15.4949 19.9768 14.9709 20.3073L13.06 21.5124C12.5445 21.8374 12.2868 22 12 22C11.7132 22 11.4555 21.8374 10.94 21.5124L9.02913 20.3073C8.54415 20.0014 8.30166 19.8485 8.03253 19.8397C7.74172 19.8301 7.49493 19.9768 6.97087 20.3073C6.38395 20.6774 5.21687 21.6971 4.46195 21.2108C4 20.9133 4 20.1575 4 18.6458Z" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M16 6L8 6" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M10 10H8" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M14.5 9.875C13.6716 9.875 13 10.4626 13 11.1875C13 11.9124 13.6716 12.5 14.5 12.5C15.3284 12.5 16 13.0876 16 13.8125C16 14.5374 15.3284 15.125 14.5 15.125M14.5 9.875C15.1531 9.875 15.7087 10.2402 15.9146 10.75M14.5 9.875V9M14.5 15.125C13.8469 15.125 13.2913 14.7598 13.0854 14.25M14.5 15.125V16"  stroke-linecap="round"></path>
                                </svg>
                                { t('Invoices') }
                            </span>
                            <!-- Arrow -->
                            <svg class="w-4 h-4 transition-transform group-open:rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" >
                                <path d="M18 9.00005C18 9.00005 13.5811 15 12 15C10.4188 15 6 9 6 9" />
                            </svg>
                        </summary>

                        <!-- Submenu -->
                        <div class="ml-2 mt-2 flex flex-col space-y-1">
                            <a href="{ route('admin.invoices.paid') }" use:inertia={{ prefetch: true }} use:active={'admin.invoices.paid'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Paid Invoices') }
                            </a>
                            <a href="{ route('admin.invoices.unpaid') }" use:inertia={{ prefetch: true }} use:active={'admin.invoices.unpaid'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Unpaid Invoices') }
                            </a>
                            <a href="{ route('admin.invoices.payment.pending') }" use:inertia={{ prefetch: true }} use:active={'admin.invoices.payment.pending'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Payment Pending') }
                            </a>
                            <a href="{ route('admin.invoices.cancelled') }" use:inertia={{ prefetch: true }} use:active={'admin.invoices.cancelled'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Cancelled Invoices') }
                            </a>
                            <a href="{ route('admin.invoices.refunded') }" use:inertia={{ prefetch: true }} use:active={'admin.invoices.refunded'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Refunded Invoices') }
                            </a>
                            <a href="{ route('admin.invoices') }" use:inertia={{ prefetch: true }} use:active={'admin.invoices'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('All Invoices') }
                            </a>
                        </div>
                    </details>
                </li>
 

                <li class="mt-2 mx-3">
                    <details class="group text-gray-300">
                        <summary class="flex cursor-pointer items-center justify-between px-2 py-2 rounded-md hover:bg-[#4634ff] transition list-none">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path d="M12 2.00012C17.5228 2.00012 22 6.47727 22 12.0001C22 17.523 17.5228 22.0001 12 22.0001C6.47715 22.0001 2 17.523 2 12.0001M8.909 2.48699C7.9 2.8146 6.96135 3.29828 6.12153 3.90953M3.90943 6.12162C3.29806 6.9616 2.81432 7.90044 2.4867 8.90964" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M14.9994 15.0001L9 9.00012M9.00064 15.0001L15 9.00012" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                { t('Cancellation') }
                            </span>
                            <!-- Arrow -->
                            <svg class="w-4 h-4 transition-transform group-open:rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" >
                                <path d="M18 9.00005C18 9.00005 13.5811 15 12 15C10.4188 15 6 9 6 9" />
                            </svg>
                        </summary>

                        <!-- Submenu -->
                        <div class="ml-2 mt-2 flex flex-col space-y-1">
                            <a href="{ route('admin.cancel.request.pending') }" use:inertia={{ prefetch: true }} use:active={'admin.cancel.request.pending'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Pending Requests') }
                            </a>
                            <a href="{ route('admin.cancel.request.completed') }" use:inertia={{ prefetch: true }} use:active={'admin.cancel.request.completed'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Completed Requests') }
                            </a>
                            <a href="{ route('admin.cancel.requests') }" use:inertia={{ prefetch: true }} use:active={'admin.cancel.requests'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('All Requests') }
                            </a>
                        </div>
                    </details>
                </li>


                <li class="mt-2 mx-3">
                    <a href="{ route('admin.automation.errors') }" use:inertia={{ prefetch: true }} use:active={'admin.automation.errors'} class="flex flex-wrap gap-2 items-center text-gray-300 px-2 py-2 rounded-md hover:bg-[#4634ff] transition-all duration-300 ease-out hover:">
                        <svg class="w-5 h-5 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                            <path d="M13.9248 21H10.0752C5.44476 21 3.12955 21 2.27636 19.4939C1.42317 17.9879 2.60736 15.9914 4.97574 11.9985L6.90057 8.75333C9.17559 4.91778 10.3131 3 12 3C13.6869 3 14.8244 4.91777 17.0994 8.75332L19.0243 11.9985C21.3926 15.9914 22.5768 17.9879 21.7236 19.4939C20.8704 21 18.5552 21 13.9248 21Z" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M12 9V13.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M12 16.9922V17.0022" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                        { t('Automation Errors') }
                    </a>
                </li>

                
                <li class="mt-2 mx-3">
                    <details class="group text-gray-300">
                        <summary class="flex cursor-pointer items-center justify-between px-2 py-2 rounded-md hover:bg-[#4634ff] transition list-none">
                            <span class="flex items-center gap-2">
                                <svg class="w-5 h-5 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                    <path d="M11 6L21 6" stroke-linecap="round" />
                                    <path d="M11 12L21 12" stroke-linecap="round" />
                                    <path d="M11 18L21 18" stroke-linecap="round" />
                                    <path d="M3 15H4.5C4.77879 15 4.91819 15 5.03411 15.0231C5.51014 15.1177 5.88225 15.4899 5.97694 15.9659C6 16.0818 6 16.2212 6 16.5C6 16.7788 6 16.9182 5.97694 17.0341C5.88225 17.5101 5.51014 17.8823 5.03411 17.9769C4.91819 18 4.77879 18 4.5 18C4.22121 18 4.08181 18 3.96589 18.0231C3.48986 18.1177 3.11775 18.4899 3.02306 18.9659C3 19.0818 3 19.2212 3 19.5V20.4C3 20.6828 3 20.8243 3.08787 20.9121C3.17574 21 3.31716 21 3.6 21H6" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M3 3H4.2C4.36569 3 4.5 3.13431 4.5 3.3V9M4.5 9H3M4.5 9H6" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                { t('Reports') }
                            </span>
                            <!-- Arrow -->
                            <svg class="w-4 h-4 transition-transform group-open:rotate-90" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" >
                                <path d="M18 9.00005C18 9.00005 13.5811 15 12 15C10.4188 15 6 9 6 9" />
                            </svg>
                        </summary>

                        <!-- Submenu -->
                        <div class="ml-2 mt-2 flex flex-col space-y-1">
                            <a href="{ route('admin.report.transaction') }" use:inertia={{ prefetch: true }} use:active={'admin.report.transaction'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Transaction History') }
                            </a>
                            <a href="{ route('admin.report.login.history') }" use:inertia={{ prefetch: true }} use:active={'admin.report.login.history'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Login History') }
                            </a>
                            <a href="{ route('admin.report.notification.history') }" use:inertia={{ prefetch: true }} use:active={'admin.report.notification.history'} class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Notification History') }
                            </a>
                            <a href="#" use:inertia class="flex items-center px-3 py-2 rounded-md hover:bg-[#4634ff]">
                                <svg class="w-2 h-2 mr-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none">
                                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" />
                                </svg>
                                { t('Referral Commissions') }
                            </a>
                        </div>
                    </details>
                </li>

                <li class="mt-2 mx-3">
                    <a href="{ route('admin.setting.system') }" use:inertia={{ prefetch: true }} use:active={'admin.setting.system'} class="flex flex-wrap gap-2 items-center text-gray-300 px-2 py-2 rounded-md hover:bg-[#4634ff] transition-all duration-300 ease-out hover:">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                            <path d="M15.5 12C15.5 13.933 13.933 15.5 12 15.5C10.067 15.5 8.5 13.933 8.5 12C8.5 10.067 10.067 8.5 12 8.5C13.933 8.5 15.5 10.067 15.5 12Z" />
                            <path d="M21.011 14.0965C21.5329 13.9558 21.7939 13.8854 21.8969 13.7508C22 13.6163 22 13.3998 22 12.9669V11.0332C22 10.6003 22 10.3838 21.8969 10.2493C21.7938 10.1147 21.5329 10.0443 21.011 9.90358C19.0606 9.37759 17.8399 7.33851 18.3433 5.40087C18.4817 4.86799 18.5509 4.60156 18.4848 4.44529C18.4187 4.28902 18.2291 4.18134 17.8497 3.96596L16.125 2.98673C15.7528 2.77539 15.5667 2.66972 15.3997 2.69222C15.2326 2.71472 15.0442 2.90273 14.6672 3.27873C13.208 4.73448 10.7936 4.73442 9.33434 3.27864C8.95743 2.90263 8.76898 2.71463 8.60193 2.69212C8.43489 2.66962 8.24877 2.77529 7.87653 2.98663L6.15184 3.96587C5.77253 4.18123 5.58287 4.28891 5.51678 4.44515C5.45068 4.6014 5.51987 4.86787 5.65825 5.4008C6.16137 7.3385 4.93972 9.37763 2.98902 9.9036C2.46712 10.0443 2.20617 10.1147 2.10308 10.2492C2 10.3838 2 10.6003 2 11.0332V12.9669C2 13.3998 2 13.6163 2.10308 13.7508C2.20615 13.8854 2.46711 13.9558 2.98902 14.0965C4.9394 14.6225 6.16008 16.6616 5.65672 18.5992C5.51829 19.1321 5.44907 19.3985 5.51516 19.5548C5.58126 19.7111 5.77092 19.8188 6.15025 20.0341L7.87495 21.0134C8.24721 21.2247 8.43334 21.3304 8.6004 21.3079C8.76746 21.2854 8.95588 21.0973 9.33271 20.7213C10.7927 19.2644 13.2088 19.2643 14.6689 20.7212C15.0457 21.0973 15.2341 21.2853 15.4012 21.3078C15.5682 21.3303 15.7544 21.2246 16.1266 21.0133L17.8513 20.034C18.2307 19.8187 18.4204 19.711 18.4864 19.5547C18.5525 19.3984 18.4833 19.132 18.3448 18.5991C17.8412 16.6616 19.0609 14.6226 21.011 14.0965Z" />
                        </svg>
                        { t('System Settings') }
                    </a>
                </li>
  
            </ul>
        </div>
    </div>
</div>

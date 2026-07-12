<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import { page, inertia } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';


    $: title   = $page.props.title;
</script>


<svelte:head>
    <title>{ title }</title>
</svelte:head>


<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(title) }">

    </svelte:component>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        <div class="bg-white hover:bg-indigo-200 overflow-hidden shadow-sm rounded-lg p-4">
            <a href="{ route('admin.setting.general') }" use:inertia={{ prefetch: true }} class="flex items-center">
                <div class="bg-blue-600 w-16 h-16 rounded flex items-center justify-center text-white">
                    <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                        <path d="M15.5 12C15.5 13.933 13.933 15.5 12 15.5C10.067 15.5 8.5 13.933 8.5 12C8.5 10.067 10.067 8.5 12 8.5C13.933 8.5 15.5 10.067 15.5 12Z" />
                        <path d="M21.011 14.0965C21.5329 13.9558 21.7939 13.8854 21.8969 13.7508C22 13.6163 22 13.3998 22 12.9669V11.0332C22 10.6003 22 10.3838 21.8969 10.2493C21.7938 10.1147 21.5329 10.0443 21.011 9.90358C19.0606 9.37759 17.8399 7.33851 18.3433 5.40087C18.4817 4.86799 18.5509 4.60156 18.4848 4.44529C18.4187 4.28902 18.2291 4.18134 17.8497 3.96596L16.125 2.98673C15.7528 2.77539 15.5667 2.66972 15.3997 2.69222C15.2326 2.71472 15.0442 2.90273 14.6672 3.27873C13.208 4.73448 10.7936 4.73442 9.33434 3.27864C8.95743 2.90263 8.76898 2.71463 8.60193 2.69212C8.43489 2.66962 8.24877 2.77529 7.87653 2.98663L6.15184 3.96587C5.77253 4.18123 5.58287 4.28891 5.51678 4.44515C5.45068 4.6014 5.51987 4.86787 5.65825 5.4008C6.16137 7.3385 4.93972 9.37763 2.98902 9.9036C2.46712 10.0443 2.20617 10.1147 2.10308 10.2492C2 10.3838 2 10.6003 2 11.0332V12.9669C2 13.3998 2 13.6163 2.10308 13.7508C2.20615 13.8854 2.46711 13.9558 2.98902 14.0965C4.9394 14.6225 6.16008 16.6616 5.65672 18.5992C5.51829 19.1321 5.44907 19.3985 5.51516 19.5548C5.58126 19.7111 5.77092 19.8188 6.15025 20.0341L7.87495 21.0134C8.24721 21.2247 8.43334 21.3304 8.6004 21.3079C8.76746 21.2854 8.95588 21.0973 9.33271 20.7213C10.7927 19.2644 13.2088 19.2643 14.6689 20.7212C15.0457 21.0973 15.2341 21.2853 15.4012 21.3078C15.5682 21.3303 15.7544 21.2246 16.1266 21.0133L17.8513 20.034C18.2307 19.8187 18.4204 19.711 18.4864 19.5547C18.5525 19.3984 18.4833 19.132 18.3448 18.5991C17.8412 16.6616 19.0609 14.6226 21.011 14.0965Z" />
                    </svg>
                </div>
                <div class="flex-1 ml-3">
                    <h3 class="text-lg font-semibold text-gray-800">{ t('General Setting') }</h3>
                    <p class="text-sm font-normal text-gray-500">{ t('Configure the fundamental information of the site.') }</p>
                </div>
            </a>
        </div>

        <div class="bg-white hover:bg-indigo-200 overflow-hidden shadow-sm rounded-lg p-4">
            <a href="{ route('admin.setting.system.configuration') }" use:inertia={{ prefetch: true }} class="flex items-center">
                <div class="bg-blue-600 w-16 h-16 rounded flex items-center justify-center text-white">
                    <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                        <path d="M2.5 12C2.5 7.52166 2.5 5.28249 3.89124 3.89124C5.28249 2.5 7.52166 2.5 12 2.5C16.4783 2.5 18.7175 2.5 20.1088 3.89124C21.5 5.28249 21.5 7.52166 21.5 12C21.5 16.4783 21.5 18.7175 20.1088 20.1088C18.7175 21.5 16.4783 21.5 12 21.5C7.52166 21.5 5.28249 21.5 3.89124 20.1088C2.5 18.7175 2.5 16.4783 2.5 12Z" />
                        <path d="M8.5 10C7.67157 10 7 9.32843 7 8.5C7 7.67157 7.67157 7 8.5 7C9.32843 7 10 7.67157 10 8.5C10 9.32843 9.32843 10 8.5 10Z" />
                        <path d="M15.5 17C16.3284 17 17 16.3284 17 15.5C17 14.6716 16.3284 14 15.5 14C14.6716 14 14 14.6716 14 15.5C14 16.3284 14.6716 17 15.5 17Z" />
                        <path d="M10 8.5L17 8.5" />
                        <path d="M14 15.5L7 15.5" />
                    </svg>
                </div>
                <div class="flex-1 ml-3">
                    <h3 class="text-lg font-semibold text-gray-800">{ t('System Configuration') }</h3>
                    <p class="text-sm font-normal text-gray-500">{ t('Control all of the basic modules of the system.') }</p>
                </div>
            </a>
        </div>

        <div class="bg-white hover:bg-indigo-200 overflow-hidden shadow-sm rounded-lg p-4">
            <a href="{ route('admin.setting.cookie') }" use:inertia={{ prefetch: true }} class="flex items-center">
                <div class="bg-blue-600 w-16 h-16 rounded flex items-center justify-center text-white">
                    <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12.0579 22C16.9725 22 21.0638 18.4937 21.9416 13.8586C22.1996 12.4967 21.5931 12.5686 20.3101 12.3438C19.3996 12.1844 18.5498 11.5667 18.2333 10.588C18.0178 9.9216 17.9376 9.89475 17.2352 9.86554C15.7861 9.80529 14.625 8.2689 15.2032 7.02602C15.419 6.56236 15.412 6.50892 15.0078 6.19448C14.3005 5.6443 13.9706 4.6166 14.0978 3.62604C14.2347 2.5591 14.3147 2.1747 13.1854 2.05455C7.45657 1.44501 2 6.0196 2 11.9948C2 17.5205 6.50308 22 12.0579 22Z" />
                        <path d="M11.0078 12L10.9988 12" />
                        <path d="M6.00781 10L5.99883 10" />
                        <path d="M12.0078 18L11.9988 18"/>
                        <path d="M10 6L9 7" />
                        <path d="M17 14L16 15" />
                        <path d="M7 15L8 16"/>
                    </svg>
                </div>
                <div class="flex-1 ml-3">
                    <h3 class="text-lg font-semibold text-gray-800">{ t('GDPR Cookie') }</h3>
                    <p class="text-sm font-normal text-gray-500">{ t('Set GDPR Cookie policy if required. It will ask visitor of the system to accept if enabled.') }</p>
                </div>
            </a>
        </div>

        <div class="bg-white hover:bg-indigo-200 overflow-hidden shadow-sm rounded-lg p-4">
            <a href="{ route('admin.seo') }" use:inertia={{ prefetch: true }} class="flex items-center">
                <div class="bg-blue-600 w-16 h-16 rounded flex items-center justify-center text-white">
                    <svg class="w-10 h-10" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round">
                        <path d="M5 20L7.41286 17.5871M7.41286 17.5871C8.21715 18.3914 9.32826 18.8889 10.5556 18.8889C13.0102 18.8889 15 16.899 15 14.4444C15 11.9898 13.0102 10 10.5556 10C8.10096 10 6.11111 11.9898 6.11111 14.4444C6.11111 15.6717 6.60857 16.7829 7.41286 17.5871Z"/>
                        <path d="M3 15.1877C2.36394 14.0914 2 12.8191 2 11.4623C2 7.34099 5.35786 4 9.5 4H14.5C18.6421 4 22 7.34099 22 11.4623C22 14.7114 19.913 17.4756 17 18.5" />
                    </svg>
                </div>
                <div class="flex-1 ml-3">
                    <h3 class="text-lg font-semibold text-gray-800">{ t('SEO Configuration') }</h3>
                    <p class="text-sm font-normal text-gray-500">{ t('Configure proper meta title, meta description, meta keywords, etc to make the system SEO-friendly.') }</p>
                </div>
            </a>
        </div>

        <div class="bg-white hover:bg-indigo-200 overflow-hidden shadow-sm rounded-lg p-4">
            <a href="{ route('admin.domains') }" use:inertia={{ prefetch: true }} class="flex items-center">
                <div class="bg-blue-600 w-16 h-16 rounded flex items-center justify-center text-white">
                    <svg class="w-10 h-10 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M8 12C8 18 12 22 12 22C12 22 16 18 16 12C16 6 12 2 12 2C12 2 8 6 8 12Z" stroke-linejoin="round" />
                        <path d="M21 15H3" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M21 9H3" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <div class="flex-1 ml-3">
                    <h3 class="text-lg font-semibold text-gray-800">{ t('All Domains') }</h3>
                    <p class="text-sm font-normal text-gray-500">{ t('Manage Domains.') }</p>
                </div>
            </a>
        </div>

        <div class="bg-white hover:bg-indigo-200 overflow-hidden shadow-sm rounded-lg p-4">
            <a href="{ route('admin.services') }" use:inertia={{ prefetch: true }} class="flex items-center">
                <div class="bg-blue-600 w-16 h-16 rounded flex items-center justify-center text-white">
                    <svg class="w-10 h-10 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M17.4776 10.0001C17.485 10 17.4925 10 17.5 10C19.9853 10 22 12.0147 22 14.5C22 16.9853 19.9853 19 17.5 19H7C4.23858 19 2 16.7614 2 14C2 11.4003 3.98398 9.26407 6.52042 9.0227M17.4776 10.0001C17.4924 9.83536 17.5 9.66856 17.5 9.5C17.5 6.46243 15.0376 4 12 4C9.12324 4 6.76233 6.20862 6.52042 9.0227M17.4776 10.0001C17.3753 11.1345 16.9286 12.1696 16.2428 13M6.52042 9.0227C6.67826 9.00768 6.83823 9 7 9C8.12582 9 9.16474 9.37209 10.0005 10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="flex-1 ml-3">
                    <h3 class="text-lg font-semibold text-gray-800">{ t('All Services') }</h3>
                    <p class="text-sm font-normal text-gray-500">{ t('Manage Services.') }</p>
                </div>
            </a>
        </div>

        <div class="bg-white hover:bg-indigo-200 overflow-hidden shadow-sm rounded-lg p-4">
            <a href="{ route('admin.groups.server') }" use:inertia={{ prefetch: true }} class="flex items-center">
                <div class="bg-blue-600 w-16 h-16 rounded flex items-center justify-center text-white">
                    <svg class="size-10 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M18.5 3H5.5C5.03534 3 4.80302 3 4.60982 3.03843C3.81644 3.19624 3.19624 3.81644 3.03843 4.60982C3 4.80302 3 5.03534 3 5.5C3 5.96466 3 6.19698 3.03843 6.39018C3.19624 7.18356 3.81644 7.80376 4.60982 7.96157C4.80302 8 5.03534 8 5.5 8H18.5C18.9647 8 19.197 8 19.3902 7.96157C20.1836 7.80376 20.8038 7.18356 20.9616 6.39018C21 6.19698 21 5.96466 21 5.5C21 5.03534 21 4.80302 20.9616 4.60982C20.8038 3.81644 20.1836 3.19624 19.3902 3.03843C19.197 3 18.9647 3 18.5 3Z" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M18.5 11H5.5C5.03534 11 4.80302 11 4.60982 11.0384C3.81644 11.1962 3.19624 11.8164 3.03843 12.6098C3 12.803 3 13.0353 3 13.5C3 13.9647 3 14.197 3.03843 14.3902C3.19624 15.1836 3.81644 15.8038 4.60982 15.9616C4.80302 16 5.03534 16 5.5 16H18.5C18.9647 16 19.197 16 19.3902 15.9616C20.1836 15.8038 20.8038 15.1836 20.9616 14.3902C21 14.197 21 13.9647 21 13.5C21 13.0353 21 12.803 20.9616 12.6098C20.8038 11.8164 20.1836 11.1962 19.3902 11.0384C19.197 11 18.9647 11 18.5 11Z" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M12 19V21M5 21H19" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M6 13.5H6.01" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M6 5.5H6.01" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M9 13.5H9.01" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M9 5.5H9.01" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
                <div class="flex-1 ml-3">
                    <h3 class="text-lg font-semibold text-gray-800">{ t('Server Groups') }</h3>
                    <p class="text-sm font-normal text-gray-500">{ t('Manage server groups.') }</p>
                </div>
            </a>
        </div>

        <div class="bg-white hover:bg-indigo-200 overflow-hidden shadow-sm rounded-lg p-4">
            <a href="{ route('admin.servers') }" use:inertia={{ prefetch: true }} class="flex items-center">
                <div class="bg-blue-600 w-16 h-16 rounded flex items-center justify-center text-white">
                    <svg class="w-10 h-10 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                        <path d="M18 3H6C5.06812 3 4.60218 3 4.23463 3.15224C3.74458 3.35523 3.35523 3.74458 3.15224 4.23463C3 4.60218 3 5.06812 3 6C3 6.93188 3 7.39782 3.15224 7.76537C3.35523 8.25542 3.74458 8.64477 4.23463 8.84776C4.60218 9 5.06812 9 6 9H18C18.9319 9 19.3978 9 19.7654 8.84776C20.2554 8.64477 20.6448 8.25542 20.8478 7.76537C21 7.39782 21 6.93188 21 6C21 5.06812 21 4.60218 20.8478 4.23463C20.6448 3.74458 20.2554 3.35523 19.7654 3.15224C19.3978 3 18.9319 3 18 3Z" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M18 9H6C5.06812 9 4.60218 9 4.23463 9.15224C3.74458 9.35523 3.35523 9.74458 3.15224 10.2346C3 10.6022 3 11.0681 3 12C3 12.9319 3 13.3978 3.15224 13.7654C3.35523 14.2554 3.74458 14.6448 4.23463 14.8478C4.60218 15 5.06812 15 6 15H18C18.9319 15 19.3978 15 19.7654 14.8478C20.2554 14.6448 20.6448 14.2554 20.8478 13.7654C21 13.3978 21 12.9319 21 12C21 11.0681 21 10.6022 20.8478 10.2346C20.6448 9.74458 20.2554 9.35523 19.7654 9.15224C19.3978 9 18.9319 9 18 9Z" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M18 15H6C5.06812 15 4.60218 15 4.23463 15.1522C3.74458 15.3552 3.35523 15.7446 3.15224 16.2346C3 16.6022 3 17.0681 3 18C3 18.9319 3 19.3978 3.15224 19.7654C3.35523 20.2554 3.74458 20.6448 4.23463 20.8478C4.60218 21 5.06812 21 6 21H18C18.9319 21 19.3978 21 19.7654 20.8478C20.2554 20.6448 20.6448 20.2554 20.8478 19.7654C21 19.3978 21 18.9319 21 18C21 17.0681 21 16.6022 20.8478 16.2346C20.6448 15.7446 20.2554 15.3552 19.7654 15.1522C19.3978 15 18.9319 15 18 15Z" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M6 6H6.01" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M6 12H6.01" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M6 18H6.01" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M9 6H9.01" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M9 12H9.01" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M9 18H9.01" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <div class="flex-1 ml-3">
                    <h3 class="text-lg font-semibold text-gray-800">{ t('Servers') }</h3>
                    <p class="text-sm font-normal text-gray-500">{ t('Configure and manage your servers.') }</p>
                </div>
            </a>
        </div>
        <div class="bg-white hover:bg-indigo-200 overflow-hidden shadow-sm rounded-lg p-4">
            <a href="{ route('admin.products') }" use:inertia={{ prefetch: true }} class="flex items-center">
                <div class="bg-blue-600 w-16 h-16 rounded flex items-center justify-center text-white">
                    <svg class="w-10 h-10 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                        <path d="M4.5 10.2653V6H19.5V10.2653C19.5 13.4401 19.5 15.0275 18.5237 16.0137C17.5474 17 15.976 17 12.8333 17H11.1667C8.02397 17 6.45262 17 5.47631 16.0137C4.5 15.0275 4.5 13.4401 4.5 10.2653Z" stroke-linecap="round" stroke-linejoin="round" />
                        <path d="M4.5 6L5.22115 4.46154C5.78045 3.26838 6.06009 2.6718 6.62692 2.3359C7.19375 2 7.92084 2 9.375 2H14.625C16.0792 2 16.8062 2 17.3731 2.3359C17.9399 2.6718 18.2196 3.26838 18.7788 4.46154L19.5 6" stroke-linecap="round" />
                        <path d="M10.5 9H13.5" stroke-linecap="round" />
                        <path d="M12 19.5V22M12 19.5L7 19.5M12 19.5H17M7 19.5H4.5C3.11929 19.5 2 20.6193 2 22M7 19.5V22M17 19.5H19.5C20.8807 19.5 22 20.6193 22 22M17 19.5V22" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </div>
                <div class="flex-1 ml-3">
                    <h3 class="text-lg font-semibold text-gray-800">{ t('Products/Service') }</h3>
                    <p class="text-sm font-normal text-gray-500">{ t('Setup and manage products.') }</p>
                </div>
            </a>
        </div>




    </div>

</svelte:component>

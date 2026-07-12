<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import confirmation from '@/js/components/confirmation.svelte';
    import pagination from '@/js/components/pagination.svelte';
    import { DateTime as dt } from 'luxon';
    import { getImage } from '@/js/stores/helpers.js';
    
    import seo  from '@/js/components/seo.svelte';
    import { page, inertia } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';


    $: title         = $page.props.title;
    $: notifications = $page.props.notifications;
    $: has_unread    = $page.props.has_unread;
    $: has_notification = $page.props.has_notification;

    //$: console.log('Notifications: ', notifications);
</script>


<svelte:component this={ seo } title={ title }></svelte:component>


<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(title) }">
        {#if has_unread}
            <a href="{ route('admin.notifications.read.all') }" use:inertia class="text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                <svg class="w-3.5 h-3.5 me-1 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M4 18.6458V8.05426C4 5.20025 4 3.77325 4.87868 2.88663C5.75736 2 7.17157 2 10 2H14C16.8284 2 18.2426 2 19.1213 2.88663C20 3.77325 20 5.20025 20 8.05426V18.6458C20 20.1575 20 20.9133 19.538 21.2108C18.7831 21.6971 17.6161 20.6774 17.0291 20.3073C16.5441 20.0014 16.3017 19.8485 16.0325 19.8397C15.7417 19.8301 15.4949 19.9768 14.9709 20.3073L13.06 21.5124C12.5445 21.8374 12.2868 22 12 22C11.7132 22 11.4555 21.8374 10.94 21.5124L9.02913 20.3073C8.54415 20.0014 8.30166 19.8485 8.03253 19.8397C7.74172 19.8301 7.49493 19.9768 6.97087 20.3073C6.38395 20.6774 5.21687 21.6971 4.46195 21.2108C4 20.9133 4 20.1575 4 18.6458Z" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M11 11H8" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M14 7L8 7" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
                { t('Mark All as Read') }
            </a>
        {/if}

        {#if has_notification}
            <button command="show-modal" commandfor="confirm" data-question="{ t('Are you sure to delete all notifications?') }" data-action="{ route('admin.notifications.delete.all') }" type="button" class="text-red-700 border border-red-700 hover:bg-red-800 focus:outline-none  font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center confirm">
                <svg class="w-4 h-4 me-2 stroke-current stroke-[1.5] fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                    <path d="M19.5 5.5L18.8803 15.5251C18.7219 18.0864 18.6428 19.3671 18.0008 20.2879C17.6833 20.7431 17.2747 21.1273 16.8007 21.416C15.8421 22 14.559 22 11.9927 22C9.42312 22 8.1383 22 7.17905 21.4149C6.7048 21.1257 6.296 20.7408 5.97868 20.2848C5.33688 19.3626 5.25945 18.0801 5.10461 15.5152L4.5 5.5" stroke-linecap="round"></path>
                    <path d="M3 5.5H21M16.0557 5.5L15.3731 4.09173C14.9196 3.15626 14.6928 2.68852 14.3017 2.39681C14.215 2.3321 14.1231 2.27454 14.027 2.2247C13.5939 2 13.0741 2 12.0345 2C10.9688 2 10.436 2 9.99568 2.23412C9.8981 2.28601 9.80498 2.3459 9.71729 2.41317C9.32164 2.7167 9.10063 3.20155 8.65861 4.17126L8.05292 5.5" stroke-linecap="round"></path>
                    <path d="M9.5 16.5L9.5 10.5" stroke-linecap="round"></path>
                    <path d="M14.5 16.5L14.5 10.5" stroke-linecap="round"></path>
                </svg>
                { t('Delete all') }
            </button>
        {/if}
    </svelte:component>


    <div class="bg-white rounded p-4">
        <!-- List Group -->
        <ul class="flex flex-col justify-end text-start -space-y-px">                
            {#each notifications.data as notification}
                <li class="flex items-center gap-x-2 p-3 text-sm { notification.is_read == 0 ? 'bg-gray-100' : 'bg-white' } border border-gray-200 text-gray-800 first:rounded-t-lg first:mt-0 last:rounded-b-lg">
                    <div class="w-full flex justify-between truncate">
                        <a href="{ route('admin.notification.read', notification.id) }" use:inertia={{ prefetch: true }} class="me-3 flex-1 w-0 truncate">
                            {notification.title}
                            <small class="text-xs text-gray-500 block">{ dt.fromISO(notification.created_at).toRelative() }</small>
                        </a>
                        <button command="show-modal" commandfor="confirm" type="button" data-question="{ t('Are you sure to delete the notification?') }" data-action="{ route('admin.notifications.delete.single', notification.id) }" class="flex items-center cursor-pointer gap-x-2 text-red-500 hover:text-red-700 focus:outline-hidden focus:text-red-600 whitespace-nowrap confirm">
                            <svg class="shrink-0 size-4 stroke-current stroke-2 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M19.5 5.5L18.8803 15.5251C18.7219 18.0864 18.6428 19.3671 18.0008 20.2879C17.6833 20.7431 17.2747 21.1273 16.8007 21.416C15.8421 22 14.559 22 11.9927 22C9.42312 22 8.1383 22 7.17905 21.4149C6.7048 21.1257 6.296 20.7408 5.97868 20.2848C5.33688 19.3626 5.25945 18.0801 5.10461 15.5152L4.5 5.5" stroke-linecap="round"></path>
                                <path d="M3 5.5H21M16.0557 5.5L15.3731 4.09173C14.9196 3.15626 14.6928 2.68852 14.3017 2.39681C14.215 2.3321 14.1231 2.27454 14.027 2.2247C13.5939 2 13.0741 2 12.0345 2C10.9688 2 10.436 2 9.99568 2.23412C9.8981 2.28601 9.80498 2.3459 9.71729 2.41317C9.32164 2.7167 9.10063 3.20155 8.65861 4.17126L8.05292 5.5" stroke-linecap="round"></path>
                                <path d="M9.5 16.5L9.5 10.5" stroke-linecap="round"></path>
                                <path d="M14.5 16.5L14.5 10.5" stroke-linecap="round"></path>
                            </svg>
                            { t('Delete') }
                        </button>
                    </div>
                </li>    
            {:else}
                <div>
                    <img class="mx-auto h-40" src="{ getImage('assets/images/empty_list.png') }" alt="empty" />
                    <p class="mt-3 font-semibold text-lg text-center">{ t('No notifications found') }</p>              
                </div>
            {/each}
        </ul>
        <!-- End List Group -->
    </div>


    {#if notifications.links}
        <svelte:component this={pagination} pagination={notifications}></svelte:component>
    {/if}


    <svelte:component this={ confirmation }></svelte:component>
</svelte:component>
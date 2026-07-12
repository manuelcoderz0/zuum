<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { permit, showAmount } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
    import { DateTime as dt } from 'luxon';
    import seo  from '@/js/components/seo.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import searchform from '@/js/components/search-form.svelte';
    import pagination from '@/js/components/pagination.svelte';
    import SlimSelect from 'slim-select';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';

    $: title  = $page.props.title;
    $: domains = $page.props.domains;
    $: tlds = $page.props.tlds;
    $: users = $page.props.users;
    $: registers = $page.props.registers;

    $: form = useForm({
        domain: '',
        authcode: '',
        user_id: '',
        tld: '',
        registrar: '',
    })

    function submit(e) {
        e.preventDefault()
        $form.post(route('admin.domain.add'), {
            preserveScroll: true,
            onSuccess: () => {
                $form.reset();
                jq('#edit')[0].close();
            },
        });
    }

    onMount(() => {
        // Initialize SlimSelect for user select
        new SlimSelect({
            select: '.slim',
            settings: {
                contentPosition: 'fixed',
                contentLocation: jq('#edit')[0],
                searchText: 'No user found',
                searchPlaceholder: 'Search users...'
            }
        });

        // Initialize SlimSelect for TLD select
        new SlimSelect({
            select: '.slims',
            settings: {
                contentPosition: 'fixed',
                contentLocation: jq('#edit')[0],
                searchText: 'No TLD found',
                searchPlaceholder: 'Search TLDs...'
            }
        });
    })
</script>

<svelte:component this={ seo } title={ title }></svelte:component>

<style>
    @media (min-width: 640px) {
        .sm\:table-cell {
            display: table-cell;
        }
    }
    @media (min-width: 768px) {
        .md\:table-cell {
            display: table-cell;
        }
    }
</style>

<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(title) }">
        <svelte:component this={ searchform }></svelte:component>
        {#if route('admin.domains')}
            <button command="show-modal" commandfor="edit" type="button" class="text-blue-700 border border-blue-700 hover:bg-blue-800 focus:outline-none  font-medium rounded px-3 py-2 text-sm text-center hover:text-white inline-flex items-center add">
                <svg class="w-4 h-4 me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 4V20M20 12H4"  />
                </svg>
                { t('Add New') }
            </button>
        {/if}
    </svelte:component>


    <div class="grid grid-cols-1">
        <div class="mt-8 flex flex-col">
            <div class="-my-2 -mx-4 sm:-mx-6 lg:-mx-8 overflow-x-auto">
                <div class="inline-block min-w-full py-2 align-middle md:px-6 lg:px-8">
                    <div class="overflow-hidden shadow ring-opacity-5 md:rounded-lg">
                        <table class="min-w-full divide-y divide-gray-300">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-700 sm:pl-6">{ t('User') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden sm:table-cell">{ t('Domain') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden md:table-cell">{ t('Reg Date') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700 hidden md:table-cell">{ t('Next Due') }</th>
                                    <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-700">{ t('Status') }</th>
                                    <th scope="col" class="relative py-3.5 pl-3 pr-4 sm:pr-6">
                                        <span class="sr-only">{ t('Action') }</span>
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                {#each domains.data as domain}
                                    <tr>
                                        <td class="w-full max-w-0 truncate whitespace-nowrap py-4 pl-4 pr-3 text-sm text-gray-700 sm:w-auto sm:pl-6 sm:max-w-none">
                                            <span class="font-bold">{ domain.user.fullname }</span>
                                            <br>
                                            <span class="small font-medium text-blue-600">
                                                {#if permit('admin.users.detail', $page)}
                                                    <a href="{ route('admin.users.detail', domain.user_id) }" use:inertia="{{ prefetch: true }}">
                                                        <span>@</span>{ domain.user.username }
                                                    </a>
                                                {:else}
                                                    <a href="javascript:void(0)">
                                                        <span>@</span>{ domain.user.username }
                                                    </a>
                                                {/if}
                                            </span>
                                            <dl class="lg:hidden font-normal">
                                                <dt class="sr-only sm:hidden">{ t('Domain') }</dt>
                                                <dd class="sm:hidden text-blue-600 mt-1 truncate">
                                                    <a href="http://{ domain.domain }" target="_blank">{ domain.domain }</a>
                                                </dd>
                                            </dl>
                                        </td>

                                        <td class="whitespace-nowrap max-w-[200px] text-blue-600 px-3 py-4 font-medium text-sm hidden sm:table-cell truncate">
                                            <a href="http://{ domain.domain }" target="_blank">{ domain.domain }</a>               
                                        </td>

                                        <td class="whitespace-nowrap text-gray-500 px-3 py-4 font-medium text-sm hidden md:table-cell">
                                            { dt.fromISO(domain.reg_date).toFormat('dd LLL yyyy hh:mm a') }
                                            <br>
                                            { dt.fromISO(domain.reg_date).toRelative() }
                                        </td>

                                        <td class="whitespace-nowrap text-gray-500 px-3 py-4 font-medium text-sm hidden md:table-cell">
                                            { dt.fromISO(domain.next_due_date).toFormat('dd LLL yyyy hh:mm a') }
                                            <br>
                                            { dt.fromISO(domain.next_due_date).toRelative() }
                                        </td>

                                        <td class="whitespace-nowrap px-3 py-4 text-sm max-w-[200px] relative group truncate">
                                            {@html domain.show_status}
                                        </td>
                                       
                                        <td class="relative whitespace-nowrap space-x-1.5 py-4 pl-3 pr-4 text-right text-sm font-medium sm:pr-6">
                                            {#if permit('admin.order.domain.details', $page)}
                                                <a href="{ route('admin.order.domain.details', domain.id) }" use:inertia={{ prefetch: true }} class="px-2 py-1 text-xs font-medium text-center inline-flex items-center text-white rounded focus:outline-none bg-blue-600 hover:bg-blue-700 focus:ring-blue-800">
                                                    <svg class="size-3 stroke-white stroke-[2.5] me-1.5 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                        <path d="M21.544 11.045C21.848 11.4713 22 11.6845 22 12C22 12.3155 21.848 12.5287 21.544 12.955C20.1779 14.8706 16.6892 19 12 19C7.31078 19 3.8221 14.8706 2.45604 12.955C2.15201 12.5287 2 12.3155 2 12C2 11.6845 2.15201 11.4713 2.45604 11.045C3.8221 9.12944 7.31078 5 12 5C16.6892 5 20.1779 9.12944 21.544 11.045Z" />
                                                        <path d="M15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15C13.6569 15 15 13.6569 15 12Z"/>
                                                    </svg>
                                                    { t('Details') }
                                                </a>
                                            {:else}
                                                <a href="javascript:void(0)" class="px-2 py-1 text-xs font-medium text-center inline-flex items-center text-white rounded focus:outline-none bg-blue-600 hover:bg-blue-700 focus:ring-blue-800">
                                                    <svg class="size-3 stroke-white stroke-[2.5] me-1.5 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                        <path d="M21.544 11.045C21.848 11.4713 22 11.6845 22 12C22 12.3155 21.848 12.5287 21.544 12.955C20.1779 14.8706 16.6892 19 12 19C7.31078 19 3.8221 14.8706 2.45604 12.955C2.15201 12.5287 2 12.3155 2 12C2 11.6845 2.15201 11.4713 2.45604 11.045C3.8221 9.12944 7.31078 5 12 5C16.6892 5 20.1779 9.12944 21.544 11.045Z" />
                                                        <path d="M15 12C15 10.3431 13.6569 9 12 9C10.3431 9 9 10.3431 9 12C9 13.6569 10.3431 15 12 15C13.6569 15 15 13.6569 15 12Z"/>
                                                    </svg>
                                                    { t('Details') }
                                                </a>
                                            {/if}
                                            
                                        </td>
                                    </tr>
                                {:else}
                                    <tr>
                                        <td colspan="6" class="text-center py-4 text-sm text-gray-500">
                                            { t('No orders found.') }
                                        </td>
                                    </tr>
                                {/each}
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {#if domains.links}
            <svelte:component this={pagination} pagination={domains}></svelte:component>
        {/if}
    </div>



    <el-dialog>
        <dialog id="edit" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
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
                                    <h3 id="dialog-title" class="text-lg font-semibold text-gray-700">Add Domain</h3>

                                    <div class="w-full mt-3">
                                        <label for="name" class="block mb-2 text-sm font-medium text-gray-500">Domain</label>
                                        <input type="text" bind:value={$form.domain} id="name" class="bg-gray-50 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                                    </div>
                                    <div class="w-full mt-3">
                                        <label for="authcode" class="block mb-2 text-sm font-medium text-gray-500">Authcode</label>
                                        <input type="text" bind:value={$form.authcode} id="authcode" class="bg-gray-50 border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-lg block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" />
                                    </div>
                                    <div class="w-full mt-3">
                                        <label for="user_id" class="block mb-2 text-sm font-medium text-gray-500">Owner</label>
                                        <select id="user_id" bind:value={$form.user_id} style="background-color: #f9fafb; border: 1px solid #d1d5db; color: #4b5563; font-size: 0.875rem; border-radius: 0.5rem; width: 100%; padding: 0.625rem;" class="slim" required>
                                            {#each users as user}
                                                <option style="font-size: 0.875rem; color: #4b5563; background-color: #f9fafb;" value="{ user.id }">{ user.email }</option>
                                            {/each}
                                        </select>
                                    </div>
                                    <div class="w-full mt-3">
                                        <label for="tld" class="block mb-2 text-sm font-medium text-gray-500">TLD</label>
                                        <select id="tld" bind:value={$form.tld} style="background-color: #f9fafb; border: 1px solid #d1d5db; color: #4b5563; font-size: 0.875rem; border-radius: 0.5rem; width: 100%; padding: 0.625rem;" class="slims" required>
                                            {#each tlds as tld}
                                                <option style="font-size: 0.875rem; color: #4b5563; background-color: #f9fafb;" value="{ tld.id }">{ tld.extension }</option>
                                            {/each}
                                        </select>
                                    </div>
                                    <div class="w-full mt-3">
                                        <label for="registrar" class="block mb-2 text-sm font-medium text-gray-500">Registrar</label>
                                        <select id="registrar" bind:value={$form.registrar} class="bg-gray-50 border border-gray-300 text-gray-600 placeholder:text-gray-400 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5" required>
                                            {#each registers as registrar}
                                                <option value="{ registrar.id }">{ registrar.name }</option>
                                            {/each}
                                        </select>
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
                            <button type="button" command="close" commandfor="edit" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>
</svelte:component>
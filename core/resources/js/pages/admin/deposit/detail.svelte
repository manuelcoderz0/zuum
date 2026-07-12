<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';
    import { showAmount } from '@/js/stores/helpers.js';
    import { DateTime as dt } from 'luxon';
    import gateway_data from '@/js//pages/admin/deposit/gateway_data.svelte';
    import confirmation from '@/js/components/confirmation.svelte';
    import seo  from '@/js/components/seo.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';

    $: title    = $page.props.title;
    $: deposit  = $page.props.deposit;
    $: details  = $page.props.details;

    $: form = useForm({
        id: deposit.id,
        message: '',
    });

    function submit(e) {
        e.preventDefault()
        $form.post(route('admin.deposit.reject'),{
            preserveScroll: true,
        });
    }
</script>

<svelte:component this={ seo } title={ title }></svelte:component>


<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ title }">
    </svelte:component>





    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="">
            <div class="bg-white rounded-md p-4">
                <h4 class="text-lg font-medium">{ t('Deposit Via') } {#if deposit.method_code < 5000} { deposit.gateway.name } {:else} { t('Google Pay') } {/if}</h4>
                <!-- List Group -->
                <ul class="flex flex-col mt-4 ">
                    <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm border border-gray-200 text-gray-800 rounded-t-md mt-0">
                        <div class="flex items-center justify-between w-full">
                            <span>{ t('Date') }</span>
                            <span class="font-semibold">{ dt.fromISO(deposit.created_at).toFormat('dd LLL yyyy hh:mm a') }</span>
                        </div>
                    </li>
                    <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm border border-gray-200 text-gray-800 -mt-px">
                        <div class="flex items-center justify-between w-full">
                            <span>{ t('Transaction Number') }</span>
                            <span class="font-semibold">{ deposit.trx }</span>
                        </div>
                    </li>
                    <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm border border-gray-200 text-gray-800 -mt-px">
                        <div class="flex items-center justify-between w-full">
                            <span>{ t('Username') }</span>
                            <span class="font-semibold">
                                <a class="text-blue-600" href="{ route('admin.users.detail', deposit.user_id) }" use:inertia={{ prefetch: true }}><span>@</span>{ deposit.user.username }</a>
                            </span>
                        </div>
                    </li>
                    <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm border border-gray-200 text-gray-800 -mt-px">
                        <div class="flex items-center justify-between w-full">
                            <span>{ t('Method') }</span>
                            <span class="font-semibold">
                                {#if deposit.method_code < 5000} 
                                    { deposit.gateway.name } 
                                {:else} 
                                    { t('Google Pay') } 
                                {/if}
                            </span>
                        </div>
                    </li>
                    <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm border border-gray-200 text-gray-800 -mt-px">
                        <div class="flex items-center justify-between w-full">
                            <span>{ t('Amount') }</span>
                            <span class="font-semibold">{ showAmount(deposit.amount) }</span>
                        </div>
                    </li>
                    <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm border border-gray-200 text-gray-800 -mt-px">
                        <div class="flex items-center justify-between w-full">
                            <span>{ t('Charge') }</span>
                            <span class="font-semibold">{ showAmount(deposit.charge) }</span>
                        </div>
                    </li>
                    <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm border border-gray-200 text-gray-800 -mt-px">
                        <div class="flex items-center justify-between w-full">
                            <span>{ t('After Charge') }</span>
                            <span class="font-semibold">{ showAmount(deposit.amount + deposit.charge) }</span>
                        </div>
                    </li>
                    <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm border border-gray-200 text-gray-800 -mt-px">
                        <div class="flex items-center justify-between w-full">
                            <span>{ t('Rate') }</span>
                            <span class="font-semibold">1 { $page.props.gs.cur_text } = { showAmount(deposit.rate) } { deposit.base_currency }</span>
                        </div>
                    </li>
                    <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm border border-gray-200 text-gray-800 -mt-px">
                        <div class="flex items-center justify-between w-full">
                            <span>{ t('After Rate Conversion') }</span>
                            <span class="font-semibold">{ showAmount(deposit.final_amount) } { deposit.method_currency }</span>
                        </div>
                    </li>
                    <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm border border-gray-200 text-gray-800 -mt-px last:rounded-b-lg">
                        <div class="flex items-center justify-between w-full">
                            <span>{ t('Status') }</span>
                            <span class="font-semibold">{@html deposit.status_badge }</span>
                        </div>
                    </li>
                    {#if deposit.admin_feedback}
                        <li class="inline-flex items-center gap-x-2 py-3 px-4 text-sm border border-gray-200 text-gray-800 -mt-px last:rounded-b-lg">
                            <div class="flex items-center justify-between w-full">
                                <span>{ t('Admin Response') }</span>
                                <span class="font-semibold">{ deposit.admin_feedback }</span>
                            </div>
                        </li>
                    {/if}
                </ul>
                <!-- End List Group -->
            </div>
        </div>

        {#if details || deposit.status == 2}
            <div class="bg-white rounded p-4">
                <div class="">
                    <h4 class="mb-3 border-b border-gray-200 pb-4 text-lg">{ t('User Deposit Information') }</h4>
                </div>

                {#if details != null}
                    {#each JSON.parse(details) as val}
                        {#if deposit.method_code >= 1000}
                            <div class="mt-4">
                                <h6>{ val.name}</h6>
                                {#if val.type = 'checkbox'}
                                    {Array.isArray(val.value) ? val.value.join(',') : val.value}
                                {:else if val.type = 'file'}
                                    {#if val.value} 
                                        <a class="text-blue-600" href="" target="_blank">{ t('Attachment') }</a>
                                    {:else}
                                        { t('No File') }
                                    {/if}
                                {:else}
                                    <p>{ val.value }</p>
                                {/if}
                            </div>
                        {/if}
                    {/each}
                    {#if deposit.method_code < 1000}
                        <svelte:component this={ gateway_data } details={ details }></svelte:component>
                    {/if}
                {/if}

                {#if deposit.status == 2}
                    <div class="flex justify-end space-x-2 mt-4">
                        <button command="show-modal" commandfor="confirm" type="button" data-action="{ route('admin.deposit.approve', deposit.id) }"  data-question="{ t('Are you sure to approve this transaction?') }" class="text-green-500 border border-green-500 hover:bg-green-600 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center confirm">
                            <svg class="w-3.5 h-3.5 me-2 stroke-2 stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" >
                                <path d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z"  />
                                <path d="M8 12.75C8 12.75 9.6 13.6625 10.4 15C10.4 15 12.8 9.75 16 8" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            { t('Accept Order') }
                        </button>

                        <button command="show-modal" commandfor="cancel" type="button" class="text-red-500 border border-red-500 hover:bg-red-600 focus:outline-none font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
                            <svg class="w-3.5 h-3.5 me-2 stroke-[1.5] stroke-current fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <path d="M22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22C17.5228 22 22 17.5228 22 12Z" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M14.9994 15L9 9M9.00064 15L15 9" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            { t('Cancel Order') }
                        </button>
                    </div>
                {/if}
            </div>
        {/if}
    </div>

    <el-dialog>
        <dialog id="cancel" aria-labelledby="dialog-title" class="fixed inset-0 size-auto max-h-none max-w-none overflow-y-auto bg-transparent backdrop:bg-transparent">
            <el-dialog-backdrop class="fixed inset-0 bg-gray-900/50 transition-opacity data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in"></el-dialog-backdrop>

            <!-- svelte-ignore a11y_no_noninteractive_tabindex -->
            <div tabindex="0" class="flex min-h-full items-end justify-center p-4 text-center focus:outline-none sm:items-center sm:p-0">
                <el-dialog-panel class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl outline -outline-offset-1 outline-white/10 transition-all data-closed:translate-y-4 data-closed:opacity-0 data-enter:duration-300 data-enter:ease-out data-leave:duration-200 data-leave:ease-in sm:my-8 sm:w-full sm:max-w-lg data-closed:sm:translate-y-0 data-closed:sm:scale-95">
                    <!-- svelte-ignore component_name_lowercase -->
                    <form onsubmit={submit}>
                        <div class="bg-white-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                            <div class="sm:flex sm:items-start">
                                <div class="mx-auto flex size-12 shrink-0 items-center justify-center rounded-full bg-blue-500/10 sm:mx-0 sm:size-10">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" data-slot="icon" aria-hidden="true" class="size-6 text-blue-500">
                                        <path d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <div class="mt-3 text-start sm:mt-0 sm:ml-4">
                                    <h3 id="dialog-title" class="text-base font-semibold text-gray-700">{ t('Reject Deposit Confirmation!') }</h3>
                                    <div class="mt-2">
                                        <p id="dialog-body" class="text-sm text-gray-400">{ t('Are you sure you want to reject') } <span class="text-green-600">{ showAmount(deposit.amount)}</span>{ t('deposit of') }<span class="font-medium">{ deposit.user.username }</span> ?</p>
                                    </div>
                                    <div class="w-full mt-3">
                                        <label for="message" class="block mb-2 text-sm font-medium text-gray-500">{ t('Reason for Rejection') }</label>
                                        <textarea id="message" bind:value={$form.message} maxlength="255" rows="4" class="bg-gray-50 border border-gray-300 block p-2.5 w-full text-sm font-medium text-gray-600  rounded-lg focus:ring-blue-500 focus:border-blue-500" required></textarea>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="bg-gray-200/25 px-4 py-3 border-t border-gray-200 sm:flex sm:flex-row-reverse sm:px-6">
                            <button type="submit" disabled={$form.processing} class="inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500 sm:ml-3 sm:w-auto">
                                {#if $form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-3 h-3 me-1 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                {/if}
                                { t('Yes') }
                            </button>
                            <button type="button" command="close" commandfor="cancel" class="mt-3 inline-flex w-full justify-center rounded-md bg-gray-900/90 px-3 py-2 text-sm font-semibold text-white inset-ring inset-ring-white/5 hover:bg-gray-900/70 sm:mt-0 sm:w-auto">Cancel</button>
                        </div>
                    </form>
                </el-dialog-panel>
            </div>
        </dialog>
    </el-dialog>

    <svelte:component this={ confirmation }></svelte:component>
</svelte:component>
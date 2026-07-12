<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import { page, useForm } from '@inertiajs/svelte';
    import { t } from '@/js/stores/translations.js';


    $: title   = $page.props.title;
    $: gs      = $page.props.general;

    $: form = useForm({
        registration:   gs.registration,
        force_ssl:      gs.force_ssl,
        agree:          gs.agree,
        ev:             gs.ev,
        en:             gs.en,
        sv:             gs.sv,
        sn:             gs.sn,
        multi_language: gs.multi_language,
        device_limit:   gs.device_limit,
    })

    //$: console.log(gs.registration);

    function submit(e) {
        e.preventDefault()
        $form.post($page.url, {
            preserveScroll: true,
            onSuccess: () => {
                $form.reset();
            },
        });
    }
</script>


<svelte:head>
    <title>{ title }</title>
</svelte:head>

<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(title) }">

    </svelte:component>

    <form onsubmit={submit} class="bg-white overflow-hidden shadow-sm rounded-lg p-4">
        <div class="mx-auto border border-slate-300 rounded overflow-hidden">
            <ul class="divide-y divide-slate-300">
                <li class="w-full px-4 py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <div>
                        <h5 class="font-semibold text-slate-900">{ t('User Registration') }</h5>
                        <span class="text-sm text-slate-500 font-normal mt-1">{ t('If you disable this module, no one can register on this system.') }</span>
                    </div>
                    <div>
                        <label class="inline-block cursor-pointer">
                            <input type="checkbox" id="sv" class="peer hidden"   bind:checked={$form.registration}>
                            <div class="px-4 py-2 text-sm text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                <span class="enable">{ t('Disabled') }</span>
                                <span class="disable hidden">{ t('Enabled') }</span>
                            </div>
                        </label>
                    </div>
                </li>

                <li class="w-full px-4 py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <div>
                        <h5 class="font-semibold text-slate-700">{ t('Force SSL') }</h5>
                        <span class="text-sm text-slate-500 font-normal mt-1">{ t('By enabling') } <span class="font-semibold">{ t('Force SSL (Secure Sockets Layer)') }</span> { t('the system will force a visitor that he/she must have to visit in secure mode. Otherwise, the site will be loaded in secure mode.') }</span>
                    </div>
                    <div>
                        <label class="inline-block cursor-pointer">
                            <input type="checkbox" class="peer hidden"  bind:checked={$form.force_ssl}/>
                            <div class="px-4 py-2 text-sm text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                <span class="enable">{ t('Disabled') }</span>
                                <span class="disable hidden">{ t('Enabled') }</span>
                            </div>
                        </label>
                    </div>
                </li>

                <li class="w-full px-4 py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <div>
                        <h5 class="font-semibold text-slate-900">{ t('Agree Policy') }</h5>
                        <span class="text-sm text-slate-500 font-normal mt-1">{ t('If you enable this module, that means a user must have to agree with your system\'s') } <a href="{ route('admin.frontend.sections', 'policy_pages') }" class="font-semibold text-blue-500">{ t('policies') }</a> { t('during registration.') }</span>
                    </div>
                    <div>
                        <label class="inline-block cursor-pointer">
                            <input type="checkbox" id="sv" class="peer hidden"  bind:checked={$form.agree}/>
                            <div class="px-4 py-2 text-sm text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                <span class="enable">{ t('Disabled') }</span>
                                <span class="disable hidden">{ t('Enabled') }</span>
                            </div>
                        </label>
                    </div>
                </li>

                <li class="w-full px-4 py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <div>
                        <h5 class="font-semibold text-slate-700">{ t('Email Verification') }</h5>
                        <span class="text-sm text-slate-500 font-normal mt-1">{ t('If you enable') } <span class="font-semibold">{ t('Email Verification') }</span> { t('users have to verify their email to access the dashboard. A 6-digit verification code will be sent to their email to be verified.') }</span>
                    </div>
                    <div>
                        <label class="inline-block cursor-pointer">
                            <input type="checkbox" class="peer hidden"  bind:checked={$form.ev}/>
                            <div class="px-4 py-2 text-sm text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                <span class="enable">{ t('Disabled') }</span>
                                <span class="disable hidden">{ t('Enabled') }</span>
                            </div>
                        </label>
                    </div>
                </li>

                <li class="w-full px-4 py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <div>
                        <h5 class="font-semibold text-slate-700">{ t('Email Notification') }</h5>
                        <span class="text-sm text-slate-500 font-normal mt-1">{ t('If you enable this module, the system will send emails to users where needed. Otherwise, no email will be sent.') } { t('So be sure before disabling this module that, the system doesn\'t need to send any emails.') }</span>
                    </div>
                    <div>
                        <label class="inline-block cursor-pointer">
                            <input type="checkbox" class="peer hidden"  bind:checked={$form.en}/>
                            <div class="px-4 py-2 text-sm text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                <span class="enable">{ t('Disabled') }</span>
                                <span class="disable hidden">{ t('Enabled') }</span>
                            </div>
                        </label>
                    </div>
                </li>

                <li class="w-full px-4 py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <div>
                        <h5 class="font-semibold text-slate-700">{ t('Mobile Verification') }</h5>
                        <span class="text-sm text-slate-500 font-normal mt-1">{ t('If you enable') } <span class="font-semibold">{ t('Mobile Verification') }</span> { t('users have to verify their mobile to access the dashboard. A 6-digit verification code will be sent to their number to be verified.') }</span>
                    </div>
                    <div>
                        <label class="inline-block cursor-pointer">
                            <input type="checkbox" class="peer hidden"  bind:checked={$form.sv}/>
                            <div class="px-4 py-2 text-sm text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                <span class="enable">{ t('Disabled') }</span>
                                <span class="disable hidden">{ t('Enabled') }</span>
                            </div>
                        </label>
                    </div>
                </li>

                <li class="w-full px-4 py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <div>
                        <h5 class="font-semibold text-slate-700">{ t('SMS Notification') }</h5>
                        <span class="text-sm text-slate-500 font-normal mt-1">{ t('If you enable this module, the system will send SMS to users where needed. Otherwise, no SMS will be sent.') } { t('So be sure before disabling this module that, the system doesn\'t need to send any SMS.') }</span>
                    </div>
                    <div>
                        <label class="inline-block cursor-pointer">
                            <input type="checkbox" class="peer hidden"  bind:checked={$form.sn}/>
                            <div class="px-4 py-2 text-sm text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                <span class="enable">{ t('Disabled') }</span>
                                <span class="disable hidden">{ t('Enabled') }</span>
                            </div>
                        </label>
                    </div>
                </li>

                <li class="w-full px-4 py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <div>
                        <h5 class="font-semibold text-slate-700">{ t('Language Option') }</h5>
                        <span class="text-sm text-slate-500 font-normal mt-1">{ t('If you enable this module, users can change the language according to their needs.') }</span>
                    </div>
                    <div>
                        <label class="inline-block cursor-pointer">
                            <input type="checkbox" class="peer hidden"  bind:checked={$form.multi_language}/>
                            <div class="px-4 py-2 text-sm text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                <span class="enable">{ t('Disabled') }</span>
                                <span class="disable hidden">{ t('Enabled') }</span>
                            </div>
                        </label>
                    </div>
                </li>

                <li class="w-full px-4 py-3 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-2">
                    <div>
                        <h5 class="font-semibold text-slate-700">{ t('Device Limitation Tracker') }</h5>
                        <span class="text-sm text-slate-500 font-normal mt-1">{ t('If you enable this module, the user can use this system with a limited device.') } </span>
                    </div>
                    <div>
                        <label class="inline-block cursor-pointer">
                            <input type="checkbox" class="peer hidden"  bind:checked={$form.device_limit}/>
                            <div class="px-4 py-2 text-sm text-center rounded-lg transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                <span class="enable">{ t('Disabled') }</span>
                                <span class="disable hidden">{ t('Enabled') }</span>
                            </div>
                        </label>
                    </div>
                </li>
            </ul>
        </div>

        <button type="submit" disabled={$form.processing} class="mt-6 h-10 inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-2 text-sm font-semibold text-white hover:bg-blue-500">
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
    </form>
</svelte:component>

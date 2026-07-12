<script>
    import layout from '@/js/pages/layouts/auth.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { siteLogo } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';

    $: email = $page.props.email;
  
    $: form = useForm({
        email: email,
        code: ''
    })

    function submit(e) {
        e.preventDefault()
        $form.post(route('user.password.verify.code'), {
            preserveScroll: true,
            onError: () => {
                $form.reset();
            },
        });
    }
</script>

<svelte:component this={layout}>
    <div class="py-[60px]">
        <div class="sm:max-w-screen-md mx-auto md:py-6 px-6 sm:px-6 md:px-16 lg:px-20">
            <div class="grid grid-cols-12 justify-center">
                <div class="col-span-12 flex justify-center mb-6">
                    <a href="{ route('home') }" use:inertia={{ prefetch: true }}>
                        <img class="h-8" src="{ siteLogo() }" alt="">
                    </a>
                </div>
                <div class="col-span-12 bg-white rounded-lg overflow-hidden w-full shadow-sm">
                    
                    <div class="p-[50px]">
                        <div class="mb-4">
                            <h3 class="text-2xl mt-4">{ t('Verify Email Address') }</h3>
                            <p class="text-slate-400 text-sm mb-0">{ t('A 6 digit verification code sent to your email address') }</p>
                        </div>
                    
                        <form onsubmit={ submit }>                   
                            <div class="mb-5">
                                <label for="code" class="block text-sm font-medium my-2">{ t('Verification Code') }</label>
                                <div class="relative">
                                    <input type="text" bind:value={ $form.code } id="code" maxlength="6" style="letter-spacing: 0.7rem; text-indent: 0.35rem;" class="py-2.5 sm:py-3 px-4 block w-full text-center text-base bg-gray-100 border-gray-200 rounded focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="000000" required>
                                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                                        <svg class="shrink-0 size-4.5 text-gray-400 stroke-current stroke-2 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <path d="M4.07407 7.92857C5.23724 6.24613 5.81883 5.40491 6.65298 4.95245C7.48714 4.5 8.45645 4.5 10.3951 4.5H15.0864C17.8607 4.5 19.2478 4.5 20.2442 5.22227C20.6756 5.53495 21.046 5.93674 21.3342 6.4047C22 7.48566 22 8.99044 22 12C22 15.0096 22 16.5143 21.3342 17.5953C21.046 18.0633 20.6756 18.465 20.2442 18.7777C19.2478 19.5 17.8607 19.5 15.0864 19.5H10.3951C8.45645 19.5 7.48714 19.5 6.65298 19.0475C5.81883 18.5951 5.23724 17.7539 4.07407 16.0714L3.92593 15.8571C2.64198 14 2 13.0714 2 12C2 10.9286 2.64198 10 3.92593 8.14286L4.07407 7.92857Z"/>
                                            <path d="M8.99981 12H9.00879" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M12.9998 12H13.0088" stroke-linecap="round" stroke-linejoin="round" />
                                            <path d="M16.9998 12H17.0088" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                                        

                            <button type="submit" disabled={$form.processing} class="w-full mt-4 bg-[#4855DC] hover:bg-[#4855DC]/80 text-white focus:ring-1 focus:outline-none font-medium rounded text-sm px-5 py-3 text-center inline-flex justify-center items-center">
                                {#if $form.processing}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-3 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Checking') }...
                                {:else}
                                    { t('Submit') }
                                {/if}
                            </button>

                        </form>
  
                        <p class="text-sm text-center text-slate-400 mt-5">{ t('Please check including your Junk/Spam Folder. if not found, you can') } <a href="{ route('user.password.request') }" use:inertia={{ prefetch: true }} class="text-[#4855DC] hover:underline">{ t('Try to send again') }</a></p>
                             
                    </div>
                </div>
            </div>
        </div>
    </div>
</svelte:component>
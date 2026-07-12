<script>
    import layout from '@/js/pages/layouts/auth.svelte';
    import { inertia, useForm } from '@inertiajs/svelte';
    import { siteLogo } from '@/js/stores/helpers.js';
    import { t } from '@/js/stores/translations.js';
  
    $: form = useForm({
        value: '',
    })

    function submit(e) {
        e.preventDefault()
        $form.post(route('user.password.email'), {
            preserveScroll: true,
            onSuccess: () => {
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
                            <h3 class="text-2xl mt-4">{ t('Account Recovery') }</h3>
                            <p class="text-slate-400 text-sm mb-0">{ t('Enter your email and we’ll help you create a new password') }</p>
                        </div>
                    
                        <form onsubmit={ submit }>                   
                            <div class="mb-5">
                                <label for="value" class="block text-sm font-medium mb-2">{ t('Username or Email') }</label>
                                <div class="relative">
                                    <input type="text" bind:value={ $form.value } id="value" class="py-2.5 sm:py-3 px-4 ps-11 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="email@email.com" required>
                                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                                        <svg class="shrink-0 size-4.5 text-gray-400 stroke-current stroke-2 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <path d="M18.5 20V17.9704C18.5 16.7281 17.9407 15.5099 16.8103 14.9946C15.4315 14.3661 13.7779 14 12 14C10.2221 14 8.5685 14.3661 7.18968 14.9946C6.05927 15.5099 5.5 16.7281 5.5 17.9704V20" stroke-linecap="round" stroke-linejoin="round" />
                                            <circle cx="12" cy="7.5" r="3.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                                        

                            <button type="submit" disabled={$form.processing} class="w-full mt-4 bg-[#4855DC] hover:bg-[#4855DC]/80 text-white focus:ring-1 focus:outline-none font-medium rounded text-sm px-5 py-2.5 text-center inline-flex justify-center items-center">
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
  
                        <p class="text-sm text-center text-slate-400 mt-5">{ t('Remember your password?') } <a href="{ route('user.login') }" use:inertia={{ prefetch: true }} class="text-[#4855DC] hover:underline">{ t('Login') }</a></p>
                             
                    </div>
                </div>
            </div>
        </div>
    </div>
</svelte:component>
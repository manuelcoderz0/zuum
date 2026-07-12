<script>
    import layout from '@/js/pages/layouts/auth.svelte';
    import { inertia, page, useForm } from '@inertiajs/svelte';
    import { siteLogo } from '@/js/stores/helpers.js';
    import social_login from '@/js/pages/partials/social_login.svelte';
    import { t } from '@/js/stores/translations.js';
    import { Turnstile as turnstile } from 'svelte-turnstile';

    $: reference   = $page.props.session.reference;

    $: form = useForm({
        reference: reference,
        firstname: '',
        lastname: '',
        username: '',
        email: '',
        mobile: '',
        password: '',
        password_confirmation: '',
        agree: '',
        captcha:  '',
    })

    function submit(e) {
        e.preventDefault()
        $form.post(route('user.register'), {
            preserveScroll: true,
            onSuccess: () => {
            },
            onError: () => {
                $form.reset('password');
                $form.reset('password_confirmation');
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
                    
                    <div class="p-[30px] sm:p-[50px]">
                        <div class="mb-4">
                            <h3 class="text-2xl mt-4">{ t('Create an Account') }</h3>
                            <p class="text-slate-400 text-sm mb-0">{ t('You can create account using email or username and the registration is fully free') }</p>
                        </div>

                        <svelte:component this={social_login} />

                        <div class="py-3 flex items-center text-sm text-gray-800 before:flex-1 before:border-t before:border-gray-200 before:me-6 after:flex-1 after:border-t after:border-gray-200 after:ms-6">Or</div>


                        <form onsubmit={ submit } class="grid grid-cols-1 sm:grid-cols-12 gap-3 sm:gap-4">                   
                            {#if reference}
                                <div class="sm:col-span-6">
                                    <label for="reference" class="block text-sm font-medium mb-2">{ t('Referred By') }</label>
                                    <div class="relative">
                                        <input type="text" bind:value={ $form.reference } id="reference" class="py-2.5 sm:py-3 px-4 ps-11 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="" readonly>
                                        <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                                            <svg class="shrink-0 size-4.5 text-gray-400 stroke-current stroke-2 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                                <path d="M18.5 20V17.9704C18.5 16.7281 17.9407 15.5099 16.8103 14.9946C15.4315 14.3661 13.7779 14 12 14C10.2221 14 8.5685 14.3661 7.18968 14.9946C6.05927 15.5099 5.5 16.7281 5.5 17.9704V20" stroke-linecap="round" stroke-linejoin="round" />
                                                <circle cx="12" cy="7.5" r="3.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            {/if}
                            <div class="sm:col-span-6">
                                <label for="firstname" class="block text-sm font-medium mb-2">{ t('First Name') }</label>
                                <div class="relative">
                                    <input type="text" bind:value={ $form.firstname } id="firstname" class="py-2.5 sm:py-3 px-4 ps-11 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="" required>
                                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                                        <svg class="shrink-0 size-4.5 text-gray-400 stroke-current stroke-2 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <path d="M18.5 20V17.9704C18.5 16.7281 17.9407 15.5099 16.8103 14.9946C15.4315 14.3661 13.7779 14 12 14C10.2221 14 8.5685 14.3661 7.18968 14.9946C6.05927 15.5099 5.5 16.7281 5.5 17.9704V20" stroke-linecap="round" stroke-linejoin="round" />
                                            <circle cx="12" cy="7.5" r="3.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="sm:col-span-6">
                                <label for="lastname" class="block text-sm font-medium mb-2">{ t('Last Name') }</label>
                                <div class="relative">
                                    <input type="text" bind:value={ $form.lastname } id="lastname" class="py-2.5 sm:py-3 px-4 ps-11 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="" required>
                                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                                        <svg class="shrink-0 size-4.5 text-gray-400 stroke-current stroke-2 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <path d="M18.5 20V17.9704C18.5 16.7281 17.9407 15.5099 16.8103 14.9946C15.4315 14.3661 13.7779 14 12 14C10.2221 14 8.5685 14.3661 7.18968 14.9946C6.05927 15.5099 5.5 16.7281 5.5 17.9704V20" stroke-linecap="round" stroke-linejoin="round" />
                                            <circle cx="12" cy="7.5" r="3.5" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="sm:col-span-12">
                                <label for="email" class="block text-sm font-medium mb-2">{ t('E-Mail Address') }</label>
                                <div class="relative">
                                    <input type="email" bind:value={ $form.email } id="email" class="py-2.5 sm:py-3 px-4 ps-11 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="" required>
                                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                                        <svg class="shrink-0 size-4.5 text-gray-400 stroke-current stroke-2 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <path d="M2 6L8.91302 9.91697C11.4616 11.361 12.5384 11.361 15.087 9.91697L22 6" stroke-linejoin="round"></path>
                                            <path d="M2.01577 13.4756C2.08114 16.5412 2.11383 18.0739 3.24496 19.2094C4.37608 20.3448 5.95033 20.3843 9.09883 20.4634C11.0393 20.5122 12.9607 20.5122 14.9012 20.4634C18.0497 20.3843 19.6239 20.3448 20.7551 19.2094C21.8862 18.0739 21.9189 16.5412 21.9842 13.4756C22.0053 12.4899 22.0053 11.5101 21.9842 10.5244C21.9189 7.45886 21.8862 5.92609 20.7551 4.79066C19.6239 3.65523 18.0497 3.61568 14.9012 3.53657C12.9607 3.48781 11.0393 3.48781 9.09882 3.53656C5.95033 3.61566 4.37608 3.65521 3.24495 4.79065C2.11382 5.92608 2.08114 7.45885 2.01576 10.5244C1.99474 11.5101 1.99475 12.4899 2.01577 13.4756Z" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="sm:col-span-6">
                                <label for="password" class="block text-sm font-medium mb-2">{ t('Password') }</label>
                                <div class="relative">
                                    <input type="password" bind:value={ $form.password } id="password" class="py-2.5 sm:py-3 px-4 ps-11 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="" required>
                                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                                        <svg class="shrink-0 size-4.5 text-gray-400 stroke-current stroke-2 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <path d="M4.26781 18.8447C4.49269 20.515 5.87613 21.8235 7.55966 21.9009C8.97627 21.966 10.4153 22 12 22C13.5847 22 15.0237 21.966 16.4403 21.9009C18.1239 21.8235 19.5073 20.515 19.7322 18.8447C19.879 17.7547 20 16.6376 20 15.5C20 14.3624 19.879 13.2453 19.7322 12.1553C19.5073 10.485 18.1239 9.17649 16.4403 9.09909C15.0237 9.03397 13.5847 9 12 9C10.4153 9 8.97627 9.03397 7.55966 9.09909C5.87613 9.17649 4.49269 10.485 4.26781 12.1553C4.12105 13.2453 4 14.3624 4 15.5C4 16.6376 4.12105 17.7547 4.26781 18.8447Z" ></path>
                                            <path d="M7.5 9V6.5C7.5 4.01472 9.51472 2 12 2C14.4853 2 16.5 4.01472 16.5 6.5V9" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M16 15.49V15.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M12 15.49V15.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M8 15.49V15.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="sm:col-span-6">
                                <label for="password_confirmation" class="block text-sm font-medium mb-2">{ t('Confirm Password') }</label>
                                <div class="relative">
                                    <input type="password" bind:value={ $form.password_confirmation } id="password_confirmation" class="py-2.5 sm:py-3 px-4 ps-11 block w-full bg-gray-100 border-gray-200 rounded text-sm focus:z-10 focus:border-blue-500 focus:ring-blue-500" placeholder="" required>
                                    <div class="absolute inset-y-0 start-0 flex items-center pointer-events-none z-20 ps-4">
                                        <svg class="shrink-0 size-4.5 text-gray-400 stroke-current stroke-2 fill-none" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                            <path d="M4.26781 18.8447C4.49269 20.515 5.87613 21.8235 7.55966 21.9009C8.97627 21.966 10.4153 22 12 22C13.5847 22 15.0237 21.966 16.4403 21.9009C18.1239 21.8235 19.5073 20.515 19.7322 18.8447C19.879 17.7547 20 16.6376 20 15.5C20 14.3624 19.879 13.2453 19.7322 12.1553C19.5073 10.485 18.1239 9.17649 16.4403 9.09909C15.0237 9.03397 13.5847 9 12 9C10.4153 9 8.97627 9.03397 7.55966 9.09909C5.87613 9.17649 4.49269 10.485 4.26781 12.1553C4.12105 13.2453 4 14.3624 4 15.5C4 16.6376 4.12105 17.7547 4.26781 18.8447Z" ></path>
                                            <path d="M7.5 9V6.5C7.5 4.01472 9.51472 2 12 2C14.4853 2 16.5 4.01472 16.5 6.5V9" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M16 15.49V15.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M12 15.49V15.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M8 15.49V15.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="flex items-center sm:col-span-6">
                                <input type="checkbox" bind:checked={ $form.agree } id="agree" class="w-4 h-4 text-blue-600  rounded border-gray-300 focus:ring-blue-500" required>
                                <label for="agree" class="ml-2 text-sm text-gray-900">{ t('I agree to the') } <a href="/policy/terms-of-service" use:inertia={{ prefetch: true }} class="text-blue-600">Terms of service</a></label>
                            </div>
                                    
                            
                            <svelte:component class="col-span-full" this={turnstile} siteKey="{ $page.props.turnstile.site_key }" size="flexible" on:callback={(e) => { $form.captcha = e.detail.token; }}  />
                                

                            <button type="submit" disabled={$form.processing || !$form.captcha} class="col-span-full w-full mt-4 bg-[#4855DC] hover:bg-[#4855DC]/80 text-white focus:ring-1 focus:outline-none font-medium rounded text-sm px-5 py-2.5 text-center inline-flex justify-center items-center">
                                {#if $form.processing  || !$form.captcha}
                                    <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-3 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                        <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                    </svg>
                                    { t('Loading') }...
                                {:else}
                                    { t('Create Account') }
                                {/if}
                            </button>

                        </form>

                        
                        <p class="text-sm text-center text-slate-400 mt-5">{ t('Have an account?') } <a href="{ route('user.login') }" use:inertia={{ prefetch: true }} class="text-[#4855DC] hover:underline">{ t('login') }</a></p>
                             
                    </div>
                </div>
            </div>
        </div>
    </div>
</svelte:component>
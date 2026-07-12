<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import { useForm, page, inertia } from '@inertiajs/svelte';
    import { permit } from '@/js/stores/helpers';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';


    $: title  = $page.props.title;
    $: groups = $page.props.groups;

    $: form = useForm({
        server_group_id: '',
        name: '',
        protocol: 'https://',
        host: '',
        port: '',
        username: '',
        password: '',
        api_token: '',
        ns1: '',
        ns1_ip: '',
        ns2: '',
        ns2_ip: '',
        ns3: '',
        ns3_ip: '',
        ns4: '',
        ns4_ip: '',
    })

    function submit(e) {
        e.preventDefault()
        $form.post(route('admin.server.add'),{
            preserveScroll: true,
        });
    }


    onMount(() => {
        "use strict"; 

        var old_group = $form.server_group_id;

        if(old_group){
            jq('select[name=server_group_id]').val(old_group);
        }

        jq('select[name="server_group_id"]').on('change', function() {
            var type = jq(this).find('option:selected').data('type');
            
            if(type == 'Cpanel'){
                jq('.cpanel-input').removeClass('hidden');
            }else{
                jq('.cpanel-input').addClass('hidden');
            }
        }).change();

        

        jq('.test_connection').on('click', function(){
            //console.log(jq('.server-form').serialize());
            //console.log($page.props.csrf_token);
            
            jq.ajax({ 
                type: 'POST',
                url:  route('admin.server.test.connection'),
                data: jq('.server-form').serialize(),
                headers: {
                    'X-CSRF-TOKEN': $page.props.csrf_token
                },

                beforeSend: function() {
                    jq('.connection').removeClass('hidden');
                    jq('.connection .icon').html('<i class="fas fa-spinner fa-spin"></i>');
                    jq('.connection .respone').text('Attempting to connect to server...');
                },

                success:function(response){
                    setTimeout(function() {
                        if(response.success){
                            jq('.connection').addClass('hidden');
                            jq("*[disabled]").not(true).removeAttr("disabled");
                        }
                        else if(response.error){
                            //console.log(response.error);
                            jq.each(response.error, function(key, value) {
                                notify('error', value);
                            });
                            jq('.connection').addClass('hidden');
                        }
                        else{
                            //console.log(response.message);
                            notify('error', response.message);
                            jq('.connection .icon').html('<i class="fas fa-times"></i>');
                        }
                    }, 200);
                }
            });
            
        });
    });

    
</script>

<svelte:head>
    <title>{ title }</title>
</svelte:head>




<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ t(title) }">
        <a href="{ route('admin.servers') }" use:inertia={{ prefetch: true }} class="text-green-700 border border-green-700 hover:bg-green-800 focus:outline-none  font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
            <svg class="w-3.5 h-3.5 me-2 fill-none stroke-current stroke-[1.5]" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                <path d="M12 22C17.5228 22 22 17.5228 22 12C22 6.47715 17.5228 2 12 2C6.47715 2 2 6.47715 2 12C2 17.5228 6.47715 22 12 22Z" />
                <path d="M10.3691 11.474C9.86083 10.8438 8.82805 10.0631 9.01189 9.69249M9.01189 9.69249C8.90948 9.31454 9.90942 8.56745 10.3714 7.99756M9.01189 9.69249C11.0947 9.64717 12.369 9.89913 13.5991 11.124C14.8802 12.3997 15.091 13.7936 14.9873 16.0022" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            { t('Go to Servers') }
        </a>
    </svelte:component>

    <form onsubmit="{ submit }" class="server-form">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mt-4">
            <div>
                <div class="bg-white rounded p-3">
                    <div class="">
                        <h4 class="mb-2 border-b border-gray-200 pb-2 text-lg">{ t('Name and Hostname') }</h4>
                    </div>

                    <div class="mt-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="">
                                <label for="server_group_id" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Select Group') }</label>
                                <select name="server_group_id" bind:value={$form.server_group_id} id="server_group_id" class="w-full change_product_id border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" >
                                    {#each groups as group}
                                        <option value="{ group.id }" data-type="{ group.get_type }">{ group.name } ({ group.get_type })</option>
                                    {/each}
                                </select>
                            </div>
                            <div class="">
                                <label for="name" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Name') }</label>
                                <input name="name"  type="text" bind:value={$form.name} id="name" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                            </div>
                            <div class="col-span-full">
                                <label for="protocol" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Protocol') }</label>
                                <select name="protocol" bind:value={$form.protocol} id="protocol" class="w-full change_product_id border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" >
                                    <option value="https://">{ t('https')}</option>
                                    <option value="http://">{ t('http')}</option>
                                </select>
                            </div>
                            <div class="">
                                <label for="host" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Hostname') }</label>
                                <input name="host" type="text" bind:value={$form.host} id="host" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                            </div>
                            <div class="">
                                <label for="port" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Port') }</label>
                                <input name="port" type="text" bind:value={$form.port} id="port" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="bg-white rounded p-3">
                    <div class="">
                        <h4 class="mb-2 border-b border-gray-200 pb-2 text-lg">{ t('Server Details') }</h4>
                    </div>

                    <div class="mt-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="">
                                <label for="username" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Username') }</label>
                                <input name="username" type="text" bind:value={$form.username} id="username" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                            </div>
                            <div class="">
                                <label for="password" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Password') }</label>
                                <input name="password" type="password" bind:value={$form.password} id="password" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                            </div>
                            <div class="cpanel-input">
                                <label for="api_token" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('API Token') }</label>
                                <input type="text" bind:value={$form.api_token} id="api_token" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" disabled/>
                            </div>
                            <div class="cpanel-input">
                                <label for="security_token" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Security Token') }</label>
                                <input type="text" bind:value={$form.security_token} id="security_token" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" disabled placeholder="12345678"/>
                            </div>
                            <div class="col-span-full">
                                <div class="flex items-center justify-between">
                                    <label for="protocol" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Test') }</label>
                                    <div class="connection hidden">
                                        <i>
                                            <i class="icon"></i>
                                            <small class="response">{ t('Attempting to connect to server') }...</small>
                                        </i>
                                    </div>
                                </div>
                                <button type="button" class="test_connection inline-flex w-full items-center justify-center rounded-md bg-blue-600 border border-blue-600 px-3 py-2.5 text-sm font-semibold text-white hover:bg-blue-500">
                                    {#if $form.processing}
                                        <svg aria-hidden="true" role="status" class="inline w-4 h-4 me-2 text-white animate-spin" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                                        </svg>
                                        { t('Testing') }...
                                    {:else}
                                        { t('Test Connection') }
                                    {/if}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="bg-white rounded p-3">
                    <div class="">
                        <h4 class="mb-2 border-b border-gray-200 pb-2 text-lg">{ t('Nameservers') }</h4>
                    </div>

                    <div class="mt-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div class="">
                                <label for="ns1" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Primary Nameserver') }<span class="text-red-500">*</span></label>
                                <input type="text" bind:value={$form.ns1} id="ns1" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-100" required disabled/>
                            </div>
                            <div class="">
                                <label for="ns1_ip" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('IP Address') }<span class="text-red-500">*</span></label>
                                <input type="text" bind:value={$form.ns1_ip} id="ns1_ip" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-100" required disabled/>
                            </div>
                            <div class="">
                                <label for="ns1" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Secondary Nameserver') }<span class="text-red-500">*</span></label>
                                <input type="text" bind:value={$form.ns2} id="ns2" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-100" required disabled/>
                            </div>
                            <div class="">
                                <label for="ns1_ip" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('IP Address') }<span class="text-red-500">*</span></label>
                                <input type="text" bind:value={$form.ns2_ip} id="ns2_ip" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-100" required disabled/>
                            </div>
                            <div class="">
                                <label for="ns1" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Third Nameserver') }</label>
                                <input type="text" bind:value={$form.ns3} id="ns3" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-100" disabled />
                            </div>
                            <div class="">
                                <label for="ns1_ip" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('IP Address') }</label>
                                <input type="text" bind:value={$form.ns3_ip} id="ns3_ip" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-100" disabled />
                            </div>
                            <div class="">
                                <label for="ns1" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Fourth Nameserver') }</label>
                                <input type="text" bind:value={$form.ns4} id="ns4" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-100" disabled />
                            </div>
                            <div class="">
                                <label for="ns1_ip" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('IP Address') }</label>
                                <input type="text" bind:value={$form.ns4_ip} id="ns4_ip" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 disabled:bg-gray-100" disabled />
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {#if permit('admin.server.add', $page)}
                <div class="col-span-full">
                    <button type="submit" disabled class="mt-4 inline-flex w-full items-center justify-center rounded-md bg-blue-600 px-3 py-3 text-sm font-semibold text-white hover:bg-blue-500">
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
                </div>
            {/if}
        </div>
    </form>
</svelte:component>


<script>
    import layout  from '@/js/pages/admin/layouts/app.svelte';
    import breadcrumb from '@/js/pages/admin/partials/breadcrumb.svelte';
    import { useForm, page, inertia } from '@inertiajs/svelte';
    import { get_amount, product_type, product_options, welcome_email, permit } from '@/js/stores/helpers';
    import { t } from '@/js/stores/translations.js';
    import { onMount } from 'svelte';
    import { default as jq } from 'jquery';


    $: title  = $page.props.title;
    $: product = $page.props.product;
    $: config_groups = $page.props.config_groups;

    $: categories = $page.props.categories;
    $: server_groups = $page.props.server_groups;

    $: console.log(product.package_name);

    $: form = useForm({
        id: product.id,
        product_type: product.product_type,
        service_category: product.category_id,
        name: product.name,
        slug: product.slug,
        server_group: product.server_group_id,
        package_name: product.package_name,
        module_option: product.module_option, 
        payment_type: +product.payment_type,
        description: product.description,
        stock_control: +product.stock_control,
        stock_quantity: product.stock_quantity,
        welcome_email: product.welcome_email,
        domain_registration: +product.domain_registration,
        assigned_config_group: product.assigned_config_group ?? [],

        monthly_setup_fee: get_amount(product.price.monthly_setup_fee),
        monthly: get_amount(product.price.monthly),

        quarterly_setup_fee: get_amount(product.price.quarterly_setup_fee),
        quarterly: get_amount(product.price.quarterly),

        semi_annually_setup_fee: get_amount(product.price.semi_annually_setup_fee),
        semi_annually: get_amount(product.price.semi_annually),

        annually_setup_fee: get_amount(product.price.annually_setup_fee),
        annually: get_amount(product.price.annually),

        biennially_setup_fee: get_amount(product.price.biennially_setup_fee),
        biennially: get_amount(product.price.biennially),

        triennially_setup_fee: get_amount(product.price.triennially_setup_fee),
        triennially: get_amount(product.price.triennially),
    })

    //$: console.log($form.payment_type);

    function submit(e) {
        e.preventDefault()
        $form.post(route('admin.product.update'),{
            preserveScroll: true,
        });
    }

    onMount(() => {
        "use strict"; 

        var dform = jq('.form-horizontal');

        jq('select[name=server_group]').on('change', function(){
            var id = jq(this).val();
            
            if(!id){
                return false;
            }

            jq.ajax({
                type: 'post',
                url: route("admin.get.server.package"),
                data: {
                    '_token': $page.props.csrf_token,
                    'server_group_id': id
                },
                headers: {
                    'X-CSRF-TOKEN': $page.props.csrf_token
                },

                beforeSend: function(){
                    jq('.spinner-border').removeClass('hidden');
                },
                complete: function(){
                    jq('.spinner-border').addClass('hidden');
                }, 
                success: function (response){
        
                    jq('select[name=package_name] option:not(:first)').remove();
                    //console.log(response.success);
                    if(response.success){ 
                        Object.entries(response.data).forEach(function(data, index){
                            data[1].forEach(function(value){
                                var name = value.split('_').pop();
                                jq('select[name=package_name]').append(jq('<option>', {value: value, text: value}).attr('data-server_id', data[0]));
                            });
                        });
                    }else{
                        //console.log(response.message);
                        notify('error', response.message);
                    }
                },

            });
          
        });

        jq('select[name=package_name]').on('change', function(){
            var serverId = jq(this).children('option:selected').data('server_id');
            jq('.server_id').val(serverId);
        });

        if(product.payment_type == 1){
            jq('.recurring').addClass('hidden'); 
        }else{
            jq('.recurring').removeClass('hidden');
        }

        dform.find('select[name=product_type]').val(product.product_type);
        dform.find('select[name=service_category]').val(product.category_id);
        dform.find('select[name=welcome_email]').val(product.welcome_email ?? 0);
        dform.find('select[name=domain_registration]').val(product.domain_register);
        dform.find(`input[name=module_option][value=${product.module_option}]`).prop('checked', true);

        if(product.server_group_id){
            dform.find('select[name=server_group]').val(product.server_group_id);

            jq('select[name=package_name]').prop('disabled', false);
            dform.find('input[name=module_option]').prop({
                'disabled': false
            });
        }else{
            dform.find('select[name=server_group] option:first').prop('selected', true);

            jq('select[name=package_name]').prop('disabled', true);  
            dform.find('input[name=module_option]').prop({
                'disabled': true,
                'checked': true
            });
        }

        if(product.get_configs){
            var configs = []; 
            for(var i = 0; i < product.get_configs.length; i++){
                configs[i] = product.get_configs[i].configurable_group_id; 
            }

            //dform.find('.configs_groups').val(configs).select2();
            dform.find('.configs_groups').val(configs);
        } 

        dform.find('input[name=payment_type]').on('change', function(){
       
            var value = jq(this).val();

            if(value != 2){
                return jq('.recurring').addClass('hidden');
            }

            return jq('.recurring').removeClass('hidden');
        });

        dform.find('select[name=stock_control]').on('change',  function(){
            var value = jq(this).val();

            if(value == 0){
                return dform.find('input[name=stock_quantity]').prop('readonly', true);
            }

            return dform.find('input[name=stock_quantity]').prop('readonly', false);
        }).change();

        dform.find('select[name=server_group]').on('change',  function(){
            var value = jq(this).val();
            
            if(value == 0){
                jq('select[name=package_name]').prop('disabled', true);  
                return dform.find('input[name=module_option]').prop({
                    'disabled': true,
                    'checked': true
                });
            }
            
            jq('select[name=package_name]').prop('disabled', false);
            return dform.find('input[name=module_option]').prop({
                'disabled': false
            });
        });

        var slugRule = /^[0-9a-zA-Z -]+$/; 

        dform.find('input[name=name]').on('input',  function(){
            var input = jq(this).val();
            var slug = makeSlug(input);
            var category = jq('select[name=service_category]').val();

            if(!category){
                return notify('info', 'Please select service category');
            }

            if(input.match(slugRule)){
                dform.find('input[name=slug]').val(slug);
                return checkSlug(input, slug, category);
            }
        });

        dform.find('input[name=slug]').on('input',  function(){
            var input = jq(this).val();
            var slug = makeSlug(input);
            var category = jq('select[name=service_category]').val();

            if(!category){
                return notify('info', 'Please select service category');
            }

            if(input.match(slugRule)){
                jq(this).val(slug);
                return checkSlug(input, slug, category);
            }
        });

        dform.find('select[name=service_category]').on('change',  function(){
            var value = jq(this).val();
            
            if(value){

                dform.find('.readonly').prop('readonly', true);
                var name = dform.find('input[name=name]').val();
                var slug = dform.find('input[name=slug]').val();

                if(slug){
                    checkSlug(slug, makeSlug(slug), value);
                }else if(name){
                    checkSlug(name, makeSlug(name), value);
                }
                
                jq('.categorySlug').text(jq(this).find(':selected').data('slug'));
                return dform.find('.readonly').prop('readonly', false);
            }

            dform.find('.readonly').prop('readonly', true);

        });

        var triennially_status = dform.find('input[name=triennially_status]');
        var biennially_status  = dform.find('input[name=biennially_status]');
        var annually_status  = dform.find('input[name=annually_status]');
        var semi_annually_status  = dform.find('input[name=semi_annually_status]');
        var quarterly_status  = dform.find('input[name=quarterly_status]');
        var monthly_status  = dform.find('input[name=monthly_status]');

        triennially_status.on('change', function(){
            priceToogleStatus('triennially', triennially_status);
        });

        biennially_status.on('change', function(){
            priceToogleStatus('biennially', biennially_status);
        });

        annually_status.on('change', function(){
            priceToogleStatus('annually', annually_status);
        });

        semi_annually_status.on('change', function(){
            priceToogleStatus('semi_annually', semi_annually_status);
        });

        quarterly_status.on('change', function(){ 
            priceToogleStatus('quarterly', quarterly_status);
        });

        monthly_status.on('change', function(){
            priceToogleStatus('monthly', monthly_status);
        });

        function priceToogleStatus(name, statusElement){
            if(statusElement.is(':checked')){
                jq('.'+name).removeClass('hidden');
                jq('.'+name).find('input[name='+name+']').val(0);
            }else{
                jq('.'+name).addClass('hidden');
            }
        }

        function makeSlug(input){
            return input.toLowerCase().replace(/ /g,'-').replace(/[^\w-]+/g,'');
        }

        function checkSlug(input, slug, category){ 
        
            jq.ajax({
                type:'POST',
                url: route("admin.check.slug"),
                data: {
                    'input': input,
                    'model_type': 'product',
                    'category_id': category,
                    'product_id': product.id,
                    '_token': $page.props.csrf_token,
                },
                headers: {
                    'X-CSRF-TOKEN': $page.props.csrf_token
                },

                beforeSend: function() {
                    jq('.slugValidatation').removeClass('hidden');
                    jq('.slugValidatation').addClass('inline');
                    jq('.slugIcon').html('<i class="fas fa-spinner fa-spin"></i>');
                    jq('.ajaxResponse').text('Validating...');
                },

                success:function(response){ 
                    setTimeout(function() {
                        if(response.error){
                            jq.each(response.error, function(key, value) {
                                notify('error', value);
                            });
                            jq('.slugValidatation').addClass('hidden');
                            jq('.slugValidatation').removeClass('inline');
                        }
                        else if(!response.success){
                            jq('.productSlug').text(slug);
                            jq('.slugIcon').html('');
                            var message = `<span class='text-red-500'>${response.message}</span>`;
                            return jq('.ajaxResponse').html(message);
                        }
                        else if(response.success){
                            jq('.ajaxResponse').text('');
                            jq('.slugIcon').html('');
                            return jq('.productSlug').text(slug);
                        }
                    }, 300);
                }
            });
    
        }

  
    })
</script>

<svelte:head>
    <title>{ title }</title>
</svelte:head>



<svelte:component this={ layout }>
    <svelte:component this={ breadcrumb } title="{ title }">
        <a href="{ route('admin.products') }" use:inertia={{ prefetch: true }} class="text-green-700 border border-green-700 hover:bg-green-800 focus:outline-none  font-medium rounded px-2 py-1.5 text-sm text-center hover:text-white inline-flex items-center">
            <svg class="w-4 h-4 me-2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 4V20M20 12H4"  />
            </svg>
            { t('Go to Products') }
        </a>
    </svelte:component>

    <form class="form-horizontal" onsubmit="{ submit }">
        <div class=" bg-white rounded p-4">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="">
                    <label for="product_type" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Product Type') }</label>
                    <select name="product_type" bind:value={$form.product_type} id="product_type" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="" hidden>{ t('Select One') }</option>
                        {#each Object.entries(product_type()) as [key, value]}
                            <option value={+key}>{value}</option>
                        {/each}
                    </select>
                </div>
                <div class="">
                    <label for="service_category" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Service Category') }</label>
                    <select name="service_category" bind:value={$form.service_category} id="service_category" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="" hidden>{ t('Select One') }</option>
                        {#each categories as category}
                            <option value={category.id} data-slug={category.slug}>{category.name}</option>
                        {/each}
                    </select>
                </div>
                <div class="">
                    <label for="name" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Name') }</label>
                    <input name="name" type="text" bind:value={$form.name} id="name" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 readonly" required readonly/>
                </div>
                <div class="col-span-full">
                    <div class="flex items-center mb-1.5">
                        <label for="slug" class="block mr-1 text-sm font-medium text-gray-600">{ t('Slug') }</label>
                        <div class="slugValidatation hidden">
                            <i>
                                <span class="slugIcon">p</span>
                                <small class="ajaxResponse">{ t('Validating') }...</small>
                            </i>
                        </div>
                    </div>
                    <input name="slug" type="text" bind:value={$form.slug} id="slug" oninput={(e) => { e.target.value = e.target.value .replace(/[^a-z0-9\s-]/gi, '')  .toLowerCase() .trim(); $form.slug = e.target.value;  }} class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500 readonly" required readonly/>
                </div>
            </div>

            <div class="py-8 flex items-center font-semibold text-lg text-gray-800 before:flex-1 before:border-t before:border-gray-200 before:me-6 after:flex-1 after:border-t after:border-gray-200 after:ms-6">Module Settings</div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="">
                    <label for="server_group" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Server Group') }</label>
                    <select name="server_group" bind:value={$form.server_group} id="server_group" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="" hidden>{ t('Select One') }</option>
                        {#each server_groups as server_group}
                            <option value={server_group.id}>{server_group.name}</option>
                        {/each}
                    </select>
                </div>
                <div class="">
                    <label for="package_name" class="flex items-center mb-1.5 text-sm font-medium text-gray-600">
                        { t('Package Name') }
                        <svg aria-hidden="true" role="status" class="inline size-3 ms-2 text-white spinner-border animate-spin hidden" viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z" fill="#E5E7EB"/>
                            <path d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z" fill="currentColor"/>
                        </svg>
                    </label>
                    <select name="package_name" bind:value={$form.package_name} id="package_name" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="" hidden>{ t('Select One') }</option>
                    </select>
                </div>
                <div class="col-span-full">
                    {#each Object.entries(product_options()) as [index, label]}
                        <div class="flex items-center mt-2 md:mt-1">
                            <input type="radio" id="{+index}" bind:group={$form.module_option} value={+index} name="module_option" class="h-4 w-4 text-blue-600 border-gray-300 rounded"/>
                            <label for="{+index}" class="ml-2 font-medium text-gray-500 text-sm">{label} </label>
                        </div>
                    {/each}                 
                </div>
            </div>

            <div class="py-8 flex items-center font-semibold text-lg text-gray-800 before:flex-1 before:border-t before:border-gray-200 before:me-6 after:flex-1 after:border-t after:border-gray-200 after:ms-6">Others</div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="">
                    <label for="stock_control" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Stock Control') }</label>
                    <select name="stock_control" bind:value={$form.stock_control} id="stock_control" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="0" selected={$form.stock_control == 0}>{ t('No') }</option>
                        <option value="1" selected={$form.stock_control == 1}>{ t('Yes') }</option>
                    </select>
                </div>
                <div class="">
                    <label for="stock_quantity" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Quantity in Stock') }</label>
                    <input name="stock_quantity" type="number" bind:value={$form.stock_quantity} id="stock_quantity" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500" required />
                </div>
                <div class="">
                    <label for="welcome_email" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Welcome Email') }</label>
                    <select name="welcome_email" bind:value={$form.welcome_email} id="welcome_email" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="0" hidden>{ t('None') }</option>
                        {#each Object.entries(welcome_email()) as [key, value]}
                            <option value={+key}>{value.name}</option>
                        {/each}
                    </select>
                </div>
                <div class="">
                    <label for="domain_registration" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Domain Registration') }</label>
                    <select name="domain_registration" bind:value={$form.domain_registration} id="domain_registration" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" required>
                        <option value="0" selected={$form.domain_registration == 0}>{ t('No') }</option>
                        <option value="1" selected={$form.domain_registration == 1}>{ t('Yes') }</option>
                    </select>
                </div>
                <div class="col-span-full">
                    <label for="assigned_config_group" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Assigned Configurable Groups') }</label>
                    <select name="assigned_config_group[]" bind:value={$form.assigned_config_group} id="assigned_config_group" class="w-full border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-md p-2.5 focus:ring-blue-500 focus:border-blue-500" multiple required>
                        {#each config_groups as group}
                            <option value={group.id}>{group.name}</option>
                        {/each}
                    </select>
                </div>
                <div class="col-span-full">
                    <label for="description" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Description') }</label>
                    <textarea id="description" bind:value={$form.description} rows="7" class="border border-gray-300 block p-2.5 w-full text-sm font-medium text-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500" required></textarea>
                </div>
            </div>


            <div class="grid grid-cols-1 md:grid-cols-3 border border-blue-500 rounded-md p-4 gap-4 mt-5">
                <div class="col-span-full">
                    <h5 class="text-lg font-medium">{ t('Payment Type') }</h5>
                    <div class="col-span-full flex items-center space-x-3.5 mt-5">
                       
                        <div class="flex items-center mt-2 md:mt-1">
                            <input type="radio" id="one_time" value="1" bind:group={$form.payment_type} checked={$form.payment_type == 1} name="payment_type" class="exclude h-4 w-4 text-blue-600 border-gray-300 rounded"/>
                            <label for="one_time" class="ml-1.5 font-medium text-gray-600 text-sm">One Time </label>
                        </div>
                        <div class="flex items-center mt-2 md:mt-1">
                            <input type="radio" id="recurring" value="2" bind:group={$form.payment_type} checked={$form.payment_type == 2} name="payment_type" class="exclude h-4 w-4 text-blue-600 border-gray-300 rounded"/>
                            <label for="recurring" class="ml-1.5 font-medium text-gray-600 text-sm">Recurring </label>
                        </div>
                                  
                    </div>
                </div>
                
                <div class="rounded-md recurring">
                    <div class="border border-blue-800 rounded-md overflow-hidden">
                        <div class="bg-blue-800 p-3 rounded-t-md">
                            <h5 class="text-lg text-white">{ t('One Time/Monthly') }</h5>
                        </div>
                        <div class="bg-white p-3">
                            <div class="monthly" class:hidden={ product.price.monthly < 0 }>
                                <div class="mb-3">
                                    <label for="reg_period" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Setup Fee') }</label>
                                    <div class="flex rounded-md">
                                        <span class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                        <input type="number" bind:value={$form.monthly_setup_fee} id="reg_period" step="any" placeholder="0" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-e-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500"  />
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="reg_period" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Price') }</label>
                                    <div class="flex rounded-md">
                                        <span class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                        <input type="number" bind:value={$form.monthly} id="monthly" step="any" placeholder="0" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-e-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500"  />
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="id_protection" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Status') }</label>
                                <label class="inline-block w-full cursor-pointer">
                                    <input type="checkbox" checked={$form.monthly >= 0} id="id_protection" name="monthly_status"  class="peer hidden" />
                                    <div class="p-2.5 text-center text-sm rounded-md transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                        <span class="enable">{ t('Disabled') }</span>
                                        <span class="disable hidden">{ t('Enabled') }</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-md recurring">
                    <div class="border border-blue-800 rounded-md overflow-hidden">
                        <div class="bg-blue-800 p-3 rounded-t-md">
                            <h5 class="text-lg text-white">{ t('Quarterly') }</h5>
                        </div>
                        <div class="bg-white p-3">
                            <div class="quarterly" class:hidden={ product.price.quarterly < 0 }>
                                <div class="mb-3">
                                    <label for="quarterly_setup_fee" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Setup Fee') }</label>
                                    <div class="flex rounded-md">
                                        <span class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                        <input type="number" bind:value={$form.quarterly_setup_fee} id="quarterly_setup_fee" step="any" placeholder="0" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-e-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500"  />
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="quarterly" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Price') }</label>
                                    <div class="flex rounded-md">
                                        <span class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                        <input type="number" bind:value={$form.quarterly} id="quarterly" step="any" placeholder="0" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-e-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500"  />
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Status') }</label>
                                <label class="inline-block w-full cursor-pointer">
                                    <input type="checkbox" checked={$form.quarterly >= 0} id="" name="monthly_status"  class="peer hidden" />
                                    <div class="p-2.5 text-center text-sm rounded-md transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                        <span class="enable">{ t('Disabled') }</span>
                                        <span class="disable hidden">{ t('Enabled') }</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-md recurring">
                    <div class="border border-blue-800 rounded-md overflow-hidden">
                        <div class="bg-blue-800 p-3 rounded-t-md">
                            <h5 class="text-lg text-white">{ t('Semi-Annually') }</h5>
                        </div>
                        <div class="bg-white p-3">
                            <div class="semi_annually" class:hidden={ product.price.semi_annually < 0 }>
                                <div class="mb-3">
                                    <label for="semi_annually_setup_fee" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Setup Fee') }</label>
                                    <div class="flex rounded-md">
                                        <span class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                        <input type="number" bind:value={$form.semi_annually_setup_fee} id="semi_annually_setup_fee" step="any" placeholder="0" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-e-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500"  />
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="semi_annually" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Price') }</label>
                                    <div class="flex rounded-md">
                                        <span class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                        <input type="number" bind:value={$form.semi_annually} id="semi_annually" step="any" placeholder="0" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-e-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500"  />
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Status') }</label>
                                <label class="inline-block w-full cursor-pointer">
                                    <input type="checkbox" checked={$form.semi_annually >= 0} id="" name="semi_annually_status"  class="peer hidden" />
                                    <div class="p-2.5 text-center text-sm rounded-md transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                        <span class="enable">{ t('Disabled') }</span>
                                        <span class="disable hidden">{ t('Enabled') }</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-md recurring">
                    <div class="border border-blue-800 rounded-md overflow-hidden">
                        <div class="bg-blue-800 p-3 rounded-t-md">
                            <h5 class="text-lg text-white">{ t('Annually') }</h5>
                        </div>
                        <div class="bg-white p-3">
                            <div class="annually" class:hidden={ product.price.annually < 0 }>
                                <div class="mb-3">
                                    <label for="annually_setup_fee" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Setup Fee') }</label>
                                    <div class="flex rounded-md">
                                        <span class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                        <input type="number" bind:value={$form.annually_setup_fee} id="annually_setup_fee" step="any" placeholder="0" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-e-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500"  />
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="annually" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Price') }</label>
                                    <div class="flex rounded-md">
                                        <span class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                        <input type="number" bind:value={$form.annually} id="annually" step="any" placeholder="0" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-e-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500"  />
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Status') }</label>
                                <label class="inline-block w-full cursor-pointer">
                                    <input type="checkbox" checked={$form.annually >= 0} id="" name="annually_status"  class="peer hidden" />
                                    <div class="p-2.5 text-center text-sm rounded-md transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                        <span class="enable">{ t('Disabled') }</span>
                                        <span class="disable hidden">{ t('Enabled') }</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-md recurring">
                    <div class="border border-blue-800 rounded-md overflow-hidden">
                        <div class="bg-blue-800 p-3 rounded-t-md">
                            <h5 class="text-lg text-white">{ t('Biennially') }</h5>
                        </div>
                        <div class="bg-white p-3">
                            <div class="biennially" class:hidden={ product.price.biennially < 0 }>
                                <div class="mb-3">
                                    <label for="biennially_setup_fee" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Setup Fee') }</label>
                                    <div class="flex rounded-md">
                                        <span class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                        <input type="number" bind:value={$form.biennially_setup_fee} id="biennially_setup_fee" step="any" placeholder="0" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-e-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500"  />
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="biennially" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Price') }</label>
                                    <div class="flex rounded-md">
                                        <span class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                        <input type="number" bind:value={$form.biennially} id="biennially" step="any" placeholder="0" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-e-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500"  />
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Status') }</label>
                                <label class="inline-block w-full cursor-pointer">
                                    <input type="checkbox" checked={$form.biennially >= 0} id="" name="biennially_status"  class="peer hidden" />
                                    <div class="p-2.5 text-center text-sm rounded-md transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                        <span class="enable">{ t('Disabled') }</span>
                                        <span class="disable hidden">{ t('Enabled') }</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-md recurring">
                    <div class="border border-blue-800 rounded-md overflow-hidden">
                        <div class="bg-blue-800 p-3 rounded-t-md">
                            <h5 class="text-lg text-white">{ t('Triennially') }</h5>
                        </div>
                        <div class="bg-white p-3">
                            <div class="triennially" class:hidden={ product.price.triennially < 0 }>
                                <div class="mb-3">
                                    <label for="triennially_setup_fee" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Setup Fee') }</label>
                                    <div class="flex rounded-md">
                                        <span class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                        <input type="number" bind:value={$form.triennially_setup_fee} id="biennially_setup_fee" step="any" placeholder="0" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-e-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500"  />
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label for="triennially" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Price') }</label>
                                    <div class="flex rounded-md">
                                        <span class="px-4 inline-flex items-center min-w-fit rounded-s-md border border-e-0 border-gray-300 bg-gray-100 text-sm text-gray-500">{ $page.props.gs.cur_sym }</span>
                                        <input type="number" bind:value={$form.triennially} id="triennially" step="any" placeholder="0" class="border border-gray-300 font-medium text-gray-600 placeholder:text-gray-400 text-sm rounded-e-md block w-full p-2.5 focus:ring-blue-500 focus:border-blue-500"  />
                                    </div>
                                </div>
                            </div>
                            <div>
                                <label for="" class="block mb-1.5 text-sm font-medium text-gray-600">{ t('Status') }</label>
                                <label class="inline-block w-full cursor-pointer">
                                    <input type="checkbox" checked={$form.triennially >= 0} id="" name="triennially_status"  class="peer hidden" />
                                    <div class="p-2.5 text-center text-sm rounded-md transition bg-red-600 text-white peer-checked:bg-green-600 peer-checked:[&_.enable]:hidden peer-checked:[&_.disable]:inline">
                                        <span class="enable">{ t('Disabled') }</span>
                                        <span class="disable hidden">{ t('Enabled') }</span>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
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
        </div>
    </form>

</svelte:component> 
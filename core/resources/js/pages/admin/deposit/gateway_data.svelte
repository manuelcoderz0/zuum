<script>
	import gateway_data from '@/js/pages/admin/deposit/gateway_data.svelte';

	let { details } = $$props;

	// Parse JSON if needed
	if (typeof details === 'string') {
		try {
			details = JSON.parse(details);
		} catch {
			details = {};
		}
	}

	const keyToTitle = (k) => k ? k.replace(/_/g, ' ').replace(/\b\w/g, (l) => l.toUpperCase()) : '';

	const isObject = (v) => v && typeof v === 'object';
</script>

<div class="space-y-4">
	{#each Object.entries(details) as [k, v]}
		<div>
			<h6 class="font-semibold text-gray-700 mb-1">{keyToTitle(k)}</h6>

			{#if isObject(v)}
				<hr class="my-2" />
				<div class="ml-4">
					<svelte:component this={gateway_data} details={v} />
				</div>
			{:else}
				<p class="text-gray-600 text-sm">{Array.isArray(v) ? v.join(', ') : v ?? '—'}</p>
			{/if}
		</div>
	{/each}
</div>

import { FileInfo } from './fileinfo.js';
import { page } from '@inertiajs/svelte';
import { DateTime } from "luxon"; 
import Litepicker from "litepicker";




export function active(node, routeName) {
    const current = route().current();

    if (current === routeName) {
        // Highlight the link itself
        node.classList.add('bg-[#4634ff]');

        // Find the closest <summary> inside a parent <li> and highlight it
        const li = node.closest('li');
        if (li) {
            const summary = li.querySelector('summary');
            if (summary) {
                summary.classList.add('bg-[#4634ff]');
            }

            // Open <details> if present
            const details = li.querySelector('details');
            if (details) {
                details.open = true;
            }
        }
    }

    return {
        destroy() {
            node.classList.remove('bg-[#4634ff]');
        }
    };
}

export function append_query(url, key, value) {
    const newUrl = new URL(url, window.location.origin);
    newUrl.searchParams.set(key, value);
    return newUrl.toString();
}


export function billing_cycle(period = null, showNextDate = false) {
    const now = DateTime.now();

    const cycles = [
        { billing_cycle: 'one_time', show_text: 'One Time', carbon: null, index: 0 },
        { billing_cycle: 'monthly', show_text: 'Monthly', carbon: now.plus({ months: 1 }).toISO(), index: 1 },
        { billing_cycle: 'quarterly', show_text: 'Quarterly', carbon: now.plus({ months: 3 }).toISO(), index: 2 },
        { billing_cycle: 'semi_annually', show_text: 'Semi Annually', carbon: now.plus({ months: 6 }).toISO(), index: 3 },
        { billing_cycle: 'annually', show_text: 'Annually', carbon: now.plus({ years: 1 }).toISO(), index: 4 },
        { billing_cycle: 'biennially', show_text: 'Biennially', carbon: now.plus({ years: 2 }).toISO(), index: 5 },
        { billing_cycle: 'triennially', show_text: 'Triennially', carbon: now.plus({ years: 3 }).toISO(), index: 6 },
    ];

    if (period === null && !showNextDate) return cycles;

    for (const cycle of cycles) {
        const type = isNaN(period) ? cycle.billing_cycle : cycle.index;

        if (type == period) {
            return showNextDate ? cycle : cycle.index;
        }
    }

    return null;
}

export const date_picker = (el, set) =>
  el && new Litepicker({
    element: el,
    format: 'DD-MM-YYYY',
    autoApply: true,
    singleMode: true,
    setup: p => p.on('selected', (d) => set(d.format('DD-MM-YYYY')))
});

function decodeUnicode(str) {
    if (typeof str !== 'string') return '';
    try {
        return JSON.parse(`"${str}"`);
    } catch {
        return str;
    }
}

function formatCycleName(str) {
  return str.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
}

export function format_date(date, format = 'dd-MM-yyyy') {
    if (!date) return ''
    try {
        return DateTime.fromISO(date).toFormat(format)
    } catch {
        return ''
    }
}

export function get_amount(amount, length = 2) {
    amount = Number(amount ?? 0);               // ensure numeric
    return Math.round(amount * 10 ** length) / 10 ** length;
}

export function get_image(image, key = null) {
    // If no image provided → fallback
    if (!image) {
        if (key && FileInfo[key]?.size) {
            return `/placeholder/image/${FileInfo[key].size}`;
        }
        return '/assets/images/default.png';
    }

    // If the second parameter is a FileInfo key
    if (key && FileInfo[key]) {
        const { path } = FileInfo[key];
        const cleanImage = image.replace(/^\/+/, '');
        return `${path}/${cleanImage}`;
    }

    // Otherwise, return image relative to project root
    return `/${image.replace(/^\/+/, '')}`;
}

export function getImage(image, key = null) {
    // If no image provided → fallback
    if (!image) {
        if (key && FileInfo[key]?.size) {
            return `/placeholder/image/${FileInfo[key].size}`;
        }
        return '/assets/images/default.png';
    }

    // If the second parameter is a FileInfo key
    if (key && FileInfo[key]) {
        const { path } = FileInfo[key];
        const cleanImage = image.replace(/^\/+/, '');
        return `${path}/${cleanImage}`;
    }

    // Otherwise, return image relative to project root
    return `/${image.replace(/^\/+/, '')}`;
}

export function getFileSize(key) {
    return FileInfo[key]?.size || null;
}

export function getFilePath(key) {
    return FileInfo[key]?.path || '';
}

export function menu_active(node, routeNames) {
    const currentRoute = route().current(); // Get the current route name
    const routes = Array.isArray(routeNames) ? routeNames : [routeNames];

    // Check if the current route is in the provided routes list
    if (routes.includes(currentRoute)) {
        // Add bg-gray-100 to both button and the active links inside the dropdown
        const parentButton = node.closest('.hs-dropdown-toggle');
        if (parentButton) {
            parentButton.classList.add('bg-gray-100');
        }
        node.classList.add('bg-gray-100');
    }

    // Cleanup when the component is destroyed or the route changes
    return {
        destroy() {
            const parentButton = node.closest('.hs-dropdown-toggle');
            if (parentButton) {
                parentButton.classList.remove('bg-gray-100');
            }
            node.classList.remove('bg-gray-100');
        }
    };
}

export function module_logo(type) {
    let image = '';
    let className = '';

    if (type === 1) {
        image = 'cpanel.png';
        className = 'max-h-[10px]';
    } else if (type === 2) {
        image = 'directadmin.png';
        className = 'max-h-[25px]';
    } else if (type === 3) {
        image = 'plesk.png';
        className = 'max-h-[16px]';
    }

    const src = getImage(`${getFilePath('productModule')}/${image}`);
    return `<img src="${src}" alt="Product Module Logo" class="${className}" />`;
}

export function nl2br(str) {
    return str?.replace(/\n/g, '<br>') ?? '';
}

export function permit(code, page) {
    const permissions = page.props.auth?.permissions || [];

    // Super admin shortcut
    if (permissions.includes('*')) return true;

    if (Array.isArray(code)) {
        return code.some(c => permissions.includes(c));
    }
    return permissions.includes(code);
}

export function pricing(billingCycle = null, price = null, type = null, show_text = false, column = null) {
    try {
        // Billing cycle configuration
        const billingArray = {
            1: { setup_fee: 'monthly_setup_fee', price: 'monthly' },
            2: { setup_fee: 'quarterly_setup_fee', price: 'quarterly' },
            3: { setup_fee: 'semi_annually_setup_fee', price: 'semi_annually' },
            4: { setup_fee: 'annually_setup_fee', price: 'annually' },
            5: { setup_fee: 'biennially_setup_fee', price: 'biennially' },
            6: { setup_fee: 'triennially_setup_fee', price: 'triennially' }
        };

        // Get global settings
        const gs = page?.props?.gs ?? {};
        const currencySymbol = decodeUnicode(gs?.cur_sym ?? '₦');
        const currencyText = gs?.cur_text ?? 'NGN';
        
        // If no price is passed, return a comma-separated list of all available billing cycles
        if (!price) {
            return Object.values(billingArray).map(item => item.price).join(',');
        }

        // If no type is specified, return dropdown option list
        if (!type) {
            let options = '';

            for (const key in billingArray) {
                const { price: getColumn, setup_fee: getFeeColumn } = billingArray[key];

                // Special handling for the monthly cycle when billingCycle is 1
                if (billingCycle === 1) {
                    const setup_fee = get_amount(price.monthly_setup_fee ?? 0);
                    const feeLabel = setup_fee > 0 ? ` + ${currencySymbol}${setup_fee} ${currencyText} Setup Fee` : '';
                    const label = `${currencySymbol}${get_amount(price.monthly)} ${currencyText}${feeLabel}`;

                    options += `<option value="monthly">${label}</option>`;
                    return options; // Return options immediately
                }

                const basePrice = get_amount(price[getColumn] ?? -1);
                if (basePrice >= 0) {
                    const setup = get_amount(price[getFeeColumn] ?? 0);
                    const setupLabel = setup > 0 ? ` + ${currencySymbol}${setup} ${currencyText} Setup Fee` : '';
                    const cycleName = formatCycleName(getColumn);
                    const label = `${currencySymbol}${basePrice} ${currencyText} ${cycleName}${setupLabel}`;

                    options += `<option value="${getColumn}">${label}</option>`;
                }
            }

            return options; // Return all options at once
        }

        // If a specific column (price or setup fee) is passed
        if (column) {
            return type === 'price' ? get_amount(price[column]) : get_amount(price[column + '_setup_fee']);
        }

        // Iterate through billing array to return either price or setup fee for the chosen cycle
        for (const key in billingArray) {
            const { price: getColumn, setup_fee: getFeeColumn } = billingArray[key];

            // Special case handling for billing cycle 1 (e.g., monthly)
            if (billingCycle === 1) {
                if (show_text) {
                    return type === 'price' ? 'One Time' : 'Setup Fee';
                }

                return type === 'price' ? get_amount(price.monthly) : get_amount(price.monthly_setup_fee);
            }

            const base = get_amount(price[getColumn] ?? -1);
            if (base >= 0) {
                if (show_text) {
                    return type === 'price' ? formatCycleName(getColumn) : 'Setup Fee';
                }

                return type === 'price' ? get_amount(price[getColumn]) : get_amount(price[getFeeColumn]);
            }
        }

        return null; // Return null if no price or setup fee matches
    } catch (e) {
        // Catch and return any errors
        return e.message;
    }
}

export function product_module() {
    return {
        0: 'None',
        1: 'cPanel',
        2: 'Directadmin',
        3: 'Plesk',
    };
}

export function product_type() {
    return {
        1: 'Shared Hosting',
        2: 'Reseller Hosting',
        3: 'Server/VPS',
        4: 'Other',
    };

}

export function product_options() {
    return  {
        1: 'Automatically setup the product as soon as the first payment is received',
        2: 'Automatically setup the product when you manually accept a pending order',
        3: 'Do not automatically setup this product',
    };

}


export function search_url(currentUrl) {
    const url = new URL(currentUrl, window.location.origin);
    url.searchParams.delete('page'); // Remove page parameter when searching
    return url.pathname + url.search;
}

export function siteLogo(type = null) {
    const name = type ? `/logo_${type}.png` : '/logo.png';
    return getImage(getFilePath('logoIcon') + name);
}

export function siteFavicon() {
    return getImage('favicon.png', 'logoIcon');
}

export function show_amount(amount, decimal = 2, separate = true, exceptZeros = false, currencyFormat = true) {
    if (isNaN(amount)) return '0';

    const gs = page?.props?.gs ?? {};
    const currencyFormatSetting = gs.currency_format ?? 1;

    // Ensure unicode decoding (\u20a6 → ₦)
    const decodeUnicode = str => {
        if (typeof str !== 'string') return '';
        try {
            // Force browser to interpret escaped unicode
            return JSON.parse(`"${str}"`);
        } catch {
            return str;
        }
    };

    const curSym = decodeUnicode(gs.cur_sym || '₦');
    const curText = decodeUnicode(gs.cur_text || 'NGN');

    // Format number
    let formatted = Number(amount).toFixed(decimal);
    if (separate) {
        const parts = formatted.split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        formatted = parts.join('.');
    }

    if (exceptZeros && formatted.includes('.')) {
        formatted = formatted.replace(/\.?0+$/, '');
    }

    if (currencyFormat) {
        switch (currencyFormatSetting) {
            case 1: return `${curSym}${formatted}`;
            case 2: return `${formatted} ${curText}`;
            case 3: return `${curSym}${formatted} ${curText}`;
            default: return formatted;
        }
    }

    return formatted;
}

export function showAmount(amount, decimal = 2, separate = true, exceptZeros = false, currencyFormat = true) {
    if (isNaN(amount)) return '0';

    const gs = page?.props?.gs ?? {};
    const currencyFormatSetting = gs.currency_format ?? 1;

    // Ensure unicode decoding (\u20a6 → ₦)
    const decodeUnicode = str => {
        if (typeof str !== 'string') return '';
        try {
            // Force browser to interpret escaped unicode
            return JSON.parse(`"${str}"`);
        } catch {
            return str;
        }
    };

    const curSym = decodeUnicode(gs.cur_sym || '₦');
    const curText = decodeUnicode(gs.cur_text || 'NGN');

    // Format number
    let formatted = Number(amount).toFixed(decimal);
    if (separate) {
        const parts = formatted.split('.');
        parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        formatted = parts.join('.');
    }

    if (exceptZeros && formatted.includes('.')) {
        formatted = formatted.replace(/\.?0+$/, '');
    }

    if (currencyFormat) {
        switch (currencyFormatSetting) {
            case 1: return `${curSym}${formatted}`;
            case 2: return `${formatted} ${curText}`;
            case 3: return `${curSym}${formatted} ${curText}`;
            default: return formatted;
        }
    }

    return formatted;
}

export function str_limit(text = "", length = 10) {
    if (!text) return "";
    return text.length > length ? text.substring(0, length) + "…" : text;
}


export function welcome_email() {
    try {
        return {
            1: { name: 'Hosting Account Welcome Email', act: 'HOSTING_ACCOUNT' },
            2: { name: 'Reseller Account Welcome Email', act: 'RESELLER_ACCOUNT' },
            3: { name: 'Dedicated/VPS Server Welcome Email', act: 'VPS_SERVER' },
            4: { name: 'Other Product/Service Welcome Email', act: 'OTHER_PRODUCT' },
        };
    } catch (error) {
        //console.error(error);
        return {};
    }
}

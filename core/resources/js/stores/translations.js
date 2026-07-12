// src/stores/translations.js
import { writable, derived } from 'svelte/store';
import en from '@/lang/en.json';
import es from '@/lang/es.json';

const allTranslations = { en, es };

export const translations = writable({});

// Load translations based on Laravel session language
export function initTranslations() {
    const lang = window.appLang || 'en';
    translations.set(allTranslations[lang] || en);
}

// Helper function to get a translation
export function t(key) {
    let value;
    translations.subscribe(t => {
        value = t[key] ?? key;
    })();
    return value;
}

// Optional: switch locale manually
export function setLocale(lang) {
    translations.set(allTranslations[lang] || en);
}

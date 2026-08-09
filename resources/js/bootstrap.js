/**
 * Sederhana: sematkan CSRF token pada setiap request fetch() bila diperlukan
 * untuk pemanggilan API tambahan di masa depan (mis. integrasi Supabase JS client).
 */
window.csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

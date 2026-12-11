<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        min-height: 2.5rem !important;
        border-radius: 0.75rem !important;
        border: 1px solid #e2e8f0 !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 0.75rem !important;
        background-color: #fff !important;
        box-shadow: 0 1px 2px 0 rgb(0 0 0 / 0.05) !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        font-size: 0.875rem !important;
        line-height: 1.35 !important;
        padding: 0 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100% !important;
        right: 0.55rem !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #818cf8 !important;
        box-shadow: 0 0 0 2px rgb(199 210 254) !important;
    }
    .select2-dropdown {
        border-radius: 0.75rem !important;
        border: 1px solid #e2e8f0 !important;
        box-shadow: 0 10px 25px -12px rgba(15, 23, 42, 0.25) !important;
        overflow: hidden;
    }
    .select2-search--dropdown .select2-search__field {
        border-radius: 0.5rem !important;
        border: 1px solid #e2e8f0 !important;
        font-size: 0.875rem !important;
        padding: 0.35rem 0.55rem !important;
    }
    .select2-folio-factura-result__title {
        display: block;
        font-weight: 600;
        color: #0f172a;
        font-size: 0.84rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }
    .select2-folio-factura-result__meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        margin-top: 0.2rem;
    }
    .select2-folio-factura-badge {
        display: inline-flex;
        align-items: center;
        border-radius: 9999px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 0.08rem 0.45rem;
        font-size: 0.68rem;
        color: #475569;
    }
    .select2-results__option--highlighted .select2-folio-factura-badge {
        background: rgba(255, 255, 255, 0.18);
        border-color: rgba(255, 255, 255, 0.35);
        color: #fff;
    }
</style>

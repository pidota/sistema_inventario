<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
    .select2-container--default .select2-selection--single {
        min-height: 42px !important;
        border-radius: 0.72rem !important;
        border: 1px solid #dfe7fb !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 0.62rem !important;
        background-color: #fff !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        font-size: 0.84rem !important;
        line-height: 1.35 !important;
        padding: 0 !important;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100% !important;
        right: 0.55rem !important;
    }
    .select2-container--default.select2-container--focus .select2-selection--single,
    .select2-container--default.select2-container--open .select2-selection--single {
        border-color: #1d4ed8 !important;
        box-shadow: 0 8px 25px -12px rgba(37, 99, 235, 0.65) !important;
    }
    .select2-dropdown {
        border-radius: 0.72rem !important;
        border: 1px solid #dfe7fb !important;
        box-shadow: 0 16px 30px -24px rgba(15, 23, 42, 0.35) !important;
        overflow: hidden;
    }
    .select2-search--dropdown .select2-search__field {
        border-radius: 0.55rem !important;
        border: 1px solid #dfe7fb !important;
        font-size: 0.84rem !important;
        padding: 0.35rem 0.55rem !important;
    }
    .select2-identificador-result__title {
        display: block;
        font-weight: 600;
        color: #0f172a;
        font-size: 0.84rem;
    }
    .select2-identificador-result__meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.35rem;
        margin-top: 0.2rem;
    }
    .select2-identificador-badge {
        display: inline-flex;
        align-items: center;
        border-radius: 9999px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        padding: 0.08rem 0.45rem;
        font-size: 0.68rem;
        color: #475569;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
    }
    .select2-results__option--highlighted .select2-identificador-badge {
        background: rgba(255, 255, 255, 0.18);
        border-color: rgba(255, 255, 255, 0.35);
        color: #fff;
    }
</style>

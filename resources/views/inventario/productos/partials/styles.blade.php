<style>
    .form-label {
        display: block;
        font-size: 0.7rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.18rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .form-input,
    .form-select,
    .form-textarea {
        width: 100%;
        border-radius: 0.72rem;
        border: 1px solid #dfe7fb;
        padding: 0.42rem 0.62rem;
        font-size: 0.84rem;
        color: #0f172a;
        background-color: #fff;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .form-input:focus,
    .form-select:focus,
    .form-textarea:focus {
        outline: none;
        border-color: #1d4ed8;
        box-shadow: 0 8px 25px -12px rgba(37, 99, 235, 0.65);
    }

    .form-textarea {
        resize: vertical;
        min-height: 72px;
    }

    .form-help {
        margin-top: 0.25rem;
        font-size: 0.66rem;
        color: #64748b;
    }

    .form-error {
        margin-top: 0.25rem;
        font-size: 0.68rem;
        color: #dc2626;
        font-weight: 600;
    }

    .form-section {
        border-radius: 1.15rem;
        border: 1px solid #e2e8f0;
        background: linear-gradient(135deg, rgba(248, 250, 252, 0.95), rgba(255, 255, 255, 0.95));
        box-shadow: 0 16px 30px -28px rgba(15, 23, 42, 0.34);
        overflow: hidden;
    }

    .form-section + .form-section {
        margin-top: 0.85rem;
    }

    .form-section-header {
        background: rgba(15, 23, 42, 0.03);
        border-bottom: 1px solid rgba(148, 163, 184, 0.2);
        padding: 0.62rem 0.82rem;
    }

    .form-section-title {
        display: flex;
        align-items: center;
        gap: 0.55rem;
    }

    .form-section-title h2 {
        font-size: 0.84rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.08rem;
    }

    .form-section-title p {
        font-size: 0.7rem;
        color: #475569;
        margin: 0;
    }

    .form-section-icon {
        width: 1.85rem;
        height: 1.85rem;
        border-radius: 0.6rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.82rem;
        box-shadow: inset 0 0 0 1px rgba(15, 23, 42, 0.08);
    }

    .form-section-body {
        padding: 0.72rem 0.82rem;
        display: grid;
        gap: 0.62rem;
    }

    .form-section-body.grid-cols-1 {
        grid-template-columns: repeat(1, minmax(0, 1fr));
    }

    @media (min-width: 768px) {
        .form-section-body.md\:grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .form-section-body.md\:grid-cols-3 {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
        .form-section-body.md\:grid-cols-4 {
            grid-template-columns: repeat(4, minmax(0, 1fr));
        }
        .form-section-body.md\:grid-cols-5 {
            grid-template-columns: repeat(5, minmax(0, 1fr));
        }
    }

    .select2-container--default .select2-selection--single {
        height: 34px !important;
        border-radius: 0.72rem !important;
        border: 1px solid #dfe7fb !important;
        display: flex !important;
        align-items: center !important;
        padding: 0 0.62rem !important;
        background-color: #fff !important;
        position: relative !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        color: #0f172a !important;
        font-size: 0.84rem !important;
        padding: 0 !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 100% !important;
        right: 0.75rem !important;
    }

    .select2-dropdown {
        border-radius: 0.82rem !important;
        border: 1px solid #dfe7fb !important;
        box-shadow: 0 25px 50px -25px rgba(15, 23, 42, 0.35) !important;
        padding: 0.35rem 0 !important;
    }

    .select2-results__option--highlighted {
        background-color: #1d4ed8 !important;
        color: #fff !important;
    }

    #orden_compra_clear {
        padding: 0 0.35rem;
        border-radius: 9999px;
        background-color: transparent;
        transition: color 0.2s ease, background-color 0.2s ease;
    }

    #orden_compra_clear:hover {
        background-color: rgba(226, 232, 240, 0.4);
        color: #1e293b !important;
    }
</style>

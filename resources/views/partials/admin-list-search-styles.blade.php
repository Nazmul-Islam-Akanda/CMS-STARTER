<style>
    .admin-list-search-bar {
        padding: 16px;
        background: linear-gradient(135deg, #f7fbfb 0%, #eff9f9 100%);
        border-bottom: 1px solid #d2e9eb;
    }

    .admin-list-search-form {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    .admin-list-search-control {
        position: relative;
        flex: 1 1 320px;
        max-width: 520px;
    }

    .admin-list-search-control > i {
        position: absolute;
        top: 50%;
        left: 16px;
        z-index: 1;
        color: #64748b;
        font-size: 14px;
        pointer-events: none;
        transform: translateY(-50%);
        transition: color .2s ease;
    }

    .admin-list-search-input {
        width: 100%;
        height: 44px;
        padding: 10px 16px 10px 43px;
        color: #1e293b;
        font-size: 14px;
        background: #fff;
        border: 1px solid #cbd5e1;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .06);
        outline: none;
        transition: border-color .2s ease, box-shadow .2s ease;
    }

    .admin-list-search-input::placeholder {
        color: #94a3b8;
    }

    .admin-list-search-control:focus-within > i {
        color: #2b898f;
    }

    .admin-list-search-input:focus {
        border-color: #2b898f;
        box-shadow: 0 0 0 4px rgba(43, 137, 143, .14);
    }

    .admin-list-search-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .admin-list-search-actions .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 44px;
        padding: 9px 16px;
        border-radius: 11px;
        font-weight: 700;
    }

    @media (max-width: 640px) {
        .admin-list-search-control,
        .admin-list-search-actions {
            width: 100%;
            max-width: none;
        }

        .admin-list-search-actions .btn {
            flex: 1;
        }
    }
</style>

<style>
    .themed-data-table-search .dataTables_filter {
        position: relative;
        margin-bottom: 1rem;
    }

    .themed-data-table-search .dataTables_filter label {
        position: relative;
        display: block;
        margin: 0;
    }

    .themed-data-table-search .dataTables_filter label::before {
        position: absolute;
        top: 50%;
        left: 16px;
        z-index: 1;
        color: #64748b;
        font-family: "Font Awesome 6 Free";
        font-size: 14px;
        font-weight: 900;
        content: "\f002";
        pointer-events: none;
        transform: translateY(-50%);
        transition: color .2s ease;
    }

    .themed-data-table-search .dataTables_filter input[type="search"] {
        width: 310px;
        height: 44px;
        margin: 0;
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

    .themed-data-table-search .dataTables_filter input[type="search"]::placeholder {
        color: #94a3b8;
    }

    .themed-data-table-search .dataTables_filter label:focus-within::before {
        color: #2b898f;
    }

    .themed-data-table-search .dataTables_filter input[type="search"]:focus {
        border-color: #2b898f;
        box-shadow: 0 0 0 4px rgba(43, 137, 143, .14);
    }

    @media (max-width: 768px) {
        .themed-data-table-search .dataTables_filter {
            float: none;
            width: 100%;
            margin-top: 12px;
        }

        .themed-data-table-search .dataTables_filter input[type="search"] {
            width: 100%;
            margin: 0;
        }
    }
</style>

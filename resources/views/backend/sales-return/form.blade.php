<div class="modal-header">
    <h5 class="modal-title">
        {{ isset($id) ? 'Edit Sales Return (Credit Note)' : 'Add Sales Return (Credit Note)' }}
    </h5>
    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<form id="salesReturnForm" action="{{ route('sales-return.save') }}" method="POST">
    @csrf
    <input type="hidden" name="id" value="{{ $id ?? '' }}">
    <input type="hidden" name="customer_id" id="customerIdInput" value="{{ $customer_id ?? '' }}">

    <div class="modal-body">

        @if (isset($error))
            <div class="alert alert-danger">{{ $error }}</div>
        @endif

        <div class="row g-3 mb-3">
            <div class="col-md-3">
                <label class="form-label">Date (YYYY-MM-DD) <span class="text-danger">*</span></label>
                <input type="text" name="return_date" id="return_date" class="form-control" data-required
                    autocomplete="off" inputmode="numeric" maxlength="10" placeholder="YYYY-MM-DD"
                    value="{{ $return_date ?? '' }}">
                <div class="invalid-feedback">Date is required.</div>
            </div>

            <div class="col-md-3">
                <label class="form-label">Against Voucher <span class="text-danger">*</span></label>
                <select name="against_voucher_id" id="againstVoucherSelect" class="form-select" data-required>
                    <option value="">-- Select --</option>
                    @foreach ($getVoucher ?? [] as $voucher)
                        <option value="{{ $voucher->id }}"
                            {{ isset($against_voucher_id) && $against_voucher_id == $voucher->id ? 'selected' : '' }}>
                            {{ $voucher->voucher_number }}
                        </option>
                    @endforeach
                </select>
                <div class="invalid-feedback">Please select a voucher.</div>
            </div>

            <div class="col-md-3">
                <label class="form-label">Customer</label>
                <input type="text" id="customerNameDisplay" class="form-control" readonly
                    placeholder="-- Select a voucher --" value="{{ $customer_name ?? '' }}">
            </div>
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-12">
                <label class="form-label">Remarks</label>
                <input type="text" name="remarks" class="form-control" placeholder="Optional"
                    value="{{ $remarks ?? '' }}">
            </div>
        </div>

        <style>
            #srItemsTable input[type=number]::-webkit-outer-spin-button,
            #srItemsTable input[type=number]::-webkit-inner-spin-button {
                -webkit-appearance: none;
                margin: 0;
            }

            #srItemsTable input[type=number] {
                -moz-appearance: textfield;
            }

            /* ── Compact items table: small font, small padding, one line per row ── */
            #srItemsTable {
                width: 100%;
                table-layout: fixed;
                font-size: 12px;
            }

            #srItemsTable th,
            #srItemsTable td {
                padding: 0.25rem 0.3rem;
                font-size: 12px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                vertical-align: middle;
            }

            #srItemsTable .form-control,
            #srItemsTable .form-select {
                font-size: 12px;
                padding: 0.2rem 0.35rem;
                min-height: 0;
                height: auto;
                line-height: 1.4;
            }

            #srItemsTable .form-select {
                padding-right: 1.4rem;
                background-position: right 0.4rem center;
                background-size: 12px 10px;
            }

            /* Read-only product code box: mimics a compact select2/input, not a disabled input */
            #srItemsTable .product-code-display {
                font-size: 12px;
                padding: 0.2rem 0.35rem;
                line-height: 1.4;
                background-color: #f8f9fa;
                color: #495057;
                border: 1px solid #ced4da;
                border-radius: 0.375rem;
                min-height: 0;
                height: auto;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
                cursor: default;
            }

            #srItemsTable .product-code-display:focus {
                box-shadow: none;
                border-color: #ced4da;
            }
        </style>

        <div class="table-responsive">
            <table class="table table-bordered align-middle" id="srItemsTable"
                style="min-width:1010px; table-layout:fixed;">
                <colgroup>
                    <col style="width:40px;">
                    <col style="width:150px;">
                    <col style="width:210px;">
                    <col style="width:190px;">
                    <col style="width:100px;">
                    <col style="width:110px;">
                    <col style="width:110px;">
                    <col style="width:90px;">
                    <col style="width:60px;">
                </colgroup>
                <thead class="table-light">
                    <tr class="text-nowrap">
                        <th>#</th>
                        <th>Product Code</th>
                        <th>Item <span class="text-danger">*</span></th>
                        <th>Variation</th>
                        <th>Qty <span class="text-danger">*</span></th>
                        <th>Rate <span class="text-danger">*</span></th>
                        <th>Amount</th>
                        <th>VAT</th>
                    </tr>
                </thead>
                <tbody id="itemRows"></tbody>
            </table>
        </div>

        <div class="row justify-content-end">
            <div class="col-md-5">
                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr class="fw-bold">
                            <th>Total</th>
                            <td class="text-end" id="totalDisplay">0.00</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-primary">
            <i class="bx {{ isset($id) ? 'bx-save' : 'bx-plus' }} me-1"></i>
            {{ isset($id) ? 'Update' : 'Save' }}
        </button>
    </div>
</form>

<script>
    (function($) {

        var itemsMeta = {};
        @foreach ($items as $item)
            itemsMeta['{{ $item->itemid }}'] = {
                vat_status: '{{ $item->vat_status }}',
                vat_percent: @json((float) ($item->vat_percent ?? config('vat.default')))
            };
        @endforeach

        var itemOptionsHtml = '<option value="">-- Item --</option>';
        @foreach ($items as $item)
            itemOptionsHtml += '<option value="{{ $item->itemid }}">{{ addslashes($item->itemname) }}</option>';
        @endforeach

        /* ── Product Code display: variation's code wins, falls back to the item's own code ── */
        var itemProductCode = {};
        @foreach ($items as $item)
            @if (!empty($item->product_code))
                itemProductCode['{{ $item->itemid }}'] = @json($item->product_code);
            @endif
        @endforeach

        var variationProductCode = {};
        @foreach ($itemVariations as $iv)
            variationProductCode['{{ $iv->variationid }}'] = @json($iv->product_code);
        @endforeach

        function getProductCodeDisplay(itemId, variationId) {
            if (variationId && variationProductCode[variationId]) {
                return variationProductCode[variationId];
            }
            if (itemId && itemProductCode[itemId]) {
                return itemProductCode[itemId];
            }
            return '-';
        }

        var rowIndex = 0;

        function round2(n) {
            return Math.round((n + Number.EPSILON) * 100) / 100;
        }

        /* ── Date: type YYYY-MM-DD, auto-dashes, validate ─────────── */
        var DATE_MSG = 'Enter a valid date in YYYY-MM-DD format (e.g. 2022-02-02).';

        function isValidIsoDate(s) {
            var m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(s || '');
            if (!m) return false;
            var y = parseInt(m[1], 10);
            var mo = parseInt(m[2], 10);
            var d = parseInt(m[3], 10);
            var dt = new Date(y, mo - 1, d);
            return dt.getFullYear() === y && dt.getMonth() === mo - 1 && dt.getDate() === d;
        }

        function showDateError($input, msg) {
            $input.addClass('is-invalid');
            $input.siblings('.invalid-feedback').text(msg || DATE_MSG).show();
        }

        // Editing: trim "2022-02-02 00:00:00" to "2022-02-02"
        $('#return_date').val(($('#return_date').val() || '').slice(0, 10));

        $('#return_date').off('input.srdate blur.srdate')
            .on('input.srdate', function() {
                var d = $(this).val().replace(/\D/g, '').slice(0, 8);
                var out = d.slice(0, 4);
                if (d.length > 4) out += '-' + d.slice(4, 6);
                if (d.length > 6) out += '-' + d.slice(6, 8);
                $(this).val(out);
            })
            .on('blur.srdate', function() {
                var v = $(this).val();
                if (v !== '' && !isValidIsoDate(v)) {
                    showDateError($(this));
                }
            });

        function rowTemplate(idx) {
            return '' +
                '<tr class="item-row align-middle" data-index="' + idx + '">' +
                '<td class="row-no">' + (idx + 1) + '</td>' +
                '<td><input type="text" class="form-control product-code-display" readonly value="-"></td>' +
                '<td>' +
                '<select class="form-select item-select" data-required disabled>' + itemOptionsHtml + '</select>' +
                '<input type="hidden" name="items[' + idx + '][item_id]" class="item-id-hidden">' +
                '</td>' +
                '<td>' +
                '<select class="form-select variation-select" disabled><option value="">-- None --</option></select>' +
                '<input type="hidden" name="items[' + idx + '][variation_id]" class="variation-id-hidden">' +
                '</td>' +
                '<td><input type="number" name="items[' + idx +
                '][qty]" class="form-control qty-input" min="0.01" step="0.01" data-required></td>' +
                '<td><input type="number" name="items[' + idx +
                '][unit_rate]" class="form-control rate-input" min="0" step="0.01" data-required readonly></td>' +
                '<td><input type="text" class="form-control amount-display" readonly value="0.00"></td>' +
                '<td class="text-center vat-col">-</td>' +
                '</tr>';
        }

        function applyItemTaxInfo($tr, itemId) {
            var meta = itemsMeta[itemId];
            var vatText = meta ? (meta.vat_status === 'Y' ? meta.vat_percent + '%' : '0%') : '-';
            $tr.find('.vat-col').text(vatText);
        }

        function loadVariationsForRow($tr, itemId, selectedVariationId) {
            var $varSelect = $tr.find('.variation-select');
            if (!itemId) {
                $varSelect.html('<option value="">-- None --</option>');
                return;
            }
            $varSelect.html('<option value="">Loading...</option>');
            $.get('{{ route('inventory.variations') }}', {
                    item_id: itemId,
                    _token: '{{ csrf_token() }}'
                })
                .done(function(resp) {
                    var html = '<option value="">-- None --</option>';
                    $.each(resp, function(i, v) {
                        var sel = (selectedVariationId && String(selectedVariationId) === String(v
                            .id)) ? 'selected' : '';
                        html += '<option value="' + v.id + '" ' + sel + '>' + (v.attribute ? v
                            .attribute + ': ' : '') + v.value + '</option>';
                    });
                    $varSelect.html(html);
                })
                .fail(function() {
                    $varSelect.html('<option value="">Failed to load</option>');
                });
        }

        function newItemRow(prefill) {
            prefill = prefill || {};
            var idx = rowIndex++;
            var $tr = $(rowTemplate(idx));
            $('#itemRows').append($tr);

            if (prefill.item_id) {
                $tr.find('.item-select').val(prefill.item_id);
                $tr.find('.item-id-hidden').val(prefill.item_id);
                applyItemTaxInfo($tr, prefill.item_id);
                loadVariationsForRow($tr, prefill.item_id, prefill.variation_id);
            }
            if (prefill.variation_id) {
                $tr.find('.variation-id-hidden').val(prefill.variation_id);
            }
            $tr.find('.product-code-display').val(getProductCodeDisplay(prefill.item_id, prefill.variation_id));
            if (prefill.qty) $tr.find('.qty-input').val(prefill.qty);
            if (prefill.unit_rate) $tr.find('.rate-input').val(prefill.unit_rate);

            recalcAll();
        }

        function renumberRows() {
            $('#itemRows tr.item-row').each(function(i) {
                $(this).find('.row-no').text(i + 1);
            });
        }

        function recalcAll() {
            var subtotal = 0;
            var rows = [];

            $('#itemRows tr.item-row').each(function() {
                var $tr = $(this);
                var qty = parseFloat($tr.find('.qty-input').val()) || 0;
                var rate = parseFloat($tr.find('.rate-input').val()) || 0;
                var amount = round2(qty * rate);
                $tr.find('.amount-display').val(amount.toFixed(2));
                subtotal += amount;
                rows.push({
                    $tr: $tr,
                    amount: amount,
                    qty: qty,
                    itemId: $tr.find('.item-select').val()
                });
            });

            var discountPercent = parseFloat($('#billDiscountPercent').val()) || 0;
            var discountAmount = round2(subtotal * discountPercent / 100);
            var preVatBase = round2(subtotal - discountAmount);

            var totalVat = 0;

            rows.forEach(function(r) {
                var meta = itemsMeta[r.itemId];
                var share = subtotal > 0 ? (r.amount / subtotal) * preVatBase : 0;
                var vatPercent = meta && meta.vat_status === 'Y' ? meta.vat_percent : 0;
                var vatAmt = round2(share * vatPercent / 100);
                totalVat += vatAmt;
            });

            var taxableAmount = preVatBase;
            var grandTotal = round2(taxableAmount + totalVat);

            $('#subtotalDisplay').text(subtotal.toFixed(2));
            $('#discountAmountDisplay').text(discountAmount.toFixed(2));
            $('#taxableAmountDisplay').text(taxableAmount.toFixed(2));
            $('#vatAmountDisplay').text(totalVat.toFixed(2));
            $('#totalDisplay').text(grandTotal.toFixed(2));
        }

        /* ── Row events ───────────────────────────────────────────── */
        $(document).on('input change', '.qty-input, .rate-input, #billDiscountPercent', function() {
            recalcAll();
        });

        $(document).on('click', '.remove-item-row', function() {
            if ($('#itemRows tr.item-row').length <= 1) {
                showNotification('At least one item row is required.', 'warning');
                return;
            }
            $(this).closest('tr').remove();
            renumberRows();
            recalcAll();
        });

        /* ── Against Voucher → fetch customer details ────────────────── */
        function loadCustomerFromVoucher(voucherId) {
            var $nameDisplay = $('#customerNameDisplay');
            var $idInput = $('#customerIdInput');

            if (!voucherId) {
                $nameDisplay.val('').attr('placeholder', '-- Select a voucher --');
                $idInput.val('');
                return;
            }

            $nameDisplay.val('').attr('placeholder', 'Loading...');

            $.get('{{ route('sales-return.voucher-customer') }}', {
                    voucher_id: voucherId,
                    _token: '{{ csrf_token() }}'
                })
                .done(function(resp) {
                    if (resp && resp.customer_id) {
                        $nameDisplay.val(resp.customer_name || '');
                        $idInput.val(resp.customer_id);
                    } else {
                        $nameDisplay.val('').attr('placeholder', 'No customer found');
                        $idInput.val('');
                    }
                })
                .fail(function() {
                    $nameDisplay.val('').attr('placeholder', 'Failed to load customer');
                    $idInput.val('');
                });
        }

        /* ── Against Voucher → auto-populate items from that sale ────── */
        function populateFromVoucher(voucherId) {
            if (!voucherId) return;

            $.get('{{ route('sales-return.voucher-items') }}', {
                    voucher_id: voucherId,
                    _token: '{{ csrf_token() }}'
                })
                .done(function(resp) {
                    var items = (resp && resp.items) || [];
                    if (!items.length) {
                        showNotification('No items found for the selected voucher.', 'warning');
                        return;
                    }
                    $('#billDiscountPercent').val(resp.bill_discount_percent || 0);
                    $('#itemRows').empty();
                    rowIndex = 0;
                    items.forEach(function(li) {
                        newItemRow({
                            item_id: li.item_id,
                            item_name: li.title,
                            variation_id: li.variation_id,
                            variation_value: li.value,
                            qty: li.qty,
                            unit_rate: li.unit_rate
                        });
                    });
                })
                .fail(function() {
                    showNotification('Failed to load voucher items.', 'error');
                });
        }

        $('#againstVoucherSelect').on('change', function() {
            var voucherId = $(this).val();
            loadCustomerFromVoucher(voucherId);
            populateFromVoucher(voucherId);
        });

        /* ── Hydrate initial rows ─────────────────────────────────── */
        var initialLineItems = @json($lineItems ?? []);
        if (initialLineItems.length > 0) {
            initialLineItems.forEach(function(li) {
                newItemRow({
                    item_id: li.item_id,
                    variation_id: li.variation_id,
                    qty: li.qty,
                    unit_rate: li.unit_rate
                });
            });
        }

        /* ── Client-side validation ───────────────────────────────── */
        window.srValidateForm = function($form) {
            var valid = true;

            $form.find('.is-invalid').removeClass('is-invalid');
            $form.find('.invalid-feedback').hide();

            // reset date message (it can be changed by the format check)
            $('#return_date').siblings('.invalid-feedback').text('Date is required.');

            $form.find('[data-required]').each(function() {
                if (!$(this).val() || !String($(this).val()).trim()) {
                    $(this).addClass('is-invalid');
                    $(this).siblings('.invalid-feedback').show();
                    valid = false;
                }
            });

            // date must be a real YYYY-MM-DD date
            var $date = $('#return_date');
            var dateVal = $date.val();
            if (dateVal !== '' && !isValidIsoDate(dateVal)) {
                showDateError($date);
                valid = false;
            }

            if (!$('#customerIdInput').val()) {
                showNotification('Please select a voucher with a valid customer.', 'error');
                valid = false;
            }

            if ($('#itemRows tr.item-row').length === 0) {
                showNotification('At least one item is required. Please select a voucher to return items from.',
                    'error');
                valid = false;
            }

            return valid;
        };

        $(document).on('input change', '#salesReturnForm .form-control, #salesReturnForm .form-select', function() {
            $(this).removeClass('is-invalid');
            $(this).siblings('.invalid-feedback').hide();
        });

    })(jQuery);
</script>
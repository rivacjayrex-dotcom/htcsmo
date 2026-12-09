@include('admin.reports.partials.workbook')

<div class="modal fade" id="reportRowModal" tabindex="-1" aria-labelledby="reportRowModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content report-row-modal">
            <div class="modal-header">
                <div><span class="report-row-modal-eyebrow">Report record</span><h2 class="modal-title" id="reportRowModalTitle">Row details</h2></div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p id="reportRowModalHint" class="report-row-modal-hint">Complete details for the selected row.</p>
                <div id="reportRowModalLoading" class="report-row-modal-loading" hidden><span class="report-row-modal-spinner" aria-hidden="true"></span><span>Loading requisition details…</span></div>
                <p id="reportRowModalError" class="report-row-modal-error" role="alert" hidden></p>
                <dl id="reportRowModalDetails" class="report-row-detail-grid" hidden></dl>
                <div id="reportRequisitionDetails" hidden>
                    <section class="report-detail-section"><h3>Request overview</h3><dl id="reportRequisitionOverview" class="report-row-detail-grid"></dl></section>
                    <section class="report-detail-section"><h3>Approval route</h3><ol id="reportRequisitionWorkflow" class="report-detail-workflow"></ol></section>
                    <section class="report-detail-section"><h3>Requested items</h3><div class="report-detail-items-wrap"><table class="report-detail-items"><thead><tr><th>Item and specifications</th><th>Qty</th><th>Unit price</th><th>Subtotal</th></tr></thead><tbody id="reportRequisitionItems"></tbody><tfoot><tr><th colspan="3">Total requested</th><th id="reportRequisitionTotal"></th></tr></tfoot></table></div></section>
                    <section class="report-detail-section"><h3>Activity timeline</h3><ol id="reportRequisitionTimeline" class="report-detail-timeline"></ol></section>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="report-tool-button" data-bs-dismiss="modal">Close</button></div>
        </div>
    </div>
</div>

    <div class="modal fade" id="pdfGenerationModal" tabindex="-1" aria-hidden="true" aria-labelledby="pdfGenerationTitle" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered modal-sm">
            <div class="modal-content pdf-generation-modal border-0">
                <div class="modal-body text-center">
                    <div id="pdfGenerationSpinner" class="pdf-generation-spinner" aria-hidden="true"></div>
                    <div id="pdfGenerationErrorIcon" class="pdf-generation-error" hidden aria-hidden="true"><i data-lucide="file-warning"></i></div>
                    <span class="pdf-generation-eyebrow">Report export</span>
                    <h5 id="pdfGenerationTitle">Generating PDF report…</h5>
                    <p id="pdfGenerationMessage">Preparing the selected records and formatting your document.</p>
                    <div class="d-flex gap-2 justify-content-center mt-4">
                        <button type="button" id="cancelPdfGeneration" class="btn btn-light border rounded-pill px-4">Cancel</button>
                        <button type="button" id="retryPdfGeneration" class="btn btn-htc rounded-pill px-4" hidden>Try again</button>
                    </div>
                </div>
            </div>
        </div>
    </div>



@include('admin.reports.partials.workbook-styles')

<script>
    const initializeReportBuilder = () => {
        const reportForm = document.getElementById('reportForm');
        const pdfButton = document.getElementById('downloadPdfButton');
        const pdfModalElement = document.getElementById('pdfGenerationModal');
        const cancelPdfButton = document.getElementById('cancelPdfGeneration');
        const retryPdfButton = document.getElementById('retryPdfGeneration');
        const pdfTitle = document.getElementById('pdfGenerationTitle');
        const pdfMessage = document.getElementById('pdfGenerationMessage');
        const pdfSpinner = document.getElementById('pdfGenerationSpinner');
        const pdfErrorIcon = document.getElementById('pdfGenerationErrorIcon');
        const rowModalElement = document.getElementById('reportRowModal');
        let pdfRequest = null;
        let cancelPending = false;

        if (!reportForm || !pdfButton || !pdfModalElement || !window.bootstrap?.Modal) return;

        document.body.appendChild(pdfModalElement);
        if (rowModalElement) document.body.appendChild(rowModalElement);
        const pdfModal = bootstrap.Modal.getOrCreateInstance(pdfModalElement);
        const rowModal = rowModalElement ? bootstrap.Modal.getOrCreateInstance(rowModalElement) : null;

        let rowDetailsRequest = null;
        const showRowDetails = row => {
            if (!rowModal || !rowModalElement) return;
            if (row.dataset.detailUrl) {
                const loading = document.getElementById('reportRowModalLoading');
                const error = document.getElementById('reportRowModalError');
                const detailsView = document.getElementById('reportRequisitionDetails');
                const cellDetails = document.getElementById('reportRowModalDetails');
                const overview = document.getElementById('reportRequisitionOverview');
                const workflow = document.getElementById('reportRequisitionWorkflow');
                const items = document.getElementById('reportRequisitionItems');
                const timeline = document.getElementById('reportRequisitionTimeline');
                const currency = new Intl.NumberFormat('en-PH', {style: 'currency', currency: 'PHP'});
                rowDetailsRequest?.abort();
                const controller = new AbortController();
                rowDetailsRequest = controller;
                document.getElementById('reportRowModalTitle').textContent = 'Requisition details';
                document.getElementById('reportRowModalHint').textContent = 'Loading request details, approval route, items, and timeline.';
                error.hidden = true;
                loading.hidden = false;
                cellDetails.hidden = true;
                detailsView.hidden = false;
                overview.replaceChildren(); workflow.replaceChildren(); items.replaceChildren(); timeline.replaceChildren();
                document.getElementById('reportRequisitionTotal').textContent = '';
                rowModal.show();

                fetch(row.dataset.detailUrl, {credentials: 'same-origin', headers: {Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest'}, signal: controller.signal})
                    .then(response => { if (!response.ok) throw new Error('Could not load this requisition. Please try again.'); return response.json(); })
                    .then(data => {
                        if (controller.signal.aborted) return;
                        const text = value => value === null || value === undefined || value === '' ? '—' : String(value);
                        const record = data.request || {};
                        document.getElementById('reportRowModalTitle').textContent = record.tracking || 'Requisition details';
                        document.getElementById('reportRowModalHint').textContent = `${text(record.tier)} tier · ${text(record.status)}`;
                        [['Requestor', record.requestor], ['Department', record.department], ['School ID', record.school_id], ['Purpose', record.purpose], ['Submitted', record.submitted], ['Due date', record.deadline], ['Completed at', record.completed], ['Closure remarks', record.closure_remarks]].forEach(([caption, value]) => {
                            const entry = document.createElement('div'), label = document.createElement('dt'), detail = document.createElement('dd');
                            label.textContent = caption; detail.textContent = text(value); entry.append(label, detail); overview.append(entry);
                        });
                        (data.workflow || []).forEach(stage => {
                            const entry = document.createElement('li'), label = document.createElement('strong'), state = document.createElement('span'), detail = document.createElement('small');
                            entry.className = `report-detail-workflow-step is-${stage.state || 'upcoming'}`;
                            label.textContent = stage.label || 'Workflow stage'; state.textContent = text(stage.state).replaceAll('_', ' '); detail.textContent = text(stage.detail);
                            entry.append(label, state, detail); workflow.append(entry);
                        });
                        (data.items || []).forEach(item => {
                            const tr = document.createElement('tr'), description = document.createElement('td'), name = document.createElement('strong'), specs = document.createElement('small');
                            const qty = document.createElement('td'), price = document.createElement('td'), subtotal = document.createElement('td');
                            name.textContent = text(item.item); specs.textContent = `${text(item.specifications)} · ${text(item.category)}`; description.append(name, specs);
                            qty.textContent = `${text(item.quantity)} ${text(item.unit)}`; price.textContent = currency.format(Number(item.unit_price || 0)); subtotal.textContent = currency.format(Number(item.subtotal || 0));
                            tr.append(description, qty, price, subtotal); items.append(tr);
                        });
                        document.getElementById('reportRequisitionTotal').textContent = currency.format(Number(record.total || 0));
                        (data.timeline || []).forEach(eventData => {
                            const event = document.createElement('li'), marker = document.createElement('span'), content = document.createElement('div');
                            const heading = document.createElement('div'), label = document.createElement('strong'), date = document.createElement('time'), actor = document.createElement('p');
                            event.className = 'report-detail-timeline-event'; marker.className = 'report-detail-timeline-marker'; heading.className = 'report-detail-timeline-heading';
                            label.textContent = text(eventData.title); date.textContent = text(eventData.date); actor.textContent = `${text(eventData.actor)} · ${text(eventData.role)}`;
                            heading.append(label, date); content.append(heading, actor);
                            if (eventData.remarks) { const remarks = document.createElement('p'); remarks.className = 'report-detail-remarks'; remarks.textContent = `Remarks: ${eventData.remarks}`; content.append(remarks); }
                            if (eventData.signature) { const signature = document.createElement('p'); signature.className = 'report-detail-signature'; signature.textContent = `Digitally signed by ${text(eventData.signature.name)} (${text(eventData.signature.role)}) · ${text(eventData.signature.signed_at)}`; content.append(signature); }
                            event.append(marker, content); timeline.append(event);
                        });
                    })
                    .catch(loadError => { if (loadError.name !== 'AbortError') { error.textContent = loadError.message || 'Could not load this requisition. Please try again.'; error.hidden = false; } })
                    .finally(() => { if (rowDetailsRequest === controller) { loading.hidden = true; rowDetailsRequest = null; } });
                return;
            }
            rowDetailsRequest?.abort();
            document.getElementById('reportRowModalLoading').hidden = true;
            document.getElementById('reportRowModalError').hidden = true;
            document.getElementById('reportRequisitionDetails').hidden = true;
            document.getElementById('reportRowModalDetails').hidden = false;
            document.getElementById('reportRowModalTitle').textContent = 'Row details';
            const details = document.getElementById('reportRowModalDetails');
            const firstCell = row.querySelector('td[data-column]');
            document.getElementById('reportRowModalHint').textContent = firstCell
                ? `${firstCell.dataset.label}: ${firstCell.textContent.trim()}`
                : 'Complete details for the selected row.';
            details.replaceChildren();
            row.querySelectorAll('td[data-column]').forEach(cell => {
                const entry = document.createElement('div');
                const label = document.createElement('dt');
                const value = document.createElement('dd');
                label.textContent = cell.dataset.label || cell.dataset.column;
                value.textContent = cell.textContent.trim() || '—';
                entry.append(label, value);
                details.append(entry);
            });
            rowModal.show();
        };

        document.addEventListener('click', event => {
            const row = event.target.closest('[data-report-row]');
            if (row) showRowDetails(row);
        });
        document.addEventListener('keydown', event => {
            const row = event.target.closest?.('[data-report-row]');
            if (row && (event.key === 'Enter' || event.key === ' ')) {
                event.preventDefault();
                showRowDetails(row);
            }
        });

        const setPdfState = (state, message = '') => {
            const failed = state === 'error';
            pdfTitle.textContent = failed ? 'PDF generation failed' : 'Generating PDF report…';
            pdfMessage.textContent = failed
                ? (message || 'The report could not be generated. Check your connection and try again.')
                : 'Preparing the selected records and formatting your document.';
            pdfSpinner.hidden = failed;
            pdfErrorIcon.hidden = !failed;
            retryPdfButton.hidden = !failed;
            cancelPdfButton.textContent = failed ? 'Close' : 'Cancel';
            window.lucide?.createIcons();
        };

        const closePdfModal = () => {
            pdfModal.hide();
            pdfButton.disabled = false;
        };

        pdfModalElement.addEventListener('shown.bs.modal', () => {
            // Bootstrap ignores hide() calls made while a modal is still in its
            // opening transition. Retry as soon as that transition completes.
            if (cancelPending) closePdfModal();
        });

        pdfModalElement.addEventListener('hidden.bs.modal', () => {
            cancelPending = false;
            pdfButton.disabled = false;
        });

        const filenameFrom = (response) => {
            const disposition = response.headers.get('Content-Disposition') || '';
            const encoded = disposition.match(/filename\*=UTF-8''([^;]+)/i)?.[1];
            const plain = disposition.match(/filename="?([^";]+)"?/i)?.[1];
            return decodeURIComponent(encoded || plain || `HTC_SMO_Report_${Date.now()}.pdf`);
        };

        const generatePdf = async () => {
            if (pdfRequest) return;
            if (!window.htcFilters?.validate(reportForm, reportForm.closest('[data-filter-workspace]'))) return;

            cancelPending = false;
            setPdfState('loading');
            pdfButton.disabled = true;
            const controller = new AbortController();
            pdfRequest = controller;
            pdfModal.show();

            const query = new URLSearchParams(new FormData(reportForm));
            query.delete('export');
            query.delete('print');
            query.set('download_pdf', '1');
            const url = new URL(reportForm.action, window.location.href);
            url.search = query.toString();

            try {
                const response = await fetch(url, {
                    method: 'GET',
                    credentials: 'same-origin',
                    headers: {Accept: 'application/pdf', 'X-Requested-With': 'XMLHttpRequest'},
                    signal: controller.signal,
                });
                if (!response.ok) {
                    const error = new Error('The report could not be generated. Check your connection and try again.');
                    if (response.status === 422 && (response.headers.get('Content-Type') || '').includes('application/json')) {
                        const details = await response.json();
                        error.message = details.message || error.message;
                    }
                    throw error;
                }
                if (!(response.headers.get('Content-Type') || '').toLowerCase().includes('application/pdf')) {
                    throw new Error('The server did not return a PDF document.');
                }

                const filename = filenameFrom(response);
                const blob = await response.blob();
                if (window.htcSession?.expired) {
                    closePdfModal();
                    return;
                }
                if (controller.signal.aborted) return;

                const objectUrl = URL.createObjectURL(blob);
                const download = document.createElement('a');
                download.href = objectUrl;
                download.download = filename;
                document.body.appendChild(download);

                closePdfModal();
                download.click();
                download.remove();
                window.setTimeout(() => URL.revokeObjectURL(objectUrl), 1000);
            } catch (error) {
                if (error.name === 'SessionExpiredError') {
                    closePdfModal();
                    return;
                }
                if (error.name === 'AbortError') {
                    closePdfModal();
                } else {
                    setPdfState('error', error.message);
                }
            } finally {
                if (pdfRequest === controller) pdfRequest = null;
                pdfButton.disabled = false;
            }
        };

        pdfButton.addEventListener('click', generatePdf);
        retryPdfButton.addEventListener('click', () => {
            pdfRequest = null;
            generatePdf();
        });
        cancelPdfButton.addEventListener('click', () => {
            cancelPending = true;
            pdfRequest?.abort();
            pdfButton.disabled = false;
            closePdfModal();
        });
    };

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initializeReportBuilder, {once: true});
    } else {
        initializeReportBuilder();
    }
</script>

@extends('layouts.app')

@section('title', 'Chat Assistant AI')

@push('styles')
<style>
    .afc-chat-shell {
        display: grid;
        grid-template-columns: 1fr;
        gap: 16px;
        min-height: calc(100vh - 180px);
    }
    @media (min-width: 1024px) {
        .afc-chat-shell.with-sidebar {
            grid-template-columns: 270px 1fr;
        }
    }
    .afc-chat-sidebar {
        display: flex;
        flex-direction: column;
        max-height: 75vh;
    }
    .afc-chat-sidebar.is-collapsed {
        display: none;
    }
    .afc-chat-panel {
        display: flex;
        flex-direction: column;
        min-height: 72vh;
        position: relative;
    }
    .afc-chat-panel.dragover {
        border-color: var(--accent);
        background: var(--accent-soft);
    }
    .afc-chat-messages {
        flex: 1;
        overflow-y: auto;
        padding: 20px;
        display: flex;
        flex-direction: column;
        gap: 14px;
    }
    .afc-msg-row {
        display: flex;
        flex-direction: column;
        max-width: 82%;
        gap: 4px;
    }
    .afc-msg-row.user {
        align-self: flex-end;
        align-items: flex-end;
    }
    .afc-msg-row.ai {
        align-self: flex-start;
        align-items: flex-start;
    }
    .afc-bubble {
        padding: 12px 15px;
        border-radius: var(--radius-lg);
        font-size: 14px;
        line-height: 1.55;
        border: 1px solid var(--border-default);
        background: var(--bg-surface-2);
        color: var(--text-primary);
    }
    .afc-msg-row.user .afc-bubble {
        background: var(--accent);
        color: var(--accent-fg);
        border-color: var(--accent);
    }
    .afc-bubble table {
        border-collapse: collapse;
        width: 100%;
        margin: 8px 0;
        font-size: 13px;
    }
    .afc-bubble th, .afc-bubble td {
        border: 1px solid var(--border-strong);
        padding: 6px 8px;
        text-align: left;
    }
    .afc-chat-composer {
        border-top: 1px solid var(--border-default);
        padding: 12px 16px;
        background: var(--bg-surface);
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
</style>
@endpush

@section('content')
<div class="afc-page-header">
    <div>
        <h1 class="afc-page-title">Chat Assistant AI</h1>
        <p class="afc-page-subtitle">Tanyakan kondisi alat, jadwal maintenance, atau unggah dataset CSV/Excel/JSON</p>
    </div>
    <div class="afc-page-actions">
        <button type="button" id="toggleHistoryBtn" class="afc-btn afc-btn-secondary" onclick="toggleChatSidebar()">Riwayat & Dataset</button>
        <button type="button" class="afc-btn afc-btn-primary" onclick="startNewSession()">Percakapan Baru</button>
    </div>
</div>

<div id="chatShell" class="afc-chat-shell with-sidebar">
    {{-- Collapsible History & Dataset Panel (C4) --}}
    <aside id="chatSidebar" class="afc-card afc-chat-sidebar" aria-label="Riwayat Percakapan">
        <div class="afc-card-header" style="padding: 12px 16px;">
            <strong style="font-size: 14px;">Riwayat Sesi</strong>
        </div>
        <div id="sessionList" style="flex: 1; overflow-y: auto; padding: 8px; display: flex; flex-direction: column; gap: 4px;">
            <div style="padding: 12px; font-size: 13px; color: var(--text-muted);">Memuat riwayat...</div>
        </div>
    </aside>

    {{-- Main Conversation Panel (C1, C2, C3, C5, C6) --}}
    <section id="chatDropArea" class="afc-card afc-chat-panel" aria-label="Area Percakapan AI">
        <div id="chatMessages" class="afc-chat-messages">
            {{-- Empty state with quick prompts (C3) --}}
            <div id="chatEmptyState" class="afc-empty" style="margin: auto;">
                <div class="afc-empty-icon" aria-hidden="true">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
                </div>
                <div class="afc-empty-title">Mulai Percakapan Maintenance</div>
                <div class="afc-empty-desc">Pilih pertanyaan cepat di bawah ini, ketik pertanyaan Anda, atau seret file dataset (.csv, .xlsx, .json) ke area ini.</div>
                <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-top: 8px;">
                    <button type="button" class="afc-btn afc-btn-secondary afc-btn-sm" onclick="useQuickPrompt('Alat apa saja yang berstatus risiko tinggi dan perlu maintenance minggu ini?')">Alat Risiko Tinggi</button>
                    <button type="button" class="afc-btn afc-btn-secondary afc-btn-sm" onclick="useQuickPrompt('Buat ringkasan jadwal maintenance terdekat untuk divisi Technology.')">Jadwal Maintenance Technology</button>
                    <button type="button" class="afc-btn afc-btn-secondary afc-btn-sm" onclick="useQuickPrompt('Buat ringkasan jadwal maintenance terdekat untuk divisi Equipment.')">Jadwal Maintenance Equipment</button>
                </div>
            </div>
        </div>

        <div class="afc-chat-composer">
            {{-- Uploaded File Chip (C2) --}}
            <div id="attachedFileChipWrap" style="display: none; flex-wrap: wrap; gap: 8px;"></div>
            <div id="uploadErrorMsg" class="afc-error" style="display: none;"></div>

            <div style="display: flex; align-items: flex-end; gap: 8px;">
                <input id="chatFileInput" type="file" accept=".csv,.xlsx,.xls,.json" style="display: none;" onchange="handleFileSelect(this.files[0])">
                <button type="button" class="afc-btn afc-btn-secondary afc-btn-icon" onclick="document.getElementById('chatFileInput').click()" aria-label="Unggah file dataset (CSV, XLSX, JSON)" title="Unggah Dataset">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l9.19-9.19a4 4 0 015.66 5.66l-9.2 9.19a2 2 0 01-2.83-2.83l8.49-8.48"/></svg>
                </button>

                <div style="flex: 1; display: flex; flex-direction: column;">
                    <label for="chatMessageInput" class="sr-only">Tulis pertanyaan untuk AI</label>
                    <textarea id="chatMessageInput" rows="1" maxlength="500" class="afc-textarea" style="min-height: 44px; max-height: 120px; padding: 10px 12px;" placeholder="Tanyakan jadwal, kondisi alat, atau hasil dataset..."></textarea>
                </div>

                <button type="button" id="sendChatBtn" class="afc-btn afc-btn-primary" onclick="sendChatMessage()">Kirim</button>
            </div>

            <div style="display: flex; justify-content: space-between; align-items: center; font-size: 11px; color: var(--text-muted);">
                <span>Format didukung: CSV, XLSX, JSON (maks. 10 MB)</span>
                <span id="chatCharCount" class="tabular-nums" style="display: none;">0 / 500</span>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/marked/9.1.6/marked.min.js" defer></script>
<script>
    let currentSessionId = null;
    let chatHistory = [];
    let isSending = false;
    let lastUserPrompt = '';

    function escapeHtmlChat(str) {
        return String(str || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
    }

    function toggleChatSidebar() {
        const sb = document.getElementById('chatSidebar');
        const shell = document.getElementById('chatShell');
        const collapsed = sb.classList.toggle('is-collapsed');
        shell.classList.toggle('with-sidebar', !collapsed);
    }

    function startNewSession() {
        currentSessionId = 'sess-' + Date.now();
        chatHistory = [];
        const container = document.getElementById('chatMessages');
        container.querySelectorAll('.afc-msg-row').forEach(el => el.remove());
        document.getElementById('chatEmptyState').style.display = 'flex';
    }

    function useQuickPrompt(text) {
        const inp = document.getElementById('chatMessageInput');
        inp.value = text;
        inp.focus();
        sendChatMessage();
    }

    function appendChatRow(role, htmlOrText, isError = false) {
        document.getElementById('chatEmptyState').style.display = 'none';
        const container = document.getElementById('chatMessages');
        const row = document.createElement('div');
        row.className = `afc-msg-row ${role}`;

        const bubble = document.createElement('div');
        bubble.className = 'afc-bubble';
        if (isError) {
            bubble.style.borderColor = 'var(--danger-border)';
            bubble.style.background = 'var(--danger-bg)';
            bubble.style.color = 'var(--danger-text)';
        }

        if (role === 'ai' && !isError && typeof marked !== 'undefined') {
            bubble.innerHTML = marked.parse(htmlOrText);
        } else {
            bubble.textContent = htmlOrText;
        }
        row.appendChild(bubble);

        if (role === 'ai') {
            const actions = document.createElement('div');
            actions.style.display = 'flex';
            actions.style.gap = '6px';
            if (isError) {
                actions.innerHTML = `<button type="button" class="afc-btn afc-btn-secondary afc-btn-sm" onclick="retryLastPrompt()">Coba Lagi</button>`;
            } else {
                const copyBtn = document.createElement('button');
                copyBtn.type = 'button';
                copyBtn.className = 'afc-btn afc-btn-ghost afc-btn-sm';
                copyBtn.textContent = 'Salin';
                copyBtn.onclick = () => {
                    navigator.clipboard.writeText(bubble.innerText);
                    window.afcToast('Jawaban disalin', 'success');
                };
                const regenBtn = document.createElement('button');
                regenBtn.type = 'button';
                regenBtn.className = 'afc-btn afc-btn-ghost afc-btn-sm';
                regenBtn.textContent = 'Buat Ulang';
                regenBtn.onclick = retryLastPrompt;
                actions.appendChild(copyBtn);
                actions.appendChild(regenBtn);
            }
            row.appendChild(actions);
        }

        container.appendChild(row);
        container.scrollTop = container.scrollHeight;
        return row;
    }

    function sendChatMessage(overrideMsg = null) {
        const inp = document.getElementById('chatMessageInput');
        const msg = (overrideMsg !== null ? overrideMsg : inp.value).trim();
        if (!msg || isSending) return;

        if (!currentSessionId) currentSessionId = 'sess-' + Date.now();
        lastUserPrompt = msg;
        isSending = true;
        document.getElementById('sendChatBtn').disabled = true;

        if (overrideMsg === null) {
            appendChatRow('user', msg);
            inp.value = '';
            updateCharCount();
        }

        const loadingRow = appendChatRow('ai', 'Sedang menyusun jawaban...');

        fetch('/api/ai/chat', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                message: msg,
                history: chatHistory.slice(-10)
            })
        })
            .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(data => {
                loadingRow.remove();
                const reply = data.reply || data.error || 'AI tidak merespon.';
                appendChatRow('ai', reply);
                chatHistory.push({ role: 'user', content: msg }, { role: 'assistant', content: reply });
                saveSessionToServer();
            })
            .catch(() => {
                loadingRow.remove();
                appendChatRow('ai', 'Gagal terhubung ke layanan AI. Periksa koneksi lalu coba lagi.', true);
            })
            .finally(() => {
                isSending = false;
                document.getElementById('sendChatBtn').disabled = false;
            });
    }

    function retryLastPrompt() {
        if (lastUserPrompt) sendChatMessage(lastUserPrompt);
    }

    function saveSessionToServer() {
        if (!currentSessionId || chatHistory.length === 0) return;
        const firstUser = chatHistory.find(m => m.role === 'user')?.content || 'Percakapan Baru';
        fetch('/api/ai/chat/save', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                session_id: currentSessionId,
                title: firstUser.slice(0, 48),
                messages: chatHistory
            })
        }).then(() => loadSessions()).catch(() => {});
    }

    function loadSessions() {
        fetch('/api/ai/chat/sessions')
            .then(r => r.json())
            .then(list => {
                const wrap = document.getElementById('sessionList');
                if (!Array.isArray(list) || list.length === 0) {
                    wrap.innerHTML = '<div style="padding: 12px; font-size: 13px; color: var(--text-muted);">Belum ada riwayat percakapan.</div>';
                    return;
                }
                wrap.innerHTML = list.map(s => `
                    <button type="button" class="afc-dropdown-item" onclick="loadSessionMessages('${escapeHtmlChat(s.session_id)}')">
                        <span style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">${escapeHtmlChat(s.title || 'Percakapan')}</span>
                    </button>
                `).join('');
            })
            .catch(() => {});
    }

    function loadSessionMessages(sessionId) {
        fetch('/api/ai/chat/session/' + encodeURIComponent(sessionId))
            .then(r => r.json())
            .then(msgs => {
                if (!Array.isArray(msgs)) return;
                currentSessionId = sessionId;
                chatHistory = [];
                const container = document.getElementById('chatMessages');
                container.querySelectorAll('.afc-msg-row').forEach(el => el.remove());
                msgs.forEach(m => {
                    appendChatRow(m.role === 'assistant' ? 'ai' : 'user', m.content);
                    chatHistory.push({ role: m.role, content: m.content });
                });
            })
            .catch(() => window.afcToast('Gagal memuat riwayat sesi', 'error'));
    }

    /* ── File Upload (C1, C2: CSV, XLSX, JSON max 10MB) ── */
    function handleFileSelect(file) {
        if (!file) return;
        const errEl = document.getElementById('uploadErrorMsg');
        errEl.style.display = 'none';

        const ext = file.name.split('.').pop().toLowerCase();
        if (!['csv', 'xlsx', 'xls', 'json'].includes(ext)) {
            errEl.textContent = 'Format file tidak didukung. Gunakan CSV, XLSX, atau JSON.';
            errEl.style.display = 'block';
            return;
        }
        if (file.size > 10 * 1024 * 1024) {
            errEl.textContent = 'Ukuran file melebihi batas 10 MB.';
            errEl.style.display = 'block';
            return;
        }

        const chipWrap = document.getElementById('attachedFileChipWrap');
        chipWrap.style.display = 'flex';
        const chip = document.createElement('span');
        chip.className = 'afc-chip';
        chip.innerHTML = `<span>${escapeHtmlChat(file.name)} (mengunggah...)</span>`;
        chipWrap.appendChild(chip);

        const fd = new FormData();
        fd.append('file', file);

        fetch('/api/ai/upload', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: fd
        })
            .then(r => r.json())
            .then(data => {
                if (data.error) {
                    chip.className = 'afc-badge afc-badge-danger';
                    chip.innerHTML = `<span>${escapeHtmlChat(file.name)} (gagal)</span> <button type="button" onclick="this.parentElement.remove()" aria-label="Hapus file" style="border:0;background:transparent;color:inherit;font-weight:700;">×</button>`;
                    errEl.textContent = data.error;
                    errEl.style.display = 'block';
                } else {
                    chip.className = 'afc-badge afc-badge-success';
                    chip.innerHTML = `<span>${escapeHtmlChat(file.name)} (siap · ${data.total_data || 0} baris)</span> <button type="button" onclick="this.parentElement.remove()" aria-label="Hapus file" style="border:0;background:transparent;color:inherit;font-weight:700;">×</button>`;
                    window.afcToast('Dataset berhasil diunggah', 'success');
                }
            })
            .catch(() => {
                chip.className = 'afc-badge afc-badge-danger';
                chip.innerHTML = `<span>${escapeHtmlChat(file.name)} (gagal)</span> <button type="button" onclick="this.parentElement.remove()" aria-label="Hapus file" style="border:0;background:transparent;color:inherit;font-weight:700;">×</button>`;
            });
    }

    function updateCharCount() {
        const inp = document.getElementById('chatMessageInput');
        const el = document.getElementById('chatCharCount');
        if (inp.value.length >= 400) {
            el.style.display = 'inline';
            el.textContent = `${inp.value.length} / 500`;
        } else {
            el.style.display = 'none';
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const inp = document.getElementById('chatMessageInput');
        const dropArea = document.getElementById('chatDropArea');

        inp.addEventListener('input', updateCharCount);
        inp.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendChatMessage();
            }
        });

        dropArea.addEventListener('dragover', (e) => { e.preventDefault(); dropArea.classList.add('dragover'); });
        dropArea.addEventListener('dragleave', () => dropArea.classList.remove('dragover'));
        dropArea.addEventListener('drop', (e) => {
            e.preventDefault();
            dropArea.classList.remove('dragover');
            if (e.dataTransfer.files[0]) handleFileSelect(e.dataTransfer.files[0]);
        });

        loadSessions();
    });
</script>
@endpush

{{-- resources/views/components/popup.blade.php --}}
<div id="popup-global" class="fixed inset-0 bg-black/50 z-50 hidden
                               items-center justify-center px-4">
    <div class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6">
        <div class="flex items-start gap-4 mb-4">
            <div id="popup-icon"
                 class="w-11 h-11 rounded-full flex items-center justify-center shrink-0">
            </div>
            <div class="flex-1">
                <h3 id="popup-title"
                    class="text-base font-bold text-gray-800 mb-1"></h3>
                <p id="popup-message" class="text-sm text-gray-500"></p>
            </div>
        </div>
        <div id="popup-actions" class="flex gap-3 justify-end mt-4"></div>
    </div>
</div>

<script>
const Popup = {
    // Popup de succès (se ferme automatiquement)
    succes(message) {
        this._show({
            titre: 'Succès',
            message,
            type: 'succes',
            boutons: [{ label: 'OK', style: 'primaire', action: () => this._close() }],
            autoClose: 3000
        });
    },

    // Popup d'erreur
    erreur(message) {
        this._show({
            titre: 'Erreur',
            message,
            type: 'erreur',
            boutons: [{ label: 'Fermer', style: 'primaire', action: () => this._close() }]
        });
    },

    // Popup d'info
    info(message) {
        this._show({
            titre: 'Information',
            message,
            type: 'info',
            boutons: [{ label: 'OK', style: 'primaire', action: () => this._close() }]
        });
    },

    // Popup de confirmation (remplace confirm())
    confirmer(message, onOui, titreOui = 'Confirmer', titreBouton = 'Annuler') {
        this._show({
            titre: 'Confirmation',
            message,
            type: 'warning',
            boutons: [
                { label: titreBouton, style: 'secondaire', action: () => this._close() },
                { label: titreOui,   style: 'danger',     action: () => { this._close(); onOui(); } }
            ]
        });
    },

    _show({ titre, message, type, boutons, autoClose }) {
        const icons = {
            succes:  { bg: 'bg-green-100', color: 'text-green-600', svg: '✓' },
            erreur:  { bg: 'bg-red-100',   color: 'text-red-600',   svg: '✕' },
            info:    { bg: 'bg-blue-100',  color: 'text-blue-600',  svg: 'ℹ' },
            warning: { bg: 'bg-yellow-100',color: 'text-yellow-600',svg: '!' },
        };
        const styles = {
            primaire:   'bg-[#2563eb] text-white hover:bg-[#1e3a8a]',
            secondaire: 'border border-gray-300 text-gray-600 hover:bg-gray-50',
            danger:     'bg-red-600 text-white hover:bg-red-700',
        };

        const ic = icons[type] || icons.info;
        const iconEl = document.getElementById('popup-icon');
        iconEl.className =
            `w-11 h-11 rounded-full flex items-center justify-center shrink-0 text-lg font-bold ${ic.bg} ${ic.color}`;
        iconEl.textContent = ic.svg;
        document.getElementById('popup-title').textContent   = titre;
        document.getElementById('popup-message').textContent = message;

        const actionsEl = document.getElementById('popup-actions');
        actionsEl.innerHTML = '';
        boutons.forEach(b => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = b.label;
            btn.className = `px-4 py-2 rounded-lg text-sm font-semibold transition ${styles[b.style] || styles.primaire}`;
            btn.onclick = b.action;
            actionsEl.appendChild(btn);
        });

        const el = document.getElementById('popup-global');
        el.classList.remove('hidden');
        el.classList.add('flex');

        if (autoClose) setTimeout(() => this._close(), autoClose);
    },

    _close() {
        const el = document.getElementById('popup-global');
        if (el) {
            el.classList.add('hidden');
            el.classList.remove('flex');
        }
    }
};

// Flash messages Laravel → Popup automatique au chargement
document.addEventListener('DOMContentLoaded', () => {
    @if(session('success'))
        Popup.succes(@json(session('success')));
    @endif
    @if(session('error'))
        Popup.erreur(@json(session('error')));
    @endif
    @if(session('info'))
        Popup.info(@json(session('info')));
    @endif
});
</script>

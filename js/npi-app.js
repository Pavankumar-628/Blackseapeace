const NPI_HUBS = [
    { id: 1, code: 'HUB-NH', city: 'Nashua', region: 'New Hampshire, USA', cat: 'Academic Hub', lat: 42.7654, lon: -71.4676, lead: 'Dr. Marcus Vance', desc: 'Rivier University academic coordination center and community mediation clinics.' },
    { id: 2, code: 'HUB-RO', city: 'Constanta', region: 'Romania (Black Sea)', cat: 'Maritime Corridor', lat: 44.1598, lon: 28.6348, lead: 'Elena Popescu', desc: 'Western Black Sea port hub for youth coding exchanges and maritime grant governance.' },
    { id: 3, code: 'HUB-UA', city: 'Odesa', region: 'Ukraine (Black Sea)', cat: 'Maritime Corridor', lat: 46.4825, lon: 30.7233, lead: 'Taras Kovalenko', desc: 'Humanitarian shipping corridor telemetry and coastal student fellowships.' },
    { id: 4, code: 'HUB-GE', city: 'Batumi', region: 'Georgia (Black Sea)', cat: 'Environmental Forum', lat: 41.6168, lon: 41.6367, lead: 'Nino Beridze', desc: 'Eastern Black Sea ecological monitoring and Caucasus peace symposiums.' }
];

const NPI_STATIC_MENU = [
    { href: 'project.html', label: '🏠 Home' },
    { href: 'region.html', label: '🌍 Region' },
    { href: 'peacebuilding.html', label: '🕊️ Peacebuilding' },
    { href: 'partnerships.html', label: '🤝 Partnerships' },
    { href: 'organization.html', label: '🏛️ Organization' },
    { href: 'ngo-registration.html', label: '📋 NGO Reg' },
    { href: 'documents.html', label: '🗺️ Black Sea Map' },
    { href: 'class-work.html', label: '💰 Grants & Staff' },
    { href: 'practice11.html', label: '⚓ Fleet & Cipher' },
    { href: 'practice13.html', label: '🗳️ Vote & Weather' },
    { href: 'get-involved.html', label: '🙋 Get Involved' },
    { href: 'about.html', label: 'ℹ️ About' },
    { href: 'feedback.html', label: '💬 Feedback' }
];

function ensureUnifiedHeaderStyles() {
    // Force fresh load of shared stylesheet
    let sheet = Array.from(document.querySelectorAll('link[rel="stylesheet"]'))
        .find(l => (l.getAttribute('href') || '').includes('npi-style.css'));
    if (!sheet) {
        sheet = document.createElement('link');
        sheet.rel = 'stylesheet';
        document.head.appendChild(sheet);
    }
    sheet.href = 'css/npi-style.css?v=5';

    // Override any page-specific inline <style> rules and lock background + header across all 13 pages
    if (!document.getElementById('npi-header-lock-css')) {
        const lock = document.createElement('style');
        lock.id = 'npi-header-lock-css';
        lock.textContent = `
      html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100% !important;
        overflow-x: hidden !important;
      }
      body {
        background-color: #0f172a !important;
        background-image:
          linear-gradient(180deg, rgba(15, 23, 42, 0.35) 0%, rgba(15, 23, 42, 0.20) 50%, rgba(15, 23, 42, 0.45) 100%),
          url("images/peace.jpg") !important;
        background-size: cover !important;
        background-repeat: no-repeat !important;
        background-position: center center !important;
        background-attachment: fixed !important;
        min-height: 100vh !important;
      }
      .card {
        background: rgba(255, 255, 255, 0.92) !important;
        backdrop-filter: blur(8px) !important;
        border: 1px solid rgba(147, 197, 253, 0.75) !important;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.35) !important;
      }
      .section-hdr h2, .page-title {
        color: #ffffff !important;
        text-shadow: 0 2px 8px rgba(15, 23, 42, 0.75) !important;
      }
      .section-hdr .kicker, .section-label {
        color: #7dd3fc !important;
        text-shadow: 0 1px 4px rgba(15, 23, 42, 0.85) !important;
      }
      header.npi-header {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        padding: 0 !important;
        background: #ffffff !important;
        border-bottom: 1px solid #e2e8f0 !important;
        border-radius: 0 !important;
        position: sticky !important;
        top: 0 !important;
        left: 0 !important;
        right: 0 !important;
        z-index: 1000 !important;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.08) !important;
      }
      header.npi-header .header-top {
        width: 100% !important;
        max-width: 1380px !important;
        margin: 0 auto !important;
        padding: 12px 24px !important;
        display: flex !important;
        flex-wrap: wrap !important;
        justify-content: space-between !important;
        align-items: center !important;
        gap: 12px !important;
        background: #ffffff !important;
      }
      header.npi-header .brand {
        display: flex !important;
        align-items: center !important;
        gap: 12px !important;
        text-decoration: none !important;
        color: #0f172a !important;
      }
      header.npi-header .brand-badge {
        background: linear-gradient(135deg, #0f172a, #1d4ed8) !important;
        color: #ffffff !important;
        font-weight: 800 !important;
        padding: 9px 13px !important;
        border-radius: 10px !important;
        font-size: 15px !important;
      }
      header.npi-header .brand-title {
        font-weight: 800 !important;
        font-size: 18px !important;
        color: #0f172a !important;
        display: block !important;
        line-height: 1.15 !important;
      }
      header.npi-header .brand-sub {
        font-size: 12px !important;
        color: #475569 !important;
        font-weight: 600 !important;
        display: block !important;
      }
      header.npi-header .header-external-links {
        display: flex !important;
        gap: 10px !important;
        align-items: center !important;
      }
      header.npi-header .ext-portfolio {
        background: #eff6ff !important;
        color: #1d4ed8 !important;
        border: 1px solid #bfdbfe !important;
        padding: 8px 14px !important;
        border-radius: 8px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        text-decoration: none !important;
      }
      header.npi-header .ext-class {
        background: #0f172a !important;
        color: #ffffff !important;
        border: 1px solid #0f172a !important;
        padding: 8px 14px !important;
        border-radius: 8px !important;
        font-size: 13px !important;
        font-weight: 700 !important;
        text-decoration: none !important;
      }
      header.npi-header .nav-tabs-wrap {
        width: 100% !important;
        max-width: 100% !important;
        margin: 0 !important;
        background: #0f172a !important;
        border-top: 1px solid #334155 !important;
        border-radius: 0 !important;
        padding: 0 !important;
      }
      header.npi-header .nav-tabs {
        width: 100% !important;
        max-width: 1380px !important;
        margin: 0 auto !important;
        padding: 8px 16px !important;
        display: flex !important;
        flex-wrap: nowrap !important;
        justify-content: space-between !important;
        align-items: center !important;
        overflow-x: hidden !important;
        gap: 2px !important;
      }
      header.npi-header .nav-link {
        padding: 6px 7px !important;
        border-radius: 7px !important;
        font-size: 11.5px !important;
        line-height: 1.25 !important;
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        text-decoration: none !important;
        transition: background 0.15s, color 0.15s !important;
      }
      header.npi-header .nav-link:hover {
        background: rgba(37, 99, 235, 0.28) !important;
        color: #ffffff !important;
      }
    `;
        document.head.appendChild(lock);
    }
}
function renderStaticHeaderAndActiveTab() {
    const path = window.location.pathname.toLowerCase();
    const currentFile = path.split('/').pop().split('?')[0].split('#')[0] || 'project.html';

    if (currentFile === 'index.html') return;

    ensureUnifiedHeaderStyles();

    // Remove any accidental stray text node before <header> (such as "thon rename_all.py" in practice13.html)
    Array.from(document.body.childNodes).forEach(node => {
        if (node.nodeType === Node.TEXT_NODE && node.textContent.trim().length > 0) {
            node.textContent = '';
        }
    });

    const navLinksHtml = NPI_STATIC_MENU.map(item => {
        const isActive = item.href.toLowerCase() === currentFile;
        const activeStyle = isActive
            ? 'background:#1d4ed8 !important; color:#ffffff !important; border:1px solid #60a5fa !important; font-weight:700 !important; box-shadow:0 2px 8px rgba(29,78,216,0.45) !important;'
            : 'background:transparent !important; color:#cbd5e1 !important; border:1px solid transparent !important; font-weight:600 !important; box-shadow:none !important;';
        return `<a href="${item.href}" class="nav-link${isActive ? ' active' : ''}" style="${activeStyle}">${item.label}</a>`;
    }).join('');

    const headerHtml = `
    <div class="header-top">
      <a href="project.html" class="brand">
        <span class="brand-badge">NPI</span>
        <div>
          <span class="brand-title">Nashua Peace Building Initiative</span>
          <span class="brand-sub">Transatlantic Civic Diplomacy &amp; Black Sea Regional Coordination</span>
        </div>
      </a>
      <div class="header-external-links">
        <a href="index.html" class="ext-btn ext-portfolio">&#8592; Back to Portfolio</a>
        <a href="https://csmysql.campus.rivier.edu/webfolders/mmalita/stud699BFA26.html" class="ext-btn ext-class">&#8592; Back to Class Website</a>
      </div>
    </div>
    <nav class="nav-tabs-wrap" aria-label="Project Pages">
      <div class="nav-tabs">${navLinksHtml}</div>
    </nav>
  `;

    let headerEl = document.querySelector('header.npi-header') || document.querySelector('header');
    if (headerEl) {
        headerEl.className = 'npi-header';
        headerEl.innerHTML = headerHtml;
    }
}

function decodeWmo(code) {
    if (code === 0) return '☀️ Clear Sky';
    if (code <= 3) return '⛅ Partly Cloudy';
    if (code <= 48) return '🌫️ Foggy';
    if (code <= 67) return '🌧️ Rain';
    if (code <= 77) return '❄️ Snow';
    return '⛈️ Thunderstorm';
}

async function downloadAssetFile(url, filename) {
    try {
        const res = await fetch(url);
        if (!res.ok) throw new Error('HTTP ' + res.status);
        const text = await res.text();
        const blob = new Blob([text], { type: 'application/octet-stream' });
        const link = document.createElement('a');
        link.href = URL.createObjectURL(blob);
        link.download = filename;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(link.href);
    } catch (err) {
        const fallback = document.createElement('a');
        fallback.href = url;
        fallback.setAttribute('download', filename);
        document.body.appendChild(fallback);
        fallback.click();
        document.body.removeChild(fallback);
    }
}

async function openQuickCodeModal(url, title) {
    let modal = document.getElementById('globalCodeModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'globalCodeModal';
        modal.className = 'code-modal';
        modal.innerHTML = `
      <div class="code-modal-inner">
        <div style="display:flex; justify-content:space-between; align-items:center; gap:10px;">
          <h3 id="modalFileTitle" style="color:#fff; margin:0;">Source Code</h3>
          <div class="bar-btns">
            <button id="modalDownloadBtn" class="btn btn-teal btn-sm">⬇ Download File</button>
            <button onclick="document.getElementById('globalCodeModal').style.display='none'" class="btn btn-slate btn-sm">✕ Close</button>
          </div>
        </div>
        <pre id="modalCodeContent">Loading source...</pre>
      </div>`;
        document.body.appendChild(modal);
    }
    document.getElementById('modalFileTitle').textContent = title;
    document.getElementById('modalDownloadBtn').onclick = () => downloadAssetFile(url, title);
    modal.style.display = 'block';
    try {
        const res = await fetch(url);
        document.getElementById('modalCodeContent').textContent = await res.text();
    } catch (e) {
        document.getElementById('modalCodeContent').textContent = 'Source file located at: ' + url + '\n(Deploy on HTTP server or click Download File to inspect locally.)';
    }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', renderStaticHeaderAndActiveTab);
} else {
    renderStaticHeaderAndActiveTab();
}
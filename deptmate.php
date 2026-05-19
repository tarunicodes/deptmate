<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>DeptMate – BCA Department Portal</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
:root {
  --primary: #1a56db;
  --primary-dark: #1342b0;
  --primary-light: #e8f0fe;
  --accent: #0ea5e9;
  --success: #16a34a;
  --success-light: #dcfce7;
  --warning: #d97706;
  --warning-light: #fef3c7;
  --danger: #dc2626;
  --danger-light: #fee2e2;
  --bg: #f0f4f8;
  --card: #ffffff;
  --sidebar: #0f172a;
  --sidebar-text: #94a3b8;
  --sidebar-active: #1a56db;
  --text: #1e293b;
  --text-muted: #64748b;
  --text-light: #94a3b8;
  --border: #e2e8f0;
  --shadow: 0 1px 3px rgba(0,0,0,0.08), 0 1px 2px rgba(0,0,0,0.06);
  --shadow-md: 0 4px 6px rgba(0,0,0,0.07), 0 2px 4px rgba(0,0,0,0.06);
  --shadow-lg: 0 10px 15px rgba(0,0,0,0.1), 0 4px 6px rgba(0,0,0,0.05);
  --radius: 12px;
  --radius-sm: 8px;
  --radius-lg: 16px;
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg); color: var(--text); min-height: 100vh; overflow-x: hidden; }

/* ===== AUTH PAGES ===== */
.auth-page { min-height: 100vh; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #0f172a 0%, #1a3a6b 50%, #0f172a 100%); position: relative; overflow: hidden; }
.auth-page::before { content: ''; position: absolute; inset: 0; background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.03'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); }
.auth-card { background: white; border-radius: var(--radius-lg); padding: 48px 40px; width: 100%; max-width: 460px; box-shadow: 0 25px 50px rgba(0,0,0,0.4); position: relative; z-index: 1; }
.auth-logo { display: flex; align-items: center; gap: 12px; margin-bottom: 32px; }
.auth-logo-icon { width: 48px; height: 48px; background: var(--primary); border-radius: 12px; display: flex; align-items: center; justify-content: center; }
.auth-logo-icon i { color: white; font-size: 22px; }
.auth-logo-text h1 { font-size: 22px; font-weight: 800; color: var(--text); letter-spacing: -0.5px; }
.auth-logo-text p { font-size: 12px; color: var(--text-muted); font-weight: 500; }
.auth-title { font-size: 26px; font-weight: 800; color: var(--text); margin-bottom: 6px; letter-spacing: -0.5px; }
.auth-subtitle { font-size: 14px; color: var(--text-muted); margin-bottom: 32px; }
.form-group { margin-bottom: 20px; }
.form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text); margin-bottom: 6px; }
.form-control { width: 100%; padding: 12px 16px; border: 1.5px solid var(--border); border-radius: var(--radius-sm); font-size: 14px; font-family: inherit; color: var(--text); background: white; transition: all 0.2s; outline: none; }
.form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 3px rgba(26,86,219,0.1); }
.form-control::placeholder { color: var(--text-light); }
.btn { display: inline-flex; align-items: center; justify-content: center; gap: 8px; padding: 12px 24px; border-radius: var(--radius-sm); font-size: 14px; font-weight: 600; font-family: inherit; cursor: pointer; border: none; transition: all 0.2s; text-decoration: none; }
.btn-primary { background: var(--primary); color: white; }
.btn-primary:hover { background: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 12px rgba(26,86,219,0.35); }
.btn-outline { background: transparent; color: var(--primary); border: 1.5px solid var(--primary); }
.btn-outline:hover { background: var(--primary-light); }
.btn-block { width: 100%; }
.btn-success { background: var(--success); color: white; }
.btn-success:hover { background: #15803d; }
.btn-danger { background: var(--danger); color: white; }
.btn-danger:hover { background: #b91c1c; }
.btn-warning { background: var(--warning); color: white; }
.btn-sm { padding: 8px 16px; font-size: 13px; }
.btn-lg { padding: 14px 28px; font-size: 15px; }
.auth-divider { text-align: center; color: var(--text-muted); font-size: 13px; margin: 24px 0; position: relative; }
.auth-divider::before { content: ''; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: var(--border); }
.auth-divider span { background: white; padding: 0 12px; position: relative; }
.auth-links { display: flex; gap: 12px; flex-wrap: wrap; }
.auth-link { flex: 1; text-align: center; padding: 12px; border: 1.5px solid var(--border); border-radius: var(--radius-sm); cursor: pointer; font-size: 13px; font-weight: 600; color: var(--text-muted); transition: all 0.2s; }
.auth-link:hover { border-color: var(--primary); color: var(--primary); background: var(--primary-light); }
.register-tabs { display: flex; gap: 8px; margin-bottom: 24px; }
.tab-btn { flex: 1; padding: 10px; border: 1.5px solid var(--border); border-radius: var(--radius-sm); background: white; cursor: pointer; font-size: 13px; font-weight: 600; color: var(--text-muted); transition: all 0.2s; font-family: inherit; }
.tab-btn.active { background: var(--primary); color: white; border-color: var(--primary); }

/* ===== APP LAYOUT ===== */
.app { display: flex; min-height: 100vh; }
.sidebar { width: 260px; background: var(--sidebar); min-height: 100vh; display: flex; flex-direction: column; position: fixed; left: 0; top: 0; bottom: 0; z-index: 100; transition: all 0.3s; }
.sidebar-header { padding: 24px 20px; border-bottom: 1px solid rgba(255,255,255,0.06); }
.sidebar-logo { display: flex; align-items: center; gap: 10px; }
.sidebar-logo-icon { width: 36px; height: 36px; background: var(--primary); border-radius: 8px; display: flex; align-items: center; justify-content: center; }
.sidebar-logo-icon i { color: white; font-size: 16px; }
.sidebar-logo-text { color: white; font-size: 18px; font-weight: 800; letter-spacing: -0.5px; }
.sidebar-logo-sub { color: var(--sidebar-text); font-size: 11px; font-weight: 500; }
.sidebar-user { padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.06); display: flex; align-items: center; gap: 12px; }
.sidebar-avatar { width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--accent)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 16px; flex-shrink: 0; }
.sidebar-user-info { overflow: hidden; }
.sidebar-user-name { color: white; font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.sidebar-user-role { color: var(--sidebar-text); font-size: 11px; font-weight: 500; text-transform: uppercase; letter-spacing: 0.5px; }
.sidebar-nav { flex: 1; padding: 12px 0; overflow-y: auto; }
.nav-section-title { color: rgba(148,163,184,0.5); font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; padding: 12px 20px 4px; }
.nav-item { display: flex; align-items: center; gap: 12px; padding: 11px 20px; color: var(--sidebar-text); cursor: pointer; transition: all 0.2s; border-left: 3px solid transparent; font-size: 14px; font-weight: 500; }
.nav-item:hover { background: rgba(255,255,255,0.05); color: white; }
.nav-item.active { background: rgba(26,86,219,0.15); color: white; border-left-color: var(--primary); }
.nav-item i { width: 18px; text-align: center; font-size: 15px; }
.sidebar-footer { padding: 16px 20px; border-top: 1px solid rgba(255,255,255,0.06); }
.sidebar-logout { display: flex; align-items: center; gap: 10px; color: #ef4444; cursor: pointer; font-size: 14px; font-weight: 500; padding: 8px 0; transition: all 0.2s; }
.sidebar-logout:hover { color: #fca5a5; }
.main-content { margin-left: 260px; flex: 1; min-height: 100vh; display: flex; flex-direction: column; }
.topbar { background: white; padding: 0 32px; height: 64px; display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid var(--border); box-shadow: var(--shadow); position: sticky; top: 0; z-index: 50; }
.topbar-title h2 { font-size: 18px; font-weight: 700; color: var(--text); letter-spacing: -0.3px; }
.topbar-title p { font-size: 12px; color: var(--text-muted); }
.topbar-right { display: flex; align-items: center; gap: 16px; }
.topbar-date { font-size: 13px; color: var(--text-muted); font-weight: 500; }
.notification-bell { position: relative; width: 36px; height: 36px; border-radius: 50%; background: var(--bg); display: flex; align-items: center; justify-content: center; cursor: pointer; color: var(--text-muted); transition: all 0.2s; }
.notification-bell:hover { background: var(--primary-light); color: var(--primary); }
.notification-badge { position: absolute; top: 4px; right: 4px; width: 8px; height: 8px; background: var(--danger); border-radius: 50%; border: 2px solid white; }
.page-content { padding: 32px; flex: 1; }

/* ===== CARDS & STATS ===== */
.stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 28px; }
.stat-card { background: white; border-radius: var(--radius); padding: 24px; box-shadow: var(--shadow); border: 1px solid var(--border); position: relative; overflow: hidden; }
.stat-card::before { content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px; }
.stat-card.blue::before { background: var(--primary); }
.stat-card.green::before { background: var(--success); }
.stat-card.orange::before { background: var(--warning); }
.stat-card.red::before { background: var(--danger); }
.stat-icon { width: 48px; height: 48px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 16px; font-size: 20px; }
.stat-icon.blue { background: var(--primary-light); color: var(--primary); }
.stat-icon.green { background: var(--success-light); color: var(--success); }
.stat-icon.orange { background: var(--warning-light); color: var(--warning); }
.stat-icon.red { background: var(--danger-light); color: var(--danger); }
.stat-value { font-size: 28px; font-weight: 800; color: var(--text); line-height: 1; margin-bottom: 4px; letter-spacing: -1px; }
.stat-label { font-size: 13px; color: var(--text-muted); font-weight: 500; }
.card { background: white; border-radius: var(--radius); border: 1px solid var(--border); box-shadow: var(--shadow); overflow: hidden; }
.card-header { padding: 20px 24px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
.card-title { font-size: 15px; font-weight: 700; color: var(--text); }
.card-subtitle { font-size: 12px; color: var(--text-muted); margin-top: 2px; }
.card-body { padding: 24px; }
.grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
.grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }

/* ===== TABLE ===== */
.table-wrapper { overflow-x: auto; }
table { width: 100%; border-collapse: collapse; }
thead tr { background: #f8fafc; }
th { padding: 12px 16px; text-align: left; font-size: 12px; font-weight: 700; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; border-bottom: 1px solid var(--border); }
td { padding: 14px 16px; font-size: 14px; color: var(--text); border-bottom: 1px solid #f1f5f9; }
tr:last-child td { border-bottom: none; }
tr:hover td { background: #fafafa; }

/* ===== BADGES ===== */
.badge { display: inline-flex; align-items: center; gap: 4px; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 600; }
.badge-success { background: var(--success-light); color: var(--success); }
.badge-danger { background: var(--danger-light); color: var(--danger); }
.badge-warning { background: var(--warning-light); color: var(--warning); }
.badge-primary { background: var(--primary-light); color: var(--primary); }
.badge-secondary { background: #f1f5f9; color: var(--text-muted); }

/* ===== ATTENDANCE ===== */
.attendance-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 16px; }
.attendance-card { background: white; border-radius: var(--radius); border: 1px solid var(--border); padding: 20px; }
.attendance-student { display: flex; align-items: center; gap: 12px; margin-bottom: 16px; }
.student-avatar { width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--accent)); display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; font-size: 14px; flex-shrink: 0; }
.student-name { font-size: 14px; font-weight: 600; color: var(--text); }
.student-roll { font-size: 12px; color: var(--text-muted); }
.progress-bar { height: 8px; background: #e2e8f0; border-radius: 4px; overflow: hidden; margin: 8px 0; }
.progress-fill { height: 100%; border-radius: 4px; transition: width 0.5s ease; }
.progress-fill.good { background: var(--success); }
.progress-fill.warning { background: var(--warning); }
.progress-fill.danger { background: var(--danger); }
.attendance-pct { font-size: 18px; font-weight: 700; }
.pct-good { color: var(--success); }
.pct-warning { color: var(--warning); }
.pct-danger { color: var(--danger); }

/* ===== FEES ===== */
.fee-card { background: white; border-radius: var(--radius); border: 1px solid var(--border); padding: 20px; }
.fee-amount { font-size: 28px; font-weight: 800; color: var(--text); letter-spacing: -1px; }
.fee-fine { color: var(--danger); font-weight: 700; }

/* ===== NOTICE ===== */
.notice-item { background: white; border-radius: var(--radius); border: 1px solid var(--border); padding: 20px; margin-bottom: 16px; border-left: 4px solid var(--primary); }
.notice-title { font-size: 15px; font-weight: 700; color: var(--text); margin-bottom: 6px; }
.notice-body { font-size: 14px; color: var(--text-muted); line-height: 1.6; }
.notice-meta { font-size: 12px; color: var(--text-light); margin-top: 10px; }

/* ===== MATERIALS ===== */
.material-card { background: white; border-radius: var(--radius); border: 1px solid var(--border); padding: 20px; display: flex; gap: 16px; align-items: flex-start; }
.material-icon { width: 48px; height: 48px; border-radius: 10px; background: var(--primary-light); display: flex; align-items: center; justify-content: center; color: var(--primary); font-size: 20px; flex-shrink: 0; }
.material-info { flex: 1; }
.material-title { font-size: 14px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
.material-subject { font-size: 12px; color: var(--primary); font-weight: 600; margin-bottom: 4px; }
.material-desc { font-size: 13px; color: var(--text-muted); }
.material-meta { font-size: 11px; color: var(--text-light); margin-top: 6px; }

/* ===== MODAL ===== */
.modal-overlay { position: fixed; inset: 0; background: rgba(15,23,42,0.6); display: flex; align-items: center; justify-content: center; z-index: 1000; backdrop-filter: blur(4px); padding: 20px; }
.modal { background: white; border-radius: var(--radius-lg); width: 100%; max-width: 560px; box-shadow: 0 25px 50px rgba(0,0,0,0.3); max-height: 90vh; overflow-y: auto; }
.modal-header { padding: 24px 28px; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
.modal-title { font-size: 17px; font-weight: 700; color: var(--text); }
.modal-close { width: 32px; height: 32px; border-radius: 50%; background: var(--bg); border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; color: var(--text-muted); font-size: 16px; }
.modal-close:hover { background: var(--danger-light); color: var(--danger); }
.modal-body { padding: 28px; }
.modal-footer { padding: 20px 28px; border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 12px; }

/* ===== POPUP ALERT ===== */
.popup-alert { position: fixed; top: 80px; right: 24px; z-index: 2000; max-width: 360px; background: white; border-radius: var(--radius); box-shadow: 0 10px 30px rgba(0,0,0,0.2); border: 1px solid var(--border); padding: 16px 20px; display: flex; gap: 12px; align-items: flex-start; animation: slideIn 0.3s ease; }
@keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
.popup-icon { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; flex-shrink: 0; }
.popup-icon.warning { background: var(--warning-light); color: var(--warning); }
.popup-icon.danger { background: var(--danger-light); color: var(--danger); }
.popup-icon.success { background: var(--success-light); color: var(--success); }
.popup-icon.info { background: var(--primary-light); color: var(--primary); }
.popup-content { flex: 1; }
.popup-title { font-size: 14px; font-weight: 700; color: var(--text); margin-bottom: 3px; }
.popup-message { font-size: 13px; color: var(--text-muted); line-height: 1.4; }
.popup-close { cursor: pointer; color: var(--text-light); font-size: 14px; }

/* ===== PASSWORD FIELD ===== */
.password-wrapper { position: relative; }
.password-wrapper .form-control { padding-right: 46px; }
.pwd-toggle { position: absolute; right: 14px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: var(--text-muted); font-size: 15px; padding: 0; line-height: 1; transition: color 0.2s; }
.pwd-toggle:hover { color: var(--primary); }

/* ===== FORGOT PASSWORD LINK ===== */
.forgot-link { display: block; text-align: right; font-size: 13px; font-weight: 600; color: var(--primary); cursor: pointer; margin-top: 6px; text-decoration: none; transition: color 0.2s; }
.forgot-link:hover { color: var(--primary-dark); text-decoration: underline; }

/* ===== FORM ELEMENTS ===== */
select.form-control { cursor: pointer; }
textarea.form-control { resize: vertical; min-height: 100px; }
.form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
.section-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px; }
.section-title { font-size: 18px; font-weight: 700; color: var(--text); letter-spacing: -0.3px; }
.section-subtitle { font-size: 13px; color: var(--text-muted); margin-top: 2px; }

/* ===== ATTENDANCE MARK TABLE ===== */
.mark-row { display: flex; align-items: center; gap: 12px; padding: 12px 16px; border-bottom: 1px solid #f1f5f9; }
.mark-row:last-child { border-bottom: none; }
.mark-name { flex: 1; font-size: 14px; font-weight: 600; color: var(--text); }
.mark-roll { font-size: 12px; color: var(--text-muted); }
.mark-toggle { display: flex; gap: 8px; }
.mark-btn { padding: 6px 16px; border-radius: 6px; border: 1.5px solid; font-size: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; font-family: inherit; }
.mark-btn.present { border-color: var(--success); color: var(--success); background: white; }
.mark-btn.present.selected, .mark-btn.present:hover { background: var(--success); color: white; }
.mark-btn.absent { border-color: var(--danger); color: var(--danger); background: white; }
.mark-btn.absent.selected, .mark-btn.absent:hover { background: var(--danger); color: white; }
.mark-pct { font-size: 13px; font-weight: 700; min-width: 50px; text-align: right; }

/* ===== PROFILE ===== */
.profile-header { background: linear-gradient(135deg, var(--primary) 0%, #1e40af 100%); border-radius: var(--radius); padding: 32px; color: white; margin-bottom: 24px; display: flex; align-items: center; gap: 24px; }
.profile-avatar { width: 80px; height: 80px; border-radius: 50%; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 800; border: 3px solid rgba(255,255,255,0.4); }
.profile-name { font-size: 24px; font-weight: 800; letter-spacing: -0.5px; }
.profile-role { font-size: 14px; opacity: 0.8; margin-top: 4px; }
.profile-dept { font-size: 13px; opacity: 0.7; margin-top: 2px; }
.info-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; }
.info-item label { font-size: 12px; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 4px; display: block; }
.info-item span { font-size: 14px; color: var(--text); font-weight: 500; }

/* ===== QUICK ACTIONS ===== */
.quick-actions { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; margin-bottom: 24px; }
.quick-action { background: white; border-radius: var(--radius); border: 1px solid var(--border); padding: 20px 16px; text-align: center; cursor: pointer; transition: all 0.2s; }
.quick-action:hover { border-color: var(--primary); box-shadow: 0 4px 12px rgba(26,86,219,0.15); transform: translateY(-2px); }
.quick-action i { font-size: 24px; color: var(--primary); margin-bottom: 10px; display: block; }
.quick-action span { font-size: 13px; font-weight: 600; color: var(--text); display: block; }

/* ===== RESPONSIVE ===== */
@media (max-width: 768px) {
  .sidebar { transform: translateX(-100%); }
  .main-content { margin-left: 0; }
  .form-row { grid-template-columns: 1fr; }
  .grid-2, .grid-3 { grid-template-columns: 1fr; }
}

/* ===== UTILITIES ===== */
.hidden { display: none !important; }
.flex { display: flex; }
.items-center { align-items: center; }
.gap-2 { gap: 8px; }
.gap-3 { gap: 12px; }
.mt-1 { margin-top: 4px; }
.mt-2 { margin-top: 8px; }
.mt-3 { margin-top: 12px; }
.mt-4 { margin-top: 16px; }
.mb-4 { margin-bottom: 16px; }
.mb-6 { margin-bottom: 24px; }
.text-sm { font-size: 13px; }
.text-muted { color: var(--text-muted); }
.font-bold { font-weight: 700; }
.text-right { text-align: right; }
.w-full { width: 100%; }
.mb-5 { margin-bottom: 20px; }
.alert { border-radius: var(--radius-sm); padding: 14px 16px; font-size: 14px; margin-bottom: 16px; }
.alert-danger { background: var(--danger-light); color: var(--danger); border: 1px solid #fca5a5; }
.alert-success { background: var(--success-light); color: var(--success); border: 1px solid #86efac; }
.alert-warning { background: var(--warning-light); color: var(--warning); border: 1px solid #fcd34d; }
.alert-info { background: var(--primary-light); color: var(--primary); border: 1px solid #93c5fd; }
.empty-state { text-align: center; padding: 48px 24px; }
.empty-state i { font-size: 48px; color: var(--border); margin-bottom: 16px; display: block; }
.empty-state p { color: var(--text-muted); font-size: 14px; }
.chip { display: inline-flex; align-items: center; gap: 4px; padding: 3px 10px; border-radius: 20px; font-size: 11px; font-weight: 600; }
.chip-subject { background: #ede9fe; color: #7c3aed; }
</style>
</head>
<body>

<!-- ===== AUTH: LOGIN PAGE ===== -->
<div id="loginPage" class="auth-page">
  <div class="auth-card">
    <div class="auth-logo">
      <div class="auth-logo-icon"><i class="fas fa-graduation-cap"></i></div>
      <div class="auth-logo-text">
        <h1>DeptMate</h1>
        <p>BCA Department Portal – CTTE WC</p>
      </div>
    </div>
    <h2 class="auth-title">Welcome back</h2>
    <p class="auth-subtitle">Sign in with your college email ID and password</p>
    <div id="loginError" class="alert alert-danger hidden"></div>
    <div class="form-group">
      <label class="form-label">College Email ID</label>
      <input type="email" class="form-control" id="loginEmail" placeholder="e.g. 23bca01@cttewc.edu.in">
    </div>
    <div class="form-group">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
        <label class="form-label" style="margin-bottom:0">Password</label>
        <span class="forgot-link" onclick="showForgotPassword()"><i class="fas fa-key"></i> Forgot Password?</span>
      </div>
      <div class="password-wrapper">
        <input type="password" class="form-control" id="loginPassword" placeholder="Enter your password" onkeydown="if(event.key==='Enter')handleLogin()">
        <button class="pwd-toggle" type="button" onclick="togglePasswordVisibility('loginPassword',this)" title="Show/Hide Password">
          <i class="fas fa-eye"></i>
        </button>
      </div>
    </div>
    <button class="btn btn-primary btn-block btn-lg mt-3" onclick="handleLogin()">
      <i class="fas fa-sign-in-alt"></i> Sign In
    </button>
    <div class="auth-divider"><span>New to DeptMate?</span></div>
    <div class="auth-links">
      <div class="auth-link" onclick="showPage('studentRegisterPage')"><i class="fas fa-user-graduate"></i> Student Register</div>
      <div class="auth-link" onclick="showPage('facultyRegisterPage')"><i class="fas fa-chalkboard-teacher"></i> Faculty Register</div>
    </div>
  </div>
</div>

<!-- ===== AUTH: STUDENT REGISTER PAGE ===== -->
<div id="studentRegisterPage" class="auth-page hidden">
  <div class="auth-card" style="max-width:520px">
    <div class="auth-logo">
      <div class="auth-logo-icon"><i class="fas fa-user-graduate"></i></div>
      <div class="auth-logo-text"><h1>Student Register</h1><p>Create your student account</p></div>
    </div>
    <div id="sRegError" class="alert alert-danger hidden"></div>
    <div id="sRegSuccess" class="alert alert-success hidden"></div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">First Name</label>
        <input type="text" class="form-control" id="sFirstName" placeholder="First name">
      </div>
      <div class="form-group">
        <label class="form-label">Last Name</label>
        <input type="text" class="form-control" id="sLastName" placeholder="Last name">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Roll Number</label>
      <input type="text" class="form-control" id="sRoll" placeholder="e.g. 23BCA01">
    </div>
    <div class="form-group">
      <label class="form-label">College Email ID (Username)</label>
      <input type="email" class="form-control" id="sEmail" placeholder="e.g. 23bca01@cttewc.edu.in">
    </div>
    <div class="form-group">
      <label class="form-label">Date of Birth (used as default password)</label>
      <input type="date" class="form-control" id="sDob">
    </div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">Batch Year</label>
        <select class="form-control" id="sBatch">
          <option value="2023-2026">2023-2026</option>
          <option value="2022-2025">2022-2025</option>
          <option value="2024-2027">2024-2027</option>
        </select>
      </div>
      <div class="form-group">
        <label class="form-label">Section</label>
        <select class="form-control" id="sSection">
          <option value="A">Section A</option>
          <option value="B">Section B</option>
        </select>
      </div>
    </div>
    <button class="btn btn-primary btn-block" onclick="registerStudent()">
      <i class="fas fa-user-plus"></i> Create Account
    </button>
    <button class="btn btn-outline btn-block mt-3" onclick="showPage('loginPage')">
      <i class="fas fa-arrow-left"></i> Back to Login
    </button>
  </div>
</div>

<!-- ===== AUTH: FACULTY REGISTER PAGE ===== -->
<div id="facultyRegisterPage" class="auth-page hidden">
  <div class="auth-card" style="max-width:520px">
    <div class="auth-logo">
      <div class="auth-logo-icon"><i class="fas fa-chalkboard-teacher"></i></div>
      <div class="auth-logo-text"><h1>Faculty Register</h1><p>Create your faculty account</p></div>
    </div>
    <div id="fRegError" class="alert alert-danger hidden"></div>
    <div id="fRegSuccess" class="alert alert-success hidden"></div>
    <div class="form-row">
      <div class="form-group">
        <label class="form-label">First Name</label>
        <input type="text" class="form-control" id="fFirstName" placeholder="First name">
      </div>
      <div class="form-group">
        <label class="form-label">Last Name</label>
        <input type="text" class="form-control" id="fLastName" placeholder="Last name">
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Staff ID</label>
      <input type="text" class="form-control" id="fStaffId" placeholder="e.g. FAC001">
    </div>
    <div class="form-group">
      <label class="form-label">College Email ID (Username)</label>
      <input type="email" class="form-control" id="fEmail" placeholder="e.g. priya.m@cttewc.edu.in">
    </div>
    <div class="form-group">
      <label class="form-label">Date of Birth (used as default password)</label>
      <input type="date" class="form-control" id="fDob">
    </div>
    <div class="form-group">
      <label class="form-label">Department / Subjects Teaching</label>
      <input type="text" class="form-control" id="fSubjects" placeholder="e.g. Python, Data Structures">
    </div>
    <div class="form-group">
      <label class="form-label">Designation</label>
      <select class="form-control" id="fDesignation">
        <option>Assistant Professor</option>
        <option>Associate Professor</option>
        <option>Professor</option>
        <option>HOD</option>
        <option>Lab Instructor</option>
      </select>
    </div>
    <button class="btn btn-primary btn-block" onclick="registerFaculty()">
      <i class="fas fa-user-plus"></i> Create Faculty Account
    </button>
    <button class="btn btn-outline btn-block mt-3" onclick="showPage('loginPage')">
      <i class="fas fa-arrow-left"></i> Back to Login
    </button>
  </div>
</div>

<!-- ===== MAIN APP ===== -->
<div id="appContainer" class="app hidden">

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <div class="sidebar-logo">
        <div class="sidebar-logo-icon"><i class="fas fa-graduation-cap"></i></div>
        <div>
          <div class="sidebar-logo-text">DeptMate</div>
          <div class="sidebar-logo-sub">BCA Department</div>
        </div>
      </div>
    </div>
    <div class="sidebar-user">
      <div class="sidebar-avatar" id="sidebarAvatar">U</div>
      <div class="sidebar-user-info">
        <div class="sidebar-user-name" id="sidebarName">User</div>
        <div class="sidebar-user-role" id="sidebarRole">Student</div>
      </div>
    </div>
    <nav class="sidebar-nav" id="sidebarNav"></nav>
    <div class="sidebar-footer">
      <div class="sidebar-logout" onclick="logout()">
        <i class="fas fa-sign-out-alt"></i> Sign Out
      </div>
    </div>
  </aside>

  <!-- MAIN -->
  <main class="main-content">
    <div class="topbar">
      <div class="topbar-title">
        <h2 id="pageTitle">Dashboard</h2>
        <p id="pageSubtitle">BCA Department – CTTE WC</p>
      </div>
      <div class="topbar-right">
        <div class="topbar-date" id="topbarDate"></div>
        <div class="notification-bell" onclick="toggleNotifications()">
          <i class="fas fa-bell"></i>
          <div class="notification-badge" id="notifBadge"></div>
        </div>
      </div>
    </div>

    <!-- PAGE CONTENT SECTIONS -->
    <div class="page-content">

      <!-- STUDENT DASHBOARD -->
      <div id="sec-student-dashboard" class="hidden">
        <div class="stats-grid">
          <div class="stat-card blue">
            <div class="stat-icon blue"><i class="fas fa-calendar-check"></i></div>
            <div class="stat-value" id="stdAttPct">0%</div>
            <div class="stat-label">Overall Attendance</div>
          </div>
          <div class="stat-card green">
            <div class="stat-icon green"><i class="fas fa-rupee-sign"></i></div>
            <div class="stat-value" id="stdFeeStatus">Paid</div>
            <div class="stat-label">Fee Status</div>
          </div>
          <div class="stat-card orange">
            <div class="stat-icon orange"><i class="fas fa-book-open"></i></div>
            <div class="stat-value" id="stdMaterialCount">0</div>
            <div class="stat-label">Study Materials</div>
          </div>
          <div class="stat-card red">
            <div class="stat-icon red"><i class="fas fa-bell"></i></div>
            <div class="stat-value" id="stdNoticeCount">0</div>
            <div class="stat-label">New Notices</div>
          </div>
        </div>
        <div class="grid-2">
          <div class="card">
            <div class="card-header"><div><div class="card-title">Recent Attendance</div><div class="card-subtitle">Last 7 classes</div></div></div>
            <div class="card-body" id="stdRecentAttendance"></div>
          </div>
          <div class="card">
            <div class="card-header"><div><div class="card-title">Upcoming Deadlines</div><div class="card-subtitle">Fees & Registrations</div></div></div>
            <div class="card-body" id="stdDeadlines"></div>
          </div>
        </div>
      </div>

      <!-- STUDENT ATTENDANCE -->
      <div id="sec-student-attendance" class="hidden">
        <div class="section-header"><div><div class="section-title">My Attendance</div><div class="section-subtitle">Subject-wise attendance record</div></div></div>
        <div id="stdAttendanceContent"></div>
      </div>

      <!-- STUDENT FEES -->
      <div id="sec-student-fees" class="hidden">
        <div class="section-header"><div><div class="section-title">Fee Details</div><div class="section-subtitle">Your payment status and history</div></div></div>
        <div id="stdFeesContent"></div>
      </div>

      <!-- STUDENT NOTICES -->
      <div id="sec-student-notices" class="hidden">
        <div class="section-header"><div><div class="section-title">Notices & Announcements</div><div class="section-subtitle">Important updates from department</div></div></div>
        <div id="stdNoticesContent"></div>
      </div>

      <!-- STUDENT MATERIALS -->
      <div id="sec-student-materials" class="hidden">
        <div class="section-header"><div><div class="section-title">Study Materials</div><div class="section-subtitle">Notes uploaded by faculty</div></div></div>
        <div id="stdMaterialsContent"></div>
      </div>

      <!-- STUDENT MAIL -->
      <div id="sec-student-mail" class="hidden">
        <div class="section-header"><div><div class="section-title">College Mail</div><div class="section-subtitle">Important emails from college</div></div></div>
        <div id="stdMailContent"></div>
      </div>

      <!-- STUDENT PROFILE -->
      <div id="sec-student-profile" class="hidden">
        <div id="stdProfileContent"></div>
      </div>

      <!-- FACULTY DASHBOARD -->
      <div id="sec-faculty-dashboard" class="hidden">
        <div class="stats-grid">
          <div class="stat-card blue">
            <div class="stat-icon blue"><i class="fas fa-users"></i></div>
            <div class="stat-value">50</div>
            <div class="stat-label">Total Students</div>
          </div>
          <div class="stat-card green">
            <div class="stat-icon green"><i class="fas fa-calendar-check"></i></div>
            <div class="stat-value" id="facTodayMarked">0</div>
            <div class="stat-label">Attendance Marked Today</div>
          </div>
          <div class="stat-card orange">
            <div class="stat-icon orange"><i class="fas fa-upload"></i></div>
            <div class="stat-value" id="facMaterialCount">0</div>
            <div class="stat-label">Materials Uploaded</div>
          </div>
          <div class="stat-card red">
            <div class="stat-icon red"><i class="fas fa-bullhorn"></i></div>
            <div class="stat-value" id="facNoticeCount">0</div>
            <div class="stat-label">Notices Posted</div>
          </div>
        </div>
        <div class="quick-actions">
          <div class="quick-action" onclick="navTo('fac-attendance')"><i class="fas fa-calendar-check"></i><span>Mark Attendance</span></div>
          <div class="quick-action" onclick="navTo('fac-materials')"><i class="fas fa-upload"></i><span>Upload Materials</span></div>
          <div class="quick-action" onclick="navTo('fac-notices')"><i class="fas fa-bullhorn"></i><span>Post Notice</span></div>
          <div class="quick-action" onclick="navTo('fac-view-attendance')"><i class="fas fa-chart-bar"></i><span>View Reports</span></div>
        </div>
        <div class="card">
          <div class="card-header"><div class="card-title">Students Below 75% Attendance</div></div>
          <div class="card-body" id="facLowAttendance"></div>
        </div>
      </div>

      <!-- FACULTY MARK ATTENDANCE -->
      <div id="sec-fac-attendance" class="hidden">
        <div class="section-header">
          <div><div class="section-title">Mark Attendance</div><div class="section-subtitle">Select subject and mark each student</div></div>
          <button class="btn btn-primary" onclick="saveAttendance()"><i class="fas fa-save"></i> Save Attendance</button>
        </div>
        <div class="card mb-5">
          <div class="card-body">
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Subject</label>
                <select class="form-control" id="attSubject">
                  <option value="Python Programming">Python Programming</option>
                  <option value="Data Structures">Data Structures</option>
                  <option value="DBMS">Database Management</option>
                  <option value="Computer Networks">Computer Networks</option>
                  <option value="Web Technology">Web Technology</option>
                  <option value="Operating Systems">Operating Systems</option>
                  <option value="Software Engineering">Software Engineering</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Date</label>
                <input type="date" class="form-control" id="attDate">
              </div>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label class="form-label">Hour</label>
                <select class="form-control" id="attHour">
                  <option value="1">1st Hour (9:00 AM)</option>
                  <option value="2">2nd Hour (10:00 AM)</option>
                  <option value="3">3rd Hour (11:00 AM)</option>
                  <option value="4">4th Hour (12:00 PM)</option>
                  <option value="5">5th Hour (1:30 PM)</option>
                  <option value="6">6th Hour (2:30 PM)</option>
                </select>
              </div>
              <div class="form-group" style="display:flex;align-items:flex-end">
                <button class="btn btn-outline w-full" onclick="markAllPresent()"><i class="fas fa-check-double"></i> Mark All Present</button>
              </div>
            </div>
          </div>
        </div>
        <div class="card">
          <div class="card-header"><div class="card-title">Student List</div></div>
          <div id="attendanceMarkList"></div>
        </div>
      </div>

      <!-- FACULTY VIEW ATTENDANCE -->
      <div id="sec-fac-view-attendance" class="hidden">
        <div class="section-header"><div><div class="section-title">Attendance Report</div><div class="section-subtitle">Student-wise attendance percentage</div></div></div>
        <div class="card">
          <div class="card-body">
            <div class="form-row mb-5">
              <div class="form-group">
                <label class="form-label">Filter by Subject</label>
                <select class="form-control" id="reportSubjectFilter" onchange="renderAttendanceReport()">
                  <option value="all">All Subjects</option>
                  <option>Python Programming</option>
                  <option>Data Structures</option>
                  <option>DBMS</option>
                  <option>Computer Networks</option>
                  <option>Web Technology</option>
                  <option>Operating Systems</option>
                  <option>Software Engineering</option>
                </select>
              </div>
            </div>
          </div>
          <div class="table-wrapper" id="attendanceReportTable"></div>
        </div>
      </div>

      <!-- FACULTY UPLOAD MATERIALS -->
      <div id="sec-fac-materials" class="hidden">
        <div class="section-header"><div><div class="section-title">Upload Study Materials</div><div class="section-subtitle">Share notes and resources with students</div></div></div>
        <div class="grid-2">
          <div class="card">
            <div class="card-header"><div class="card-title">Upload New Material</div></div>
            <div class="card-body">
              <div class="form-group">
                <label class="form-label">Material Title</label>
                <input type="text" class="form-control" id="matTitle" placeholder="e.g. Unit 3 Notes – Python Functions">
              </div>
              <div class="form-group">
                <label class="form-label">Subject</label>
                <select class="form-control" id="matSubject">
                  <option value="Python Programming">Python Programming</option>
                  <option value="Data Structures">Data Structures</option>
                  <option value="DBMS">Database Management</option>
                  <option value="Computer Networks">Computer Networks</option>
                  <option value="Web Technology">Web Technology</option>
                  <option value="Operating Systems">Operating Systems</option>
                  <option value="Software Engineering">Software Engineering</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Topic Name</label>
                <input type="text" class="form-control" id="matTopic" placeholder="e.g. Functions and Recursion">
              </div>
              <div class="form-group">
                <label class="form-label">Description (optional)</label>
                <textarea class="form-control" id="matDesc" placeholder="Brief description of the material..."></textarea>
              </div>
              <div class="form-group">
  <label class="form-label">Upload Type</label>
  <div style="display:flex;gap:10px;margin-bottom:12px">
    <button type="button" id="toggleFile" class="btn btn-primary btn-sm" onclick="switchUploadType('file')">📁 File</button>
    <button type="button" id="toggleUrl" class="btn btn-outline btn-sm" onclick="switchUploadType('url')">🔗 URL</button>
  </div>

  <!-- File Input -->
  <div id="fileUploadSection">
    <input type="file" class="form-control" id="matFile" accept=".pdf,.doc,.docx,.ppt,.pptx,.jpg,.png">
    <small class="text-muted text-sm mt-1 block">Supported: PDF, DOC, PPT, Images</small>
  </div>

  <!-- URL Input -->
  <div id="urlUploadSection" style="display:none">
    <input type="url" class="form-control" id="matUrl" placeholder="e.g. https://drive.google.com/...">
    <small class="text-muted text-sm mt-1 block">Supported: Google Drive, YouTube, OneDrive, any website link</small>
  </div>
</div>
              <button class="btn btn-primary btn-block" onclick="uploadMaterial()">
                <i class="fas fa-upload"></i> Upload Material
              </button>
            </div>
          </div>
          <div>
            <div class="section-header"><div class="section-title" style="font-size:15px">Uploaded Materials</div></div>
            <div id="facMaterialsList"></div>
          </div>
        </div>
      </div>

      <!-- FACULTY NOTICES -->
      <div id="sec-fac-notices" class="hidden">
        <div class="section-header"><div><div class="section-title">Post Notices</div><div class="section-subtitle">Announcements for students</div></div></div>
        <div class="grid-2">
          <div class="card">
            <div class="card-header"><div class="card-title">New Notice</div></div>
            <div class="card-body">
              <div class="form-group">
                <label class="form-label">Notice Title</label>
                <input type="text" class="form-control" id="noticeTitle" placeholder="e.g. Exam Timetable Released">
              </div>
              <div class="form-group">
                <label class="form-label">Notice Type</label>
                <select class="form-control" id="noticeType">
                  <option value="General">General</option>
                  <option value="Exam">Exam</option>
                  <option value="Fee">Fee</option>
                  <option value="Event">Event</option>
                  <option value="Holiday">Holiday</option>
                  <option value="Urgent">Urgent</option>
                </select>
              </div>
              <div class="form-group">
                <label class="form-label">Notice Content</label>
                <textarea class="form-control" id="noticeContent" rows="5" placeholder="Write the notice content here..."></textarea>
              </div>
              <button class="btn btn-primary btn-block" onclick="postNotice()">
                <i class="fas fa-bullhorn"></i> Post Notice
              </button>
            </div>
          </div>
          <div>
            <div class="section-header"><div class="section-title" style="font-size:15px">Posted Notices</div></div>
            <div id="facNoticesList"></div>
          </div>
        </div>
      </div>

      <!-- FACULTY PROFILE -->
      <div id="sec-fac-profile" class="hidden">
        <div id="facProfileContent"></div>
      </div>

    </div><!-- end page-content -->
  </main>
</div>

<!-- ===== FORGOT PASSWORD MODAL ===== -->
<div id="forgotPasswordModal" class="modal-overlay hidden">
  <div class="modal" style="max-width:440px">
    <div class="modal-header">
      <div>
        <div class="modal-title"><i class="fas fa-key" style="color:var(--primary);margin-right:8px"></i>Forgot Password</div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:3px">Reset your DeptMate password</div>
      </div>
      <button class="modal-close" onclick="closeForgotPassword()"><i class="fas fa-times"></i></button>
    </div>

    <!-- Step 1: Enter Email -->
    <div id="fpStep1" class="modal-body">
      <div class="alert alert-info" style="font-size:13px;margin-bottom:20px">
        <i class="fas fa-info-circle"></i> Enter your registered college email ID. We will verify your account and allow you to reset your password using your Date of Birth.
      </div>
      <div id="fpEmailError" class="alert alert-danger hidden"></div>
      <div class="form-group">
        <label class="form-label">Registered College Email ID</label>
        <input type="email" class="form-control" id="fpEmail" placeholder="e.g. 23bca01@cttewc.edu.in" onkeydown="if(event.key==='Enter')fpVerifyEmail()">
      </div>
      <div class="modal-footer" style="padding:0;border:none;margin-top:20px">
        <button class="btn btn-outline" onclick="closeForgotPassword()">Cancel</button>
        <button class="btn btn-primary" onclick="fpVerifyEmail()"><i class="fas fa-arrow-right"></i> Verify Email</button>
      </div>
    </div>

    <!-- Step 2: Verify with DOB -->
    <div id="fpStep2" class="modal-body hidden">
      <div class="alert alert-success" style="font-size:13px;margin-bottom:20px" id="fpVerifiedMsg"></div>
      <div id="fpDobError" class="alert alert-danger hidden"></div>
      <div class="form-group">
        <label class="form-label">Enter Your Date of Birth to Verify Identity</label>
        <input type="date" class="form-control" id="fpDob">
        <small style="font-size:12px;color:var(--text-muted);display:block;margin-top:6px"><i class="fas fa-shield-alt"></i> This is used to confirm your identity before resetting your password.</small>
      </div>
      <div class="modal-footer" style="padding:0;border:none;margin-top:20px">
        <button class="btn btn-outline" onclick="fpBackToStep1()"><i class="fas fa-arrow-left"></i> Back</button>
        <button class="btn btn-primary" onclick="fpVerifyDob()"><i class="fas fa-check"></i> Verify Identity</button>
      </div>
    </div>

    <!-- Step 3: Set New Password -->
    <div id="fpStep3" class="modal-body hidden">
      <div class="alert alert-success" style="font-size:13px;margin-bottom:20px">
        <i class="fas fa-check-circle"></i> Identity verified! Please set your new password below.
      </div>
      <div id="fpPwdError" class="alert alert-danger hidden"></div>
      <div class="form-group">
        <label class="form-label">New Password</label>
        <div class="password-wrapper">
          <input type="password" class="form-control" id="fpNewPwd" placeholder="Enter new password (min 6 characters)">
          <button class="pwd-toggle" type="button" onclick="togglePasswordVisibility('fpNewPwd',this)"><i class="fas fa-eye"></i></button>
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Confirm New Password</label>
        <div class="password-wrapper">
          <input type="password" class="form-control" id="fpConfirmPwd" placeholder="Re-enter new password" onkeydown="if(event.key==='Enter')fpSetPassword()">
          <button class="pwd-toggle" type="button" onclick="togglePasswordVisibility('fpConfirmPwd',this)"><i class="fas fa-eye"></i></button>
        </div>
      </div>
      <div style="background:#f8fafc;border-radius:8px;padding:12px;margin-bottom:16px;font-size:12px;color:var(--text-muted)">
        <strong>Password tips:</strong><br>
        • Minimum 6 characters &nbsp;• Mix letters and numbers &nbsp;• Avoid simple passwords like "123456"
      </div>
      <div class="modal-footer" style="padding:0;border:none">
        <button class="btn btn-outline" onclick="fpBackToStep2()"><i class="fas fa-arrow-left"></i> Back</button>
        <button class="btn btn-success" onclick="fpSetPassword()"><i class="fas fa-save"></i> Reset Password</button>
      </div>
    </div>

    <!-- Step 4: Success -->
    <div id="fpStep4" class="modal-body hidden" style="text-align:center;padding:40px 28px">
      <div style="width:72px;height:72px;background:var(--success-light);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;font-size:32px;color:var(--success)">
        <i class="fas fa-check-circle"></i>
      </div>
      <div style="font-size:20px;font-weight:800;color:var(--text);margin-bottom:8px">Password Reset Successful!</div>
      <div style="font-size:14px;color:var(--text-muted);line-height:1.6;margin-bottom:24px">Your password has been updated successfully. You can now log in with your new password.</div>
      <button class="btn btn-primary btn-lg" onclick="closeForgotPassword()"><i class="fas fa-sign-in-alt"></i> Back to Login</button>
    </div>
  </div>
</div>

<!-- ===== POPUP ALERT CONTAINER ===== -->
<div id="popupContainer" style="position:fixed;top:80px;right:24px;z-index:2000;display:flex;flex-direction:column;gap:12px;max-width:360px;"></div>

<script>
// =========================================================
//  DATA STORE (simulates a database in memory)
// =========================================================
const DB = {
  // FACULTY ACCOUNTS
  faculty: [
    { id:'F001', email:'priya.m@cttewc.edu.in', password:'15091980', name:'Priya Muthukumar', staffId:'FAC001', designation:'HOD', subjects:'Python Programming, Data Structures', dob:'1980-09-15' },
    { id:'F002', email:'ravi.k@cttewc.edu.in', password:'22031975', name:'Ravi Kumar', staffId:'FAC002', designation:'Assistant Professor', subjects:'DBMS, Computer Networks', dob:'1975-03-22' },
    { id:'F003', email:'kavitha.s@cttewc.edu.in', password:'10071985', name:'Kavitha Sundar', staffId:'FAC003', designation:'Associate Professor', subjects:'Web Technology, Software Engineering', dob:'1985-07-10' },
    { id:'F004', email:'murugan.p@cttewc.edu.in', password:'05051982', name:'Murugan Pandian', staffId:'FAC004', designation:'Assistant Professor', subjects:'Operating Systems, Computer Networks', dob:'1982-05-05' },
    { id:'F005', email:'selvi.r@cttewc.edu.in', password:'18122988', name:'Selvi Rajendran', staffId:'FAC005', designation:'Lab Instructor', subjects:'Python Programming, Web Technology', dob:'1988-12-18' },
  ],

  // STUDENT ACCOUNTS (50 students)
  students: [
    {id:'S01',email:'23bca01@cttewc.edu.in',password:'01012005',name:'Arun Kumar M',roll:'23BCA01',dob:'2005-01-01',batch:'2023-2026',section:'A',phone:'9876501001',address:'12, Gandhi Street, Coimbatore'},
    {id:'S02',email:'23bca02@cttewc.edu.in',password:'15032004',name:'Priya Devi S',roll:'23BCA02',dob:'2004-03-15',batch:'2023-2026',section:'A',phone:'9876501002',address:'34, Anna Nagar, Tiruppur'},
    {id:'S03',email:'23bca03@cttewc.edu.in',password:'22072005',name:'Karthik R',roll:'23BCA03',dob:'2005-07-22',batch:'2023-2026',section:'A',phone:'9876501003',address:'5, Nehru Street, Erode'},
    {id:'S04',email:'23bca04@cttewc.edu.in',password:'10112004',name:'Divya Bharathi K',roll:'23BCA04',dob:'2004-11-10',batch:'2023-2026',section:'A',phone:'9876501004',address:'78, Perur Road, Coimbatore'},
    {id:'S05',email:'23bca05@cttewc.edu.in',password:'03052005',name:'Manikandan S',roll:'23BCA05',dob:'2005-05-03',batch:'2023-2026',section:'A',phone:'9876501005',address:'23, Kaveri Nagar, Salem'},
    {id:'S06',email:'23bca06@cttewc.edu.in',password:'17092004',name:'Lakshmi Priya N',roll:'23BCA06',dob:'2004-09-17',batch:'2023-2026',section:'A',phone:'9876501006',address:'9, Sai Baba Colony, Coimbatore'},
    {id:'S07',email:'23bca07@cttewc.edu.in',password:'28022005',name:'Vijay Anand T',roll:'23BCA07',dob:'2005-02-28',batch:'2023-2026',section:'A',phone:'9876501007',address:'45, KK Nagar, Chennai'},
    {id:'S08',email:'23bca08@cttewc.edu.in',password:'12082004',name:'Sangeetha M',roll:'23BCA08',dob:'2004-08-12',batch:'2023-2026',section:'A',phone:'9876501008',address:'67, Gandhi Park Road, Coimbatore'},
    {id:'S09',email:'23bca09@cttewc.edu.in',password:'06042005',name:'Deepan P',roll:'23BCA09',dob:'2005-04-06',batch:'2023-2026',section:'A',phone:'9876501009',address:'11, Bharathi Nagar, Tiruppur'},
    {id:'S10',email:'23bca10@cttewc.edu.in',password:'25122004',name:'Nithya R',roll:'23BCA10',dob:'2004-12-25',batch:'2023-2026',section:'A',phone:'9876501010',address:'88, Saibaba Colony, Coimbatore'},
    {id:'S11',email:'23bca11@cttewc.edu.in',password:'14062005',name:'Hariharan K',roll:'23BCA11',dob:'2005-06-14',batch:'2023-2026',section:'B',phone:'9876501011',address:'3, Ramnagar, Coimbatore'},
    {id:'S12',email:'23bca12@cttewc.edu.in',password:'30092004',name:'Anitha Devi L',roll:'23BCA12',dob:'2004-09-30',batch:'2023-2026',section:'B',phone:'9876501012',address:'56, Thudiyalur Road, Coimbatore'},
    {id:'S13',email:'23bca13@cttewc.edu.in',password:'07012005',name:'Surya S',roll:'23BCA13',dob:'2005-01-07',batch:'2023-2026',section:'B',phone:'9876501013',address:'22, Ganapathy, Coimbatore'},
    {id:'S14',email:'23bca14@cttewc.edu.in',password:'19052004',name:'Meena K',roll:'23BCA14',dob:'2004-05-19',batch:'2023-2026',section:'B',phone:'9876501014',address:'14, Vinayagar Nagar, Tiruppur'},
    {id:'S15',email:'23bca15@cttewc.edu.in',password:'11032005',name:'Prashanth D',roll:'23BCA15',dob:'2005-03-11',batch:'2023-2026',section:'B',phone:'9876501015',address:'37, Sundarapuram, Coimbatore'},
    {id:'S16',email:'23bca16@cttewc.edu.in',password:'24112004',name:'Kavya P',roll:'23BCA16',dob:'2004-11-24',batch:'2023-2026',section:'B',phone:'9876501016',address:'61, Pappanaickenpalayam, Coimbatore'},
    {id:'S17',email:'23bca17@cttewc.edu.in',password:'02082005',name:'Balaji R',roll:'23BCA17',dob:'2005-08-02',batch:'2023-2026',section:'B',phone:'9876501017',address:'5, Ondipudur, Coimbatore'},
    {id:'S18',email:'23bca18@cttewc.edu.in',password:'13102004',name:'Sowmiya N',roll:'23BCA18',dob:'2004-10-13',batch:'2023-2026',section:'B',phone:'9876501018',address:'29, Vadavalli, Coimbatore'},
    {id:'S19',email:'23bca19@cttewc.edu.in',password:'20042005',name:'Murugesan A',roll:'23BCA19',dob:'2005-04-20',batch:'2023-2026',section:'B',phone:'9876501019',address:'44, Kovaipudur, Coimbatore'},
    {id:'S20',email:'23bca20@cttewc.edu.in',password:'08072004',name:'Janani S',roll:'23BCA20',dob:'2004-07-08',batch:'2023-2026',section:'B',phone:'9876501020',address:'71, Peelamedu, Coimbatore'},
    {id:'S21',email:'23bca21@cttewc.edu.in',password:'16022005',name:'Vignesh K',roll:'23BCA21',dob:'2005-02-16',batch:'2023-2026',section:'A',phone:'9876501021',address:'8, Ramanathapuram, Coimbatore'},
    {id:'S22',email:'23bca22@cttewc.edu.in',password:'27062004',name:'Tamilarasi M',roll:'23BCA22',dob:'2004-06-27',batch:'2023-2026',section:'A',phone:'9876501022',address:'35, Singanallur, Coimbatore'},
    {id:'S23',email:'23bca23@cttewc.edu.in',password:'09092005',name:'Praveen Kumar R',roll:'23BCA23',dob:'2005-09-09',batch:'2023-2026',section:'A',phone:'9876501023',address:'53, Hopes College Road, Coimbatore'},
    {id:'S24',email:'23bca24@cttewc.edu.in',password:'01012004',name:'Keerthana V',roll:'23BCA24',dob:'2004-01-01',batch:'2023-2026',section:'A',phone:'9876501024',address:'17, Goldwins, Coimbatore'},
    {id:'S25',email:'23bca25@cttewc.edu.in',password:'18052005',name:'Dinesh G',roll:'23BCA25',dob:'2005-05-18',batch:'2023-2026',section:'A',phone:'9876501025',address:'42, RS Puram, Coimbatore'},
    {id:'S26',email:'23bca26@cttewc.edu.in',password:'29032004',name:'Padmavathi K',roll:'23BCA26',dob:'2004-03-29',batch:'2023-2026',section:'A',phone:'9876501026',address:'6, Tatabad, Coimbatore'},
    {id:'S27',email:'23bca27@cttewc.edu.in',password:'14112005',name:'Sathish B',roll:'23BCA27',dob:'2005-11-14',batch:'2023-2026',section:'A',phone:'9876501027',address:'58, Gandhipuram, Coimbatore'},
    {id:'S28',email:'23bca28@cttewc.edu.in',password:'05072004',name:'Renuka S',roll:'23BCA28',dob:'2004-07-05',batch:'2023-2026',section:'A',phone:'9876501028',address:'31, Puliakulam, Coimbatore'},
    {id:'S29',email:'23bca29@cttewc.edu.in',password:'22012005',name:'Lokesh P',roll:'23BCA29',dob:'2005-01-22',batch:'2023-2026',section:'A',phone:'9876501029',address:'74, Ukkadam, Coimbatore'},
    {id:'S30',email:'23bca30@cttewc.edu.in',password:'11082004',name:'Nandhini T',roll:'23BCA30',dob:'2004-08-11',batch:'2023-2026',section:'A',phone:'9876501030',address:'19, Podanur, Coimbatore'},
    {id:'S31',email:'23bca31@cttewc.edu.in',password:'03122005',name:'Aravind Kumar S',roll:'23BCA31',dob:'2005-12-03',batch:'2023-2026',section:'B',phone:'9876501031',address:'50, Saravanampatti, Coimbatore'},
    {id:'S32',email:'23bca32@cttewc.edu.in',password:'26042004',name:'Mythili R',roll:'23BCA32',dob:'2004-04-26',batch:'2023-2026',section:'B',phone:'9876501032',address:'13, Kalapatti, Coimbatore'},
    {id:'S33',email:'23bca33@cttewc.edu.in',password:'15092005',name:'Rajesh M',roll:'23BCA33',dob:'2005-09-15',batch:'2023-2026',section:'B',phone:'9876501033',address:'66, Vilankurichi, Coimbatore'},
    {id:'S34',email:'23bca34@cttewc.edu.in',password:'07022004',name:'Umayal V',roll:'23BCA34',dob:'2004-02-07',batch:'2023-2026',section:'B',phone:'9876501034',address:'27, Nanjundapuram, Coimbatore'},
    {id:'S35',email:'23bca35@cttewc.edu.in',password:'20102005',name:'Gokul S',roll:'23BCA35',dob:'2005-10-20',batch:'2023-2026',section:'B',phone:'9876501035',address:'4, Kurichi, Coimbatore'},
    {id:'S36',email:'23bca36@cttewc.edu.in',password:'12062004',name:'Bharathi M',roll:'23BCA36',dob:'2004-06-12',batch:'2023-2026',section:'B',phone:'9876501036',address:'82, Vettaikaranpudur, Coimbatore'},
    {id:'S37',email:'23bca37@cttewc.edu.in',password:'28112005',name:'Senthilkumar R',roll:'23BCA37',dob:'2005-11-28',batch:'2023-2026',section:'B',phone:'9876501037',address:'16, Thondamuthur, Coimbatore'},
    {id:'S38',email:'23bca38@cttewc.edu.in',password:'01032004',name:'Vijayalakshmi P',roll:'23BCA38',dob:'2004-03-01',batch:'2023-2026',section:'B',phone:'9876501038',address:'39, Chettipalayam, Coimbatore'},
    {id:'S39',email:'23bca39@cttewc.edu.in',password:'19072005',name:'Mohan Kumar T',roll:'23BCA39',dob:'2005-07-19',batch:'2023-2026',section:'B',phone:'9876501039',address:'63, Madukkarai, Coimbatore'},
    {id:'S40',email:'23bca40@cttewc.edu.in',password:'06092004',name:'Pooja S',roll:'23BCA40',dob:'2004-09-06',batch:'2023-2026',section:'B',phone:'9876501040',address:'28, Sulur, Coimbatore'},
    {id:'S41',email:'23bca41@cttewc.edu.in',password:'23012005',name:'Tamil Selvan K',roll:'23BCA41',dob:'2005-01-23',batch:'2023-2026',section:'A',phone:'9876501041',address:'55, Kinathukadavu, Coimbatore'},
    {id:'S42',email:'23bca42@cttewc.edu.in',password:'14042004',name:'Ramya Devi N',roll:'23BCA42',dob:'2004-04-14',batch:'2023-2026',section:'A',phone:'9876501042',address:'7, Pollachi Road, Coimbatore'},
    {id:'S43',email:'23bca43@cttewc.edu.in',password:'30082005',name:'Suresh P',roll:'23BCA43',dob:'2005-08-30',batch:'2023-2026',section:'A',phone:'9876501043',address:'47, Anaimalai, Coimbatore'},
    {id:'S44',email:'23bca44@cttewc.edu.in',password:'17122004',name:'Geetha L',roll:'23BCA44',dob:'2004-12-17',batch:'2023-2026',section:'A',phone:'9876501044',address:'21, Kinathukadavu, Coimbatore'},
    {id:'S45',email:'23bca45@cttewc.edu.in',password:'08022005',name:'Arjun Raj M',roll:'23BCA45',dob:'2005-02-08',batch:'2023-2026',section:'A',phone:'9876501045',address:'76, Ettimadai, Coimbatore'},
    {id:'S46',email:'23bca46@cttewc.edu.in',password:'25052004',name:'Priyadharshini K',roll:'23BCA46',dob:'2004-05-25',batch:'2023-2026',section:'A',phone:'9876501046',address:'32, Perur, Coimbatore'},
    {id:'S47',email:'23bca47@cttewc.edu.in',password:'10102005',name:'Ganesh Kumar R',roll:'23BCA47',dob:'2005-10-10',batch:'2023-2026',section:'B',phone:'9876501047',address:'18, Annur, Coimbatore'},
    {id:'S48',email:'23bca48@cttewc.edu.in',password:'02062004',name:'Aishwarya S',roll:'23BCA48',dob:'2004-06-02',batch:'2023-2026',section:'B',phone:'9876501048',address:'59, Mettupalayam, Coimbatore'},
    {id:'S49',email:'23bca49@cttewc.edu.in',password:'16112005',name:'Kiran Raj T',roll:'23BCA49',dob:'2005-11-16',batch:'2023-2026',section:'B',phone:'9876501049',address:'43, Coonoor Road, Nilgiris'},
    {id:'S50',email:'23bca50@cttewc.edu.in',password:'29072004',name:'Thenmozhi P',roll:'23BCA50',dob:'2004-07-29',batch:'2023-2026',section:'B',phone:'9876501050',address:'87, Ooty Road, Coimbatore'},
  ],

  // ATTENDANCE DATA (records)
  attendance: [],

  // FEES DATA
  fees: [],

  // NOTICES
  notices: [
    { id:'N001', title:'Internal Assessment I Timetable', type:'Exam', content:'Internal Assessment I will be held from 15th March to 20th March 2026. Students are requested to prepare well and bring their hall tickets. Subjects covered: Python, Data Structures, DBMS, Computer Networks.', postedBy:'Priya Muthukumar', date:'2026-03-05', important: true },
    { id:'N002', title:'Fee Payment Deadline – Second Semester', type:'Fee', content:'Second semester fee payment deadline is 31st March 2026. Students who do not pay before the deadline will be charged a fine of ₹500. Please pay at the college accounts office or online portal.', postedBy:'Priya Muthukumar', date:'2026-02-28', important: true },
    { id:'N003', title:'BCA Department Cultural Event 2026', type:'Event', content:'The BCA Department Annual Cultural Event is scheduled on April 5th 2026. All students are invited to participate. Registration forms are available at the department office. Last date for registration: March 25, 2026.', postedBy:'Kavitha Sundar', date:'2026-03-01', important: false },
    { id:'N004', title:'Guest Lecture on Artificial Intelligence', type:'General', content:'A guest lecture on Artificial Intelligence and Machine Learning will be conducted on March 18, 2026 at 10:00 AM in the seminar hall. Speaker: Dr. R. Chandrasekaran, Professor, PSG College of Technology. Attendance is mandatory.', postedBy:'Ravi Kumar', date:'2026-03-08', important: false },
    { id:'N005', title:'Holiday Notice – College Annual Day', type:'Holiday', content:'College will remain closed on March 14, 2026 for the Annual Day celebrations. Students are requested to attend the function held at 4:00 PM. This is not included in the working days calculation.', postedBy:'Priya Muthukumar', date:'2026-03-07', important: false },
  ],

  // STUDY MATERIALS
  materials: [
    { id:'M001', title:'Unit 1 – Introduction to Python', subject:'Python Programming', topic:'Python Basics, Variables, Data Types', desc:'Complete notes for Unit 1 covering basics of Python programming language', uploadedBy:'Priya Muthukumar', date:'2026-02-10', fileType:'pdf', fileName:'python_unit1.pdf' },
    { id:'M002', title:'Unit 2 – Control Structures', subject:'Python Programming', topic:'If-else, Loops, Break, Continue', desc:'Detailed notes on control flow in Python with examples', uploadedBy:'Priya Muthukumar', date:'2026-02-20', fileType:'pdf', fileName:'python_unit2.pdf' },
    { id:'M003', title:'Unit 3 – Functions and Recursion', subject:'Python Programming', topic:'Functions, Lambda, Recursion', desc:'Notes on defining and calling functions, lambda expressions, and recursion', uploadedBy:'Selvi Rajendran', date:'2026-03-01', fileType:'pdf', fileName:'python_unit3.pdf' },
    { id:'M004', title:'Arrays and Linked Lists', subject:'Data Structures', topic:'Arrays, Singly & Doubly Linked List', desc:'Comprehensive notes on arrays and linked list operations', uploadedBy:'Priya Muthukumar', date:'2026-02-15', fileType:'pdf', fileName:'ds_unit1.pdf' },
    { id:'M005', title:'Stack and Queue Operations', subject:'Data Structures', topic:'Stack, Queue, Priority Queue', desc:'Stack and Queue implementation with diagrams', uploadedBy:'Priya Muthukumar', date:'2026-02-25', fileType:'pdf', fileName:'ds_unit2.pdf' },
    { id:'M006', title:'Introduction to DBMS', subject:'DBMS', topic:'Database Concepts, ER Model', desc:'Unit 1 notes – Introduction, ER diagrams, Keys and Constraints', uploadedBy:'Ravi Kumar', date:'2026-02-12', fileType:'pdf', fileName:'dbms_unit1.pdf' },
    { id:'M007', title:'SQL Commands – DDL & DML', subject:'DBMS', topic:'CREATE, INSERT, UPDATE, DELETE, SELECT', desc:'All SQL commands with syntax and examples', uploadedBy:'Ravi Kumar', date:'2026-03-03', fileType:'pdf', fileName:'dbms_sql.pdf' },
    { id:'M008', title:'HTML & CSS Fundamentals', subject:'Web Technology', topic:'HTML Tags, CSS Styling', desc:'Beginner to intermediate notes on HTML and CSS', uploadedBy:'Kavitha Sundar', date:'2026-02-18', fileType:'pdf', fileName:'web_unit1.pdf' },
    { id:'M009', title:'Computer Networks – OSI Model', subject:'Computer Networks', topic:'OSI Layers, TCP/IP', desc:'OSI 7 layer model explained with diagrams', uploadedBy:'Ravi Kumar', date:'2026-02-22', fileType:'pdf', fileName:'cn_osi.pdf' },
    { id:'M010', title:'OS – Process Management', subject:'Operating Systems', topic:'Processes, Threads, Scheduling', desc:'Process lifecycle, states, and CPU scheduling algorithms', uploadedBy:'Murugan Pandian', date:'2026-03-05', fileType:'pdf', fileName:'os_process.pdf' },
  ],

  // FEES STRUCTURE
  feeStructure: [
    { id:'FEE001', semester:'Semester II (2025-26)', tuitionFee:12000, labFee:3000, examFee:800, otherFee:500, startDate:'2025-12-01', deadline:'2026-03-31', fine:500 },
  ],

  // COLLEGE MAIL
  collegeMail: [
    { id:'CM001', from:'admin@cttewc.edu.in', subject:'Student ID Card Distribution', body:'Dear Students, Your new ID cards are ready for collection at the administrative office between 9 AM to 4 PM on all working days. Please bring your previous ID card for exchange.', date:'2026-03-05', category:'Administrative' },
    { id:'CM002', from:'exam@cttewc.edu.in', subject:'Internal Assessment Hall Ticket', body:'Hall tickets for Internal Assessment I are available for download from the student portal. Physical copies will also be distributed in class. Any discrepancies must be reported to the exam cell.', date:'2026-03-06', category:'Examination' },
    { id:'CM003', from:'placement@cttewc.edu.in', subject:'Campus Placement Drive – TCS', body:'TCS is visiting our campus for placement on April 10, 2026. Eligible criteria: BCA final year students with 60% aggregate or above. Register at the placement cell before March 31.', date:'2026-03-07', category:'Placement' },
    { id:'CM004', from:'library@cttewc.edu.in', subject:'Library Book Return Reminder', body:'All borrowed books must be returned by March 20, 2026. Fine of ₹2 per day will be charged after the due date. Please ensure timely return to avoid inconvenience.', date:'2026-03-08', category:'Library' },
    { id:'CM005', from:'sports@cttewc.edu.in', subject:'Inter-Collegiate Sports Meet Registration', body:'Students interested in participating in the Inter-Collegiate Sports Meet on April 20, 2026 should register at the sports department by March 30. Events: Cricket, Volleyball, Badminton, Chess, Athletics.', date:'2026-03-09', category:'Sports' },
  ],
};

// ===== GENERATE INITIAL ATTENDANCE DATA =====
(function generateAttendance() {
  const subjects = ['Python Programming','Data Structures','DBMS','Computer Networks','Web Technology'];
  const dates = [];
  for (let d = 1; d <= 28; d++) {
    dates.push(`2026-02-${String(d).padStart(2,'0')}`);
  }
  for (let d = 1; d <= 9; d++) {
    dates.push(`2026-03-${String(d).padStart(2,'0')}`);
  }
  const workDates = dates.filter((d,i) => {
    const day = new Date(d).getDay();
    return day !== 0 && day !== 6;
  });

  DB.students.forEach(student => {
    subjects.forEach(subject => {
      workDates.slice(0, 22).forEach((date, idx) => {
        // Make some students have low attendance
        let presentProb = 0.85;
        if (['S07','S12','S19','S23','S31','S38'].includes(student.id)) presentProb = 0.55;
        if (['S04','S16','S28'].includes(student.id)) presentProb = 0.70;
        DB.attendance.push({
          studentId: student.id,
          subject, date,
          status: Math.random() < presentProb ? 'Present' : 'Absent',
          hour: String(Math.floor(Math.random() * 6) + 1),
          markedBy: 'F001'
        });
      });
    });
  });
})();

// ===== GENERATE FEE PAYMENT DATA =====
(function generateFees() {
  const now = new Date();
  DB.students.forEach(student => {
    const fee = DB.feeStructure[0];
    const totalFee = fee.tuitionFee + fee.labFee + fee.examFee + fee.otherFee;
    const deadline = new Date(fee.deadline);
    const isPaid = ['S01','S02','S03','S05','S06','S08','S09','S10','S11','S13','S14','S15','S17','S18','S20','S21','S22','S24','S25','S26','S27','S29','S30','S32','S33','S34','S35','S36','S37','S39','S40','S41','S42','S43','S44','S45','S46','S47','S48'].includes(student.id);
    const isOverdue = now > deadline && !isPaid;
    DB.fees.push({
      studentId: student.id,
      semester: fee.semester,
      tuitionFee: fee.tuitionFee,
      labFee: fee.labFee,
      examFee: fee.examFee,
      otherFee: fee.otherFee,
      totalFee,
      paid: isPaid,
      paidDate: isPaid ? '2026-02-15' : null,
      fine: isOverdue ? fee.fine : 0,
      deadline: fee.deadline,
      startDate: fee.startDate,
    });
  });
})();

// =========================================================
//  APP STATE
// =========================================================
let currentUser = null;
let currentRole = null;
let attendanceMarkData = {};

// =========================================================
//  NAVIGATION & PAGE MANAGEMENT
// =========================================================
function showPage(pageId) {
  ['loginPage','studentRegisterPage','facultyRegisterPage','appContainer'].forEach(id => {
    document.getElementById(id).classList.add('hidden');
  });
  document.getElementById(pageId).classList.remove('hidden');
}

function showSection(sectionId) {
  document.querySelectorAll('[id^="sec-"]').forEach(el => el.classList.add('hidden'));
  const el = document.getElementById('sec-' + sectionId);
  if (el) el.classList.remove('hidden');

  document.querySelectorAll('.nav-item').forEach(item => item.classList.remove('active'));
  const navItem = document.querySelector(`[data-section="${sectionId}"]`);
  if (navItem) navItem.classList.add('active');

  updateTopbarTitle(sectionId);

  // Render dynamic content
  if (currentRole === 'student') renderStudentSection(sectionId);
  else if (currentRole === 'faculty') renderFacultySection(sectionId);
}

function navTo(section) { showSection(section); }

function updateTopbarTitle(sectionId) {
  const titles = {
    'student-dashboard': ['Dashboard','Welcome to DeptMate'],
    'student-attendance': ['My Attendance','Subject-wise attendance record'],
    'student-fees': ['Fee Details','Payment status and history'],
    'student-notices': ['Notices','Department announcements'],
    'student-materials': ['Study Materials','Notes from faculty'],
    'student-mail': ['College Mail','Important emails'],
    'student-profile': ['My Profile','Personal information'],
    'faculty-dashboard': ['Faculty Dashboard','Manage your classes'],
    'fac-attendance': ['Mark Attendance','Record student attendance'],
    'fac-view-attendance': ['Attendance Report','Student-wise report'],
    'fac-materials': ['Study Materials','Upload notes and resources'],
    'fac-notices': ['Notices','Post announcements'],
    'fac-profile': ['My Profile','Faculty information'],
  };
  const [title, subtitle] = titles[sectionId] || ['DeptMate', ''];
  document.getElementById('pageTitle').textContent = title;
  document.getElementById('pageSubtitle').textContent = subtitle;
}

// =========================================================
//  AUTH
// =========================================================
function handleLogin() {
  const email = document.getElementById('loginEmail').value.trim().toLowerCase();
  const password = document.getElementById('loginPassword').value.trim();
  const errEl = document.getElementById('loginError');

  if (!email || !password) {
    errEl.textContent = 'Please enter your email and password.';
    errEl.classList.remove('hidden');
    return;
  }

  // Check faculty
  const faculty = DB.faculty.find(f => f.email.toLowerCase() === email && f.password === password);
  if (faculty) {
    currentUser = faculty;
    currentRole = 'faculty';
    errEl.classList.add('hidden');
    initApp();
    return;
  }

  // Check student
  const student = DB.students.find(s => s.email.toLowerCase() === email && s.password === password);
  if (student) {
    currentUser = student;
    currentRole = 'student';
    errEl.classList.add('hidden');
    initApp();
    return;
  }

  errEl.textContent = 'Invalid email or password. Please try again.';
  errEl.classList.remove('hidden');
}

function logout() {
  currentUser = null;
  currentRole = null;
  document.getElementById('loginEmail').value = '';
  document.getElementById('loginPassword').value = '';
  document.getElementById('loginError').classList.add('hidden');
  showPage('loginPage');
}

function registerStudent() {
  const firstName = document.getElementById('sFirstName').value.trim();
  const lastName = document.getElementById('sLastName').value.trim();
  const roll = document.getElementById('sRoll').value.trim();
  const email = document.getElementById('sEmail').value.trim().toLowerCase();
  const dob = document.getElementById('sDob').value;
  const batch = document.getElementById('sBatch').value;
  const section = document.getElementById('sSection').value;
  const errEl = document.getElementById('sRegError');
  const sucEl = document.getElementById('sRegSuccess');

  if (!firstName || !lastName || !roll || !email || !dob) {
    errEl.textContent = 'Please fill all required fields.'; errEl.classList.remove('hidden'); return;
  }
  if (!email.endsWith('@cttewc.edu.in')) {
    errEl.textContent = 'Email must be a college email (@cttewc.edu.in).'; errEl.classList.remove('hidden'); return;
  }
  if (DB.students.find(s => s.email === email)) {
    errEl.textContent = 'This email is already registered.'; errEl.classList.remove('hidden'); return;
  }

  const password = dob.replace(/-/g,'').slice(4,6) + dob.replace(/-/g,'').slice(6,8) + dob.replace(/-/g,'').slice(0,4);
  const dobFormatted = dob.split('-').reverse().join('');
  const id = 'S' + String(DB.students.length + 1).padStart(2,'0');
  DB.students.push({ id, email, password: dobFormatted, name: firstName + ' ' + lastName, roll, dob, batch, section, phone:'', address:'' });

  errEl.classList.add('hidden');
  sucEl.textContent = `Account created! Your email: ${email}, Password: ${dobFormatted} (your DOB as DDMMYYYY). You can now log in.`;
  sucEl.classList.remove('hidden');
  setTimeout(() => { showPage('loginPage'); sucEl.classList.add('hidden'); }, 4000);
}

function registerFaculty() {
  const firstName = document.getElementById('fFirstName').value.trim();
  const lastName = document.getElementById('fLastName').value.trim();
  const staffId = document.getElementById('fStaffId').value.trim();
  const email = document.getElementById('fEmail').value.trim().toLowerCase();
  const dob = document.getElementById('fDob').value;
  const subjects = document.getElementById('fSubjects').value.trim();
  const designation = document.getElementById('fDesignation').value;
  const errEl = document.getElementById('fRegError');
  const sucEl = document.getElementById('fRegSuccess');

  if (!firstName || !lastName || !staffId || !email || !dob) {
    errEl.textContent = 'Please fill all required fields.'; errEl.classList.remove('hidden'); return;
  }
  if (!email.endsWith('@cttewc.edu.in')) {
    errEl.textContent = 'Email must be a college email (@cttewc.edu.in).'; errEl.classList.remove('hidden'); return;
  }
  if (DB.faculty.find(f => f.email === email)) {
    errEl.textContent = 'This email is already registered.'; errEl.classList.remove('hidden'); return;
  }

  const dobFormatted = dob.split('-').reverse().join('');
  const id = 'F' + String(DB.faculty.length + 1).padStart(3,'0');
  DB.faculty.push({ id, email, password: dobFormatted.slice(0,2)+dobFormatted.slice(2,4)+dobFormatted.slice(4), name: firstName + ' ' + lastName, staffId, designation, subjects, dob });

  errEl.classList.add('hidden');
  sucEl.textContent = `Faculty account created! Email: ${email}, Password: ${dobFormatted} (DOB as DDMMYYYY). You can now log in.`;
  sucEl.classList.remove('hidden');
  setTimeout(() => { showPage('loginPage'); sucEl.classList.add('hidden'); }, 4000);
}

// =========================================================
//  APP INIT
// =========================================================
function initApp() {
  showPage('appContainer');
  document.getElementById('sidebarName').textContent = currentUser.name;
  document.getElementById('sidebarRole').textContent = currentRole === 'student' ? 'Student – ' + currentUser.roll : (currentUser.designation || 'Faculty');
  document.getElementById('sidebarAvatar').textContent = currentUser.name.charAt(0).toUpperCase();
  buildSidebar();

  if (currentRole === 'student') {
    showSection('student-dashboard');
    checkStudentAlerts();
  } else {
    showSection('faculty-dashboard');
    renderFacultySection('faculty-dashboard');
  }

  document.getElementById('topbarDate').textContent = new Date().toLocaleDateString('en-IN', {weekday:'short', year:'numeric', month:'short', day:'numeric'});
  document.getElementById('attDate').value = new Date().toISOString().split('T')[0];
  renderAttendanceMarkList();
}

function buildSidebar() {
  const nav = document.getElementById('sidebarNav');
  let html = '';
  if (currentRole === 'student') {
    html = `
      <div class="nav-section-title">Main</div>
      <div class="nav-item" data-section="student-dashboard" onclick="showSection('student-dashboard')"><i class="fas fa-th-large"></i> Dashboard</div>
      <div class="nav-section-title">Academics</div>
      <div class="nav-item" data-section="student-attendance" onclick="showSection('student-attendance')"><i class="fas fa-calendar-check"></i> My Attendance</div>
      <div class="nav-item" data-section="student-materials" onclick="showSection('student-materials')"><i class="fas fa-book-open"></i> Study Materials</div>
      <div class="nav-section-title">Financial</div>
      <div class="nav-item" data-section="student-fees" onclick="showSection('student-fees')"><i class="fas fa-rupee-sign"></i> Fee Details</div>
      <div class="nav-section-title">Communication</div>
      <div class="nav-item" data-section="student-notices" onclick="showSection('student-notices')"><i class="fas fa-bullhorn"></i> Notices</div>
      <div class="nav-item" data-section="student-mail" onclick="showSection('student-mail')"><i class="fas fa-envelope"></i> College Mail</div>
      <div class="nav-section-title">Account</div>
      <div class="nav-item" data-section="student-profile" onclick="showSection('student-profile')"><i class="fas fa-user"></i> My Profile</div>
    `;
  } else {
    html = `
      <div class="nav-section-title">Main</div>
      <div class="nav-item" data-section="faculty-dashboard" onclick="showSection('faculty-dashboard')"><i class="fas fa-th-large"></i> Dashboard</div>
      <div class="nav-section-title">Attendance</div>
      <div class="nav-item" data-section="fac-attendance" onclick="showSection('fac-attendance')"><i class="fas fa-calendar-check"></i> Mark Attendance</div>
      <div class="nav-item" data-section="fac-view-attendance" onclick="showSection('fac-view-attendance');renderAttendanceReport()"><i class="fas fa-chart-bar"></i> View Reports</div>
      <div class="nav-section-title">Content</div>
      <div class="nav-item" data-section="fac-materials" onclick="showSection('fac-materials');renderFacMaterials()"><i class="fas fa-upload"></i> Upload Materials</div>
      <div class="nav-item" data-section="fac-notices" onclick="showSection('fac-notices');renderFacNotices()"><i class="fas fa-bullhorn"></i> Post Notices</div>
      <div class="nav-section-title">Account</div>
      <div class="nav-item" data-section="fac-profile" onclick="showSection('fac-profile')"><i class="fas fa-user"></i> My Profile</div>
    `;
  }
  nav.innerHTML = html;
}

// =========================================================
//  UTILITY FUNCTIONS
// =========================================================
function getAttPct(studentId, subject) {
  let recs = DB.attendance.filter(a => a.studentId === studentId);
  if (subject && subject !== 'all') recs = recs.filter(a => a.subject === subject);
  if (!recs.length) return 0;
  const present = recs.filter(a => a.status === 'Present').length;
  return Math.round((present / recs.length) * 100);
}

function pctClass(pct) {
  if (pct >= 75) return 'good';
  if (pct >= 60) return 'warning';
  return 'danger';
}

function pctTextClass(pct) {
  if (pct >= 75) return 'pct-good';
  if (pct >= 60) return 'pct-warning';
  return 'pct-danger';
}

function showPopup(type, title, message, duration = 5000) {
  const container = document.getElementById('popupContainer');
  const id = 'popup_' + Date.now();
  const icons = { warning: 'fa-exclamation-triangle', danger: 'fa-times-circle', success: 'fa-check-circle', info: 'fa-info-circle' };
  const div = document.createElement('div');
  div.id = id;
  div.className = 'popup-alert';
  div.innerHTML = `
    <div class="popup-icon ${type}"><i class="fas ${icons[type] || 'fa-info-circle'}"></i></div>
    <div class="popup-content">
      <div class="popup-title">${title}</div>
      <div class="popup-message">${message}</div>
    </div>
    <div class="popup-close" onclick="document.getElementById('${id}').remove()"><i class="fas fa-times"></i></div>
  `;
  container.appendChild(div);
  if (duration) setTimeout(() => { if (document.getElementById(id)) document.getElementById(id).remove(); }, duration);
}

function toggleNotifications() {
  if (currentRole === 'student') {
    const pct = getAttPct(currentUser.id, null);
    if (pct < 75) showPopup('danger', 'Low Attendance', `Your attendance is ${pct}%. Please maintain above 75%.`);
    else showPopup('success', 'Good Attendance', `Your overall attendance is ${pct}%. Keep it up!`);
  }
}

function checkStudentAlerts() {
  const pct = getAttPct(currentUser.id, null);
  const fee = DB.fees.find(f => f.studentId === currentUser.id);
  const deadline = new Date(DB.feeStructure[0].deadline);
  const now = new Date();
  const daysToDeadline = Math.ceil((deadline - now) / (1000*60*60*24));

  setTimeout(() => {
    if (pct < 75) showPopup('danger', 'Low Attendance Alert', `Your attendance is ${pct}%. Please maintain above 75%.`, 8000);
    if (fee && !fee.paid && daysToDeadline <= 15 && daysToDeadline > 0) showPopup('warning', 'Fee Deadline Coming', `Fee deadline is on ${deadline.toLocaleDateString('en-IN')} – ${daysToDeadline} days remaining.`, 8000);
    if (fee && !fee.paid && daysToDeadline <= 0) showPopup('danger', 'Fee Overdue', `Your fee payment is overdue! A fine of ₹${fee.fine || 500} has been added.`, 8000);
  }, 1500);
}

// =========================================================
//  STUDENT SECTIONS RENDER
// =========================================================
function renderStudentSection(sectionId) {
  if (sectionId === 'student-dashboard') renderStudentDashboard();
  else if (sectionId === 'student-attendance') renderStudentAttendance();
  else if (sectionId === 'student-fees') renderStudentFees();
  else if (sectionId === 'student-notices') renderStudentNotices();
  else if (sectionId === 'student-materials') renderStudentMaterials();
  else if (sectionId === 'student-mail') renderStudentMail();
  else if (sectionId === 'student-profile') renderStudentProfile();
}

function renderStudentDashboard() {
  const student = currentUser;
  const pct = getAttPct(student.id, null);
  document.getElementById('stdAttPct').textContent = pct + '%';
  document.getElementById('stdAttPct').className = 'stat-value ' + (pct < 75 ? 'pct-danger' : 'pct-good');

  const fee = DB.fees.find(f => f.studentId === student.id);
  document.getElementById('stdFeeStatus').textContent = fee?.paid ? 'Paid ✓' : (fee?.fine > 0 ? 'Fine Added' : 'Pending');
  document.getElementById('stdMaterialCount').textContent = DB.materials.length;
  document.getElementById('stdNoticeCount').textContent = DB.notices.length;

  // Recent attendance
  const recent = DB.attendance.filter(a => a.studentId === student.id).slice(-7);
  let attHtml = '';
  if (recent.length === 0) attHtml = '<div class="empty-state"><i class="fas fa-calendar"></i><p>No attendance records yet</p></div>';
  else recent.forEach(r => {
    attHtml += `<div style="display:flex;align-items:center;justify-content:space-between;padding:10px 0;border-bottom:1px solid #f1f5f9;">
      <div><div style="font-size:13px;font-weight:600;color:var(--text)">${r.subject}</div><div style="font-size:11px;color:var(--text-muted)">${r.date} • Hour ${r.hour}</div></div>
      <span class="badge ${r.status==='Present'?'badge-success':'badge-danger'}">${r.status}</span>
    </div>`;
  });
  document.getElementById('stdRecentAttendance').innerHTML = attHtml;

  // Deadlines
  const deadline = new Date(DB.feeStructure[0].deadline);
  const now = new Date();
  const days = Math.ceil((deadline - now)/(1000*60*60*24));
  let deadlineHtml = `<div style="padding:14px;background:${days<=0?'var(--danger-light)':days<=15?'var(--warning-light)':'var(--success-light)'};border-radius:8px;margin-bottom:12px;">
    <div style="font-size:13px;font-weight:700;color:${days<=0?'var(--danger)':days<=15?'var(--warning)':'var(--success)'}">
      <i class="fas fa-${days<=0?'exclamation-circle':days<=15?'clock':'check-circle'}"></i> 
      Semester Fee Deadline
    </div>
    <div style="font-size:12px;color:var(--text-muted);margin-top:4px">${deadline.toLocaleDateString('en-IN')} – ${days<=0?'Overdue':days+' days left'}</div>
  </div>
  <div style="padding:14px;background:var(--primary-light);border-radius:8px">
    <div style="font-size:13px;font-weight:700;color:var(--primary)"><i class="fas fa-calendar-alt"></i> Internal Assessment I</div>
    <div style="font-size:12px;color:var(--text-muted);margin-top:4px">March 15–20, 2026</div>
  </div>`;
  document.getElementById('stdDeadlines').innerHTML = deadlineHtml;
}

function renderStudentAttendance() {
  const student = currentUser;
  const subjects = ['Python Programming','Data Structures','DBMS','Computer Networks','Web Technology','Operating Systems','Software Engineering'];
  const overall = getAttPct(student.id, null);
  let html = `<div style="background:white;border-radius:var(--radius);border:1px solid var(--border);padding:20px;margin-bottom:20px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px;">
      <div>
        <div style="font-size:13px;font-weight:600;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px">Overall Attendance</div>
        <div style="font-size:36px;font-weight:800;letter-spacing:-1px;" class="${pctTextClass(overall)}">${overall}%</div>
        ${overall < 75 ? '<div class="badge badge-danger"><i class="fas fa-exclamation-circle"></i> Below 75% – Risk of Detention</div>' : '<div class="badge badge-success"><i class="fas fa-check-circle"></i> Good Standing</div>'}
      </div>
      <div style="font-size:13px;color:var(--text-muted)">
        <i class="fas fa-info-circle"></i> Minimum required: <strong>75%</strong>
      </div>
    </div>
  </div>`;

  html += '<div class="card"><div class="table-wrapper"><table><thead><tr><th>Subject</th><th>Total Classes</th><th>Present</th><th>Absent</th><th>Percentage</th><th>Status</th></tr></thead><tbody>';
  subjects.forEach(subject => {
    const recs = DB.attendance.filter(a => a.studentId === student.id && a.subject === subject);
    if (!recs.length) return;
    const present = recs.filter(a => a.status === 'Present').length;
    const absent = recs.length - present;
    const pct = Math.round((present/recs.length)*100);
    html += `<tr>
      <td><strong>${subject}</strong></td>
      <td>${recs.length}</td>
      <td><span style="color:var(--success);font-weight:600">${present}</span></td>
      <td><span style="color:var(--danger);font-weight:600">${absent}</span></td>
      <td>
        <div style="display:flex;align-items:center;gap:8px;min-width:120px">
          <div class="progress-bar" style="flex:1"><div class="progress-fill ${pctClass(pct)}" style="width:${pct}%"></div></div>
          <span class="font-bold ${pctTextClass(pct)}">${pct}%</span>
        </div>
      </td>
      <td><span class="badge ${pct>=75?'badge-success':pct>=60?'badge-warning':'badge-danger'}">${pct>=75?'Good':pct>=60?'Average':'Low'}</span></td>
    </tr>`;
  });
  html += '</tbody></table></div></div>';

  // Recent records
  html += '<div class="card" style="margin-top:20px"><div class="card-header"><div class="card-title">Recent Attendance Records</div></div><div class="table-wrapper"><table><thead><tr><th>Date</th><th>Subject</th><th>Hour</th><th>Status</th></tr></thead><tbody>';
  const recent = DB.attendance.filter(a => a.studentId === student.id).slice(-30).reverse();
  recent.forEach(r => {
    html += `<tr><td>${r.date}</td><td>${r.subject}</td><td>Hour ${r.hour}</td><td><span class="badge ${r.status==='Present'?'badge-success':'badge-danger'}">${r.status}</span></td></tr>`;
  });
  html += '</tbody></table></div></div>';

  document.getElementById('stdAttendanceContent').innerHTML = html;
}

function renderStudentFees() {
  const fee = DB.fees.find(f => f.studentId === currentUser.id);
  if (!fee) { document.getElementById('stdFeesContent').innerHTML = '<div class="empty-state"><i class="fas fa-rupee-sign"></i><p>No fee records found.</p></div>'; return; }
  const total = fee.totalFee + fee.fine;
  const deadline = new Date(fee.deadline);
  const now = new Date();
  const days = Math.ceil((deadline - now)/(1000*60*60*24));

  let html = '';
  if (!fee.paid && days <= 15 && days > 0) html += `<div class="alert alert-warning"><i class="fas fa-clock"></i> <strong>Deadline Approaching!</strong> Fee payment deadline is ${deadline.toLocaleDateString('en-IN')} – ${days} days remaining.</div>`;
  if (!fee.paid && days <= 0) html += `<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <strong>Deadline Passed!</strong> A fine of ₹${fee.fine} has been added to your fee.</div>`;
  if (fee.paid) html += `<div class="alert alert-success"><i class="fas fa-check-circle"></i> <strong>Fee Paid!</strong> Your payment was confirmed on ${fee.paidDate}. Thank you!</div>`;

  html += `<div class="grid-2">
    <div class="card">
      <div class="card-header"><div class="card-title">Fee Summary</div><div class="card-subtitle">${fee.semester}</div></div>
      <div class="card-body">
        <table style="width:100%">
          <tr><td style="padding:10px 0;color:var(--text-muted);border-bottom:1px solid #f1f5f9">Tuition Fee</td><td style="padding:10px 0;text-align:right;font-weight:600;border-bottom:1px solid #f1f5f9">₹${fee.tuitionFee.toLocaleString('en-IN')}</td></tr>
          <tr><td style="padding:10px 0;color:var(--text-muted);border-bottom:1px solid #f1f5f9">Lab Fee</td><td style="padding:10px 0;text-align:right;font-weight:600;border-bottom:1px solid #f1f5f9">₹${fee.labFee.toLocaleString('en-IN')}</td></tr>
          <tr><td style="padding:10px 0;color:var(--text-muted);border-bottom:1px solid #f1f5f9">Examination Fee</td><td style="padding:10px 0;text-align:right;font-weight:600;border-bottom:1px solid #f1f5f9">₹${fee.examFee.toLocaleString('en-IN')}</td></tr>
          <tr><td style="padding:10px 0;color:var(--text-muted);border-bottom:1px solid #f1f5f9">Other Charges</td><td style="padding:10px 0;text-align:right;font-weight:600;border-bottom:1px solid #f1f5f9">₹${fee.otherFee.toLocaleString('en-IN')}</td></tr>
          ${fee.fine > 0 ? `<tr><td style="padding:10px 0;color:var(--danger);border-bottom:1px solid #f1f5f9"><strong>Late Fine</strong></td><td style="padding:10px 0;text-align:right;font-weight:700;color:var(--danger);border-bottom:1px solid #f1f5f9">+ ₹${fee.fine.toLocaleString('en-IN')}</td></tr>` : ''}
          <tr><td style="padding:12px 0;font-weight:700;font-size:15px">Total Amount</td><td style="padding:12px 0;text-align:right;font-weight:800;font-size:18px">₹${total.toLocaleString('en-IN')}</td></tr>
        </table>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><div class="card-title">Payment Status</div></div>
      <div class="card-body">
        <div style="text-align:center;padding:20px 0">
          <div style="width:80px;height:80px;border-radius:50%;background:${fee.paid?'var(--success-light)':'var(--danger-light)'};display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:36px;color:${fee.paid?'var(--success)':'var(--danger)'}">
            <i class="fas fa-${fee.paid?'check-circle':'times-circle'}"></i>
          </div>
          <div style="font-size:20px;font-weight:800;color:${fee.paid?'var(--success)':'var(--danger)'}">${fee.paid?'PAID':'UNPAID'}</div>
          ${fee.paid ? `<div style="font-size:13px;color:var(--text-muted);margin-top:8px">Paid on ${fee.paidDate}</div>` : `<div style="font-size:13px;color:var(--text-muted);margin-top:8px">Due: ${deadline.toLocaleDateString('en-IN')}</div>`}
        </div>
        <div style="background:var(--bg);border-radius:8px;padding:14px;margin-top:16px">
          <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px">Fee Period</div>
          <div style="font-size:13px;font-weight:600">${fee.semester}</div>
          <div style="font-size:12px;color:var(--text-muted);margin-top:8px">Start: ${fee.startDate} &nbsp; | &nbsp; Deadline: ${fee.deadline}</div>
        </div>
        ${!fee.paid ? `<button class="btn btn-primary btn-block mt-3" onclick="markFeePaid()"><i class="fas fa-credit-card"></i> Pay Now – ₹${total.toLocaleString('en-IN')}</button>` : ''}
      </div>
    </div>
  </div>`;

  document.getElementById('stdFeesContent').innerHTML = html;
}

function markFeePaid() {
  const fee = DB.fees.find(f => f.studentId === currentUser.id);
  if (fee) { fee.paid = true; fee.paidDate = new Date().toLocaleDateString('en-IN'); }
  showPopup('success', 'Payment Successful', 'Your fee has been paid successfully!');
  renderStudentFees();
}

function renderStudentNotices() {
  let html = '';
  DB.notices.slice().reverse().forEach(n => {
    const typeColors = { General:'badge-secondary', Exam:'badge-primary', Fee:'badge-warning', Event:'badge-success', Holiday:'badge-primary', Urgent:'badge-danger' };
    html += `<div class="notice-item ${n.important?'border-danger':''}">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap">
        <div class="notice-title">${n.title}</div>
        <span class="badge ${typeColors[n.type]||'badge-secondary'}">${n.type}</span>
      </div>
      <div class="notice-body">${n.content}</div>
      <div class="notice-meta"><i class="fas fa-user-tie"></i> ${n.postedBy} &nbsp;•&nbsp; <i class="fas fa-calendar"></i> ${n.date}</div>
    </div>`;
  });
  if (!DB.notices.length) html = '<div class="empty-state"><i class="fas fa-bullhorn"></i><p>No notices yet.</p></div>';
  document.getElementById('stdNoticesContent').innerHTML = html;
}

function renderStudentMaterials() {
  const subjects = [...new Set(DB.materials.map(m => m.subject))];
  const fileIcons = { pdf:'fa-file-pdf', doc:'fa-file-word', ppt:'fa-file-powerpoint', jpg:'fa-file-image', png:'fa-file-image' };
  const fileColors = { pdf:'#ef4444', doc:'#2563eb', ppt:'#d97706', jpg:'#7c3aed', png:'#7c3aed' };
  let html = `<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:20px" id="subjectFilterBtns">
    <button class="btn btn-primary btn-sm" onclick="filterMaterials('all',this)">All</button>
    ${subjects.map(s => `<button class="btn btn-outline btn-sm" onclick="filterMaterials('${s}',this)">${s}</button>`).join('')}
  </div>
  <div id="materialsGrid" style="display:flex;flex-direction:column;gap:12px">`;

  DB.materials.forEach(m => {
  const isUrl = m.fileType === 'url';
const icon = isUrl ? 'fa-link' : (fileIcons[m.fileType] || 'fa-file');
const color = isUrl ? '#0ea5e9' : (fileColors[m.fileType] || 'var(--primary)');
const titleHtml = isUrl
  ? `<a href="${m.url}" target="_blank" style="color:var(--primary);text-decoration:underline">${m.title}</a>`
  : m.title;

html += `<div class="material-card" style="margin-bottom:12px">
  <div class="material-icon" style="background:${color}20;color:${color}"><i class="fas ${icon}"></i></div>
  <div class="material-info">
    <div class="material-title">${titleHtml}</div>
        <div class="material-subject"><span class="chip chip-subject">${m.subject}</span></div>
        <div style="font-size:13px;color:var(--text-muted);margin-top:4px"><strong>Topic:</strong> ${m.topic}</div>
        ${m.desc ? `<div class="material-desc">${m.desc}</div>` : ''}
        <div class="material-meta"><i class="fas fa-user-tie"></i> ${m.uploadedBy} &nbsp;•&nbsp; <i class="fas fa-calendar"></i> ${m.date}</div>
      </div>
      <button class="btn btn-outline btn-sm" style="flex-shrink:0" onclick="showPopup('info','Download','${m.fileName} – File download would work with a backend server.')">
        <i class="fas fa-download"></i>
      </button>
    </div>`;
  });
  html += '</div>';
  document.getElementById('stdMaterialsContent').innerHTML = html;
}

function filterMaterials(subject, btn) {
  document.querySelectorAll('#subjectFilterBtns button').forEach(b => { b.classList.remove('btn-primary'); b.classList.add('btn-outline'); });
  btn.classList.add('btn-primary'); btn.classList.remove('btn-outline');
  document.querySelectorAll('#materialsGrid .material-card').forEach(card => {
    card.style.display = (subject === 'all' || card.dataset.subject === subject) ? 'flex' : 'none';
  });
}

function renderStudentMail() {
  const categoryColors = { Administrative:'badge-primary', Examination:'badge-warning', Placement:'badge-success', Library:'badge-secondary', Sports:'badge-primary' };
  let html = '';
  DB.collegeMail.slice().reverse().forEach(m => {
    html += `<div class="card" style="margin-bottom:12px">
      <div style="padding:16px 20px;display:flex;gap:16px;align-items:flex-start">
        <div style="width:44px;height:44px;border-radius:50%;background:var(--primary-light);display:flex;align-items:center;justify-content:center;color:var(--primary);font-size:18px;flex-shrink:0"><i class="fas fa-envelope-open-text"></i></div>
        <div style="flex:1">
          <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px;flex-wrap:wrap;margin-bottom:6px">
            <div style="font-size:14px;font-weight:700;color:var(--text)">${m.subject}</div>
            <span class="badge ${categoryColors[m.category]||'badge-secondary'}">${m.category}</span>
          </div>
          <div style="font-size:12px;color:var(--text-muted);margin-bottom:8px"><i class="fas fa-at"></i> ${m.from} &nbsp;•&nbsp; <i class="fas fa-calendar"></i> ${m.date}</div>
          <div style="font-size:13px;color:var(--text);line-height:1.6">${m.body}</div>
        </div>
      </div>
    </div>`;
  });
  document.getElementById('stdMailContent').innerHTML = html;
}

function renderStudentProfile() {
  const s = currentUser;
  const pct = getAttPct(s.id, null);
  const fee = DB.fees.find(f => f.studentId === s.id);
  document.getElementById('stdProfileContent').innerHTML = `
    <div class="profile-header">
      <div class="profile-avatar">${s.name.charAt(0)}</div>
      <div>
        <div class="profile-name">${s.name}</div>
        <div class="profile-role">${s.roll} &nbsp;|&nbsp; ${s.section === 'A' ? 'Section A' : 'Section B'}</div>
        <div class="profile-dept">BCA Department – CTTE WC &nbsp;|&nbsp; ${s.batch}</div>
        <div style="margin-top:10px"><span class="badge" style="background:rgba(255,255,255,0.2);color:white"><i class="fas fa-calendar-check"></i> Attendance: ${pct}%</span></div>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><div class="card-title">Personal Information</div></div>
      <div class="card-body">
        <div class="info-grid">
          <div class="info-item"><label>Full Name</label><span>${s.name}</span></div>
          <div class="info-item"><label>Roll Number</label><span>${s.roll}</span></div>
          <div class="info-item"><label>Email ID</label><span>${s.email}</span></div>
          <div class="info-item"><label>Date of Birth</label><span>${s.dob}</span></div>
          <div class="info-item"><label>Batch</label><span>${s.batch}</span></div>
          <div class="info-item"><label>Section</label><span>Section ${s.section}</span></div>
          <div class="info-item"><label>Phone</label><span>${s.phone || 'Not provided'}</span></div>
          <div class="info-item"><label>Address</label><span>${s.address || 'Not provided'}</span></div>
        </div>
      </div>
    </div>
    <div class="card" style="margin-top:20px">
      <div class="card-header"><div class="card-title">Academic Summary</div></div>
      <div class="card-body">
        <div class="stats-grid" style="margin:0">
          <div class="stat-card blue"><div class="stat-icon blue"><i class="fas fa-calendar-check"></i></div><div class="stat-value ${pctTextClass(pct)}">${pct}%</div><div class="stat-label">Overall Attendance</div></div>
          <div class="stat-card ${fee?.paid?'green':'red'}"><div class="stat-icon ${fee?.paid?'green':'red'}"><i class="fas fa-rupee-sign"></i></div><div class="stat-value">${fee?.paid?'Paid':'Pending'}</div><div class="stat-label">Fee Status</div></div>
        </div>
      </div>
    </div>`;
}

// =========================================================
//  FACULTY SECTIONS RENDER
// =========================================================
function renderFacultySection(sectionId) {
  if (sectionId === 'faculty-dashboard') renderFacultyDashboard();
  else if (sectionId === 'fac-materials') renderFacMaterials();
  else if (sectionId === 'fac-notices') renderFacNotices();
  else if (sectionId === 'fac-profile') renderFacProfile();
  else if (sectionId === 'fac-attendance') renderAttendanceMarkList();
}

function renderFacultyDashboard() {
  const markedToday = new Set(DB.attendance.filter(a => a.date === new Date().toISOString().split('T')[0]).map(a => a.studentId)).size;
  document.getElementById('facTodayMarked').textContent = markedToday;
  document.getElementById('facMaterialCount').textContent = DB.materials.filter(m => m.uploadedBy === currentUser.name).length;
  document.getElementById('facNoticeCount').textContent = DB.notices.filter(n => n.postedBy === currentUser.name).length;

  const lowStudents = DB.students.filter(s => getAttPct(s.id, null) < 75);
  let html = '';
  if (!lowStudents.length) html = '<div class="empty-state"><i class="fas fa-check-circle"></i><p>All students have good attendance!</p></div>';
  else {
    html = '<div class="table-wrapper"><table><thead><tr><th>Student</th><th>Roll No</th><th>Section</th><th>Attendance %</th><th>Status</th></tr></thead><tbody>';
    lowStudents.forEach(s => {
      const pct = getAttPct(s.id, null);
      html += `<tr><td><strong>${s.name}</strong><div style="font-size:11px;color:var(--text-muted)">${s.email}</div></td><td>${s.roll}</td><td>${s.section}</td><td><span class="font-bold ${pctTextClass(pct)}">${pct}%</span></td><td><span class="badge badge-danger">Low Attendance</span></td></tr>`;
    });
    html += '</tbody></table></div>';
  }
  document.getElementById('facLowAttendance').innerHTML = html;
}

function renderAttendanceMarkList() {
  const listEl = document.getElementById('attendanceMarkList');
  if (!listEl) return;
  let html = '';
  DB.students.forEach(s => {
    const pct = getAttPct(s.id, null);
    const current = attendanceMarkData[s.id] || null;
    html += `<div class="mark-row">
      <div class="student-avatar" style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--primary),var(--accent));display:flex;align-items:center;justify-content:center;color:white;font-weight:700;font-size:13px;flex-shrink:0">${s.name.charAt(0)}</div>
      <div style="flex:1">
        <div class="mark-name">${s.name}</div>
        <div class="mark-roll">${s.roll} • Sec ${s.section}</div>
      </div>
      <div class="mark-toggle">
        <button class="mark-btn present ${current==='Present'?'selected':''}" onclick="markStudent('${s.id}','Present',this)">P</button>
        <button class="mark-btn absent ${current==='Absent'?'selected':''}" onclick="markStudent('${s.id}','Absent',this)">A</button>
      </div>
      <div class="mark-pct ${pctTextClass(pct)}">${pct}%</div>
    </div>`;
  });
  listEl.innerHTML = html;
}

function markStudent(studentId, status, btn) {
  attendanceMarkData[studentId] = status;
  const row = btn.closest('.mark-row');
  row.querySelectorAll('.mark-btn.present').forEach(b => b.classList.remove('selected'));
  row.querySelectorAll('.mark-btn.absent').forEach(b => b.classList.remove('selected'));
  btn.classList.add('selected');
}

function markAllPresent() {
  DB.students.forEach(s => attendanceMarkData[s.id] = 'Present');
  renderAttendanceMarkList();
}

function saveAttendance() {
  const subject = document.getElementById('attSubject').value;
  const date = document.getElementById('attDate').value;
  const hour = document.getElementById('attHour').value;
  let count = 0;
  DB.students.forEach(s => {
    if (attendanceMarkData[s.id]) {
      // Remove existing record for same student/subject/date
      const idx = DB.attendance.findIndex(a => a.studentId === s.id && a.subject === subject && a.date === date);
      if (idx > -1) DB.attendance.splice(idx, 1);
      DB.attendance.push({ studentId: s.id, subject, date, status: attendanceMarkData[s.id], hour, markedBy: currentUser.id });
      count++;
    }
  });
  attendanceMarkData = {};
  renderAttendanceMarkList();
  showPopup('success', 'Attendance Saved', `Attendance saved for ${count} students in ${subject} on ${date}.`);
  document.getElementById('facTodayMarked') && (document.getElementById('facTodayMarked').textContent = count);
}

function renderAttendanceReport() {
  const subjectFilter = document.getElementById('reportSubjectFilter')?.value || 'all';
  let html = '<table><thead><tr><th>Student</th><th>Roll No</th><th>Section</th>';
  const subjects = subjectFilter === 'all' ? ['Python Programming','Data Structures','DBMS','Computer Networks','Web Technology'] : [subjectFilter];
  subjects.forEach(s => html += `<th>${s.split(' ').map(w=>w[0]).join('')}</th>`);
  html += '<th>Overall</th></tr></thead><tbody>';

  DB.students.forEach(s => {
    html += `<tr><td><strong>${s.name}</strong></td><td>${s.roll}</td><td>${s.section}</td>`;
    subjects.forEach(subj => {
      const pct = getAttPct(s.id, subj);
      html += `<td><span class="font-bold ${pctTextClass(pct)}">${pct}%</span></td>`;
    });
    const overall = getAttPct(s.id, null);
    html += `<td><span class="badge ${overall>=75?'badge-success':overall>=60?'badge-warning':'badge-danger'}">${overall}%</span></td></tr>`;
  });
  html += '</tbody></table>';
  document.getElementById('attendanceReportTable').innerHTML = html;
}

function renderFacMaterials() {
  const myMaterials = DB.materials.filter(m => m.uploadedBy === currentUser.name);
  const fileIcons = { pdf:'fa-file-pdf', doc:'fa-file-word', ppt:'fa-file-powerpoint', jpg:'fa-file-image', png:'fa-file-image' };
  const fileColors = { pdf:'#ef4444', doc:'#2563eb', ppt:'#d97706', jpg:'#7c3aed', png:'#7c3aed' };
  let html = '';
  if (!myMaterials.length) html = '<div class="empty-state"><i class="fas fa-upload"></i><p>No materials uploaded yet.</p></div>';
  else myMaterials.forEach(m => {
    const icon = fileIcons[m.fileType] || 'fa-file';
    const color = fileColors[m.fileType] || 'var(--primary)';
    html += `<div class="material-card" style="margin-bottom:12px">
      <div class="material-icon" style="background:${color}20;color:${color}"><i class="fas ${icon}"></i></div>
      <div class="material-info">
        <div class="material-title">${m.title}</div>
        <div class="material-subject"><span class="chip chip-subject">${m.subject}</span></div>
        <div style="font-size:12px;color:var(--text-muted);margin-top:4px">${m.topic}</div>
        <div class="material-meta"><i class="fas fa-calendar"></i> ${m.date}</div>
      </div>
      <button class="btn btn-danger btn-sm" onclick="deleteMaterial('${m.id}')"><i class="fas fa-trash"></i></button>
    </div>`;
  });
  document.getElementById('facMaterialsList').innerHTML = html;
  document.getElementById('facMaterialCount').textContent = myMaterials.length;
}

function uploadMaterial() {
  const title = document.getElementById('matTitle').value.trim();
  const subject = document.getElementById('matSubject').value;
  const topic = document.getElementById('matTopic').value.trim();
  const desc = document.getElementById('matDesc').value.trim();
  const fileInput = document.getElementById('matFile');
const matUrl = document.getElementById('matUrl').value.trim();
const isUrlMode = document.getElementById('urlUploadSection').style.display !== 'none';

if (!title || !topic) { showPopup('danger','Validation Error','Please fill in the Title and Topic.'); return; }

if (isUrlMode && !matUrl) { showPopup('danger','Validation Error','Please enter a URL.'); return; }

const fileType = isUrlMode ? 'url' : (fileInput.files[0] ? fileInput.files[0].name.split('.').pop().toLowerCase() : 'pdf');
const fileName = isUrlMode ? matUrl : (fileInput.files[0] ? fileInput.files[0].name : title.replace(/\s+/g,'_')+'.pdf');

DB.materials.push({
  id: 'M' + String(DB.materials.length+1).padStart(3,'0'),
  title, subject, topic, desc,
  uploadedBy: currentUser.name,
  date: new Date().toISOString().split('T')[0],
  fileType, fileName,
  url: isUrlMode ? matUrl : null
});

  document.getElementById('matTitle').value = '';
  document.getElementById('matTopic').value = '';
  document.getElementById('matDesc').value = '';
  fileInput.value = '';
  renderFacMaterials();
  showPopup('success','Uploaded!',`"${title}" has been uploaded successfully.`);
}

function deleteMaterial(id) {
  const idx = DB.materials.findIndex(m => m.id === id);
  if (idx > -1) { DB.materials.splice(idx, 1); renderFacMaterials(); showPopup('info','Deleted','Material has been removed.'); }
}

function renderFacNotices() {
  const myNotices = DB.notices.filter(n => n.postedBy === currentUser.name);
  let html = '';
  if (!myNotices.length) html = '<div class="empty-state"><i class="fas fa-bullhorn"></i><p>No notices posted yet.</p></div>';
  else myNotices.slice().reverse().forEach(n => {
    const typeColors = { General:'badge-secondary', Exam:'badge-primary', Fee:'badge-warning', Event:'badge-success', Holiday:'badge-primary', Urgent:'badge-danger' };
    html += `<div class="notice-item" style="margin-bottom:12px">
      <div style="display:flex;align-items:flex-start;justify-content:space-between;gap:8px">
        <div class="notice-title">${n.title}</div>
        <div style="display:flex;gap:6px;flex-shrink:0">
          <span class="badge ${typeColors[n.type]}">${n.type}</span>
          <button class="btn btn-danger btn-sm" onclick="deleteNotice('${n.id}')"><i class="fas fa-trash"></i></button>
        </div>
      </div>
      <div class="notice-body">${n.content}</div>
      <div class="notice-meta"><i class="fas fa-calendar"></i> ${n.date}</div>
    </div>`;
  });
  document.getElementById('facNoticesList').innerHTML = html;
  document.getElementById('facNoticeCount').textContent = DB.notices.filter(n => n.postedBy === currentUser.name).length;
}

function postNotice() {
  const title = document.getElementById('noticeTitle').value.trim();
  const type = document.getElementById('noticeType').value;
  const content = document.getElementById('noticeContent').value.trim();
  if (!title || !content) { showPopup('danger','Validation Error','Please fill in the Title and Content.'); return; }

  DB.notices.push({
    id: 'N' + String(DB.notices.length+1).padStart(3,'0'),
    title, type, content,
    postedBy: currentUser.name,
    date: new Date().toISOString().split('T')[0],
    important: type === 'Urgent'
  });

  document.getElementById('noticeTitle').value = '';
  document.getElementById('noticeContent').value = '';
  renderFacNotices();
  showPopup('success','Notice Posted!',`"${title}" has been published for all students.`);
}

function deleteNotice(id) {
  const idx = DB.notices.findIndex(n => n.id === id);
  if (idx > -1) { DB.notices.splice(idx, 1); renderFacNotices(); showPopup('info','Deleted','Notice has been removed.'); }
}

function renderFacProfile() {
  const f = currentUser;
  document.getElementById('facProfileContent').innerHTML = `
    <div class="profile-header">
      <div class="profile-avatar">${f.name.charAt(0)}</div>
      <div>
        <div class="profile-name">${f.name}</div>
        <div class="profile-role">${f.designation} &nbsp;|&nbsp; ${f.staffId}</div>
        <div class="profile-dept">BCA Department – CTTE WC</div>
        <div style="margin-top:10px"><span class="badge" style="background:rgba(255,255,255,0.2);color:white"><i class="fas fa-book"></i> ${f.subjects}</span></div>
      </div>
    </div>
    <div class="card">
      <div class="card-header"><div class="card-title">Faculty Information</div></div>
      <div class="card-body">
        <div class="info-grid">
          <div class="info-item"><label>Full Name</label><span>${f.name}</span></div>
          <div class="info-item"><label>Staff ID</label><span>${f.staffId}</span></div>
          <div class="info-item"><label>Email ID</label><span>${f.email}</span></div>
          <div class="info-item"><label>Designation</label><span>${f.designation}</span></div>
          <div class="info-item"><label>Subjects</label><span>${f.subjects}</span></div>
          <div class="info-item"><label>Department</label><span>BCA</span></div>
        </div>
      </div>
    </div>`;
}

// =========================================================
//  PASSWORD TOGGLE
// =========================================================
function togglePasswordVisibility(inputId, btn) {
  const input = document.getElementById(inputId);
  const icon = btn.querySelector('i');
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.replace('fa-eye', 'fa-eye-slash');
    btn.title = 'Hide Password';
  } else {
    input.type = 'password';
    icon.classList.replace('fa-eye-slash', 'fa-eye');
    btn.title = 'Show Password';
  }
}

// =========================================================
//  FORGOT PASSWORD FLOW
// =========================================================
let fpFoundUser = null;
let fpUserType = null;

function showForgotPassword() {
  fpFoundUser = null; fpUserType = null;
  document.getElementById('fpEmail').value = '';
  document.getElementById('fpDob').value = '';
  document.getElementById('fpNewPwd').value = '';
  document.getElementById('fpConfirmPwd').value = '';
  ['fpEmailError','fpDobError','fpPwdError'].forEach(id => document.getElementById(id).classList.add('hidden'));
  ['fpStep2','fpStep3','fpStep4'].forEach(id => document.getElementById(id).classList.add('hidden'));
  document.getElementById('fpStep1').classList.remove('hidden');
  document.getElementById('forgotPasswordModal').classList.remove('hidden');
}

function closeForgotPassword() {
  document.getElementById('forgotPasswordModal').classList.add('hidden');
}

function fpVerifyEmail() {
  const email = document.getElementById('fpEmail').value.trim().toLowerCase();
  const errEl = document.getElementById('fpEmailError');
  if (!email) { errEl.textContent = 'Please enter your email address.'; errEl.classList.remove('hidden'); return; }

  const student = DB.students.find(s => s.email.toLowerCase() === email);
  const faculty = DB.faculty.find(f => f.email.toLowerCase() === email);

  if (student) { fpFoundUser = student; fpUserType = 'student'; }
  else if (faculty) { fpFoundUser = faculty; fpUserType = 'faculty'; }
  else { errEl.textContent = 'No account found with this email. Please check and try again.'; errEl.classList.remove('hidden'); return; }

  errEl.classList.add('hidden');
  document.getElementById('fpVerifiedMsg').innerHTML = `<i class="fas fa-check-circle"></i> Account found for <strong>${fpFoundUser.name}</strong>. Please verify your identity.`;
  document.getElementById('fpStep1').classList.add('hidden');
  document.getElementById('fpStep2').classList.remove('hidden');
}

function fpBackToStep1() {
  document.getElementById('fpStep2').classList.add('hidden');
  document.getElementById('fpStep1').classList.remove('hidden');
}

function fpVerifyDob() {
  const dobInput = document.getElementById('fpDob').value;
  const errEl = document.getElementById('fpDobError');
  if (!dobInput) { errEl.textContent = 'Please enter your date of birth.'; errEl.classList.remove('hidden'); return; }

  // Compare DOB: stored password is DDMMYYYY format
  const parts = dobInput.split('-'); // YYYY-MM-DD
  const dobFormatted = parts[2] + parts[1] + parts[0]; // DDMMYYYY
  const dobAlt = parts[0] + parts[1] + parts[2]; // YYYYMMDD fallback

  const storedPwd = fpFoundUser.password || '';
  if (storedPwd !== dobFormatted && storedPwd !== dobInput.replace(/-/g,'') && fpFoundUser.dob !== dobInput) {
    errEl.textContent = 'Date of Birth does not match our records. Please try again.';
    errEl.classList.remove('hidden');
    return;
  }

  errEl.classList.add('hidden');
  document.getElementById('fpStep2').classList.add('hidden');
  document.getElementById('fpStep3').classList.remove('hidden');
}

function fpBackToStep2() {
  document.getElementById('fpStep3').classList.add('hidden');
  document.getElementById('fpStep2').classList.remove('hidden');
}

function fpSetPassword() {
  const newPwd = document.getElementById('fpNewPwd').value;
  const confirmPwd = document.getElementById('fpConfirmPwd').value;
  const errEl = document.getElementById('fpPwdError');

  if (!newPwd || newPwd.length < 6) { errEl.textContent = 'Password must be at least 6 characters long.'; errEl.classList.remove('hidden'); return; }
  if (newPwd !== confirmPwd) { errEl.textContent = 'Passwords do not match. Please try again.'; errEl.classList.remove('hidden'); return; }

  // Update password in the DB arrays
  if (fpUserType === 'student') {
    const idx = DB.students.findIndex(s => s.id === fpFoundUser.id);
    if (idx > -1) DB.students[idx].password = newPwd;
  } else {
    const idx = DB.faculty.findIndex(f => f.id === fpFoundUser.id);
    if (idx > -1) DB.faculty[idx].password = newPwd;
  }

  errEl.classList.add('hidden');
  document.getElementById('fpStep3').classList.add('hidden');
  document.getElementById('fpStep4').classList.remove('hidden');
}

// =========================================================
//  INIT
// =========================================================
document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('attDate').value = new Date().toISOString().split('T')[0];
});
function switchUploadType(type) {
  if (type === 'file') {
    document.getElementById('fileUploadSection').style.display = 'block';
    document.getElementById('urlUploadSection').style.display = 'none';
    document.getElementById('toggleFile').className = 'btn btn-primary btn-sm';
    document.getElementById('toggleUrl').className = 'btn btn-outline btn-sm';
  } else {
    document.getElementById('fileUploadSection').style.display = 'none';
    document.getElementById('urlUploadSection').style.display = 'block';
    document.getElementById('toggleFile').className = 'btn btn-outline btn-sm';
    document.getElementById('toggleUrl').className = 'btn btn-primary btn-sm';
  }
}
</script>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.5);
      z-index: 200;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.3s;
      backdrop-filter: blur(4px);
    }
    .modal-backdrop.open { opacity: 1; pointer-events: all; }
    .modal {
      background: var(--white);
      border-radius: var(--radius);
      padding: 40px;
      width: 100%;
      max-width: 420px;
      transform: scale(0.9) translateY(20px);
      transition: transform 0.3s cubic-bezier(.4,0,.2,1);
      position: relative;
    }
    .modal-backdrop.open .modal { transform: none; }
    .modal-close {
      position: absolute;
      top: 16px; right: 16px;
      width: 32px; height: 32px;
      border-radius: 50%;
      border: 1px solid var(--border);
      background: transparent;
      cursor: pointer;
      font-size: 14px;
      color: var(--muted);
      display: flex; align-items: center; justify-content: center;
      transition: all 0.2s;
    }
    .modal-close:hover { background: #fee2e2; color: #ef4444; border-color: #fca5a5; }
    .modal-logo {
      font-family: 'Playfair Display', serif;
      font-size: 22px;
      font-weight: 800;
      text-align: center;
      margin-bottom: 6px;
    }
    .modal-logo span { color: var(--orange); }
    .modal-sub { text-align: center; font-size: 13px; color: var(--muted); margin-bottom: 28px; }
    .modal-tab {
      display: flex;
      background: var(--light);
      border-radius: 99px;
      padding: 4px;
      margin-bottom: 24px;
    }
    .modal-tab button {
      flex: 1;
      padding: 8px;
      border-radius: 99px;
      border: none;
      background: transparent;
      font-family: inherit;
      font-size: 13px;
      font-weight: 500;
      color: var(--muted);
      cursor: pointer;
      transition: all 0.2s;
    }
    .modal-tab button.active { background: #fff; color: var(--text); box-shadow: 0 1px 4px rgba(0,0,0,0.1); }
    .modal-form { display: flex; flex-direction: column; gap: 14px; }
    .modal-form input {
      padding: 11px 14px;
      border-radius: var(--radius-sm);
      border: 1.5px solid var(--border);
      background: var(--light);
      font-family: inherit;
      font-size: 13.5px;
      color: var(--text);
      outline: none;
      transition: border-color 0.2s, box-shadow 0.2s;
    }
    .modal-form input:focus {
      border-color: var(--orange);
      box-shadow: 0 0 0 3px rgba(255,156,39,0.12);
      background: #fff;
    }
    .modal-form .btn-submit { margin-top: 4px; }
    .modal-divider {
      display: flex;
      align-items: center;
      gap: 12px;
      margin: 6px 0;
      font-size: 12px;
      color: #c0c0c0;
    }
    .modal-divider::before, .modal-divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: var(--border);
    }
    .modal-google {
      width: 100%;
      padding: 11px;
      border-radius: var(--radius-sm);
      border: 1.5px solid var(--border);
      background: #fff;
      font-family: inherit;
      font-size: 13.5px;
      font-weight: 500;
      color: var(--text);
      cursor: pointer;
      transition: all 0.2s;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    .modal-google:hover { border-color: #4285F4; box-shadow: 0 2px 8px rgba(66,133,244,0.15); }
    .modal-footer { text-align: center; font-size: 12px; color: var(--muted); margin-top: 14px; }
    .modal-footer a { color: var(--orange); text-decoration: none; font-weight: 500; }
</style>
<body>
      
</body>
</html>
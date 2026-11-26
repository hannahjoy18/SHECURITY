<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inbox | ShecureInbox</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/shecureinbox.css') }}">
    <style>html, body { margin: 0; height: 100%; overflow: hidden; background: #f6f8fc; }</style>
</head>
<body>
    <div id="mailbox-root"
         data-email="{{ auth()->user()?->email ?? 'participant@shecureinbox.training' }}"
         data-name="{{ auth()->user()?->name ?? 'Training participant' }}"
         data-authed="{{ auth()->check() ? '1' : '0' }}"
         data-logo-text="{{ asset('images/shecureinbox-logo-text.png') }}"
         data-mark="{{ asset('images/shecureinbox-logo.png') }}"
         data-home-url="{{ route('landing') }}"
         data-login-url="{{ route('login') }}"
         data-logout-url="{{ route('logout') }}"
         data-opened-url="{{ route('simulation.email-opened') }}"
         data-click-url="{{ route('simulation.link-clicked') }}"></div>
    <script>
@verbatim
/* ShecureInbox training mailbox: plain JavaScript, no build step.
 * Mount point: <div id="mailbox-root" data-...></div>. Mail is stored per participant in localStorage. */
(function () {
  'use strict';
  var root = document.getElementById('mailbox-root');
  if (!root) return;

  var D = root.dataset;
  var ME = D.email || 'participant@shecureinbox.training';
  var NAME = D.name || 'Training participant';
  var LOGO_TEXT = D.logoText || '';
  var MARK = D.mark || '';
  var OPENED_URL = D.openedUrl || '';
  var CLICK_URL = D.clickUrl || '';
  var LOGOUT_URL = D.logoutUrl || '';
  var LOGIN_URL = D.loginUrl || '';
  var AUTHED = D.authed === '1';
  var CSRF = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';
  var KEY = 'shecureinbox_mailbox_v2:' + ME;
  var MIN = 60000, HOUR = 60 * MIN, DAY = 24 * HOUR;
  var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  // ---------- icons (Material paths) ----------
  var P = {
    menu: 'M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z',
    search: 'M15.5 14h-.79l-.28-.27A6.47 6.47 0 0016 9.5 6.5 6.5 0 109.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z',
    edit: 'M3 17.25V21h3.75L17.81 9.94l-3.75-3.75L3 17.25zM20.71 7.04a1 1 0 000-1.41l-2.34-2.34a1 1 0 00-1.41 0l-1.83 1.83 3.75 3.75 1.83-1.83z',
    inbox: 'M19 3H4.99c-1.11 0-1.98.89-1.98 2L3 19c0 1.1.88 2 1.99 2H19c1.1 0 2-.9 2-2V5c0-1.11-.9-2-2-2zm0 12h-4c0 1.66-1.35 3-3 3s-3-1.34-3-3H4.99V5H19v10z',
    star: 'M22 9.24l-7.19-.62L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21 12 17.27 18.18 21l-1.63-7.03L22 9.24zM12 15.4l-3.76 2.27 1-4.28-3.32-2.88 4.38-.38L12 6.1l1.71 4.04 4.38.38-3.32 2.88 1 4.28L12 15.4z',
    starf: 'M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z',
    clock: 'M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z',
    send: 'M2.01 21L23 12 2.01 3 2 10l15 2-15 2z',
    file: 'M6 2c-1.1 0-1.99.9-1.99 2L4 20c0 1.1.89 2 1.99 2H18c1.1 0 2-.9 2-2V8l-6-6H6zm7 7V3.5L18.5 9H13z',
    mail: 'M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z',
    mailo: 'M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 14H4V8l8 5 8-5v10zm-8-7L4 6h16l-8 5z',
    read: 'M21.99 8c0-.72-.37-1.35-.94-1.7L12 1 2.95 6.3C2.38 6.65 2 7.28 2 8v10c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2l-.01-10zM12 13L3.74 7.84 12 3l8.26 4.84L12 13z',
    spam: 'M15.73 3H8.27L3 8.27v7.46L8.27 21h7.46L21 15.73V8.27L15.73 3zM12 17.3c-.72 0-1.3-.58-1.3-1.3 0-.72.58-1.3 1.3-1.3.72 0 1.3.58 1.3 1.3 0 .72-.58 1.3-1.3 1.3zm1-4.3h-2V7h2v6z',
    del: 'M6 19c0 1.1.9 2 2 2h8c1.1 0 2-.9 2-2V7H6v12zM19 4h-3.5l-1-1h-5l-1 1H5v2h14V4z',
    refresh: 'M17.65 6.35A7.96 7.96 0 0012 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08A5.99 5.99 0 0112 18c-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z',
    more: 'M12 8c1.1 0 2-.9 2-2s-.9-2-2-2-2 .9-2 2 .9 2 2 2zm0 2c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2zm0 6c-1.1 0-2 .9-2 2s.9 2 2 2 2-.9 2-2-.9-2-2-2z',
    back: 'M20 11H7.83l5.59-5.59L12 4l-8 8 8 8 1.41-1.41L7.83 13H20v-2z',
    reply: 'M10 9V5l-7 7 7 7v-4.1c5 0 8.5 1.6 11 5.1-1-5-4-10-11-11z',
    fwd: 'M12 8V4l8 8-8 8v-4H4V8z',
    close: 'M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z',
    restore: 'M13 3a9 9 0 00-9 9H1l3.89 3.89.07.14L9 12H6c0-3.87 3.13-7 7-7s7 3.13 7 7-3.13 7-7 7c-1.93 0-3.68-.79-4.94-2.06l-1.42 1.42A8.9 8.9 0 0013 21a9 9 0 000-18zm-1 5v5l4.28 2.54.72-1.21-3.5-2.08V8H12z'
  };
  function ico(n, s) {
    s = s || 20;
    return '<svg class="ic" width="' + s + '" height="' + s + '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="' + P[n] + '"/></svg>';
  }

  var FOLDERS = [
    { key: 'inbox', label: 'Inbox', icon: 'inbox' },
    { key: 'starred', label: 'Starred', icon: 'star' },
    { key: 'snoozed', label: 'Snoozed', icon: 'clock' },
    { key: 'sent', label: 'Sent', icon: 'send' },
    { key: 'drafts', label: 'Drafts', icon: 'file' },
    { key: 'all', label: 'All Mail', icon: 'mail' },
    { key: 'spam', label: 'Spam', icon: 'spam' },
    { key: 'trash', label: 'Trash', icon: 'del' }
  ];
  var EMPTY = {
    inbox: 'Your inbox is empty.',
    starred: 'No starred messages. Stars let you give messages a special status to make them easier to find.',
    snoozed: 'No snoozed messages. Snooze messages to have them reappear when you need them.',
    sent: 'No sent messages yet. Send one with Compose.',
    drafts: "You don't have any saved drafts.",
    all: 'No messages.',
    spam: "Hooray, no spam here!",
    trash: 'No conversations in Trash.'
  };

  function seed() {
    var n = Date.now();
    return [
      { id: 1, folder: 'inbox', from: 'ShecureInbox Account Team (fictional sender)', fromEmail: 'accounts@shecureinbox-example.test', to: ME,
        subject: 'Action requested: review your account',
        body: ['Hello,',
          'This example message asks you to review an account through a link. In real life, unexpected account requests should be checked carefully before taking action.',
          "Before clicking a link, inspect the sender's address, check the destination, and verify the request through an official channel you already trust."],
        date: n - 5 * MIN, starred: false, read: false, snoozeUntil: null, training: true },
      { id: 2, folder: 'inbox', from: 'ShecureInbox Training', fromEmail: 'welcome@shecureinbox.training', to: ME,
        subject: 'Welcome to the email-awareness exercise',
        body: ['Welcome!',
          'This inbox works like a normal mail client: you can star, snooze, delete, report spam and send messages.',
          'Open each message and decide whether it is safe, just like you would in your real inbox.'],
        date: n - 3 * HOUR, starred: true, read: false, snoozeUntil: null },
      { id: 3, folder: 'spam', from: 'Prize Center (fictional)', fromEmail: 'winner@prizes-example.test', to: ME,
        subject: 'You have been selected!!!',
        body: ['Congratulations! Claim your imaginary prize now.', 'Tip: unexpected prizes are a classic red flag.'],
        date: n - DAY, starred: false, read: true, snoozeUntil: null }
    ];
  }

  function load() {
    try { var r = JSON.parse(localStorage.getItem(KEY)); if (Array.isArray(r)) return r; } catch (e) {}
    return seed();
  }
  function save() { try { localStorage.setItem(KEY, JSON.stringify(mails)); } catch (e) {} }

  var mails = load();
  var folder = 'inbox', openId = null, query = '', compose = null, snoozeMenu = false;
  var showSim = false, acctOpen = false, toastTimer = null, sel = {}, openedLogged = false;

  function esc(s) {
    return String(s).replace(/[&<>"']/g, function (c) {
      return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
    });
  }
  function fmt(ts) {
    var d = new Date(ts), n = new Date();
    if (d.toDateString() === n.toDateString()) return d.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit' });
    if (d.getFullYear() === n.getFullYear()) return d.toLocaleDateString([], { month: 'short', day: 'numeric' });
    return d.toLocaleDateString();
  }
  function fmtFull(ts) { return new Date(ts).toLocaleString([], { dateStyle: 'medium', timeStyle: 'short' }); }
  function byId(id) { for (var i = 0; i < mails.length; i++) if (mails[i].id === id) return mails[i]; return null; }
  function label(key) { return FOLDERS.filter(function (f) { return f.key === key; })[0].label; }
  function isSnoozed(m) { return m.snoozeUntil && m.snoozeUntil > Date.now(); }
  function initial(s) { return (String(s).trim().charAt(0) || '?').toUpperCase(); }

  function inFolder(m, f) {
    switch (f) {
      case 'inbox': return m.folder === 'inbox' && !isSnoozed(m);
      case 'starred': return m.starred && m.folder !== 'trash';
      case 'snoozed': return m.folder === 'inbox' && isSnoozed(m);
      case 'sent': return m.folder === 'sent';
      case 'drafts': return m.folder === 'drafts';
      case 'spam': return m.folder === 'spam';
      case 'trash': return m.folder === 'trash';
      case 'all': return m.folder !== 'spam' && m.folder !== 'trash';
    }
    return false;
  }

  function toast(msg) {
    var el = document.getElementById('mb-toast');
    el.innerHTML = '<div class="mb-toast">' + esc(msg) + '</div>';
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { el.innerHTML = ''; }, 3000);
  }

  // ---------- skeleton ----------
  root.innerHTML =
    '<div class="mb-app">' +
    '<header class="mb-top">' +
    '<button class="mb-ib lg" data-act="menu" title="Main menu" aria-label="Main menu">' + ico('menu', 24) + '</button>' +
    '<a class="mb-brand" href="' + esc(D.homeUrl || '#') + '" aria-label="ShecureInbox home"><img src="' + esc(LOGO_TEXT) + '" alt="ShecureInbox"></a>' +
    '<div class="mb-search">' + '<span class="mb-ib" style="pointer-events:none">' + ico('search', 24) + '</span>' +
    '<input id="mb-q" placeholder="Search mail" autocomplete="off" aria-label="Search mail"></div>' +
    '<div class="mb-spacer"></div><div class="mb-acct-wrap" id="mb-acct"></div></header>' +
    '<div class="mb-body"><aside class="mb-side" id="mb-side"></aside><main class="mb-main" id="mb-main"></main></div>' +
    '<div id="mb-compose"></div><div id="mb-modal"></div><div id="mb-toast"></div></div>';

  var elSide = document.getElementById('mb-side');
  var elMain = document.getElementById('mb-main');

  // ---------- rendering ----------
  function renderAcct() {
    var el = document.getElementById('mb-acct');
    var h = '<button class="mb-avatar" data-act="acct" title="Account" aria-label="Account">' + esc(initial(NAME)) + '</button>';
    if (acctOpen) {
      h += '<div class="mb-acct"><div class="mb-avatar">' + esc(initial(NAME)) + '</div><b>' + esc(NAME) + '</b><span>' + esc(ME) + '</span>' +
        (AUTHED && LOGOUT_URL ? '<button class="out" data-act="signout">Sign out</button>'
          : (LOGIN_URL ? '<a href="' + esc(LOGIN_URL) + '">Sign in</a>' : '')) + '</div>';
    }
    el.innerHTML = h;
  }

  function renderSide() {
    var unread = mails.filter(function (m) { return inFolder(m, 'inbox') && !m.read; }).length;
    var drafts = mails.filter(function (m) { return m.folder === 'drafts'; }).length;
    var spam = mails.filter(function (m) { return m.folder === 'spam' && !m.read; }).length;
    var badge = { inbox: unread, drafts: drafts, spam: spam };
    var cls = elSide.className.replace(/\bmb-side\b/, '').trim();
    elSide.className = 'mb-side ' + cls;
    elSide.innerHTML = '<button class="mb-compose" data-act="compose">' + ico('edit', 24) + '<span>Compose</span></button><nav>' +
      FOLDERS.map(function (f) {
        return '<button class="mb-nav' + (folder === f.key ? ' active' : '') + '" data-act="nav" data-folder="' + f.key + '" title="' + f.label + '">' +
          ico(f.icon, 20) + '<span class="mb-nav-label">' + f.label + '</span>' +
          (badge[f.key] ? '<b>' + badge[f.key] + '</b>' : '') + '</button>';
      }).join('') + '</nav>';
  }

  function visibleMails() {
    var q = query.trim().toLowerCase();
    return mails.filter(function (m) { return inFolder(m, folder); })
      .filter(function (m) {
        return !q || [m.from, m.fromEmail, m.to, m.subject, m.body.join(' ')].join(' ').toLowerCase().indexOf(q) > -1;
      })
      .sort(function (a, b) { return b.date - a.date; });
  }

  function renderList() {
    var list = visibleMails();
    var picked = list.filter(function (m) { return sel[m.id]; });
    var allSel = list.length > 0 && picked.length === list.length;
    var h = '<div class="mb-bar"><span class="mb-chk"><input type="checkbox" data-act="selall" title="Select" ' + (allSel ? 'checked' : '') + '></span>' +
      '<button class="mb-ib" data-act="refresh" title="Refresh">' + ico('refresh') + '</button>';
    if (picked.length) {
      h += '<button class="mb-ib" data-act="bulk" data-kind="del" title="Delete">' + ico('del') + '</button>' +
        '<button class="mb-ib" data-act="bulk" data-kind="read" title="Mark as read">' + ico('read') + '</button>' +
        '<button class="mb-ib" data-act="bulk" data-kind="unread" title="Mark as unread">' + ico('mailo') + '</button>' +
        (folder === 'spam' ? '' : '<button class="mb-ib" data-act="bulk" data-kind="spam" title="Report spam">' + ico('spam') + '</button>') +
        '<span class="mb-count">' + picked.length + ' selected</span>';
    } else {
      h += '<span class="mb-count">' + (list.length ? '1\u2013' + list.length + ' of ' + list.length : '') + '</span>';
    }
    h += '</div>';
    if (query) h += '<p class="mb-tip">Search results for "' + esc(query) + '" in ' + esc(label(folder)) + '</p>';
    if (folder === 'trash' && list.length)
      h += '<p class="mb-tip">Messages in Trash are deleted forever when you press delete.<button data-act="emptytrash">Empty Trash now</button></p>';
    if (!list.length) {
      h += '<div class="mb-empty"><img src="' + esc(MARK) + '" alt=""><div>' + (query ? 'No messages matched your search.' : EMPTY[folder]) + '</div></div>';
    } else {
      h += '<ul class="mb-list">' + list.map(function (m) {
        var who = m.folder === 'sent' ? 'To: ' + esc(m.to) : m.folder === 'drafts' ? '<em style="color:#d93025">Draft</em>' : esc(m.from);
        return '<li class="mb-row ' + (m.read ? 'read' : 'unread') + (sel[m.id] ? ' picked' : '') + '" data-act="open" data-id="' + m.id + '">' +
          '<span class="mb-chk" data-act="noop"><input type="checkbox" data-act="sel" data-id="' + m.id + '" ' + (sel[m.id] ? 'checked' : '') + '></span>' +
          '<button class="mb-star' + (m.starred ? ' on' : '') + '" title="' + (m.starred ? 'Starred' : 'Not starred') + '" data-act="star" data-id="' + m.id + '">' + ico(m.starred ? 'starf' : 'star') + '</button>' +
          '<span class="mb-from">' + who + '</span>' +
          '<span class="mb-subj"><b>' + esc(m.subject) + '</b><span class="mb-snip"> - ' + esc(m.body.join(' ').slice(0, 100)) + '</span></span>' +
          (isSnoozed(m) ? '<span class="mb-pill">Snoozed ' + esc(fmt(m.snoozeUntil)) + '</span>' : '') +
          '<span class="mb-date">' + fmt(m.date) + '</span>' +
          '<span class="mb-ract">' +
          '<button title="' + (m.folder === 'trash' ? 'Delete forever' : 'Delete') + '" data-act="del" data-id="' + m.id + '">' + ico('del') + '</button>' +
          '<button title="' + (m.read ? 'Mark as unread' : 'Mark as read') + '" data-act="toggleread" data-id="' + m.id + '">' + ico(m.read ? 'mailo' : 'read') + '</button>' +
          '</span></li>';
      }).join('') + '</ul>';
    }
    elMain.innerHTML = h;
  }

  function renderView(m) {
    var h = '<article class="mb-view"><div class="mb-bar">' +
      '<button class="mb-ib" data-act="back" title="Back to ' + esc(label(folder)) + '">' + ico('back') + '</button>';
    if (m.folder === 'trash') {
      h += '<button class="mb-ib" data-act="restore" data-id="' + m.id + '" title="Move to Inbox">' + ico('restore') + '</button>';
    } else {
      if (m.folder === 'spam') h += '<button class="mb-barbtn" data-act="notspam" data-id="' + m.id + '">Not spam</button>';
      else if (m.folder !== 'sent') h += '<button class="mb-ib" data-act="spam" data-id="' + m.id + '" title="Report spam">' + ico('spam') + '</button>';
    }
    h += '<button class="mb-ib" data-act="del" data-id="' + m.id + '" title="' + (m.folder === 'trash' ? 'Delete forever' : 'Delete') + '">' + ico('del') + '</button>';
    if (m.folder !== 'trash') {
      h += '<button class="mb-ib" data-act="unread" data-id="' + m.id + '" title="Mark as unread">' + ico('mailo') + '</button>';
      if (m.folder === 'inbox') {
        h += '<span class="mb-snooze-wrap"><button class="mb-ib" data-act="snoozemenu" title="Snooze">' + ico('clock') + '</button>';
        if (snoozeMenu)
          h += '<div class="mb-menu">' +
            '<button data-act="snooze" data-id="' + m.id + '" data-kind="min">In 1 minute (demo)</button>' +
            '<button data-act="snooze" data-id="' + m.id + '" data-kind="later">Later today</button>' +
            '<button data-act="snooze" data-id="' + m.id + '" data-kind="tomorrow">Tomorrow, 8:00 AM</button>' +
            '<button data-act="snooze" data-id="' + m.id + '" data-kind="week">Next week</button></div>';
        h += '</span>';
      }
    }
    h += '</div><div class="mb-vbody"><h2>' + esc(m.subject) + '<span class="mb-tag">' + esc(label(m.folder === 'sent' ? 'sent' : m.folder === 'drafts' ? 'drafts' : m.folder)) + '</span></h2>' +
      '<div class="mb-who"><div class="mb-avatar">' + esc(initial(m.from)) + '</div>' +
      '<div class="grow"><b>' + esc(m.from) + '</b> <span style="color:#5f6368">&lt;' + esc(m.fromEmail) + '&gt;</span><small>to ' + (m.to === ME ? 'me' : esc(m.to)) + '</small></div>' +
      '<span class="when">' + fmtFull(m.date) + '</span>' +
      '<button class="mb-star' + (m.starred ? ' on' : '') + '" data-act="star" data-id="' + m.id + '" title="Star">' + ico(m.starred ? 'starf' : 'star', 22) + '</button></div>';
    if (m.training)
      h += '<div class="mb-banner"><b>Training exercise:</b> This is a fictional message created for cybersecurity awareness practice.</div>';
    h += '<div class="mb-text">' + m.body.map(function (p) { return '<p>' + esc(p) + '</p>'; }).join('') + '</div>';
    if (m.training)
      h += '<p><a href="#" class="mb-link" data-act="simlink" data-id="' + m.id + '">Continue to the simulated sign-in page \u2192</a></p>' +
        '<p class="mb-small">The next page is part of the ShecureInbox training exercise, not a real account service.</p>';
    h += '<div class="mb-reply">' +
      (m.folder !== 'sent' ? '<button data-act="reply" data-id="' + m.id + '">' + ico('reply', 18) + ' Reply</button>' : '') +
      '<button data-act="fwd" data-id="' + m.id + '">' + ico('fwd', 18) + ' Forward</button></div></div></article>';
    elMain.innerHTML = h;
  }

  function renderMain() {
    var m = openId ? byId(openId) : null;
    if (m) renderView(m); else renderList();
  }
  function render() { renderSide(); renderMain(); }

  function renderCompose() {
    var el = document.getElementById('mb-compose');
    if (!compose) { el.innerHTML = ''; return; }
    el.innerHTML = '<form class="mb-compose-win" id="mb-form">' +
      '<div class="mb-compose-head"><span>New Message</span><button type="button" data-act="closecompose" title="Save &amp; close">' + ico('close', 18) + '</button></div>' +
      '<input name="to" placeholder="Recipients" autocomplete="off" value="' + esc(compose.to) + '">' +
      '<input name="subject" placeholder="Subject" autocomplete="off" value="' + esc(compose.subject) + '">' +
      '<textarea name="body">' + esc(compose.body) + '</textarea>' +
      '<div class="mb-compose-foot"><button type="submit" class="send">Send</button>' +
      '<button type="button" class="del" data-act="discard" title="Discard draft">' + ico('del') + '</button></div></form>';
    el.querySelector('input[name="to"]').focus();
  }

  function renderModal() {
    document.getElementById('mb-modal').innerHTML = !showSim ? '' :
      '<div class="mb-modal" data-act="closesim"><div class="mb-modal-card">' +
      '<h2>Simulated sign-in page</h2>' +
      '<p class="mb-banner"><b>Training exercise:</b> This is not a real account service. Do not enter real credentials.</p>' +
      "<p>You clicked a link in an unexpected message. Next time, check the sender's address, hover over the link to see its real destination, and verify the request through an official channel.</p>" +
      '<button data-act="closesim">Return to inbox</button></div></div>';
  }

  // ---------- actions ----------
  function patch(id, ch) { var m = byId(id); if (m) for (var k in ch) m[k] = ch[k]; save(); }
  function tomorrow8() { var d = new Date(); d.setDate(d.getDate() + 1); d.setHours(8, 0, 0, 0); return d.getTime(); }
  function nextWeek8() { var d = new Date(); d.setDate(d.getDate() + ((8 - d.getDay()) % 7 || 7)); d.setHours(8, 0, 0, 0); return d.getTime(); }

  function closeCompose() {
    if (!compose) return;
    var has = compose.to.trim() || compose.subject.trim() || compose.body.trim();
    if (has) {
      var draft = { id: compose.id || Date.now(), folder: 'drafts', from: 'Me', fromEmail: ME, to: compose.to,
        subject: compose.subject, body: compose.body.split('\n'), date: Date.now(), starred: false, read: true, snoozeUntil: null };
      mails = mails.filter(function (m) { return m.id !== draft.id; });
      mails.unshift(draft);
      toast('Draft saved');
    } else if (compose.id) {
      mails = mails.filter(function (m) { return m.id !== compose.id; });
    }
    compose = null; save(); renderCompose(); render();
  }

  function sendMail() {
    var rec = compose.to.split(/[,;\s]+/).filter(Boolean);
    if (!rec.length) return toast('Please specify at least one recipient.');
    for (var i = 0; i < rec.length; i++)
      if (!EMAIL_RE.test(rec[i])) return toast('"' + rec[i] + '" is not a valid email address.');
    var t = Date.now();
    var sent = { id: compose.id || t, folder: 'sent', from: 'Me', fromEmail: ME, to: rec.join(', '),
      subject: compose.subject.trim() || '(no subject)', body: compose.body.split('\n'), date: t, starred: false, read: true, snoozeUntil: null };
    var oldId = compose.id;
    mails = mails.filter(function (m) { return m.id !== oldId; });
    mails.unshift(sent);
    if (rec.map(function (r) { return r.toLowerCase(); }).indexOf(ME.toLowerCase()) > -1) {
      var copy = {}; for (var k in sent) copy[k] = sent[k];
      copy.id = t + 1; copy.folder = 'inbox'; copy.read = false;
      mails.unshift(copy);
    }
    compose = null; save(); renderCompose(); render(); toast('Message sent');
  }

  function post(url) {
    return fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'text/html' }, redirect: 'follow' });
  }
  function recordOpened(m) {
    if (!m.training || !OPENED_URL || openedLogged) return;
    openedLogged = true;
    post(OPENED_URL).catch(function () { openedLogged = false; });
  }
  function followLink() {
    if (!CLICK_URL) { showSim = true; renderModal(); return; }
    post(CLICK_URL).then(function (r) {
      if (!r.ok) throw new Error('Could not record the link-click event.');
      window.location.assign(r.url);
    }).catch(function () { toast('Unable to continue the training simulation. Please try again.'); });
  }
  function signOut() {
    var f = document.createElement('form');
    f.method = 'POST'; f.action = LOGOUT_URL;
    f.innerHTML = '<input type="hidden" name="_token" value="' + esc(CSRF) + '">';
    document.body.appendChild(f); f.submit();
  }

  function bulk(kind) {
    var ids = Object.keys(sel).map(Number);
    ids.forEach(function (id) {
      var m = byId(id); if (!m) return;
      if (kind === 'del') {
        if (m.folder === 'trash') mails = mails.filter(function (x) { return x.id !== id; });
        else { m.prev = m.folder; m.folder = 'trash'; m.snoozeUntil = null; }
      }
      if (kind === 'read') m.read = true;
      if (kind === 'unread') m.read = false;
      if (kind === 'spam') { m.prev = m.folder; m.folder = 'spam'; m.snoozeUntil = null; }
    });
    sel = {}; save(); render();
    toast(kind === 'del' ? 'Conversations moved to Trash' : kind === 'spam' ? 'Reported as spam' : 'Updated');
  }

  root.addEventListener('click', function (e) {
    if (acctOpen && !e.target.closest('.mb-acct-wrap')) { acctOpen = false; renderAcct(); }
    var t = e.target.closest('[data-act]');
    if (!t || !root.contains(t)) return;
    var act = t.dataset.act, id = t.dataset.id ? Number(t.dataset.id) : null, m = id ? byId(id) : null;
    if (act === 'simlink' || act === 'closesim') e.preventDefault();
    if (act === 'closesim' && e.target.closest('.mb-modal-card') && !e.target.closest('button')) return;
    if (act !== 'snoozemenu' && act !== 'snooze' && snoozeMenu && !e.target.closest('.mb-menu')) { snoozeMenu = false; if (openId) renderMain(); }
    if (id && !m && act !== 'noop') return;

    switch (act) {
      case 'noop': break;
      case 'menu':
        if (window.innerWidth <= 900) elSide.classList.toggle('open'); else elSide.classList.toggle('slim');
        break;
      case 'acct': acctOpen = !acctOpen; renderAcct(); break;
      case 'signout': signOut(); break;
      case 'nav':
        folder = t.dataset.folder; openId = null; snoozeMenu = false; sel = {}; query = '';
        document.getElementById('mb-q').value = ''; elSide.classList.remove('open'); render(); break;
      case 'refresh': renderMain(); toast('Mail refreshed'); break;
      case 'sel': if (sel[id]) delete sel[id]; else sel[id] = true; renderMain(); break;
      case 'selall':
        var list = visibleMails(), every = list.length > 0 && list.every(function (x) { return sel[x.id]; });
        sel = {}; if (!every) list.forEach(function (x) { sel[x.id] = true; });
        renderMain(); break;
      case 'bulk': bulk(t.dataset.kind); break;
      case 'compose': compose = { to: '', subject: '', body: '' }; renderCompose(); break;
      case 'closecompose': closeCompose(); break;
      case 'discard':
        if (compose && compose.id) { mails = mails.filter(function (x) { return x.id !== compose.id; }); save(); }
        compose = null; renderCompose(); render(); break;
      case 'open':
        if (m.folder === 'drafts') { compose = { id: m.id, to: m.to, subject: m.subject, body: m.body.join('\n') }; renderCompose(); }
        else { patch(m.id, { read: true }); openId = m.id; snoozeMenu = false; render(); recordOpened(m); }
        break;
      case 'back': openId = null; snoozeMenu = false; render(); break;
      case 'star': patch(id, { starred: !m.starred }); render(); break;
      case 'toggleread': patch(id, { read: !m.read }); render(); break;
      case 'del':
        if (m.folder === 'trash') { mails = mails.filter(function (x) { return x.id !== id; }); save(); toast('Conversation deleted forever'); }
        else { patch(id, { folder: 'trash', prev: m.folder, snoozeUntil: null }); toast('Conversation moved to Trash'); }
        openId = null; delete sel[id]; render(); break;
      case 'restore': patch(id, { folder: m.prev || 'inbox' }); openId = null; render(); toast('Conversation restored'); break;
      case 'spam': patch(id, { folder: 'spam', prev: m.folder, snoozeUntil: null }); openId = null; render(); toast('Reported as spam'); break;
      case 'notspam': patch(id, { folder: 'inbox' }); openId = null; render(); toast('Moved to Inbox'); break;
      case 'unread': patch(id, { read: false }); openId = null; render(); break;
      case 'emptytrash': mails = mails.filter(function (x) { return x.folder !== 'trash'; }); save(); render(); toast('Trash emptied'); break;
      case 'snoozemenu': snoozeMenu = !snoozeMenu; renderMain(); break;
      case 'snooze':
        var k = t.dataset.kind, until, text;
        if (k === 'min') { until = Date.now() + MIN; text = '1 minute from now'; }
        else if (k === 'later') { until = Date.now() + 3 * HOUR; text = 'later today'; }
        else if (k === 'tomorrow') { until = tomorrow8(); text = 'tomorrow, 8:00 AM'; }
        else { until = nextWeek8(); text = 'next week'; }
        patch(id, { snoozeUntil: until }); snoozeMenu = false; openId = null; render(); toast('Snoozed until ' + text); break;
      case 'reply':
        compose = { to: m.fromEmail, subject: /^re:/i.test(m.subject) ? m.subject : 'Re: ' + m.subject,
          body: '\n\nOn ' + fmtFull(m.date) + ', ' + m.from + ' wrote:\n' + m.body.map(function (l) { return '> ' + l; }).join('\n') };
        renderCompose(); break;
      case 'fwd':
        compose = { to: '', subject: /^fwd:/i.test(m.subject) ? m.subject : 'Fwd: ' + m.subject,
          body: '\n\n---------- Forwarded message ----------\nFrom: ' + m.from + ' <' + m.fromEmail + '>\nSubject: ' + m.subject + '\n\n' + m.body.join('\n') };
        renderCompose(); break;
      case 'simlink': followLink(); break;
      case 'closesim': showSim = false; renderModal(); break;
    }
  });

  // typing never re-renders, so inputs keep focus
  root.addEventListener('input', function (e) {
    if (e.target.id === 'mb-q') { query = e.target.value; openId = null; renderMain(); return; }
    if (compose && e.target.closest('#mb-form')) compose[e.target.name] = e.target.value;
  });
  root.addEventListener('submit', function (e) {
    if (e.target.id === 'mb-form') { e.preventDefault(); sendMail(); }
  });

  // wake snoozed messages when their time arrives
  setInterval(function () {
    var changed = false, n = Date.now();
    mails.forEach(function (m) {
      if (m.snoozeUntil && m.snoozeUntil <= n) { m.snoozeUntil = null; m.read = false; m.date = n; changed = true; }
    });
    if (changed) { save(); render(); toast('A snoozed message is back in your Inbox'); }
  }, 5000);

  renderAcct();
  render();
})();

@endverbatim
    </script>
</body>
</html>

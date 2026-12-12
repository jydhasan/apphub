<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'My Apps & Projects')</title>
<style>
:root{--bg:#f3f5f8;--s:#fff;--ink:#111a27;--mut:#556275;--line:#d9dfe8;--ac:#1f4fd8}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:var(--ink);font:16px/1.5 system-ui,"Segoe UI",sans-serif}
.w{max-width:1000px;margin:0 auto;padding:0 18px}a{color:var(--ac)}
nav{background:var(--s);border-bottom:1px solid var(--line);padding:14px 0}nav .w{display:flex;justify-content:space-between;gap:12px}
nav b a{color:var(--ink);text-decoration:none}
.grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:14px;margin:18px 0}
.card{background:var(--s);border:1px solid var(--line);border-radius:12px;padding:16px;display:flex;flex-direction:column;gap:8px}
.card h2{margin:0;font-size:1.1rem}.card p{margin:0;color:var(--mut);flex:1}
.tag{background:#e6ecfb;border-radius:99px;padding:2px 10px;font-size:.8rem}.mut{color:var(--mut);font-size:.85rem}
.btn,button{display:inline-block;padding:9px 14px;border-radius:8px;border:1px solid var(--line);background:var(--s);color:var(--ink);font:inherit;text-decoration:none;cursor:pointer}
.pri{background:var(--ac);border-color:var(--ac);color:#fff}
input,select,textarea{width:100%;padding:10px;border:1px solid var(--line);border-radius:8px;font:inherit;margin:4px 0 12px}
form.row{display:flex;gap:8px;flex-wrap:wrap;margin:18px 0}form.row input,form.row select{width:auto;flex:1;margin:0}
table{width:100%;border-collapse:collapse;background:var(--s)}td,th{padding:10px;border-bottom:1px solid var(--line);text-align:left}
.err{color:#b42318}.box{background:var(--s);border:1px solid var(--line);border-radius:12px;padding:20px;margin:20px 0}
</style></head><body>
<nav><div class="w"><b><a href="/">My Apps &amp; Projects</a></b>
<span>@if(session('admin'))<a href="/admin/projects">Admin</a>@endif</span></div></nav>
<div class="w">@yield('content')</div></body></html>

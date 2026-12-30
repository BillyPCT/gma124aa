<link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Jost:wght@300;400;600&display=swap" rel="stylesheet">
<style>
:root{--hijau:#0d3b30;--gelap:#07251e;--emas:#c9a45c;--gading:#f6f4ee;--teks:#1d2a26}
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:Jost,sans-serif;background:var(--gading);color:var(--teks);line-height:1.6}
h1,h2,h3,.logo{font-family:Marcellus,serif;font-weight:400}
a{text-decoration:none;color:inherit}
.nav{position:sticky;top:0;z-index:10;display:flex;justify-content:space-between;align-items:center;padding:16px 6%;background:var(--gelap);color:var(--gading);border-bottom:1px solid var(--emas)}
.logo{font-size:1.6rem;color:var(--emas);letter-spacing:2px}
.menu{display:flex;gap:28px;align-items:center}
.menu a:not(.btn){padding:4px 0;background:linear-gradient(var(--emas),var(--emas)) left bottom/0 1px no-repeat;transition:.3s}
.menu a:not(.btn):hover,.menu a.active{background-size:100% 1px;color:var(--emas)}
.btn{display:inline-block;border:0;cursor:pointer;font:600 1rem Jost,sans-serif;padding:10px 26px;border-radius:40px;background:var(--emas);color:var(--gelap);transition:.25s}
.btn:hover{transform:translateY(-2px);box-shadow:0 8px 20px #c9a45c66}
.toggle{display:none;background:none;border:0;color:var(--emas);font-size:1.6rem;cursor:pointer}
.wrap{max-width:1100px;margin:auto;padding:48px 24px;animation:muncul .7s ease both}
.hero{text-align:center;padding:80px 24px;border-radius:200px 200px 16px 16px;background:radial-gradient(circle at top,#17604e,var(--gelap));color:var(--gading)}
.hero h1{font-size:clamp(2rem,6vw,3.8rem);line-height:1.2}
.hero p{margin:14px 0 28px}
.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:22px;margin-top:28px}
.card{background:#fff;padding:24px;border-radius:120px 120px 12px 12px;text-align:center;border:1px solid #c9a45c55;transition:.35s}
.card:hover{transform:translateY(-8px);border-color:var(--emas);box-shadow:0 18px 35px #0d3b3022}
.ikon{font-size:3.5rem;padding:20px}
.form{max-width:420px;margin:auto;background:#fff;padding:36px;border-radius:200px 200px 16px 16px;border:1px solid var(--emas)}
.form h2{text-align:center;margin:30px 0 10px}
input:not([type=checkbox]){width:100%;padding:12px;margin:8px 0;border:1px solid #bbb;border-radius:8px;font:inherit}
input:focus{outline:2px solid var(--emas)}
.form .btn{width:100%;margin:12px 0}
.error{color:#a32222;font-size:.9rem}
.sukses{background:#e3f1e8;padding:12px 18px;border-left:4px solid var(--emas);margin-bottom:20px}
@keyframes muncul{from{opacity:0;transform:translateY(18px)}}
@media(max-width:700px){
 .toggle{display:block}
 .menu{position:absolute;top:100%;left:0;right:0;flex-direction:column;background:var(--gelap);padding:20px;display:none}
 .menu.open{display:flex;animation:muncul .3s}
}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}}
</style>